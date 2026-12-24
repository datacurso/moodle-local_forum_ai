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

/**
 * Restore step that records the messages logged to it instead of sending them to a logger.
 *
 * @package   local_forum_ai
 * @category  test
 * @copyright 2026 Datacurso
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class restore_log_spy_step extends \base_step {
    /** @var array<int, array{0: string, 1: int}> Logged messages with their level, in order. */
    public array $logged = [];

    /**
     * Build the spy without a task.
     */
    public function __construct() {
        parent::__construct('restore_log_spy_step');
    }

    /**
     * Nothing to execute: the spy only records log messages.
     *
     * @return void
     */
    public function execute() {
    }

    /**
     * Record a log message and its level.
     *
     * @param string $message Message to log.
     * @param int $level Log level.
     * @param mixed $a Unused.
     * @param int|null $depth Unused.
     * @param bool $display Unused.
     * @return void
     */
    public function log($message, $level, $a = null, $depth = null, $display = false) {
        $this->logged[] = [$message, $level];
    }

    /**
     * The logged messages, without their level.
     *
     * @return string[]
     */
    public function messages(): array {
        return array_column($this->logged, 0);
    }

    /**
     * The distinct levels used by the logged messages.
     *
     * @return int[]
     */
    public function levels(): array {
        $levels = array_column($this->logged, 1);
        $unique = array_unique($levels);
        return array_values($unique);
    }
}
