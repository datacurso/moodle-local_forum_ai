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

namespace local_forum_ai\local;

use local_forum_ai\utils;

/**
 * Tests for the pseudonymisation applied to the payloads sent to the AI service.
 *
 * FAI-PRIV-001-R1: participant names never leave the site; e-mail addresses are masked.
 *
 * @package   local_forum_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @group     local_forum_ai
 * @covers    \local_forum_ai\local\payload_pseudonymizer
 */
final class payload_pseudonymizer_test extends \advanced_testcase {
    /**
     * The current author is the student marker; other authors get numbered labels in
     * order of first appearance, stable for the same user within the request.
     */
    public function test_participants_get_stable_labels(): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $student = $generator->create_user(['firstname' => 'Ana', 'lastname' => 'Torres']);
        $peer = $generator->create_user(['firstname' => 'Bruno', 'lastname' => 'Díaz']);
        $teacher = $generator->create_user(['firstname' => 'Carla', 'lastname' => 'Mendoza']);

        $pseudonymizer = new payload_pseudonymizer();

        $this->assertSame('[STUDENT_NAME]', $pseudonymizer->set_student((int) $student->id));
        $this->assertSame('[PARTICIPANT_1]', $pseudonymizer->label_for((int) $peer->id));
        $this->assertSame('[PARTICIPANT_2]', $pseudonymizer->label_for((int) $teacher->id));
        $this->assertSame('[PARTICIPANT_1]', $pseudonymizer->label_for((int) $peer->id));
        $this->assertSame('[STUDENT_NAME]', $pseudonymizer->label_for((int) $student->id));
    }

    /**
     * Full names, first names and last names are replaced only as whole words, in any
     * letter case: "Ana" must not alter "Anabel" or "banana".
     */
    public function test_names_inside_free_text_are_replaced_as_whole_words(): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $student = $generator->create_user(['firstname' => 'Ana', 'lastname' => 'Torres']);
        $peer = $generator->create_user(['firstname' => 'Bruno', 'lastname' => 'Díaz']);

        $pseudonymizer = new payload_pseudonymizer();
        $pseudonymizer->set_student((int) $student->id);
        $pseudonymizer->label_for((int) $peer->id);

        $text = 'Ana Torres wrote to Bruno Díaz. Ana, Torres and díaz agree; ana too. ' .
            'Anabel ate a banana with Brunos at Torresville.';

        $this->assertSame(
            '[STUDENT_NAME] wrote to [PARTICIPANT_1]. [STUDENT_NAME], [STUDENT_NAME] and [PARTICIPANT_1] agree; ' .
                '[STUDENT_NAME] too. Anabel ate a banana with Brunos at Torresville.',
            $pseudonymizer->pseudonymize_text($text)
        );
    }

    /**
     * FAI-PRIV-001-R1: a compound surname hides every part of it, also when the text carries
     * only one part, drops the accent or joins the parts with a hyphen. Particles on their
     * own are ordinary words and stay.
     *
     * @dataProvider compound_surname_provider
     * @param string $firstname First name of the student.
     * @param string $lastname Stored surname.
     * @param string $text Text written by a classmate.
     * @param string $expected Text that may leave the site.
     */
    public function test_compound_surnames_are_hidden_part_by_part(
        string $firstname,
        string $lastname,
        string $text,
        string $expected
    ): void {
        $this->resetAfterTest();

        $student = $this->getDataGenerator()->create_user(['firstname' => $firstname, 'lastname' => $lastname]);

        $pseudonymizer = new payload_pseudonymizer();
        $pseudonymizer->set_student((int) $student->id);

        $this->assertSame($expected, $pseudonymizer->pseudonymize_text($text));
    }

    /**
     * Real-world compound surnames and how classmates write them.
     *
     * @return array[]
     */
    public static function compound_surname_provider(): array {
        return [
            'only the last part of the surname' => [
                'Ana', 'de la Cruz', 'I agree with Cruz about the plan.',
                'I agree with [STUDENT_NAME] about the plan.',
            ],
            'whole compound surname' => [
                'Ana', 'de la Cruz', 'I agree with Ana de la Cruz and with de la Cruz.',
                'I agree with [STUDENT_NAME] and with [STUDENT_NAME].',
            ],
            'two surnames, second part only' => [
                'Luis', 'García Márquez', 'Márquez wrote that the exam was fair.',
                '[STUDENT_NAME] wrote that the exam was fair.',
            ],
            'accent dropped in the text' => [
                'Luis', 'García Márquez', 'Garcia and Marquez agree, as MARQUEZ said.',
                '[STUDENT_NAME] and [STUDENT_NAME] agree, as [STUDENT_NAME] said.',
            ],
            'accent added in the text' => [
                'Maria', 'Perez', 'Pérez and María opened the thread.',
                '[STUDENT_NAME] and [STUDENT_NAME] opened the thread.',
            ],
            'hyphenated surname' => [
                'Sofia', 'Pérez-Cruz', 'Cruz and Pérez answered; Pérez-Cruz too.',
                '[STUDENT_NAME] and [STUDENT_NAME] answered; [STUDENT_NAME] too.',
            ],
            'particles alone stay' => [
                'Ana', 'del Río', 'Del Río said that the town del norte is long; Río agreed.',
                '[STUDENT_NAME] said that the town del norte is long; [STUDENT_NAME] agreed.',
            ],
            'compound first name' => [
                'María José', 'Ortiz', 'José and María José thanked Ortiz.',
                '[STUDENT_NAME] and [STUDENT_NAME] thanked [STUDENT_NAME].',
            ],
        ];
    }

    /**
     * E-mail addresses are masked and the mask is never restored.
     */
    public function test_emails_are_masked(): void {
        $this->resetAfterTest();

        $student = $this->getDataGenerator()->create_user(['firstname' => 'Ana', 'lastname' => 'Torres']);

        $pseudonymizer = new payload_pseudonymizer();
        $pseudonymizer->set_student((int) $student->id);

        $masked = $pseudonymizer->pseudonymize_text(
            'Write to ana.torres@example.com or to soporte+foro@uni.edu.co, please.'
        );

        $this->assertSame('Write to [EMAIL] or to [EMAIL], please.', $masked);
        $this->assertSame($masked, $pseudonymizer->restore_text($masked));
    }

    /**
     * The markers in the AI reply are turned back into the real display names.
     */
    public function test_reply_restores_student_name(): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $student = $generator->create_user(['firstname' => 'Ana', 'lastname' => 'Torres']);
        $peer = $generator->create_user(['firstname' => 'Bruno', 'lastname' => 'Díaz']);

        $pseudonymizer = new payload_pseudonymizer();
        $pseudonymizer->set_student((int) $student->id);
        $pseudonymizer->label_for((int) $peer->id);

        $this->assertSame(
            'Hola ' . fullname($student) . ', como dijo ' . fullname($peer) . '.',
            $pseudonymizer->restore_text('Hola [STUDENT_NAME], como dijo [PARTICIPANT_1].')
        );
    }

    /**
     * The grading payload keeps rubric texts verbatim (the browser maps the result back
     * by criterion text), while the evaluated student's name in the answers is replaced.
     * Feedback restoration only touches 'reply' values, never criterion texts or keys.
     */
    public function test_rubric_text_is_not_altered(): void {
        global $DB;

        $this->require_provider();

        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_and_enrol($course, 'student', ['firstname' => 'Ana', 'lastname' => 'Torres']);
        $forum = $generator->create_module('forum', ['course' => $course->id, 'grade_forum' => 10]);
        $cm = get_coursemodule_from_instance('forum', $forum->id, $course->id, false, MUST_EXIST);
        $generator->get_plugin_generator('mod_forum')->create_discussion([
            'course' => $course->id,
            'forum' => $forum->id,
            'userid' => $student->id,
            'message' => 'I am Ana and this is my answer.',
        ]);

        $context = \context_module::instance($cm->id);
        $areaid = $DB->insert_record('grading_areas', (object) [
            'contextid' => $context->id,
            'component' => 'mod_forum',
            'areaname' => 'forum',
            'activemethod' => 'rubric',
        ]);
        $definitionid = $DB->insert_record('grading_definitions', (object) [
            'areaid' => $areaid,
            'method' => 'rubric',
            'name' => 'Rubric naming Ana',
            'description' => '',
            'descriptionformat' => FORMAT_HTML,
            'status' => 20,
            'timecreated' => time(),
            'usercreated' => 2,
            'timemodified' => time(),
            'usermodified' => 2,
        ]);
        $criterionid = $DB->insert_record('gradingform_rubric_criteria', (object) [
            'definitionid' => $definitionid,
            'sortorder' => 1,
            'description' => 'Ana cites Torres et al.',
            'descriptionformat' => FORMAT_HTML,
        ]);
        $DB->insert_record('gradingform_rubric_levels', (object) [
            'criterionid' => $criterionid,
            'score' => 5,
            'definition' => 'Strong argument, Ana',
            'definitionformat' => FORMAT_HTML,
        ]);

        $pseudonymizer = new payload_pseudonymizer();
        $payload = utils::build_forum_ai_payload((int) $cm->id, (int) $student->id, null, $pseudonymizer);
        $participation = $payload['forum_participations'][0]['participation'];

        $this->assertSame('Rubric naming Ana', $participation['rubric']['title']);
        $this->assertSame('Ana cites Torres et al.', $participation['rubric']['criteria'][0]['criterion']);
        $this->assertSame('Strong argument, Ana', $participation['rubric']['criteria'][0]['levels'][0]['description']);
        $this->assertSame('I am [STUDENT_NAME] and this is my answer.', $participation['discussions'][0]['answer']);

        // Rubric and guide feedback: only the 'reply' values are restored.
        $rubric = [[
            'criterion' => 'Ana cites Torres et al.',
            'levels' => [['description' => 'Strong argument, Ana', 'points' => 5]],
            'reply' => 'Well argued, [STUDENT_NAME].',
        ]];
        $guide = ['Ana cites Torres et al.' => ['grade' => 4, 'reply' => ['Good work [STUDENT_NAME]', 'Keep going']]];

        $restoredrubric = $pseudonymizer->restore_replies($rubric);
        $this->assertSame('Ana cites Torres et al.', $restoredrubric[0]['criterion']);
        $this->assertSame('Strong argument, Ana', $restoredrubric[0]['levels'][0]['description']);
        $this->assertSame('Well argued, ' . fullname($student) . '.', $restoredrubric[0]['reply']);

        $restoredguide = $pseudonymizer->restore_replies($guide);
        $this->assertSame(['Ana cites Torres et al.'], array_keys($restoredguide));
        $this->assertSame(['Good work ' . fullname($student), 'Keep going'], $restoredguide['Ana cites Torres et al.']['reply']);
    }

    /**
     * Invalid UTF-8 is repaired instead of letting the replacement fail and leak the name.
     */
    public function test_invalid_utf8_is_repaired_before_replacement(): void {
        $this->resetAfterTest();

        $student = $this->getDataGenerator()->create_user(['firstname' => 'Ana', 'lastname' => 'Torres']);

        $pseudonymizer = new payload_pseudonymizer();
        $pseudonymizer->set_student((int) $student->id);

        $result = $pseudonymizer->pseudonymize_text("Hola Ana Torres \xFF fin");

        $this->assertTrue(mb_check_encoding($result, 'UTF-8'));
        $this->assertStringNotContainsString('Ana', $result);
        $this->assertStringNotContainsString('Torres', $result);
        $this->assertStringContainsString('[STUDENT_NAME]', $result);
    }

    /**
     * An author that cannot be resolved still gets a label, restored to the localised
     * fallback label instead of a hardcoded English word or a numeric id.
     */
    public function test_unresolvable_participant_restores_to_localised_label(): void {
        $pseudonymizer = new payload_pseudonymizer();

        $this->assertSame('[PARTICIPANT_1]', $pseudonymizer->label_for(9999999));
        $this->assertSame(
            get_string('unknownparticipant', 'local_forum_ai'),
            $pseudonymizer->restore_text('[PARTICIPANT_1]')
        );
    }

    /**
     * Skips the current test when the Datacurso AI provider is not installed.
     *
     * The CI pipeline does not install declared dependencies; without the Datacurso AI provider
     * the forum creation callbacks and AI entry points reached by these tests cannot run.
     */
    private function require_provider(): void {
        if (!class_exists(\aiprovider_datacurso\local\plugin_settings::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed.');
        }
    }

    /**
     * The names of people enrolled in the course who have not written in the thread are hidden
     * too, and restored as they were written.
     *
     * @dataProvider mentioned_people_provider
     * @param string $text Text of the student.
     * @param string $expected Text that leaves the site.
     */
    public function test_people_of_the_course_named_in_a_text_are_hidden(string $text, string $expected): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_and_enrol($course, 'student', ['firstname' => 'Ana', 'lastname' => 'Torres']);
        $peer = $generator->create_and_enrol($course, 'student', ['firstname' => 'Bruno', 'lastname' => 'Díaz']);
        $generator->create_and_enrol($course, 'student', ['firstname' => 'Pablo', 'lastname' => 'de la Cruz Márquez']);
        $generator->create_and_enrol($course, 'student', ['firstname' => 'Luz', 'lastname' => 'Sotelo']);
        $generator->create_user(['firstname' => 'Zoe', 'lastname' => 'Quiroga']);

        $pseudonymizer = new payload_pseudonymizer();
        $pseudonymizer->set_course((int) $course->id);
        $pseudonymizer->set_student((int) $student->id);
        $pseudonymizer->label_for((int) $peer->id);

        $masked = $pseudonymizer->pseudonymize_text($text);
        $this->assertSame($expected, $masked);
        $this->assertStringNotContainsString('[PARTICIPANT_', $pseudonymizer->restore_text($masked));
    }

    /**
     * Texts that name people of the course.
     *
     * @return array[]
     */
    public static function mentioned_people_provider(): array {
        return [
            'full name' => ['I asked Pablo de la Cruz Márquez today.', 'I asked [PARTICIPANT_2] today.'],
            'one marker per name' => ['Pablo said so. Ask PABLO or Luz.', '[PARTICIPANT_2] said so. Ask [PARTICIPANT_2] or [PARTICIPANT_3].'],
            'without accents, lowercase' => ['with pablo marquez', 'with [PARTICIPANT_2]'],
            'an ordinary word' => ['La luz del sol.', 'La luz del sol.'],
            'part of a longer word' => ['Pablos and Cruzada', 'Pablos and Cruzada'],
            'next to an author' => ['Bruno Díaz, Pablo and Ana', '[PARTICIPANT_1], [PARTICIPANT_2] and [STUDENT_NAME]'],
            'not in the course' => ['Zoe Quiroga', 'Zoe Quiroga'],
        ];
    }
}
