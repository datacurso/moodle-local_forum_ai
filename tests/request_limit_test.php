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

use local_forum_ai\local\request_limit;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/fixtures/mock_ai_client.php');

/**
 * Tests for the handling of the AI provider request limit by the automatic replies (milestone 529).
 *
 * @package   local_forum_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @group     local_forum_ai
 * @covers    \local_forum_ai\local\request_limit
 */
final class request_limit_test extends \advanced_testcase {
    /**
     * Skips every test when the Datacurso AI provider is not installed.
     */
    protected function setUp(): void {
        parent::setUp();
        if (!class_exists(\aiprovider_datacurso\local\plugin_settings::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed.');
        }
    }

    /**
     * Always restore the real AI client after each test.
     */
    protected function tearDown(): void {
        ai_service::set_client_for_testing(null);
        parent::tearDown();
    }

    /**
     * A limit refusal error as the provider raises it.
     *
     * @return \moodle_exception
     */
    private function refusal(): \moodle_exception {
        return new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso', '', '1 January 2030, 10:00');
    }

    /**
     * Inject a client that refuses every request.
     *
     * @param \Throwable|null $failure Error to throw, the limit refusal by default.
     * @return mock_ai_client
     */
    private function inject_failing_client(?\Throwable $failure = null): mock_ai_client {
        $mock = new mock_ai_client();
        $mock->fail_with($failure ?? $this->refusal());
        ai_service::set_client_for_testing($mock);
        return $mock;
    }

    /**
     * Course with a forum, a teacher, a student, and a discussion by the student.
     *
     * @return stdClass
     */
    private function create_fixture(): stdClass {
        global $DB;

        $fixture = new stdClass();
        $fixture->course = $this->getDataGenerator()->create_course();
        $fixture->student = $this->getDataGenerator()->create_and_enrol($fixture->course, 'student');
        $fixture->teacher = $this->getDataGenerator()->create_and_enrol($fixture->course, 'editingteacher');
        $forummodule = $this->getDataGenerator()->create_module('forum', ['course' => $fixture->course->id]);
        $fixture->cm = get_coursemodule_from_instance('forum', $forummodule->id, $fixture->course->id, false, MUST_EXIST);
        $fixture->forum = $DB->get_record('forum', ['id' => $forummodule->id], '*', MUST_EXIST);
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_forum');
        $discussion = $generator->create_discussion([
            'course' => $fixture->course->id,
            'forum' => $fixture->forum->id,
            'userid' => $fixture->student->id,
        ]);
        $fixture->discussion = $DB->get_record('forum_discussions', ['id' => $discussion->id], '*', MUST_EXIST);
        $DB->insert_record('local_forum_ai_config', (object) [
            'forumid' => $fixture->forum->id,
            'enabled' => 1,
            'require_approval' => 1,
            'enablediainitconversation' => 1,
            'allowedroles' => (string) $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST),
            'reply_message' => 'Test prompt',
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        return $fixture;
    }

    /**
     * Create a reply of the student.
     *
     * @param stdClass $fixture Fixture.
     * @return stdClass Post.
     */
    private function create_reply(stdClass $fixture): stdClass {
        return $this->getDataGenerator()->get_plugin_generator('mod_forum')->create_post([
            'discussion' => $fixture->discussion->id,
            'parent' => $fixture->discussion->firstpost,
            'userid' => $fixture->student->id,
            'message' => 'Student reply',
        ]);
    }

    /**
     * Run a task as the user it is queued for, capturing the output.
     *
     * @param \core\task\adhoc_task $task Task.
     * @return string Output.
     */
    private function run_task(\core\task\adhoc_task $task): string {
        ob_start();
        try {
            $task->execute();
        } finally {
            $output = ob_get_clean();
        }
        return (string) $output;
    }

    /**
     * Build a process_ai_post task for a post.
     *
     * @param stdClass $fixture Fixture.
     * @param stdClass $post Post.
     * @param int $waits Times already put back.
     * @return task\process_ai_post
     */
    private function post_task(stdClass $fixture, stdClass $post, int $waits = 0): task\process_ai_post {
        $task = new task\process_ai_post();
        $task->set_custom_data((object) ['postid' => $post->id, 'cmid' => $fixture->cm->id, 'limitwaits' => $waits]);
        $task->set_userid((int) $fixture->student->id);
        return $task;
    }

    /**
     * Queued copies that were put back because of the limit.
     *
     * @param string $class Task class.
     * @return \core\task\adhoc_task[]
     */
    private function put_back_tasks(string $class): array {
        return array_values(array_filter(
            \core\task\manager::get_adhoc_tasks($class),
            fn($task) => request_limit::waits_of($task) > 0
        ));
    }

    /**
     * The limit refusal is told apart from every other error.
     */
    public function test_is_refusal_only_for_the_provider_limit_error(): void {
        $this->assertTrue(request_limit::is_refusal($this->refusal()));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('notenoughtokens', 'aiprovider_datacurso')));
        $this->assertFalse(request_limit::is_refusal(new \RuntimeException('boom')));
        $this->assertNull(request_limit::refusal_reset_time(new \RuntimeException('boom'), 3));
    }

    /**
     * Without a reset time from the service the wait is fixed, whatever an old counter table holds.
     */
    public function test_reset_time_is_the_service_one_or_a_fixed_wait(): void {
        global $DB;

        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $reset = request_limit::refusal_reset_time($this->refusal(), (int) $user->id, 500);
        $this->assertSame(500 + request_limit::FALLBACK_WAIT, $reset);

        // A row left in the old counter table by an earlier provider is never read: the services count now.
        $start = time() - 120;
        $DB->insert_record('aiprovider_datacurso_reqlimit', (object) [
            'userid' => $user->id,
            'service' => request_limit::SERVICE,
            'windowstart' => $start,
            'requests' => 1,
            'timemodified' => $start,
        ]);
        $this->assertSame(
            500 + request_limit::FALLBACK_WAIT,
            request_limit::refusal_reset_time($this->refusal(), (int) $user->id, 500)
        );
    }

    /**
     * A refused reply does not fail: the task is put back for the reset, nothing is stored, the teacher is told.
     */
    public function test_refused_reply_is_put_back_for_the_reset_and_the_teacher_is_told(): void {
        global $DB;

        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $mock = $this->inject_failing_client();
        $sink = $this->redirectMessages();

        $output = $this->run_task($this->post_task($fixture, $post));

        $this->assertCount(1, $mock->requests);
        $this->assertStringContainsString('request limit reached', $output);
        $this->assertSame(0, $DB->count_records('local_forum_ai_pending'));

        $tasks = $this->put_back_tasks(task\process_ai_post::class);
        $this->assertCount(1, $tasks);
        $this->assertSame(1, request_limit::waits_of($tasks[0]));
        $this->assertSame((int) $fixture->student->id, (int) $tasks[0]->get_userid());
        $this->assertGreaterThan(time() + request_limit::FALLBACK_WAIT - 5, $tasks[0]->get_next_run_time());

        $own = array_values(array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai'));
        $this->assertCount(1, $own);
        $this->assertEquals($fixture->teacher->id, $own[0]->useridto);
        $this->assertStringContainsString('request limit', $own[0]->fullmessage);
    }

    /**
     * Many refused replies of one forum tell the teacher once, not once per reply.
     */
    public function test_teacher_is_told_once_per_forum_and_window(): void {
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $this->inject_failing_client();
        $sink = $this->redirectMessages();

        foreach ([1, 2, 3] as $unused) {
            $this->run_task($this->post_task($fixture, $this->create_reply($fixture)));
        }

        $own = array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai');
        $this->assertCount(1, $own);
        $this->assertCount(3, $this->put_back_tasks(task\process_ai_post::class));
    }

    /**
     * The reply to a new topic is handled the same way.
     */
    public function test_refused_topic_reply_is_put_back_for_the_reset(): void {
        global $DB;

        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $this->inject_failing_client();
        $this->redirectMessages();

        $task = new task\process_ai_discussion();
        $task->set_custom_data((object) ['discussionid' => $fixture->discussion->id, 'cmid' => $fixture->cm->id]);
        $task->set_userid((int) $fixture->student->id);
        $this->run_task($task);

        $this->assertSame(0, $DB->count_records('local_forum_ai_pending'));
        $this->assertCount(1, $this->put_back_tasks(task\process_ai_discussion::class));
    }

    /**
     * Once the waits are used up, the refusal fails like any other error.
     */
    public function test_refusal_fails_after_the_maximum_waits(): void {
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $this->inject_failing_client();
        $this->redirectMessages();

        $this->expectException(\moodle_exception::class);
        try {
            $this->run_task($this->post_task($fixture, $post, request_limit::MAX_WAITS));
        } finally {
            $this->resetDebugging();
        }
    }

    /**
     * Any other service error keeps the usual behaviour: the task fails and Moodle retries it.
     */
    public function test_other_errors_are_not_put_back(): void {
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $this->inject_failing_client(new \moodle_exception('notenoughtokens', 'aiprovider_datacurso'));

        try {
            $this->run_task($this->post_task($fixture, $post));
            $this->fail('The task must fail.');
        } catch (\moodle_exception $e) {
            $this->assertSame('notenoughtokens', $e->errorcode);
        }
        $this->resetDebugging();
        $this->assertCount(0, $this->put_back_tasks(task\process_ai_post::class));
    }

    /**
     * The grading by the teacher ("Review with AI") shows the refusal with the time, unchanged.
     */
    public function test_grading_refusal_reaches_the_teacher_with_the_time(): void {
        $this->resetAfterTest();
        $this->inject_failing_client();

        try {
            ai_service::call_ai_service_global(['forum_participations' => []]);
            $this->fail('The refusal must reach the caller.');
        } catch (\moodle_exception $e) {
            $this->assertSame('error_ratelimit_exceeded', $e->errorcode);
            $this->assertStringContainsString('1 January 2030', $e->getMessage());
        }
    }

    /**
     * The moment the service gives is used, not the fixed wait.
     */
    public function test_reset_time_uses_the_moment_the_service_gave(): void {
        $this->require_refusal_classes();
        $e = new \aiprovider_datacurso\local\request_limit_exceeded(5000);
        $this->assertSame(5000, request_limit::refusal_reset_time($e, 3, 1000));
    }

    /**
     * A moment already past is not trusted: the fixed wait applies.
     */
    public function test_reset_time_in_the_past_falls_back_to_the_fixed_wait(): void {
        $this->require_refusal_classes();
        $e = new \aiprovider_datacurso\local\request_limit_exceeded(900);
        $this->assertSame(1000 + request_limit::FALLBACK_WAIT, request_limit::refusal_reset_time($e, 3, 1000));
    }

    /**
     * A request in progress is a refusal with a short wait, and is told apart from the limit.
     */
    public function test_request_in_progress_is_a_refusal_with_a_short_wait(): void {
        $this->require_refusal_classes();
        $inprogress = new \aiprovider_datacurso\local\request_in_progress(1500);
        $this->assertTrue(request_limit::is_refusal($inprogress));
        $this->assertTrue(request_limit::is_in_progress($inprogress));
        $this->assertFalse(request_limit::is_in_progress($this->refusal()));
        $this->assertSame(1500, request_limit::refusal_reset_time($inprogress, 3, 1000));

        $stale = new \aiprovider_datacurso\local\request_in_progress(900);
        $this->assertSame(1000 + request_limit::IN_PROGRESS_WAIT, request_limit::refusal_reset_time($stale, 3, 1000));
    }

    /**
     * A request counter that could not decide is a refusal with a short wait; a license over its site limit and a
     * signature that was not accepted are not, because waiting does not fix them.
     */
    public function test_request_counter_unavailable_is_a_refusal_with_a_short_wait(): void {
        $this->require_refusal_classes();
        $unavailable = new \aiprovider_datacurso\local\request_limit_unavailable();
        $this->assertTrue(request_limit::is_refusal($unavailable));
        $this->assertFalse(request_limit::is_in_progress($unavailable));
        $this->assertSame(1000 + request_limit::UNAVAILABLE_WAIT, request_limit::refusal_reset_time($unavailable, 3, 1000));

        $bycode = new \moodle_exception('request_limit_unavailable', 'aiprovider_datacurso');
        $this->assertTrue(request_limit::is_refusal($bycode));

        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('request_site_limit_reached', 'aiprovider_datacurso')));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('request_signature_invalid', 'aiprovider_datacurso')));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 503)));
        $this->assertFalse(request_limit::is_refusal(new \moodle_exception('request_limit_unavailable', 'moodle')));
    }

    /**
     * A request counter that could not decide puts the task back and does not alarm the teachers.
     */
    public function test_request_counter_unavailable_is_put_back_without_telling_the_teachers(): void {
        $this->require_refusal_classes();
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $this->inject_failing_client(new \aiprovider_datacurso\local\request_limit_unavailable());
        $sink = $this->redirectMessages();

        $this->run_task($this->post_task($fixture, $post));

        $tasks = $this->put_back_tasks(task\process_ai_post::class);
        $this->assertCount(1, $tasks);
        $this->assertLessThan(time() + request_limit::FALLBACK_WAIT, $tasks[0]->get_next_run_time());
        $own = array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai');
        $this->assertCount(0, $own);
    }

    /**
     * A request in progress puts the task back for a short time and does not alarm the teachers.
     */
    public function test_request_in_progress_is_put_back_shortly_without_telling_the_teachers(): void {
        $this->require_refusal_classes();
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $this->inject_failing_client(new \aiprovider_datacurso\local\request_in_progress(time() + 5));
        $sink = $this->redirectMessages();

        $this->run_task($this->post_task($fixture, $post));

        $tasks = $this->put_back_tasks(task\process_ai_post::class);
        $this->assertCount(1, $tasks);
        $this->assertLessThan(time() + request_limit::FALLBACK_WAIT, $tasks[0]->get_next_run_time());
        $own = array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai');
        $this->assertCount(0, $own);
    }

    /**
     * A moment out of range (far future, past, zero, negative) is not trusted: the fixed wait applies.
     *
     * @dataProvider out_of_range_reset_times
     * @param int $resetat Moment the service gave.
     */
    public function test_reset_time_out_of_range_falls_back_to_the_fixed_wait(int $resetat): void {
        $this->require_refusal_classes();
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $limit = new \aiprovider_datacurso\local\request_limit_exceeded($resetat);
        $this->assertSame(1000 + request_limit::FALLBACK_WAIT, request_limit::refusal_reset_time($limit, (int) $user->id, 1000));

        $inprogress = new \aiprovider_datacurso\local\request_in_progress($resetat);
        $this->assertSame(1000 + request_limit::IN_PROGRESS_WAIT, request_limit::refusal_reset_time($inprogress, (int) $user->id, 1000));
    }

    /**
     * Moments the service could send that must not be used.
     *
     * @return array
     */
    public static function out_of_range_reset_times(): array {
        return [
            'far future' => [1000 + 400 * DAYSECS],
            'a day and a second ahead' => [1000 + DAYSECS + 1],
            'past' => [500],
            'zero' => [0],
            'negative' => [-5],
            'under the minimum' => [1000 + 29],
        ];
    }

    /**
     * The edges of the range are accepted.
     */
    public function test_reset_time_at_the_edges_of_the_range_is_used(): void {
        $this->require_refusal_classes();
        $this->assertSame(1030, request_limit::refusal_reset_time(
            new \aiprovider_datacurso\local\request_limit_exceeded(1030),
            3,
            1000
        ));
        $this->assertSame(1000 + DAYSECS, request_limit::refusal_reset_time(
            new \aiprovider_datacurso\local\request_limit_exceeded(1000 + DAYSECS),
            3,
            1000
        ));
    }

    /**
     * The delayed-reply notice is written for the teacher who receives it, whatever the language and time zone of
     * the background process that sends it.
     */
    public function test_delayed_notice_uses_the_language_and_time_zone_of_the_teacher(): void {
        global $CFG, $DB;

        $this->resetAfterTest();
        $this->simulate_cron_in_spanish();
        $fixture = $this->create_fixture();
        $DB->set_field('user', 'lang', 'en', ['id' => $fixture->teacher->id]);
        $DB->set_field('user', 'timezone', 'America/Bogota', ['id' => $fixture->teacher->id]);
        $sink = $this->redirectMessages();

        $this->assertTrue(\local_forum_ai\approval::notify_reply_delayed($fixture->discussion, $fixture->forum, 1893495600));

        $own = array_values(array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai'));
        $this->assertCount(1, $own);
        $this->assertSame('AI reply delayed by the request limit', $own[0]->subject);
        $this->assertStringContainsString('1 January 2030, 6:00 AM', $own[0]->fullmessage);
        $this->assertStringContainsString('1 January 2030, 6:00 AM', $own[0]->smallmessage);
        $this->assertSame('es', $CFG->lang, 'The process language is restored after the notice.');
    }

    /**
     * A teacher who reads Spanish keeps getting the delayed-reply notice in Spanish, in the time of the teacher.
     */
    public function test_delayed_notice_of_a_spanish_teacher_is_in_spanish(): void {
        global $DB;

        $this->resetAfterTest();
        $this->simulate_cron_in_spanish();
        $fixture = $this->create_fixture();
        $DB->set_field('user', 'lang', 'es', ['id' => $fixture->teacher->id]);
        $DB->set_field('user', 'timezone', 'America/Bogota', ['id' => $fixture->teacher->id]);
        $sink = $this->redirectMessages();

        \local_forum_ai\approval::notify_reply_delayed($fixture->discussion, $fixture->forum, 1893495600);

        $own = array_values(array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai'));
        $this->assertCount(1, $own);
        $this->assertStringContainsString('Respuesta de IA retrasada', $own[0]->subject);
        $this->assertStringContainsString('06:00', $own[0]->fullmessage);
    }

    /**
     * The names in the delayed-reply notice go through the string formatting of their own context, so markup is gone.
     */
    public function test_delayed_notice_formats_the_names(): void {
        global $DB;

        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $DB->set_field('course', 'fullname', '<i>Biology</i> 101', ['id' => $fixture->forum->course]);
        $discussion = clone $fixture->discussion;
        $discussion->name = '<script>alert(1)</script>Topic';
        $forum = clone $fixture->forum;
        $forum->name = '<b>Debates</b>';
        $sink = $this->redirectMessages();

        \local_forum_ai\approval::notify_reply_delayed($discussion, $forum, 1893495600);

        $own = array_values(array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai'));
        $this->assertCount(1, $own);
        $this->assertStringContainsString('Debates', $own[0]->fullmessage);
        $this->assertStringContainsString('Biology 101', $own[0]->fullmessage);
        $this->assertStringContainsString('Topic', $own[0]->smallmessage);
        foreach ([$own[0]->fullmessage, $own[0]->smallmessage] as $text) {
            $this->assertStringNotContainsString('<b>', $text);
            $this->assertStringNotContainsString('<i>', $text);
            $this->assertStringNotContainsString('<script>', $text);
        }
    }

    /**
     * Make the process run like the cron of a Spanish site on a server in London: Spanish, London time, nobody logged in.
     *
     * @return void
     */
    private function simulate_cron_in_spanish(): void {
        global $CFG;
        $langdir = $CFG->dataroot . '/lang/es';
        if (!is_dir($langdir)) {
            mkdir($langdir, $CFG->directorypermissions, true);
        }
        file_put_contents(
            $langdir . '/langconfig.php',
            "<?php\n\$string['thislanguage'] = 'Espanol';\n\$string['thislanguageint'] = 'Spanish';\n"
            . "\$string['strftimedatetime'] = '%d de %B de %Y, %H:%M';\n"
        );
        get_string_manager()->reset_caches();
        $CFG->lang = 'es';
        $CFG->timezone = 'Europe/London';
        $this->setUser(0);
    }

    /**
     * Skip the current test when the installed provider does not have the refusals of the request limit.
     */
    private function require_refusal_classes(): void {
        foreach (['request_limit_exceeded', 'request_in_progress', 'request_limit_unavailable'] as $class) {
            if (!class_exists('\\aiprovider_datacurso\\local\\' . $class)) {
                $this->markTestSkipped('aiprovider_datacurso with the refusals of the request limit is not installed.');
            }
        }
    }

    /**
     * A 429 that the provider raises as a plain HTTP error is a refusal: the reply is put back, not lost.
     */
    public function test_plain_429_is_put_back_and_the_teacher_is_told(): void {
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $this->inject_failing_client(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 429));
        $sink = $this->redirectMessages();

        $this->run_task($this->post_task($fixture, $post));

        $tasks = $this->put_back_tasks(task\process_ai_post::class);
        $this->assertCount(1, $tasks);
        $this->assertGreaterThan(time(), $tasks[0]->get_next_run_time());
        $own = array_filter($sink->get_messages(), fn($m) => $m->component === 'local_forum_ai');
        $this->assertCount(1, $own);
    }

    /**
     * Each new wait of a refusal without a moment is longer, so the waits reach most of the day the limit covers.
     */
    public function test_waits_of_a_plain_429_grow(): void {
        $this->resetAfterTest();
        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture);
        $this->inject_failing_client(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 429));
        $this->redirectMessages();
        $before = time();

        $this->run_task($this->post_task($fixture, $post, 5));

        $tasks = $this->put_back_tasks(task\process_ai_post::class);
        $this->assertCount(1, $tasks);
        $this->assertGreaterThanOrEqual($before + 6 * request_limit::FALLBACK_WAIT, $tasks[0]->get_next_run_time());
    }

    /**
     * The teacher who grades reads that it is the limit, not "HTTP error 429"; other HTTP errors are left as they are.
     */
    public function test_grading_refused_with_a_plain_429_tells_it_is_the_limit(): void {
        $this->resetAfterTest();
        $this->inject_failing_client(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 429));
        try {
            ai_service::call_ai_service_global(['forum_participations' => []]);
            $this->fail('The refusal must reach the caller.');
        } catch (\moodle_exception $e) {
            $this->assertSame(get_string('error_ai_request_limit', 'local_forum_ai'), $e->getMessage());
        }

        $this->inject_failing_client(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 500));
        try {
            ai_service::call_ai_service_global(['forum_participations' => []]);
            $this->fail('The error must reach the caller.');
        } catch (\moodle_exception $e) {
            $this->assertSame('httperror', $e->errorcode);
        }
    }
}
