<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_forum_ai\task;

use local_forum_ai\ai_service;
use local_forum_ai\approval;
use local_forum_ai\local\payload_pseudonymizer;
use local_forum_ai\local\request_limit;
use local_forum_ai\role_checker;
use local_forum_ai\utils;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../locallib.php');

/**
 * Ad-hoc task to process AI responses for forum discussions.
 *
 * This task is queued when a new discussion is created in a forum with
 * AI enabled and configured to respond to initial conversations.
 *
 * @package    local_forum_ai
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class process_ai_discussion extends ai_service_task {
    /**
     * Executes the queued ad-hoc task.
     *
     * Retrieves the discussion data, calls the AI service to generate a response
     * and grade (if applicable), and either posts the response immediately
     * or creates a pending approval request.
     *
     * @return void
     * @throws \dml_exception
     */
    public function execute() {
        global $DB, $CFG;

        // Get custom data passed to the task.
        $data = $this->get_custom_data();
        $discussionid = $data->discussionid;

        try {
            $discussion = $DB->get_record('forum_discussions', ['id' => $discussionid], '*', MUST_EXIST);
            $forum = $DB->get_record('forum', ['id' => $discussion->forum], '*', MUST_EXIST);
            $course = $DB->get_record('course', ['id' => $forum->course], '*', MUST_EXIST);
            $post = $DB->get_record('forum_posts', ['id' => $discussion->firstpost], '*', MUST_EXIST);

            // The provider switch and the tenant the AI call is charged to belong to the tenant of the author, never
            // to the tenant of the course (cron has no meaningful user); the plugin settings belong to the tenant of
            // the forum: the course tenant, else the tenant of the author.
            $tenantid = utils::get_tenant_id((int) $course->id, (int) $post->userid);
            $authortenantid = utils::get_user_tenant_id((int) $post->userid);
            if (!utils::is_ai_available($tenantid, $authortenantid)) {
                return;
            }

            $config = $DB->get_record('local_forum_ai_config', ['forumid' => $forum->id]) ?: new \stdClass();
            $enabled = $config->enabled ?? utils::get_default('default_enabled', $tenantid);
            $replymessage = $config->reply_message ?? utils::get_default('default_reply_message', $tenantid);
            $requireapproval = $config->require_approval ?? 1;
            $enablediainitconversation = $config->enablediainitconversation ?? 0;
            $allowedroles = utils::get_effective_allowed_roles($config);
            $graderid = $config->graderid ?? null;
            $effectivegraderid = !$requireapproval ? $graderid : null;
            $questionturnslimit = utils::get_effective_question_turns($config, $tenantid);
            $allowfollowupquestion = utils::should_allow_followup_question(
                (int)$discussionid,
                (int)$post->id,
                $questionturnslimit
            );

            if (!$requireapproval && !$effectivegraderid) {
                debugging('Automatic approval requires a configured grader in forum ' . $forum->id, DEBUG_DEVELOPER);
                $requireapproval = 1;
            }

            // A grader who cannot reply in the discussion group must not publish: degrade to manual approval.
            if (!$requireapproval) {
                $cm = get_coursemodule_from_instance('forum', $forum->id, $course->id, false, MUST_EXIST);
                if (!utils::can_user_reply_in_discussion_group($cm, $course, $discussion, (int) $effectivegraderid)) {
                    mtrace("local_forum_ai: discussion {$discussionid} requires approval — grader {$effectivegraderid} " .
                        "cannot reply in its group.");
                    $requireapproval = 1;
                    $effectivegraderid = null;
                }
            }

            if ($enabled && empty($enablediainitconversation) && $forum->assessed != 0) {
                // Graded forum: the opening post is silently left ungraded, so make it visible.
                debugging("local_forum_ai: the first post of discussion {$discussionid} in graded forum " .
                    "{$forum->id} was not graded because \"AI response to the discussion topic\" is off.", DEBUG_NORMAL);
            }

            if (!$enabled || empty($enablediainitconversation)) {
                mtrace("local_forum_ai: skipping discussion {$discussionid} — AI disabled or initial replies " .
                    "not enabled for forum {$forum->id}.");
                return;
            }

            if (utils::is_forum_deadline_reached($forum)) {
                mtrace("local_forum_ai: skipping discussion {$discussionid} — forum {$forum->id} " .
                    "due date or cut-off date has passed.");
                return;
            }

            if (!utils::can_reply_in_discussion($forum, $discussion, $config, $tenantid)) {
                mtrace("local_forum_ai: skipping discussion {$discussionid} — discussion is locked.");
                return;
            }

            // Never reply to discussions authored by the configured AI grader (avoid self-replies).
            if (!empty($config->graderid) && (int)$discussion->userid === (int)$config->graderid) {
                mtrace("local_forum_ai: skipping discussion {$discussionid} — authored by the AI grader user.");
                return;
            }

            if (!role_checker::user_has_allowed_role($forum->id, $discussion->userid, $allowedroles)) {
                mtrace("local_forum_ai: skipping discussion {$discussionid} — author {$discussion->userid} has " .
                    "no allowed role (forum {$forum->id}, allowedroles='" . implode(',', $allowedroles) . "').");
                return;
            }

            $gradingenabled = ($forum->assessed != 0);
            $scalepayload = $gradingenabled ? utils::get_scale_payload((int)$forum->scale) : null;

            $postmessage = format_text($post->message, $post->messageformat, [
                'context' => \context_module::instance($data->cmid),
            ]);
            $postmessage = strip_tags($postmessage);
            $postmessage = trim($postmessage);

            // FAI-PRIV-001-R1: names never leave the site. The author travels as
            // [STUDENT_NAME], other thread authors as [PARTICIPANT_N], names inside the
            // texts are replaced and e-mail addresses masked; the reply is restored below.
            $pseudonymizer = new payload_pseudonymizer();
            $authorlabel = $pseudonymizer->set_student((int)$discussion->userid);
            // Thread context sent inline — no MCP needed. Built first so every author is labelled.
            $threadhistory = utils::build_thread_context(
                (int)$discussionid,
                (int)$post->id,
                20,
                $pseudonymizer,
            );

            $payload = [
                'course' => $course->fullname,
                'forum' => $forum->name,
                'discussion' => $pseudonymizer->pseudonymize_text((string)$discussion->name),
                'post' => [
                    'subject' => $pseudonymizer->pseudonymize_text((string)$post->subject),
                    'message' => $pseudonymizer->pseudonymize_text($postmessage),
                    // Pseudonymised author label (empty when the author cannot be resolved).
                    'author' => $authorlabel ?? '',
                ],
                'thread_history' => $threadhistory,
                // Attribute the request to the discussion author (rate limits are per user).
                'userid' => (string)$discussion->userid,
                'prompt' => $replymessage,
                'allow_followup_question' => $allowfollowupquestion,
                'grading_enabled' => $gradingenabled,
                'scale' => $scalepayload,
            ];

            try {
                $airesponse = ai_service::call_ai_service($payload, $tenantid, $authortenantid);
            } catch (\moodle_exception $e) {
                if (!ai_service::is_licence_failure($e)) {
                    throw $e;
                }
                // The tenant has no usable AI licence: record the attempt and tell the approvers instead of
                // failing silently. The task is not retried, a retry would fail the same way.
                approval::record_failed_attempt($discussion, $forum, (int) $discussion->firstpost, (int) $post->userid);
                mtrace("local_forum_ai: no usable AI licence, discussion {$discussionid} was not answered.");
                return;
            }
            // Markers are restored before the reply is stored or published.
            $replytext = $pseudonymizer->restore_text((string)($airesponse['reply'] ?? ''));
            if (self::is_empty_reply($replytext)) {
                // Nothing to review or publish. Not rethrown: a retry would pay the service again.
                mtrace("local_forum_ai: empty AI reply for discussion {$discussionid}; discarded.");
                return;
            }
            $rawgrade = $airesponse['grade'] ?? null;
            $grade = utils::resolve_ai_grade($rawgrade, $scalepayload);

            if ($gradingenabled && $grade === null) {
                mtrace("local_forum_ai: no usable grade for discussion {$discussionid}; skipping rating.");
            }

            $pendingid = approval::create_approval_request(
                $discussion,
                $forum,
                $replytext,
                $requireapproval ? 'pending' : 'approved',
                $discussion->firstpost,
                $grade,
                $discussion->userid,
                $requireapproval ? null : (int) $effectivegraderid
            );

            if (!$requireapproval && $pendingid) {
                $pendingrow = $DB->get_record('local_forum_ai_pending', ['id' => $pendingid], '*', MUST_EXIST);
                $cm = get_coursemodule_from_instance('forum', $forum->id, $course->id, false, MUST_EXIST);
                $published = approval::publish_ai_post(
                    $discussion,
                    $forum,
                    $cm,
                    $course,
                    $pendingrow,
                    (int) $discussion->firstpost,
                    (int) $effectivegraderid
                );
                if (!$published) {
                    // A false return is final (inactive author or private parent): do not rethrow,
                    // an adhoc retry would only re-call the paid AI service for the same outcome.
                    mtrace("local_forum_ai: could not publish AI reply for pending {$pendingid}.");
                    return;
                }

                // Rating is best effort and accompanies the published response.
                if ($gradingenabled && $grade !== null && $effectivegraderid) {
                    $failurereason = null;
                    $rated = approval::rate_ai_post(
                        $cm,
                        \context_module::instance($data->cmid),
                        $forum,
                        (int) $discussion->firstpost,
                        (int) $discussion->userid,
                        (int) $grade,
                        (int) $effectivegraderid,
                        $failurereason
                    );
                    if (!$rated) {
                        mtrace("local_forum_ai: rating skipped for post {$discussion->firstpost} — {$failurereason}.");
                    }
                }
            }
        } catch (\Exception $e) {
            // The request limit is not a failure: run again when its window ends instead of retrying inside it.
            if (isset($discussion, $forum)) {
                if (request_limit::defer_task($this, $e, (int) $discussion->userid, $discussion, $forum)) {
                    return;
                }
            }
            debugging('Error in process_ai_discussion task: ' . $e->getMessage(), DEBUG_DEVELOPER);
            throw $e;
        }
    }
}
