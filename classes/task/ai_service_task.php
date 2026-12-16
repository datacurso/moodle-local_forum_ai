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

use core\task\adhoc_task;

/**
 * Base of the ad-hoc tasks that call the paid AI service.
 *
 * Core retries a failed ad-hoc task up to 12 times, and every run calls the AI service again
 * and spends credits. These tasks get their own, lower limit instead: the first run and two
 * retries, with core's growing delay between them. The HTTP timeout of each call is set by
 * the AI provider (aiprovider_datacurso).
 *
 * @package    local_forum_ai
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class ai_service_task extends adhoc_task {
    /** @var int Runs allowed for one task, the first one included. */
    public const MAX_ATTEMPTS = 3;

    /**
     * Sets the plugin's own attempt limit.
     *
     * A task loaded from the queue gets its remaining attempts from the stored record afterwards,
     * so this only sets the limit of a task that is about to be queued.
     */
    public function __construct() {
        $this->set_attempts_available(self::MAX_ATTEMPTS);
    }
}
