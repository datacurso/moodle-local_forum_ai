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

namespace local_forum_ai;

use local_forum_ai\local\provider_state;
use local_forum_ai\helper\rubric;
use local_forum_ai\helper\guide;
use local_forum_ai\local\payload_pseudonymizer;
use local_forum_ai\local\tenant_config;
use local_forum_ai\local\tenant_context;
use core_text;

/**
 * Utility functions for local_forum_ai.
 *
 * @package     local_forum_ai
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class utils {
    /**
     * Stored value meaning "follow the global default" for reply in locked discussions.
     */
    public const REPLY_IN_LOCKED_INHERIT = 2;

    /**
     * Build the scale value to send to the AI service for post grading.
     *
     * Point grading (positive scale) keeps the numeric maximum. Named scales
     * are stored by Moodle as the negative id of the scale record; in that
     * case the ordered list of option names is returned so the AI can pick a
     * valid option. The AI is expected to return the 1-based index of the
     * chosen option as the grade.
     *
     * @param int $scale Forum 'scale' field (max grade, or negative scale id).
     * @return int|string[]|null Numeric maximum, list of scale options, or null
     *                           when the scale is unset or cannot be resolved.
     */
    public static function get_scale_payload(int $scale) {
        global $DB;

        if ($scale > 0) {
            return $scale;
        }

        if ($scale < 0) {
            $scalerecord = $DB->get_record('scale', ['id' => -$scale]);
            if ($scalerecord) {
                return array_map('trim', explode(',', $scalerecord->scale));
            }
        }

        return null;
    }

    /**
     * Normalize an AI grade against the forum grading configuration.
     *
     * Point grades accept numeric values and are returned as floats to match
     * the current simple-grade payload. Named scales accept either the
     * 1-based option index or the option label itself and are returned as the
     * canonical integer index.
     *
     * @param mixed $rawgrade Raw AI grade value.
     * @param int|string[]|null $scale Forum grade payload from get_scale_payload().
     * @return int|float
     * @throws \moodle_exception When the grade cannot be resolved.
     */
    public static function normalize_review_grade(mixed $rawgrade, int|array|null $scale): int|float {
        if (is_int($scale) && $scale > 0) {
            if (!is_numeric($rawgrade)) {
                throw new \moodle_exception('error_invalidgrade', 'local_forum_ai');
            }

            return (float) $rawgrade;
        }

        if (is_int($scale) && $scale < 0) {
            $scale = self::get_scale_payload($scale);
        }

        if (is_array($scale)) {
            $rawgrade = trim((string) $rawgrade);

            if (filter_var($rawgrade, FILTER_VALIDATE_INT) !== false) {
                $index = (int) $rawgrade;
                if ($index >= 1 && $index <= count($scale)) {
                    return $index;
                }
            }

            foreach ($scale as $index => $option) {
                if (core_text::strtolower(trim((string) $option)) === core_text::strtolower($rawgrade)) {
                    return $index + 1;
                }
            }

            throw new \moodle_exception('error_invalidgrade', 'local_forum_ai');
        }

        if (is_numeric($rawgrade)) {
            return (float) $rawgrade;
        }

        throw new \moodle_exception('error_invalidgrade', 'local_forum_ai');
    }

    /**
     * Resolve the grade returned by the AI service into an applicable rating.
     *
     * A named-scale label is resolved to its 1-based index and out-of-range
     * values are rejected. Anything unresolvable yields null so that no rating
     * is applied, rather than a 0 that would reach the student gradebook as a
     * real mark. An explicit 0 is preserved.
     *
     * @param mixed $rawgrade Raw grade returned by the AI service.
     * @param int|array|null $scale Scale payload, or null when rating is off.
     * @return int|null Grade ready to be applied, or null when unresolvable.
     */
    public static function resolve_ai_grade(mixed $rawgrade, int|array|null $scale): ?int {
        if ($scale === null || $rawgrade === null || $rawgrade === '') {
            return null;
        }

        try {
            return (int) self::normalize_review_grade($rawgrade, $scale);
        } catch (\moodle_exception $e) {
            return null;
        }
    }

    /**
     * Returns a plugin default setting for a tenant.
     *
     * This is the single reader of the nine plugin settings. A tenant above zero gets the value it saved, else the
     * plugin built-in default, never the site value nor the value of another tenant. Tenant 0 reads the site
     * configuration on a plain Moodle LMS and the plugin defaults under Moodle Workplace.
     *
     * @param string $name Setting name.
     * @param int $tenantid Tenant id, 0 when there is no tenant.
     * @return mixed The stored value, the plugin default, or false when it is not defined.
     */
    public static function get_default(string $name, int $tenantid = 0) {
        return tenant_config::get($name, $tenantid);
    }

    /**
     * Resolves the tenant a course belongs to: the tenant of its category, else the tenant of the user.
     *
     * This tenant resolves the plugin settings of a forum only. It never decides the Datacurso AI provider switch
     * nor the tenant an AI call is charged to: both follow the tenant of the user (see get_user_tenant_id()).
     *
     * @param int $courseid Course id.
     * @param int $userid User id used as fallback, 0 for none.
     * @return int Tenant id, 0 without Moodle Workplace.
     */
    public static function get_tenant_id(int $courseid, int $userid = 0): int {
        return tenant_context::resolve($courseid, $userid);
    }

    /**
     * Resolves the tenant of a user, the tenant that decides the Datacurso AI provider switch of Forum AI.
     *
     * The provider switch and the tenant an AI call is charged to (licence, region, credits) always belong to
     * the tenant of the user the work is done for (the current user in interactive code, the author or creator
     * in observers and tasks), never to the tenant of the course.
     *
     * @param int $userid User id.
     * @return int Tenant id, 0 without Moodle Workplace or without a user.
     */
    public static function get_user_tenant_id(int $userid): int {
        return tenant_context::get_tenant_id_for_user($userid);
    }

    /**
     * Checks whether forum AI can be enabled per forum for a tenant.
     *
     * @param int $tenantid Tenant id, 0 when there is no tenant.
     * @return bool
     */
    public static function is_global_ai_enabled(int $tenantid = 0): bool {
        $enabled = self::get_default('default_enabled', $tenantid);
        if ($enabled === false || $enabled === '') {
            return true;
        }

        return !empty($enabled);
    }

    /**
     * Checks whether AI features may run: Forum AI must be enabled in the Datacurso AI provider for the tenant
     * of the user, and the "Enable AI by default" switch of the forum tenant must be on.
     *
     * The provider switch always follows the tenant of the user the work is done for, never the tenant of the
     * course. Interactive code leaves $usertenantid null (the tenant of the current user); observers and tasks
     * pass the tenant of the author or creator, because the current user of cron is not meaningful.
     *
     * @param int $tenantid Tenant of the forum (plugin settings), 0 when there is no tenant.
     * @param int|null $usertenantid Tenant of the user for the provider switch, null for the current user.
     * @return bool
     */
    public static function is_ai_available(int $tenantid = 0, ?int $usertenantid = null): bool {
        return provider_state::is_enabled($usertenantid)
            && self::is_global_ai_enabled($tenantid);
    }

    /**
     * Ensures AI features may run before any data is sent to the AI service.
     *
     * @param int $tenantid Tenant of the forum (plugin settings), 0 when there is no tenant.
     * @param int|null $usertenantid Tenant of the user for the provider switch, null for the current user.
     * @return void
     * @throws \moodle_exception plugindisabled or plugindisabled_admin (aiprovider_datacurso) when Forum AI
     *                           is disabled in the provider for the tenant of the user, error_aidisabled when
     *                           the "Enable AI by default" switch of the forum tenant is off,
     *                           error_providerupgraderequired when the provider is too old to keep the state.
     */
    public static function require_ai_available(int $tenantid = 0, ?int $usertenantid = null): void {
        provider_state::require_enabled($usertenantid);
        if (!self::is_global_ai_enabled($tenantid)) {
            throw new \moodle_exception('error_aidisabled', 'local_forum_ai');
        }
    }

    /**
     * Disables AI in the existing forum configurations.
     *
     * Without a tenant every configuration is disabled, as on a plain Moodle LMS. With a tenant only the forums of
     * the courses of that tenant are disabled and the forums of every other tenant are left untouched.
     *
     * @param int|null $tenantid Tenant id, null or 0 for every forum of the site.
     * @return void
     */
    public static function disable_all_forums_ai(?int $tenantid = null): void {
        global $DB;

        $records = $DB->get_records('local_forum_ai_config');
        if (!$records) {
            return;
        }

        $now = time();
        foreach ($records as $record) {
            if ($tenantid && tenant_context::get_tenant_id_for_forum((int) $record->forumid) !== $tenantid) {
                continue;
            }
            $record->enabled = 0;
            $record->timemodified = $now;
            $DB->update_record('local_forum_ai_config', $record);
        }
    }

    /**
     * Normalize the configured question-turn limit to an integer in [0, 3].
     *
     * @param mixed $value Raw configured value.
     * @return int
     */
    public static function normalize_question_turns($value): int {
        $parsed = (int)($value ?? 0);
        if ($parsed < 0) {
            return 0;
        }
        if ($parsed > 3) {
            return 3;
        }
        return $parsed;
    }

    /**
     * Gets the default for "question turns with follow-up" of a tenant.
     *
     * @param int $tenantid Tenant id, 0 when there is no tenant.
     * @return int
     */
    public static function get_default_question_turns(int $tenantid = 0): int {
        $raw = self::get_default('default_question_turns', $tenantid);
        if ($raw === false || $raw === '') {
            return 1;
        }

        return self::normalize_question_turns($raw);
    }

    /**
     * Gets the default delay for AI responses in minutes of a tenant.
     *
     * @param int $tenantid Tenant id, 0 when there is no tenant.
     * @return int
     */
    public static function get_default_delay_minutes(int $tenantid = 0): int {
        $raw = self::get_default('default_delayminutes', $tenantid);
        if ($raw === false || $raw === '') {
            return 60;
        }

        return max(1, (int) $raw);
    }

    /**
     * Gets effective question-turn limit using forum config or global fallback.
     *
     * @param \stdClass|null $config Forum config row.
     * @param int $tenantid Tenant id of the forum, 0 when there is no tenant.
     * @return int
     */
    public static function get_effective_question_turns(?\stdClass $config, int $tenantid = 0): int {
        if ($config && isset($config->questionturns)) {
            return self::normalize_question_turns($config->questionturns);
        }

        return self::get_default_question_turns($tenantid);
    }

    /**
     * Gets the ids of the roles with the student archetype (the default allowed roles).
     *
     * @return int[]
     */
    public static function get_student_archetype_role_ids(): array {
        global $DB;

        return array_map('intval', array_keys($DB->get_records('role', ['archetype' => 'student'], 'id', 'id')));
    }

    /**
     * Gets the role ids the AI may respond to for a forum.
     *
     * Without a config row the student-archetype roles apply, matching the form default.
     * An existing row keeps its explicit list; an empty list stays empty and denies every role.
     *
     * @param \stdClass|null $config Forum config row, or null/an empty object when there is none.
     * @return int[]
     */
    public static function get_effective_allowed_roles(?\stdClass $config): array {
        if ($config === null || !property_exists($config, 'allowedroles')) {
            return self::get_student_archetype_role_ids();
        }

        $raw = trim((string) $config->allowedroles);
        if ($raw === '') {
            return [];
        }

        return array_map('intval', explode(',', $raw));
    }

    /**
     * Gets the default for "reply in locked discussions" of a tenant.
     *
     * @param int $tenantid Tenant id, 0 when there is no tenant.
     * @return bool
     */
    public static function get_default_reply_in_locked(int $tenantid = 0): bool {
        $raw = self::get_default('default_replyinlocked', $tenantid);
        if ($raw === false || $raw === '') {
            return false;
        }

        return !empty($raw);
    }

    /**
     * Gets effective "reply in locked discussions" value using forum config or global fallback.
     *
     * @param \stdClass|null $config Forum config row.
     * @param int $tenantid Tenant id of the forum, 0 when there is no tenant.
     * @return bool
     */
    public static function get_effective_reply_in_locked(?\stdClass $config, int $tenantid = 0): bool {
        if ($config && isset($config->replyinlocked)) {
            $value = (int) $config->replyinlocked;
            if ($value !== self::REPLY_IN_LOCKED_INHERIT) {
                return !empty($value);
            }
        }

        return self::get_default_reply_in_locked($tenantid);
    }

    /**
     * Checks whether a forum post is a private reply.
     *
     * Policy: the AI never replies to private replies. Core treats them as
     * leaves (replying to them is forbidden in capability checks, in
     * forum_add_new_post and in the UI), so the plugin skips them entirely.
     *
     * @param \stdClass $post Forum post record.
     * @return bool
     */
    public static function is_private_reply(\stdClass $post): bool {
        return !empty($post->privatereplyto);
    }

    /**
     * Checks whether the forum cut-off date has passed.
     *
     * Deliberately a date check, NOT a capability check: graders and admins
     * hold mod/forum:canoverridecutoff, so a capability gate would never
     * fire for the users who publish AI responses. This helper checks only the
     * cut-off date; the plugin-wide deadline rule, which falls back to the due
     * date, is is_forum_deadline_reached().
     *
     * @param \stdClass $forum Forum record.
     * @return bool
     */
    public static function is_forum_cutoff_reached(\stdClass $forum): bool {
        global $CFG;

        require_once($CFG->dirroot . '/mod/forum/lib.php');

        return forum_is_cutoff_date_reached($forum);
    }

    /**
     * Checks whether the forum deadline for AI responses has passed.
     *
     * The single deadline rule of the plugin (decision D4): the cut-off date
     * when one is set, otherwise the due date. It gates every path (automatic
     * generation tasks, approval from the list and from the review page) and it
     * is exactly the criterion of local_forum_ai_cleanup_expired(), so a row
     * expires if and only if this barrier would block its publication. Like
     * is_forum_cutoff_reached(), it is a date check, not a capability check.
     *
     * @param \stdClass $forum Forum record.
     * @return bool
     */
    public static function is_forum_deadline_reached(\stdClass $forum): bool {
        global $CFG;

        require_once($CFG->dirroot . '/mod/forum/lib.php');

        if (!empty($forum->cutoffdate)) {
            return self::is_forum_cutoff_reached($forum);
        }

        return forum_is_due_date_reached($forum);
    }

    /**
     * Determines whether the AI may reply in the given discussion.
     *
     * Unlocked discussions always allow replies. Locked discussions
     * (either manually locked or locked by the forum inactivity rule)
     * only allow replies when the effective "reply in locked
     * discussions" option is enabled.
     *
     * @param \stdClass $forum Forum record.
     * @param \stdClass $discussion Discussion record.
     * @param \stdClass|null $config Forum config row.
     * @param int|null $tenantid Tenant id of the forum, null to resolve it from the course of the forum.
     * @return bool
     */
    public static function can_reply_in_discussion(
        \stdClass $forum,
        \stdClass $discussion,
        ?\stdClass $config,
        ?int $tenantid = null
    ): bool {
        global $CFG;

        require_once($CFG->dirroot . '/mod/forum/lib.php');

        if (!forum_discussion_is_locked($forum, $discussion)) {
            return true;
        }

        $tenantid ??= self::get_tenant_id((int) ($forum->course ?? 0));
        return self::get_effective_reply_in_locked($config, $tenantid);
    }

    /**
     * Determines whether a given user may reply in the group of a discussion.
     *
     * Mirrors the group rules of forum_user_can_post() for an arbitrary user
     * (core only evaluates them for $USER): without group mode, or with
     * moodle/site:accessallgroups, the user can always reply; discussions for
     * all participants accept replies only in visible groups mode; otherwise
     * the user must be a member of the discussion group.
     *
     * @param \stdClass $cm Course module record.
     * @param \stdClass $course Course record.
     * @param \stdClass $discussion Discussion record (only groupid is used).
     * @param int $userid User who would publish the reply.
     * @return bool
     */
    public static function can_user_reply_in_discussion_group(
        \stdClass $cm,
        \stdClass $course,
        \stdClass $discussion,
        int $userid
    ): bool {
        $groupmode = groups_get_activity_groupmode($cm, $course);
        if (!$groupmode) {
            return true;
        }

        if (has_capability('moodle/site:accessallgroups', \context_module::instance($cm->id), $userid)) {
            return true;
        }

        if ((int) $discussion->groupid === -1) {
            return $groupmode == VISIBLEGROUPS;
        }

        return groups_is_member((int) $discussion->groupid, $userid);
    }

    /**
     * Returns ancestor post IDs for a post within the same discussion.
     *
     * The returned list is ordered from direct parent to root post.
     *
     * @param int $discussionid Discussion ID.
     * @param int $postid Current post ID.
     * @return array<int>
     */
    public static function get_thread_ancestor_post_ids(int $discussionid, int $postid): array {
        global $DB;

        $ancestors = [];
        $visited = [];

        $currentpost = $DB->get_record(
            'forum_posts',
            ['id' => $postid, 'discussion' => $discussionid],
            'id,parent',
            IGNORE_MISSING
        );

        if (!$currentpost) {
            return [];
        }

        $parentid = (int)($currentpost->parent ?? 0);
        while ($parentid > 0 && !isset($visited[$parentid])) {
            $visited[$parentid] = true;
            $parentpost = $DB->get_record(
                'forum_posts',
                ['id' => $parentid, 'discussion' => $discussionid],
                'id,parent',
                IGNORE_MISSING
            );

            if (!$parentpost) {
                break;
            }

            $ancestors[] = (int)$parentpost->id;
            $parentid = (int)($parentpost->parent ?? 0);
        }

        return $ancestors;
    }

    /**
     * Counts previous AI responses in the same reply thread branch.
     *
     * Rejected and expired responses are excluded from the count.
     *
     * @param int $discussionid Discussion ID.
     * @param int $postid Current post ID.
     * @return int
     */
    public static function count_prior_ai_turns_in_thread(int $discussionid, int $postid): int {
        global $DB;

        $ancestorids = self::get_thread_ancestor_post_ids($discussionid, $postid);
        if (empty($ancestorids)) {
            return 0;
        }

        [$insql, $inparams] = $DB->get_in_or_equal($ancestorids, SQL_PARAMS_NAMED);
        // Expired and failed rows are excluded like rejected ones: they were never published
        // (before the traceable 'expired' status they were deleted and never counted).
        $params = [
            'discussionid' => $discussionid,
            'rejected' => 'rejected',
            'expired' => 'expired',
            'failed' => 'failed',
        ] + $inparams;

        $sql = "SELECT COUNT(1)
                  FROM {local_forum_ai_pending}
                 WHERE discussionid = :discussionid
                   AND parentpostid $insql
                   AND status NOT IN (:rejected, :expired, :failed)";

        return (int)$DB->count_records_sql($sql, $params);
    }

    /**
     * Determines whether AI can still end with a guiding question.
     *
     * @param int $discussionid Discussion ID.
     * @param int $postid Current post ID.
     * @param int $questionturnlimit Configured max turns with question.
     * @return bool
     */
    public static function should_allow_followup_question(
        int $discussionid,
        int $postid,
        int $questionturnlimit
    ): bool {
        if ($questionturnlimit <= 0) {
            return false;
        }

        $usedturns = self::count_prior_ai_turns_in_thread($discussionid, $postid);
        return $usedturns < $questionturnlimit;
    }

    /**
     * Builds the thread context for a given post within a discussion.
     *
     * Collects all posts of the discussion created before the given post,
     * in chronological order, so the AI keeps the full conversation even
     * when students reply at the discussion (root) level instead of on
     * the branch that contains the previous AI replies.
     *
     * The list is capped to the root post (which defines the topic) plus
     * the most recent posts, to keep the payload bounded in long threads.
     *
     * Each entry contains its position, chronological order, author label
     * and cleaned message text. Authors are third parties: they travel only as
     * pseudonymised labels, their names inside the texts are replaced and
     * e-mail addresses are masked (FAI-PRIV-001-R1).
     *
     * @param int $discussionid Discussion ID.
     * @param int $postid Current post ID.
     * @param int $maxposts Maximum number of posts included in the context.
     * @param payload_pseudonymizer|null $pseudonymizer Request pseudonymiser, so the labels stay
     *                                                  consistent with the rest of the payload and
     *                                                  can be restored in the reply. A private one
     *                                                  is used when null.
     * @return array List of thread entries with id, order, author, message.
     */
    public static function build_thread_context(
        int $discussionid,
        int $postid,
        int $maxposts = 20,
        ?payload_pseudonymizer $pseudonymizer = null,
    ): array {
        global $DB;

        $currentpost = $DB->get_record(
            'forum_posts',
            ['id' => $postid, 'discussion' => $discussionid],
            'id,created',
            IGNORE_MISSING,
        );

        if (!$currentpost) {
            return [];
        }

        $posts = array_values(array_filter(
            self::get_visible_discussion_posts($discussionid),
            static function (
                \stdClass $post,
            ) use (
                $currentpost,
                $postid
            ): bool {
                return $post->created < $currentpost->created ||
                    ($post->created == $currentpost->created && $post->id < $postid);
            }
        ));

        // Cap the context: always keep the root post (topic) plus the most recent posts.
        if ($maxposts > 0 && count($posts) > $maxposts) {
            $root = array_shift($posts);
            $posts = array_merge([$root], array_slice($posts, -($maxposts - 1)));
        }

        $pseudonymizer = $pseudonymizer ?? new payload_pseudonymizer();

        // Every author is labelled first, so the names of later authors are also
        // replaced inside earlier messages.
        $entries = [];
        foreach ($posts as $post) {
            $cleaned = trim(strip_tags($post->message));
            if ($cleaned === '') {
                continue;
            }
            // Never expose raw user ids or names to the AI: authors travel as labels.
            $entries[] = [$post, $cleaned, $pseudonymizer->label_for((int)$post->userid)];
        }

        $threadentries = [];
        $order = 1;
        foreach ($entries as [$post, $cleaned, $label]) {
            // FAI-PRIV-001-R1: the id is the position in the thread, never the Moodle post id.
            $threadentries[] = [
                'id' => $order,
                'order' => $order,
                'author' => $label,
                'message' => $pseudonymizer->pseudonymize_text($cleaned),
            ];
            $order++;
        }

        return $threadentries;
    }

    /**
     * Returns the user's own main (opening) posts of a forum, as pseudonymised thread entries.
     *
     * Used so the AI knows what the student already submitted in other discussions of the
     * same forum and never asks for a post that already exists. Deleted posts, private
     * replies, replies and posts created after the cutoff are excluded; in separate groups
     * mode only discussions of the user's groups are included.
     *
     * @param int $forumid Forum ID.
     * @param int $userid Author of the posts.
     * @param int $beforetime Only posts created at or before this time are included.
     * @param payload_pseudonymizer|null $pseudonymizer Request pseudonymiser, so the labels stay
     *                                                  consistent with the rest of the payload.
     * @param int|null $excludediscussionid Discussion to skip (already sent as thread history).
     * @param int $maxposts Maximum number of (most recent) posts returned.
     * @return array List of entries with id, order, author, message.
     */
    public static function get_user_main_posts(
        int $forumid,
        int $userid,
        int $beforetime,
        ?payload_pseudonymizer $pseudonymizer = null,
        ?int $excludediscussionid = null,
        int $maxposts = 10,
    ): array {
        global $DB;

        $cm = get_coursemodule_from_instance('forum', $forumid, 0, false, IGNORE_MISSING);
        if (!$cm) {
            return [];
        }

        $where = 'd.forum = :forumid AND p.userid = :userid AND p.parent = 0 AND p.deleted = 0
                  AND p.privatereplyto = 0 AND p.created <= :beforetime';
        $params = ['forumid' => $forumid, 'userid' => $userid, 'beforetime' => $beforetime];

        if ($excludediscussionid !== null) {
            $where .= ' AND d.id <> :excludeid';
            $params['excludeid'] = $excludediscussionid;
        }

        $allowedgroupids = \local_forum_ai\local\group_access::get_allowed_discussion_groupids(
            $cm,
            get_course($cm->course),
            $userid
        );
        if ($allowedgroupids !== null) {
            [$insql, $groupparams] = $DB->get_in_or_equal($allowedgroupids, SQL_PARAMS_NAMED, 'grp');
            $where .= " AND d.groupid {$insql}";
            $params += $groupparams;
        }

        $posts = $DB->get_records_sql(
            "SELECT p.id, p.message, p.userid
               FROM {forum_posts} p
               JOIN {forum_discussions} d ON d.id = p.discussion
              WHERE {$where}
           ORDER BY p.created DESC, p.id DESC",
            $params,
            0,
            max(1, $maxposts)
        );

        $pseudonymizer = $pseudonymizer ?? new payload_pseudonymizer();
        $entries = [];
        foreach (array_reverse($posts) as $post) {
            $cleaned = trim(strip_tags($post->message));
            if ($cleaned === '') {
                continue;
            }
            // FAI-PRIV-001-R1: the id is the position in the list, never the Moodle post id.
            $entries[] = [
                'id' => count($entries) + 1,
                'order' => count($entries) + 1,
                'author' => $pseudonymizer->label_for((int) $post->userid),
                'message' => $pseudonymizer->pseudonymize_text($cleaned),
            ];
        }

        return $entries;
    }

    /**
     * Returns the posts that are visible to a normal forum participant.
     *
     * Deleted posts and private replies are excluded.
     *
     * @param int $discussionid Discussion ID.
     * @return array<int, \stdClass>
     */
    public static function get_visible_discussion_posts(int $discussionid): array {
        global $DB;

        $posts = $DB->get_records_select(
            'forum_posts',
            'discussion = :discussionid AND privatereplyto = 0 AND deleted = 0',
            ['discussionid' => $discussionid],
            'created ASC, id ASC',
            'id,discussion,parent,userid,subject,message,messageformat,created,privatereplyto,deleted',
        );

        return array_values($posts);
    }

    /**
     * Builds the structured payload for the AI forum evaluation service.
     *
     * This method gathers all necessary data related to a user's participation
     * in a specific forum, including discussions, posts, grading configuration
     * and associated evaluation method (simple grade, rubric or guide).
     *
     * The return structure is designed to be directly consumed by the AI
     * service responsible for generating automatic assessments.
     *
     * @param int $cmid Course module ID of the forum.
     * @param int $userid User ID whose participation will be analyzed.
     * @param int|null $viewerid User the payload is built for (the reviewing teacher): in
     *                           separate groups mode only discussions of groups they can
     *                           access are included. Null applies no group restriction.
     * @param payload_pseudonymizer|null $pseudonymizer Request pseudonymiser, used afterwards to
     *                                                  restore the student's name in the feedback.
     *                                                  A private one is used when null.
     * @return array Structured payload ready to be sent to the AI service.
     */
    public static function build_forum_ai_payload(
        int $cmid,
        int $userid,
        ?int $viewerid = null,
        ?payload_pseudonymizer $pseudonymizer = null
    ): array {
        global $DB, $CFG;

        require_once($CFG->dirroot . '/grade/grading/lib.php');

        $cm = get_coursemodule_from_id('forum', $cmid, 0, false, MUST_EXIST);
        $forum = $DB->get_record('forum', ['id' => $cm->instance], '*', MUST_EXIST);

        // Get active grading method from grading areas.
        $context = \context_module::instance($cmid);
        $gradingmanager = get_grading_manager($context, 'mod_forum', 'forum');
        $activemethod = $gradingmanager->get_active_method();

        // Initialize grading data containers.
        $rubricdata = null;
        $guidedata = null;

        // Only retrieve data for the currently configured grading method.
        if ($activemethod === 'rubric') {
            $rubricdata = rubric::get($cmid);
        } else if ($activemethod === 'guide') {
            $guidedata = guide::get($cmid);
        }

        // Discussions of groups the viewer cannot access never leave the site.
        $groupsql = '';
        $groupparams = [];
        if ($viewerid !== null) {
            $allowedgroupids = \local_forum_ai\local\group_access::get_allowed_discussion_groupids(
                $cm,
                get_course($cm->course),
                $viewerid
            );
            if ($allowedgroupids !== null) {
                [$insql, $groupparams] = $DB->get_in_or_equal($allowedgroupids);
                $groupsql = "AND d.groupid {$insql}";
            }
        }

        // Deleted posts and private replies are excluded: the payload must only
        // contain what a normal participant can see.
        $posts = $DB->get_records_sql("
            SELECT p.id, d.id AS discussionid, d.name, p.message
            FROM {forum_discussions} d
            JOIN {forum_posts} p ON p.discussion = d.id
            WHERE p.userid = ?
            AND d.forum = ?
            AND p.privatereplyto = 0
            AND p.deleted = 0
            {$groupsql}
            ORDER BY d.id, p.created, p.id
        ", array_merge([$userid, $forum->id], $groupparams));

        // The evaluated student's names, those of the other authors of their discussions
        // (third parties) and every e-mail address are hidden in the free text. Rubric and
        // guide texts stay verbatim: the browser maps the result back by them.
        $pseudonymizer = $pseudonymizer ?? new payload_pseudonymizer();
        $pseudonymizer->set_student($userid);
        if (!empty($posts)) {
            [$dinsql, $dinparams] = $DB->get_in_or_equal(array_unique(array_column($posts, 'discussionid')));
            $authors = $DB->get_recordset_sql("
                SELECT p.id, p.userid
                  FROM {forum_posts} p
                 WHERE p.discussion {$dinsql}
                   AND p.privatereplyto = 0
                   AND p.deleted = 0
              ORDER BY p.discussion, p.created, p.id
            ", $dinparams);
            foreach ($authors as $author) {
                $pseudonymizer->label_for((int)$author->userid);
            }
            $authors->close();
        }

        $discussions = [];

        foreach ($posts as $p) {
            $discussions[] = [
                'discussion' => $pseudonymizer->pseudonymize_text($p->name),
                'answer' => $pseudonymizer->pseudonymize_text(trim(strip_tags($p->message))),
            ];
        }

        // FAI-PRIV-001-R1: no identifier of the evaluated student, not even a pseudonym: each
        // request grades one participation and the reply is not keyed by user.
        $participation = [
            'participation' => [
                // FAI-PRIV-001-R1: a request-local reference, never the Moodle forum id.
                'forum_id' => \local_forum_ai\local\outbound_payload::FORUM_REFERENCE,
                'forum' => $forum->name,
                // Whole forum grading setting (not the per-post ratings scale):
                // numeric maximum, or the option list for named scales.
                'scale' => self::get_scale_payload((int)$forum->grade_forum) ?? 0,
                'rubric' => $rubricdata,
                'assessment_guide' => $guidedata,
                'discussions' => $discussions,
            ],
        ];

        return [
            'forum_participations' => array_values([$participation]),
        ];
    }
}
