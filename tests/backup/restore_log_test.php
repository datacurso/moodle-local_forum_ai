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

namespace local_forum_ai\backup;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
require_once($CFG->dirroot . '/local/forum_ai/backup/moodle2/restore_local_forum_ai_plugin.class.php');
require_once(__DIR__ . '/restore_local_forum_ai_plugin_test_double.php');
require_once(__DIR__ . '/restore_log_spy_step.php');

/**
 * Tests that the restore of Forum AI data reports its progress to the restore log only.
 *
 * Printing during a restore breaks the pages and web services that run one, and makes the tests of
 * other plugins that restore a course report unexpected output.
 *
 * @package   local_forum_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers    \restore_local_forum_ai_plugin
 */
final class restore_log_test extends \advanced_testcase {
    /**
     * A configuration row as captured by the backup.
     *
     * @param int $forumid Original forum id.
     * @return \stdClass
     */
    private function config_row(int $forumid): \stdClass {
        return (object) [
            'forumid' => $forumid,
            'enabled' => 1,
            'require_approval' => 1,
            'reply_message' => 'Restored config',
            'timecreated' => 1710000000,
            'timemodified' => 1710000000,
        ];
    }

    /**
     * A pending row as captured by the backup, whose forum and discussion are not mapped.
     *
     * @return \stdClass
     */
    private function unmapped_pending_row(): \stdClass {
        return (object) [
            'forumid' => 9001,
            'discussionid' => 9002,
            'creator_userid' => 2,
            'subject' => 'Unmapped',
            'message' => 'Unmapped',
            'timecreated' => 1710000000,
        ];
    }

    /**
     * A restore double with one mapped config, one config for the same forum, one unmapped config
     * and one unmapped pending row.
     *
     * @return restore_local_forum_ai_plugin_test_double
     */
    private function restore_with_every_case(): restore_local_forum_ai_plugin_test_double {
        $restore = new restore_local_forum_ai_plugin_test_double();
        $restore->seed_mappings(['forum' => [1001 => 2001]]);
        $mapped = $this->config_row(1001);
        $sameforum = $this->config_row(1001);
        $unmapped = $this->config_row(1003);
        $restore->seed_tempconfigs([$mapped, $sameforum, $unmapped]);
        $pending = $this->unmapped_pending_row();
        $restore->seed_temppendings([$pending]);
        return $restore;
    }

    /**
     * Without a restore step the restore prints nothing and still restores the data.
     */
    public function test_restore_without_step_prints_nothing(): void {
        global $DB;

        $this->resetAfterTest();
        $restore = $this->restore_with_every_case();

        $this->expectOutputString('');
        $restore->after_restore_course();

        $count = $DB->count_records('local_forum_ai_config', ['forumid' => 2001]);
        $this->assertSame(1, $count);
    }

    /**
     * Every progress message goes to the restore log as a debug message, and nothing is printed.
     */
    public function test_every_case_is_logged_as_debug(): void {
        $this->resetAfterTest();
        $restore = $this->restore_with_every_case();
        $step = new restore_log_spy_step();
        $restore->seed_step($step);

        $this->expectOutputString('');
        $restore->after_restore_course();

        $expected = [
            '[local_forum_ai] Restoring configuration and pending data',
            '[local_forum_ai] Config restored for forum=2001',
            '[local_forum_ai] Existing config kept for forum=2001',
            '[local_forum_ai] Skipped config (original forum 1003 not mapped)',
            '[local_forum_ai] Skipped pending (missing forum/discussion mapping)',
            '[local_forum_ai] Restoration finished',
        ];
        $messages = $step->messages();
        $levels = $step->levels();
        $this->assertSame($expected, $messages);
        $this->assertSame([\backup::LOG_DEBUG], $levels);
    }

    /**
     * A restore without Forum AI data logs only its start and its end.
     */
    public function test_empty_restore_logs_only_start_and_end(): void {
        $this->resetAfterTest();
        $restore = new restore_local_forum_ai_plugin_test_double();
        $step = new restore_log_spy_step();
        $restore->seed_step($step);

        $this->expectOutputString('');
        $restore->after_restore_course();

        $expected = [
            '[local_forum_ai] Restoring configuration and pending data',
            '[local_forum_ai] Restoration finished',
        ];
        $messages = $step->messages();
        $this->assertSame($expected, $messages);
    }
}
