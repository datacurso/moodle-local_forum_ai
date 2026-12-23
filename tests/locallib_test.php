<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests for locallib functions of local_forum_ai.
 *
 * @package   local_forum_ai
 * @category  test
 * @copyright 2025 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_forum_ai;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/local/forum_ai/locallib.php');
require_once($CFG->dirroot . '/rating/lib.php');

/**
 * Tests for locallib functions.
 *
 * local_forum_ai_add_rating() is the plugin's shared rating writer and now
 * delegates the whole validation chain to core's rating_manager::add_rating()
 * (forum_rating_validate). Only the result-object contract and named-scale
 * bounds are pinned here; window/groups/events/capability behavior is covered
 * by tests/rating_auto_path_test.php and tests/rate_ai_post_test.php.
 *
 * Covers: MDL-INT-016 — Valoracion por publicacion en el flujo automatico y diferido (validaciones)
 * Covers: MDL-INT-021 — Pagina de historial de respuestas (campos del historial)
 *
 * @group local_forum_ai
 * @covers ::local_forum_ai_add_rating
 * @covers ::local_forum_ai_repair_auto_mode_identities
 */
final class locallib_test extends \advanced_testcase {
    /**
     * Skips every test when the Datacurso AI provider is not installed.
     */
    protected function setUp(): void {
        parent::setUp();
        // The CI pipeline does not install declared dependencies; without the Datacurso AI provider these tests cannot run.
        if (!class_exists(\aiprovider_datacurso\local\plugin_settings::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed.');
        }
    }

    /**
     * Creates a course with a rated forum, a teacher, a student and a student post.
     *
     * @param mixed $forumscale Value for the forum 'scale' field (negative id for named scales).
     * @return array Keys: course, teacher, student, scale, forum, cm, context, post.
     */
    private function setup_rated_forum($forumscale = null): array {
        $generator = $this->getDataGenerator();

        $course = $generator->create_course();
        $teacher = $generator->create_user();
        $student = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $generator->enrol_user($student->id, $course->id, 'student');

        $scale = $generator->create_scale(['scale' => 'Poor, Good, Excellent']);
        if ($forumscale === null) {
            $forumscale = -$scale->id;
        }

        $forum = $generator->create_module('forum', [
            'course' => $course->id,
            'assessed' => RATING_AGGREGATE_AVERAGE,
            'scale' => $forumscale,
        ]);

        $forumgenerator = $generator->get_plugin_generator('mod_forum');
        $discussion = $forumgenerator->create_discussion([
            'course' => $course->id,
            'forum' => $forum->id,
            'userid' => $student->id,
        ]);
        $post = $forumgenerator->create_post([
            'discussion' => $discussion->id,
            'parent' => $discussion->firstpost,
            'userid' => $student->id,
        ]);

        $cm = get_coursemodule_from_instance('forum', $forum->id, $course->id, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);

        return [
            'course' => $course,
            'teacher' => $teacher,
            'student' => $student,
            'scale' => $scale,
            'forum' => $forum,
            'cm' => $cm,
            'context' => $context,
            'post' => $post,
        ];
    }

    /**
     * Calls local_forum_ai_add_rating() with the fixture data and a given rating.
     *
     * @param array $data Fixture returned by setup_rated_forum().
     * @param int $rating Rating value to apply.
     * @param int|null $rateruserid Rater user id (defaults to the teacher).
     * @return \stdClass Result object.
     */
    private function add_rating(array $data, int $rating, ?int $rateruserid = null): \stdClass {
        return local_forum_ai_add_rating(
            $data['cm'],
            $data['context'],
            'mod_forum',
            'post',
            $data['post']->id,
            (int)$data['forum']->scale,
            $rating,
            $data['student']->id,
            RATING_AGGREGATE_AVERAGE,
            $rateruserid ?? $data['teacher']->id
        );
    }

    /**
     * A valid rating on a named scale must succeed and store the rating row.
     */
    public function test_add_rating_named_scale_valid_rating(): void {
        global $DB;
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();

        $result = $this->add_rating($data, 2);

        $this->assertFalse(property_exists($result, 'error'));
        $this->assertTrue($result->success);

        $record = $DB->get_record('rating', [
            'contextid' => $data['context']->id,
            'component' => 'mod_forum',
            'ratingarea' => 'post',
            'itemid' => $data['post']->id,
            'userid' => $data['teacher']->id,
        ], '*', MUST_EXIST);
        $this->assertEquals(2, $record->rating);
        $this->assertEquals(-$data['scale']->id, $record->scaleid);
    }

    /**
     * A rating above the named scale option count must be rejected with the
     * standard validation code (forum_rating_validate throws 'invalidnum').
     * Numeric-scale bounds through the same path are already covered by
     * rate_ai_post_test::test_rating_above_scale_maximum_fails().
     */
    public function test_add_rating_named_scale_above_max_is_invalid(): void {
        global $DB;
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();

        $result = $this->add_rating($data, 4);

        $this->assertSame('invalidnum', $result->error);
        $this->assertEquals(0, $DB->count_records('rating', ['contextid' => $data['context']->id]));
    }

    /**
     * An explicit zero is a legitimate rating on numeric point grading.
     */
    public function test_add_rating_numeric_scale_accepts_explicit_zero(): void {
        global $DB;
        $this->resetAfterTest();

        $data = $this->setup_rated_forum(10);

        $result = $this->add_rating($data, 0);

        $this->assertFalse(property_exists($result, 'error'));
        $this->assertTrue($result->success);
        $record = $DB->get_record('rating', [
            'itemid' => $data['post']->id,
            'userid' => $data['teacher']->id,
        ], '*', MUST_EXIST);
        $this->assertEquals(0, $record->rating);
    }

    /**
     * Inserts a pending AI response row for the fixture discussion.
     *
     * @param array $data Fixture returned by setup_rated_forum().
     * @param string $status Row status (pending, approved or rejected).
     * @return int Inserted record id.
     */
    private function insert_pending(array $data, string $status = 'pending'): int {
        global $DB;

        return $DB->insert_record('local_forum_ai_pending', (object)[
            'discussionid' => $data['post']->discussion,
            'forumid' => $data['forum']->id,
            'parentpostid' => $data['post']->id,
            'creator_userid' => $data['student']->id,
            'subject' => 'Re: subject',
            'message' => 'AI reply',
            'status' => $status,
            'approval_token' => sha1('token' . $status),
            'timecreated' => time(),
        ]);
    }

    /**
     * Pending rows must carry every user name field so fullname() can be
     * called on them without triggering missing-field debugging notices.
     */
    public function test_get_pending_includes_all_name_fields(): void {
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();
        // Listings only return rows the current user may manage.
        $this->setAdminUser();
        $this->insert_pending($data);

        $records = local_forum_ai_get_pending($data['course']->id);

        $this->assertCount(1, $records);
        $record = reset($records);
        foreach (\core_user\fields::get_name_fields() as $namefield) {
            $this->assertTrue(
                property_exists($record, $namefield),
                "Missing user name field '{$namefield}' in pending record."
            );
        }
    }

    /**
     * The pending list shows the post the AI replies to, and the first post when that one is gone or private.
     */
    public function test_get_pending_shows_the_post_being_answered(): void {
        global $DB;
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();
        $this->setAdminUser();
        $this->insert_pending($data);
        $discussion = $DB->get_record('forum_discussions', ['id' => $data['post']->discussion], '*', MUST_EXIST);
        $first = $DB->get_field('forum_posts', 'message', ['id' => $discussion->firstpost], MUST_EXIST);
        $reply = $this->getDataGenerator()->get_plugin_generator('mod_forum')->create_post([
            'discussion' => $discussion->id, 'parent' => $discussion->firstpost,
            'userid' => $data['student']->id, 'message' => 'Why at night?',
        ]);
        $DB->set_field('local_forum_ai_pending', 'parentpostid', $reply->id, []);
        $shown = static function () use ($data): string {
            $rows = local_forum_ai_get_pending($data['course']->id);
            return reset($rows)->discussionmessage;
        };

        $this->assertSame('Why at night?', $shown());

        $DB->set_field('forum_posts', 'privatereplyto', $data['student']->id, ['id' => $reply->id]);
        $this->assertSame($first, $shown());

        $DB->set_field('local_forum_ai_pending', 'parentpostid', 9999999, []);
        $this->assertSame($first, $shown());
    }

    /**
     * The exact page logic — building the user with
     * username_load_fields_from_object() and calling fullname() on it — must
     * work on pending rows without missing-name-field debugging notices.
     */
    public function test_pending_rows_support_fullname(): void {
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();
        // Listings only return rows the current user may manage.
        $this->setAdminUser();
        $this->insert_pending($data);

        $records = local_forum_ai_get_pending($data['course']->id);
        $record = reset($records);

        $user = username_load_fields_from_object((object)['id' => $record->creator_userid], $record);
        $name = fullname($user);

        $this->assertDebuggingNotCalled();
        $this->assertSame(fullname($data['student']), $name);
    }

    /**
     * Same page logic must work on history rows.
     */
    public function test_history_rows_support_fullname(): void {
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();
        // Listings only return rows the current user may manage.
        $this->setAdminUser();
        $this->insert_pending($data, 'approved');

        $records = local_forum_ai_get_history($data['course']->id);
        $record = reset($records);

        $user = username_load_fields_from_object((object)['id' => $record->creator_userid], $record);
        $name = fullname($user);

        $this->assertDebuggingNotCalled();
        $this->assertSame(fullname($data['student']), $name);
    }

    /**
     * History rows must carry every user name field for the same reason.
     */
    public function test_get_history_includes_all_name_fields(): void {
        $this->resetAfterTest();

        $data = $this->setup_rated_forum();
        // Listings only return rows the current user may manage.
        $this->setAdminUser();
        $this->insert_pending($data, 'approved');

        $records = local_forum_ai_get_history($data['course']->id);

        $this->assertCount(1, $records);
        $record = reset($records);
        foreach (\core_user\fields::get_name_fields() as $namefield) {
            $this->assertTrue(
                property_exists($record, $namefield),
                "Missing user name field '{$namefield}' in history record."
            );
        }
    }

    /**
     * MDL-INT-021 (D2): legacy rows that stored the grader as creator are repaired:
     * the grader moves to action_userid and the author of the parent post becomes
     * the creator. Correct rows are left untouched and the repair is idempotent.
     */
    public function test_repair_auto_mode_identities_moves_grader_to_action_user(): void {
        global $DB;

        $this->resetAfterTest();

        $data = $this->setup_rated_forum();
        $forumgenerator = $this->getDataGenerator()->get_plugin_generator('mod_forum');
        $aipost = $forumgenerator->create_post([
            'discussion' => $data['post']->discussion,
            'parent' => $data['post']->id,
            'userid' => $data['teacher']->id,
        ]);

        // Legacy automatic row: the grader (author of the AI post) stored as creator.
        $legacyid = $this->insert_pending($data, 'approved');
        $DB->update_record('local_forum_ai_pending', (object) [
            'id' => $legacyid,
            'creator_userid' => $data['teacher']->id,
            'postid' => $aipost->id,
        ]);

        // Already correct row: student as creator, grader as manager.
        $correctid = $DB->insert_record('local_forum_ai_pending', (object) [
            'discussionid' => $data['post']->discussion,
            'forumid' => $data['forum']->id,
            'parentpostid' => $data['post']->id,
            'postid' => $aipost->id,
            'creator_userid' => $data['student']->id,
            'action_userid' => $data['teacher']->id,
            'subject' => 'Re: subject',
            'message' => 'AI reply',
            'status' => 'approved',
            'approval_token' => sha1('token-correct'),
            'timecreated' => time(),
        ]);

        // Pending row: never touched.
        $pendingid = $this->insert_pending($data, 'pending');

        $this->assertSame(1, local_forum_ai_repair_auto_mode_identities());

        $legacy = $DB->get_record('local_forum_ai_pending', ['id' => $legacyid], '*', MUST_EXIST);
        $this->assertEquals((int) $data['student']->id, (int) $legacy->creator_userid);
        $this->assertEquals((int) $data['teacher']->id, (int) $legacy->action_userid);

        $correct = $DB->get_record('local_forum_ai_pending', ['id' => $correctid], '*', MUST_EXIST);
        $this->assertEquals((int) $data['student']->id, (int) $correct->creator_userid);
        $this->assertEquals((int) $data['teacher']->id, (int) $correct->action_userid);

        $pending = $DB->get_record('local_forum_ai_pending', ['id' => $pendingid], '*', MUST_EXIST);
        $this->assertEquals((int) $data['student']->id, (int) $pending->creator_userid);
        $this->assertNull($pending->action_userid);

        $this->assertSame(0, local_forum_ai_repair_auto_mode_identities());
    }
}
