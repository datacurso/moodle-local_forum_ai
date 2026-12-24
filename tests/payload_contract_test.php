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
 * Contract tests for the payloads local_forum_ai sends to the AI service.
 *
 * @package   local_forum_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_forum_ai;

use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/fixtures/mock_ai_client.php');

/**
 * Chat (reply generation) and global grading payload contracts.
 *
 * The chat payload is asserted end to end: a real process_ai_post run against
 * the injected mock client, whose request log captures the exact body sent.
 *
 * @group local_forum_ai
 * @covers \local_forum_ai\task\process_ai_post
 * @covers \local_forum_ai\utils
 * @covers \local_forum_ai\helper\rubric
 * @covers \local_forum_ai\helper\guide
 * @covers \local_forum_ai\local\payload_pseudonymizer
 * @covers \local_forum_ai\external\process_review
 */
final class payload_contract_test extends \advanced_testcase {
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
     * Always restore the real AI client after each test.
     */
    protected function tearDown(): void {
        ai_service::set_client_for_testing(null);
        parent::tearDown();
    }

    /**
     * MDL-UNIT-010: the post message is flattened to trimmed plain text and
     * the reply subject is built from the discussion name with the Re: prefix.
     */
    public function test_post_message_normalized_and_subject_from_discussion_name(): void {
        global $DB;

        $this->resetAfterTest();

        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture, (int) $fixture->student->id, '<p> Hola <b>mundo</b> </p>');

        $mock = $this->inject_mock(['reply' => 'Normalized payload check']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $body = $mock->last_request()['body'];
        $this->assertSame('Hola mundo', $body['post']['message']);

        // The stored reply subject follows "Re: <discussion name>".
        $pending = $DB->get_record('local_forum_ai_pending', ['forumid' => $fixture->forum->id], '*', MUST_EXIST);
        $this->assertSame('Re: ' . $fixture->discussion->name, $pending->subject);
    }

    /**
     * MDL-UNIT-010: an unresolvable post author degrades to an empty author
     * field instead of an error or a numeric id.
     */
    public function test_unresolvable_author_yields_empty_author_field(): void {
        global $DB;

        $this->resetAfterTest();

        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture, (int) $fixture->student->id, 'Orphaned author reply');

        // Point the post at a user id that cannot be resolved.
        $DB->set_field('forum_posts', 'userid', 9999999, ['id' => $post->id]);

        // Keep the role filter out of the way: the orphan id still holds the allowed student role.
        $DB->insert_record('role_assignments', (object) [
            'roleid' => (int) $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST),
            'contextid' => \context_course::instance($fixture->course->id)->id,
            'userid' => 9999999,
            'timemodified' => time(),
        ]);

        $mock = $this->inject_mock(['reply' => 'Orphan author check']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $body = $mock->last_request()['body'];
        $this->assertSame('', $body['post']['author']);
        $this->assertStringNotContainsString('9999999', (string) $body['post']['author']);
    }

    /**
     * MDL-CTR-001: the chat payload carries the full documented contract —
     * names, ids, post block, chronological thread history, string userid,
     * prompt, follow-up flag, grading flag and numeric scale — and excludes
     * deleted and private content.
     */
    public function test_chat_payload_matches_contract(): void {
        global $DB;

        $this->resetAfterTest();

        $fixture = $this->create_fixture(['assessed' => 1, 'scale' => 100]);
        $forumgenerator = $this->getDataGenerator()->get_plugin_generator('mod_forum');

        // Visible reply by the teacher.
        $teacherpost = $forumgenerator->create_post([
            'discussion' => $fixture->discussion->id,
            'parent' => $fixture->discussion->firstpost,
            'userid' => $fixture->teacher->id,
            'message' => 'Visible teacher contribution',
        ]);

        // Deleted post: must never leave the site.
        $deletedpost = $forumgenerator->create_post([
            'discussion' => $fixture->discussion->id,
            'parent' => $fixture->discussion->firstpost,
            'userid' => $fixture->student->id,
            'message' => 'Deleted secret content',
        ]);
        $DB->set_field('forum_posts', 'deleted', 1, ['id' => $deletedpost->id]);

        // Private reply: must never leave the site.
        $forumgenerator->create_post([
            'discussion' => $fixture->discussion->id,
            'parent' => $fixture->discussion->firstpost,
            'userid' => $fixture->teacher->id,
            'privatereplyto' => $fixture->student->id,
            'message' => 'Private teacher note',
        ]);

        // The triggering student reply.
        $post = $this->create_reply($fixture, (int) $fixture->student->id, 'Trigger reply');

        $mock = $this->inject_mock(['reply' => 'Contract check']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $request = $mock->last_request();
        $this->assertSame('POST', $request['method']);
        $this->assertSame('/forum/chat/v2', $request['path']);
        $body = $request['body'];

        // Identification block.
        $this->assertSame($fixture->course->fullname, $body['course']);
        $this->assertSame($fixture->forum->name, $body['forum']);
        $this->assertSame($fixture->discussion->name, $body['discussion']);
        // FAI-PRIV-001-R1: no Moodle id of the discussion or the post leaves the site.
        $this->assertArrayNotHasKey('discussion_id', $body);
        $this->assertArrayNotHasKey('postid', $body);

        // Post block.
        $this->assertSame($post->subject, $body['post']['subject']);
        $this->assertSame('Trigger reply', $body['post']['message']);
        // FAI-PRIV-001-R1: the author travels as the pseudonymised student marker.
        $this->assertSame('[STUDENT_NAME]', $body['post']['author']);

        // Thread history: chronological, structured, no deleted/private content.
        $this->assertIsArray($body['thread_history']);
        $this->assertNotEmpty($body['thread_history']);
        $expectedorder = 1;
        foreach ($body['thread_history'] as $entry) {
            // The id is the entry position, never the Moodle post id.
            $this->assertSame($expectedorder, $entry['id']);
            $this->assertSame($expectedorder, $entry['order']);
            $this->assertIsString($entry['author']);
            $this->assertIsString($entry['message']);
            $expectedorder++;
        }
        $messages = array_column($body['thread_history'], 'message');
        $this->assertContains('Visible teacher contribution', $messages);
        $this->assertNotContains('Deleted secret content', $messages);
        $this->assertNotContains('Private teacher note', $messages);

        // Request attribution and options.
        // FAI-PRIV-001-R1: the shared site-scoped pseudonym, never the Moodle user id.
        $this->assertSame(
            \aiprovider_datacurso\local\outbound_privacy::pseudonymise_userid($fixture->student->id),
            $body['userid']
        );
        $this->assertSame('Test prompt', $body['prompt']);
        $this->assertIsBool($body['allow_followup_question']);
        $this->assertTrue($body['grading_enabled']);
        $this->assertSame(100, $body['scale']);
    }

    /**
     * Report 3: the student's own main posts of other discussions travel in the chat
     * payload, so the AI never asks for a post that already exists.
     */
    public function test_chat_payload_carries_own_main_posts_of_other_discussions(): void {
        $this->resetAfterTest();

        $fixture = $this->create_fixture();
        $forumgenerator = $this->getDataGenerator()->get_plugin_generator('mod_forum');
        $forumgenerator->create_discussion([
            'course' => $fixture->course->id,
            'forum' => $fixture->forum->id,
            'userid' => $fixture->student->id,
            'message' => 'My own summary in another discussion',
        ]);
        $post = $this->create_reply($fixture, (int) $fixture->student->id, 'Reply in the first discussion');

        $mock = $this->inject_mock(['reply' => 'Own posts check']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $body = $mock->last_request()['body'];
        $this->assertSame(
            ['My own summary in another discussion'],
            array_column($body['own_main_posts'], 'message')
        );
        $this->assertSame('[STUDENT_NAME]', $body['own_main_posts'][0]['author']);
        $this->assertSame(1, $body['own_main_posts'][0]['order']);
        // The opening post of the current discussion is not repeated: it is in the thread history.
        $this->assertNotContains('Opening topic message', array_column($body['own_main_posts'], 'message'));
    }

    /**
     * Report 3: without other main posts the field is an empty list, not missing.
     */
    public function test_chat_payload_own_main_posts_empty_when_none(): void {
        $this->resetAfterTest();

        $fixture = $this->create_fixture();
        $post = $this->create_reply($fixture, (int) $fixture->student->id, 'Only reply');

        $mock = $this->inject_mock(['reply' => 'No own posts']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $this->assertSame([], $mock->last_request()['body']['own_main_posts']);
    }

    /**
     * FAI-PRIV-001-R1: no participant name or e-mail address reaches the chat service.
     * Authors travel as stable labels and names inside the texts are replaced.
     */
    public function test_chat_payload_contains_no_real_names(): void {
        $this->resetAfterTest();

        $people = $this->create_named_thread();

        $mock = $this->inject_mock(['reply' => 'Thanks [STUDENT_NAME]']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $people->post->id, (int) $people->cm->id);
        $messagesink->close();

        $body = $mock->last_request()['body'];
        $encoded = json_encode($body, JSON_UNESCAPED_UNICODE);
        $this->assert_names_absent(['Ana', 'Torres', 'Bruno', 'Díaz', 'Carla', 'Mendoza'], $encoded);
        $this->assertStringNotContainsString('@example.com', $encoded);

        $this->assertSame('[STUDENT_NAME]', $body['post']['author']);
        $this->assertSame(['[PARTICIPANT_1]', '[PARTICIPANT_2]'], array_column($body['thread_history'], 'author'));
        $this->assertSame('Question from [PARTICIPANT_1]', $body['discussion']);
        $this->assertSame(
            'Thanks [PARTICIPANT_2]! [PARTICIPANT_1], the membrane protects the cell. Mail me at [EMAIL]. Anabel said banana.',
            $body['post']['message']
        );
        $this->assertSame(
            'Good question [PARTICIPANT_1]. [STUDENT_NAME], can you help? Write to [EMAIL].',
            $body['thread_history'][1]['message']
        );
    }

    /**
     * FAI-PRIV-001-R1 end to end: the markers in the AI reply are restored to the real
     * name before the pending response is stored.
     */
    public function test_chat_reply_restores_real_name_before_storage(): void {
        global $DB;

        $this->resetAfterTest();

        $people = $this->create_named_thread();

        $this->inject_mock(['reply' => 'Great job [STUDENT_NAME], as [PARTICIPANT_1] asked.']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $people->post->id, (int) $people->cm->id);
        $messagesink->close();

        $pending = $DB->get_record('local_forum_ai_pending', ['forumid' => $people->forum->id], '*', MUST_EXIST);
        $this->assertSame(
            'Great job ' . fullname($people->student) . ', as ' . fullname($people->peer) . ' asked.',
            $pending->message
        );
    }

    /**
     * FAI-PRIV-001-R1: a classmate who has not written in the forum is not named either, in the
     * three requests that carry posts.
     */
    public function test_a_classmate_who_has_not_written_is_not_named(): void {
        $this->resetAfterTest();

        $people = $this->create_named_thread();
        $this->getDataGenerator()->create_and_enrol(
            $people->course,
            'student',
            ['firstname' => 'Pablo', 'lastname' => 'Sotelo']
        );
        $forumgenerator = $this->getDataGenerator()->get_plugin_generator('mod_forum');
        $own = $forumgenerator->create_post([
            'discussion' => $people->post->discussion,
            'parent' => $people->post->id,
            'userid' => $people->student->id,
            'message' => 'I talked about it with Pablo Sotelo.',
        ]);
        $opening = $forumgenerator->create_discussion([
            'course' => $people->course->id,
            'forum' => $people->forum->id,
            'userid' => $people->student->id,
            'name' => 'Idea of Pablo',
            'message' => 'Pablo Sotelo told me.',
        ]);

        $mock = $this->inject_mock(['reply' => 'Good idea of [PARTICIPANT_1].']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $own->id, (int) $people->cm->id);
        $this->assert_names_absent(['Pablo', 'Sotelo'], json_encode($mock->last_request()['body'], JSON_UNESCAPED_UNICODE));
        $this->run_discussion_task((int) $opening->id, (int) $people->cm->id);
        $this->assert_names_absent(['Pablo', 'Sotelo'], json_encode($mock->last_request()['body'], JSON_UNESCAPED_UNICODE));
        $messagesink->close();

        $this->setUser($people->teacher);
        external\process_review::execute((int) $people->cm->id, (int) $people->student->id);
        $this->assertSame('/forum/grade', $mock->last_request()['path']);
        $this->assert_names_absent(['Pablo', 'Sotelo'], json_encode($mock->last_request()['body'], JSON_UNESCAPED_UNICODE));
    }

    /**
     * FAI-PRIV-001-R1: the grading request carries no name or e-mail of the evaluated
     * student nor of the other authors of their discussions, and the feedback returned
     * to the teacher has the real name restored.
     */
    public function test_grade_payload_contains_no_real_names(): void {
        $this->resetAfterTest();

        $people = $this->create_named_thread();

        $mock = $this->inject_mock();
        $mock->set_response('/forum/grade', [
            'rubric' => [[
                'criterion' => 'Argument quality',
                'levels' => [['description' => 'Strong', 'points' => 5]],
                'reply' => 'Well argued, [STUDENT_NAME].',
            ]],
        ]);

        $this->setUser($people->teacher);
        $result = external\process_review::execute((int) $people->cm->id, (int) $people->student->id);

        $request = $mock->last_request();
        $this->assertSame('/forum/grade', $request['path']);
        $encoded = json_encode($request['body'], JSON_UNESCAPED_UNICODE);
        $this->assert_names_absent(['Ana', 'Torres', 'Bruno', 'Díaz', 'Carla', 'Mendoza'], $encoded);
        $this->assertStringNotContainsString('@example.com', $encoded);
        $discussions = $request['body']['forum_participations'][0]['participation']['discussions'];
        $this->assertSame(['Question from [PARTICIPANT_1]'], array_column($discussions, 'discussion'));
        $this->assertSame(
            ['Thanks [PARTICIPANT_2]! [PARTICIPANT_1], the membrane protects the cell. Mail me at [EMAIL]. Anabel said banana.'],
            array_column($discussions, 'answer')
        );

        $this->assertSame('rubric', $result['type']);
        $data = json_decode($result['data'], true);
        $this->assertSame('Argument quality', $data[0]['criterion']);
        $this->assertSame('Well argued, ' . fullname($people->student) . '.', $data[0]['reply']);
    }

    /**
     * MDL-CTR-001: with per-post rating disabled the scale is null and the
     * grading flag is false.
     */
    public function test_chat_payload_scale_null_when_grading_disabled(): void {
        $this->resetAfterTest();

        $fixture = $this->create_fixture(); // Default forum: assessed = 0.
        $post = $this->create_reply($fixture, (int) $fixture->student->id, 'No grading reply');

        $mock = $this->inject_mock(['reply' => 'No grading check']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $body = $mock->last_request()['body'];
        $this->assertFalse($body['grading_enabled']);
        $this->assertNull($body['scale']);
    }

    /**
     * MDL-CTR-001: a named scale travels as the interpretable option list, not
     * as the negative numeric scale id.
     */
    public function test_chat_payload_named_scale_sends_option_list(): void {
        global $DB;

        $this->resetAfterTest();

        $scale = $this->getDataGenerator()->create_scale(['scale' => 'Poor, Average, Excellent']);

        $fixture = $this->create_fixture(['assessed' => 1]);
        $DB->set_field('forum', 'scale', -$scale->id, ['id' => $fixture->forum->id]);

        $post = $this->create_reply($fixture, (int) $fixture->student->id, 'Named scale reply');

        $mock = $this->inject_mock(['reply' => 'Named scale check']);
        $messagesink = $this->redirectMessages();
        $this->run_post_task((int) $post->id, (int) $fixture->cm->id);
        $messagesink->close();

        $body = $mock->last_request()['body'];
        $this->assertTrue($body['grading_enabled']);
        $this->assertSame(['Poor', 'Average', 'Excellent'], $body['scale']);
    }

    /**
     * MDL-CTR-002: every post of the student in a discussion reaches the grading payload,
     * not only one per discussion (the query used to key its rows by discussion id).
     */
    public function test_grade_payload_carries_every_post_of_the_student_in_a_discussion(): void {
        $this->resetAfterTest();

        $fixture = $this->create_fixture();
        $this->create_reply($fixture, (int) $fixture->student->id, 'Second contribution');
        $this->create_reply($fixture, (int) $fixture->student->id, 'Third contribution');

        $payload = utils::build_forum_ai_payload((int) $fixture->cm->id, (int) $fixture->student->id);

        $discussions = $payload['forum_participations'][0]['participation']['discussions'];
        $this->assertSame(
            ['Opening topic message', 'Second contribution', 'Third contribution'],
            array_column($discussions, 'answer')
        );
        $this->assertSame(
            array_fill(0, 3, $fixture->discussion->name),
            array_column($discussions, 'discussion')
        );
    }

    /**
     * MDL-CTR-002: the global grading payload uses the whole-forum grading
     * setting (grade_forum), never the per-post ratings scale, and includes
     * the student's participation.
     */
    public function test_grade_payload_uses_whole_forum_scale_not_post_scale(): void {
        global $DB;

        $this->resetAfterTest();

        $fixture = $this->create_fixture(['assessed' => 1, 'scale' => 50]);
        $DB->set_field('forum', 'grade_forum', 80, ['id' => $fixture->forum->id]);

        $payload = utils::build_forum_ai_payload((int) $fixture->cm->id, (int) $fixture->student->id);

        $participation = $payload['forum_participations'][0]['participation'];
        $this->assertSame(80, $participation['scale']);
        // FAI-PRIV-001-R1: a request-local reference, never the Moodle forum id.
        $this->assertSame(local\outbound_payload::FORUM_REFERENCE, $participation['forum_id']);
        $this->assertSame($fixture->forum->name, $participation['forum']);
        // FAI-PRIV-001-R1: the evaluated student travels without any identifier.
        $this->assertSame(['participation'], array_keys($payload['forum_participations'][0]));

        // The student's discussion participation is present.
        $this->assertNotEmpty($participation['discussions']);
        $this->assertSame($fixture->discussion->name, $participation['discussions'][0]['discussion']);
    }

    /**
     * MDL-CTR-002: a named whole-forum scale is sent as the interpretable
     * option list rather than the numeric scale identifier.
     */
    public function test_grade_payload_named_scale_sends_option_list(): void {
        global $DB;

        $this->resetAfterTest();

        $scale = $this->getDataGenerator()->create_scale(['scale' => 'Bajo, Medio, Alto']);

        $fixture = $this->create_fixture();
        $DB->set_field('forum', 'grade_forum', -$scale->id, ['id' => $fixture->forum->id]);

        $payload = utils::build_forum_ai_payload((int) $fixture->cm->id, (int) $fixture->student->id);

        $participation = $payload['forum_participations'][0]['participation'];
        $this->assertSame(['Bajo', 'Medio', 'Alto'], $participation['scale']);
    }

    /**
     * MDL-CTR-002: only the active advanced grading method definition travels
     * in the payload — rubric XOR guide, never both.
     */
    public function test_grade_payload_includes_only_active_method_definition(): void {
        global $DB;

        $this->resetAfterTest();

        $fixture = $this->create_fixture();
        $DB->set_field('forum', 'grade_forum', 100, ['id' => $fixture->forum->id]);
        $context = \context_module::instance($fixture->cm->id);

        // No advanced grading configured: both containers are null.
        $payload = utils::build_forum_ai_payload((int) $fixture->cm->id, (int) $fixture->student->id);
        $participation = $payload['forum_participations'][0]['participation'];
        $this->assertNull($participation['rubric']);
        $this->assertNull($participation['assessment_guide']);

        // Configure BOTH definitions in the whole-forum grading area, rubric active.
        $areaid = $DB->insert_record('grading_areas', (object) [
            'contextid' => $context->id,
            'component' => 'mod_forum',
            'areaname' => 'forum',
            'activemethod' => 'rubric',
        ]);
        $rubricdefid = $this->insert_grading_definition($areaid, 'rubric', 'Rubric for forum');
        $criterionid = $DB->insert_record('gradingform_rubric_criteria', (object) [
            'definitionid' => $rubricdefid,
            'sortorder' => 1,
            'description' => 'Argument quality',
            'descriptionformat' => FORMAT_HTML,
        ]);
        $DB->insert_record('gradingform_rubric_levels', (object) [
            'criterionid' => $criterionid,
            'score' => 5,
            'definition' => 'Strong argument',
            'definitionformat' => FORMAT_HTML,
        ]);

        $guidedefid = $this->insert_grading_definition($areaid, 'guide', 'Guide for forum');
        $DB->insert_record('gradingform_guide_criteria', (object) [
            'definitionid' => $guidedefid,
            'sortorder' => 1,
            'shortname' => 'Participation',
            'description' => 'How much the student participates',
            'descriptionformat' => FORMAT_HTML,
            'descriptionmarkers' => 'Check frequency',
            'descriptionmarkersformat' => FORMAT_HTML,
            'maxscore' => 10,
        ]);

        // Active method rubric: rubric present, guide absent.
        $payload = utils::build_forum_ai_payload((int) $fixture->cm->id, (int) $fixture->student->id);
        $participation = $payload['forum_participations'][0]['participation'];
        $this->assertNotNull($participation['rubric']);
        $this->assertNull($participation['assessment_guide']);
        $this->assertSame('Rubric for forum', $participation['rubric']['title']);
        $this->assertSame('Argument quality', $participation['rubric']['criteria'][0]['criterion']);
        $this->assertSame(5, $participation['rubric']['criteria'][0]['levels'][0]['points']);

        // Switch the active method to guide: guide present, rubric absent.
        $DB->set_field('grading_areas', 'activemethod', 'guide', ['id' => $areaid]);
        $payload = utils::build_forum_ai_payload((int) $fixture->cm->id, (int) $fixture->student->id);
        $participation = $payload['forum_participations'][0]['participation'];
        $this->assertNull($participation['rubric']);
        $this->assertNotNull($participation['assessment_guide']);
        $this->assertSame('Guide for forum', $participation['assessment_guide']['title']);
        $this->assertSame('Participation', $participation['assessment_guide']['criteria'][0]['criterion']);
        $this->assertSame(10.0, $participation['assessment_guide']['criteria'][0]['maximum_score']);
    }

    /**
     * MDL-CTR-003: the forum description and post attachments should reach the
     * AI service as pedagogical context.
     */
    public function test_forum_intro_and_attachments_sent_to_service(): void {
        $this->markTestSkipped(
            'Ni la descripcion del foro ni los adjuntos se envian al servicio de IA; el contrato del ' .
            'servicio tampoco los contempla — funcionalidad pendiente en plugin y servicio.'
        );
    }

    /**
     * Inserts a minimal grading definition row.
     *
     * @param int $areaid Grading area id.
     * @param string $method Grading method ('rubric' or 'guide').
     * @param string $name Definition name.
     * @return int Definition id.
     */
    private function insert_grading_definition(int $areaid, string $method, string $name): int {
        global $DB, $USER;

        $now = time();

        return (int) $DB->insert_record('grading_definitions', (object) [
            'areaid' => $areaid,
            'method' => $method,
            'name' => $name,
            'description' => 'Definition used by payload contract tests',
            'descriptionformat' => FORMAT_HTML,
            'status' => 20, // Ready for use.
            'timecreated' => $now,
            'usercreated' => $USER->id ?: 2,
            'timemodified' => $now,
            'usermodified' => $USER->id ?: 2,
        ]);
    }

    /**
     * Creates course, users, forum, discussion and an enabled config row.
     *
     * @param array $forumoptions Extra forum options (e.g. assessed, scale).
     * @return stdClass Fixture holder (course, student, teacher, forum, cm, discussion).
     */
    private function create_fixture(array $forumoptions = []): stdClass {
        global $DB;

        $fixture = new stdClass();
        $fixture->course = $this->getDataGenerator()->create_course();
        $fixture->student = $this->getDataGenerator()->create_and_enrol($fixture->course, 'student');
        $fixture->teacher = $this->getDataGenerator()->create_and_enrol($fixture->course, 'editingteacher');

        $forummodule = $this->getDataGenerator()->create_module(
            'forum',
            array_merge(['course' => $fixture->course->id], $forumoptions)
        );
        $fixture->cm = get_coursemodule_from_instance('forum', $forummodule->id, $fixture->course->id, false, MUST_EXIST);
        $fixture->forum = $DB->get_record('forum', ['id' => $forummodule->id], '*', MUST_EXIST);

        $forumgenerator = $this->getDataGenerator()->get_plugin_generator('mod_forum');
        $discussion = $forumgenerator->create_discussion([
            'course' => $fixture->course->id,
            'forum' => $fixture->forum->id,
            'userid' => $fixture->student->id,
            'message' => 'Opening topic message',
        ]);
        $fixture->discussion = $DB->get_record('forum_discussions', ['id' => $discussion->id], '*', MUST_EXIST);

        $configrow = $DB->get_record('local_forum_ai_config', ['forumid' => $fixture->forum->id]) ?: new stdClass();
        $configrow->forumid = $fixture->forum->id;
        $configrow->enabled = 1;
        $configrow->require_approval = 1;
        $configrow->allowedroles = (string) $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
        $configrow->reply_message = 'Test prompt';
        $configrow->timemodified = time();
        if (empty($configrow->id)) {
            $configrow->timecreated = time();
            $DB->insert_record('local_forum_ai_config', $configrow);
        } else {
            $DB->update_record('local_forum_ai_config', $configrow);
        }

        return $fixture;
    }

    /**
     * Creates a thread with known names: a peer opens the discussion, the teacher
     * answers and the student replies mentioning both and an e-mail address.
     *
     * @return stdClass Holder (course, forum, cm, student, peer, teacher, post).
     */
    private function create_named_thread(): stdClass {
        global $DB;

        $generator = $this->getDataGenerator();
        $people = new stdClass();
        $people->course = $generator->create_course();
        $people->student = $generator->create_and_enrol($people->course, 'student', [
            'firstname' => 'Ana', 'lastname' => 'Torres', 'email' => 'ana.torres@example.com',
        ]);
        $people->peer = $generator->create_and_enrol($people->course, 'student', [
            'firstname' => 'Bruno', 'lastname' => 'Díaz',
        ]);
        $people->teacher = $generator->create_and_enrol($people->course, 'editingteacher', [
            'firstname' => 'Carla', 'lastname' => 'Mendoza',
        ]);

        $forummodule = $generator->create_module('forum', ['course' => $people->course->id]);
        $people->cm = get_coursemodule_from_instance('forum', $forummodule->id, $people->course->id, false, MUST_EXIST);
        $people->forum = $DB->get_record('forum', ['id' => $forummodule->id], '*', MUST_EXIST);

        $forumgenerator = $generator->get_plugin_generator('mod_forum');
        $discussion = $forumgenerator->create_discussion([
            'course' => $people->course->id,
            'forum' => $people->forum->id,
            'userid' => $people->peer->id,
            'name' => 'Question from Bruno Díaz',
            'message' => 'Hi all, I am Bruno. What is a cell membrane?',
        ]);
        $forumgenerator->create_post([
            'discussion' => $discussion->id,
            'parent' => $discussion->firstpost,
            'userid' => $people->teacher->id,
            'message' => 'Good question Bruno. Ana, can you help? Write to carla.mendoza@example.com.',
        ]);
        $people->post = $forumgenerator->create_post([
            'discussion' => $discussion->id,
            'parent' => $discussion->firstpost,
            'userid' => $people->student->id,
            'subject' => 'Re: Question from Bruno Díaz',
            'message' => 'Thanks Carla! Bruno, the membrane protects the cell. Mail me at ana.torres@example.com. ' .
                'Anabel said banana.',
        ]);

        $DB->insert_record('local_forum_ai_config', (object) [
            'forumid' => $people->forum->id,
            'enabled' => 1,
            'require_approval' => 1,
            'allowedroles' => (string) $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST),
            'reply_message' => 'Test prompt',
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        return $people;
    }

    /**
     * Asserts that none of the names appears as a whole word (in any case) in the text.
     *
     * @param string[] $names Names that must not be present.
     * @param string $text Text to inspect.
     * @return void
     */
    private function assert_names_absent(array $names, string $text): void {
        foreach ($names as $name) {
            $this->assertDoesNotMatchRegularExpression(
                '/(?<![\\pL\\pN])' . preg_quote($name, '/') . '(?![\\pL\\pN])/iu',
                $text,
                "'{$name}' must not reach the AI service."
            );
        }
    }

    /**
     * Creates a reply post in the fixture discussion.
     *
     * @param stdClass $fixture Fixture holder.
     * @param int $userid Post author.
     * @param string $message Post message.
     * @return stdClass The new post record.
     */
    private function create_reply(stdClass $fixture, int $userid, string $message): stdClass {
        $forumgenerator = $this->getDataGenerator()->get_plugin_generator('mod_forum');

        return $forumgenerator->create_post([
            'discussion' => $fixture->discussion->id,
            'parent' => $fixture->discussion->firstpost,
            'userid' => $userid,
            'message' => $message,
        ]);
    }

    /**
     * Runs the process_ai_discussion adhoc task for a discussion, capturing mtrace output.
     *
     * @param int $discussionid Discussion id.
     * @param int $cmid Course module id.
     * @return string Captured mtrace output.
     */
    private function run_discussion_task(int $discussionid, int $cmid): string {
        $task = new task\process_ai_discussion();
        $task->set_custom_data((object) ['discussionid' => $discussionid, 'cmid' => $cmid]);

        ob_start();
        try {
            $task->execute();
        } finally {
            $output = ob_get_clean();
        }

        return (string) $output;
    }

    /**
     * Runs the process_ai_post adhoc task for a post, capturing mtrace output.
     *
     * @param int $postid Post id.
     * @param int $cmid Course module id.
     * @return string Captured output.
     */
    private function run_post_task(int $postid, int $cmid): string {
        $task = new task\process_ai_post();
        $task->set_custom_data((object) ['postid' => $postid, 'cmid' => $cmid]);

        ob_start();
        try {
            $task->execute();
        } finally {
            $output = ob_get_clean();
        }

        return (string) $output;
    }

    /**
     * Injects a fresh mock AI client through the test seam.
     *
     * @param array|null $defaultresponse Default canned response.
     * @return mock_ai_client The injected mock.
     */
    private function inject_mock(?array $defaultresponse = ['reply' => 'Mock AI reply']): mock_ai_client {
        $mock = new mock_ai_client($defaultresponse);
        ai_service::set_client_for_testing($mock);

        return $mock;
    }
}
