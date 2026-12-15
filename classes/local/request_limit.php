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

namespace local_forum_ai\local;

/**
 * Handling of the AI provider request limit (milestone 529).
 *
 * The AI provider counts every request of a user before it leaves the site and refuses it with the
 * `error_ratelimit_exceeded` error once the limit of the service is reached. The automatic replies run
 * in ad-hoc tasks: a refusal must not be retried by Moodle with growing waits inside the closed window.
 * This class tells the refusal apart from a real failure, finds when the user may try again, puts the
 * task back for that moment and tells the teachers once.
 *
 * Who is charged is not decided here: the tasks run as the author of the post or discussion and the
 * grading runs as the teacher, so the provider already charges the right person.
 *
 * @package    local_forum_ai
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class request_limit {
    /** Service id the provider counts the requests of this plugin under. */
    public const SERVICE = 'local_forum_ai';

    /** Provider error code of a refused request. */
    public const ERROR_CODE = 'error_ratelimit_exceeded';

    /** Provider error code of a request refused because the user already has one in flight. */
    public const IN_PROGRESS_CODE = 'error_request_in_progress';

    /** Seconds to wait when a request in progress does not tell when it may be tried again. */
    public const IN_PROGRESS_WAIT = MINSECS;

    /** Fewest seconds ahead a moment given by the service is trusted. */
    public const MIN_WAIT = 30;

    /** Most seconds ahead a moment given by the service is trusted. */
    public const MAX_WAIT = DAYSECS;

    /** Seconds to wait when the provider does not tell when the window ends. */
    public const FALLBACK_WAIT = 15 * MINSECS;

    /** Times one task is put back for the reset before it fails as any other error. */
    public const MAX_WAITS = 12;

    /**
     * Whether an error is the provider refusing a request because of the request limit or a request in progress.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    public static function is_refusal(\Throwable $e): bool {
        return self::is_limit($e) || self::is_in_progress($e);
    }

    /**
     * Whether an error is the provider refusing a request because the request limit was reached.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    private static function is_limit(\Throwable $e): bool {
        return $e instanceof \moodle_exception
            && $e->module === 'aiprovider_datacurso'
            && $e->errorcode === self::ERROR_CODE;
    }

    /**
     * Whether an error is the provider refusing a request because the user already has one in flight.
     *
     * @param \Throwable $e The error.
     * @return bool
     */
    public static function is_in_progress(\Throwable $e): bool {
        return $e instanceof \moodle_exception
            && $e->module === 'aiprovider_datacurso'
            && $e->errorcode === self::IN_PROGRESS_CODE;
    }

    /**
     * Moment the service said the user may try again, or 0 when it is missing or out of range.
     *
     * A moment less than MIN_WAIT or more than MAX_WAIT seconds ahead (a past, zero, negative or absurd
     * value from a broken or hostile service) is not trusted.
     *
     * @param \Throwable $e The error.
     * @param int $now Current time.
     * @return int Unix time.
     */
    private static function service_reset_time(\Throwable $e, int $now): int {
        if (!property_exists($e, 'resetat') || !is_int($e->resetat)) {
            return 0;
        }
        $resetat = $e->resetat;
        if ($resetat < $now + self::MIN_WAIT || $resetat > $now + self::MAX_WAIT) {
            return 0;
        }
        return $resetat;
    }

    /**
     * Moment a refused user may try again, or null when the error is not a limit refusal.
     *
     * @param \Throwable $e The error.
     * @param int $userid User the request was charged to.
     * @param int|null $now Current time, for tests.
     * @return int|null Unix time, always in the future.
     */
    public static function refusal_reset_time(\Throwable $e, int $userid, ?int $now = null): ?int {
        if (!self::is_refusal($e)) {
            return null;
        }
        $now ??= time();
        $servicereset = self::service_reset_time($e, $now);
        if (self::is_in_progress($e)) {
            return $servicereset > 0 ? $servicereset : $now + self::IN_PROGRESS_WAIT;
        }
        if ($servicereset > 0) {
            return $servicereset;
        }
        $resetat = self::provider_reset_time($userid);
        return $resetat > $now ? $resetat : $now + self::FALLBACK_WAIT;
    }

    /**
     * End of the current window of a user, read from the counter of the AI provider.
     *
     * @param int $userid User the requests are charged to.
     * @return int Unix time, 0 when the provider does not expose it (older provider, service side refusal).
     */
    private static function provider_reset_time(int $userid): int {
        global $DB;

        $limiter = '\\aiprovider_datacurso\\local\\request_limiter';
        $settings = '\\aiprovider_datacurso\\local\\limit_settings';
        try {
            if ($userid <= 0 || !class_exists($limiter) || !class_exists($settings) || !defined($limiter . '::TABLE')) {
                return 0;
            }
            $row = $DB->get_record(constant($limiter . '::TABLE'), ['userid' => $userid, 'service' => self::SERVICE]);
            if (!$row) {
                return 0;
            }
            $config = $settings::get_request_settings(self::SERVICE);
            return (int) $row->windowstart + $settings::window_seconds($config['windowvalue'], $config['windowunit']);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * How many times an ad-hoc task was already put back because of the request limit.
     *
     * @param \core\task\adhoc_task $task The running task.
     * @return int
     */
    public static function waits_of(\core\task\adhoc_task $task): int {
        $data = $task->get_custom_data();
        return max(0, (int) (is_object($data) ? ($data->limitwaits ?? 0) : ($data['limitwaits'] ?? 0)));
    }

    /**
     * Handle a failed AI call of a task that may have been refused by the request limit.
     *
     * When it was, a copy of the task is queued for the moment the window ends, the teachers are told
     * once, and the running task ends normally (no failure, no retry inside the closed window).
     *
     * @param \core\task\adhoc_task $task The running task.
     * @param \Throwable $e The error.
     * @param int $userid User the request was charged to (author of the post or discussion).
     * @param \stdClass $discussion Discussion the reply is for.
     * @param \stdClass $forum Forum of the discussion.
     * @return bool True when the task was put back and the caller must not fail.
     */
    public static function defer_task(
        \core\task\adhoc_task $task,
        \Throwable $e,
        int $userid,
        \stdClass $discussion,
        \stdClass $forum
    ): bool {
        $resetat = self::refusal_reset_time($e, $userid);
        if ($resetat === null || self::waits_of($task) >= self::MAX_WAITS) {
            return false;
        }

        $data = (object) (array) $task->get_custom_data();
        $data->limitwaits = self::waits_of($task) + 1;
        $copy = new $task();
        $copy->set_custom_data($data);
        $copy->set_component('local_forum_ai');
        if ($task->get_userid()) {
            $copy->set_userid($task->get_userid());
        }
        $copy->set_next_run_time($resetat);
        \core\task\manager::queue_adhoc_task($copy);

        if (!self::is_in_progress($e)) {
            self::notify_once($discussion, $forum, $resetat);
        }
        mtrace('local_forum_ai: request limit reached, the AI reply waits until ' .
            userdate($resetat, get_string('strftimedatetime', 'langconfig')) . '.');
        return true;
    }

    /**
     * Tell the teachers who review the replies of a forum, once per window, that replies are delayed.
     *
     * @param \stdClass $discussion Discussion the reply is for.
     * @param \stdClass $forum Forum of the discussion.
     * @param int $resetat Moment the replies are tried again.
     * @return bool Whether a message was sent.
     */
    private static function notify_once(\stdClass $discussion, \stdClass $forum, int $resetat): bool {
        if (!self::claim_notice('limitnotice_' . (int) $forum->id, $resetat)) {
            return false;
        }
        return \local_forum_ai\approval::notify_reply_delayed($discussion, $forum, $resetat);
    }

    /**
     * Claim the right to send the notice of a window: true for the first process only.
     *
     * Several cron processes refuse at the same moment, so the check and the mark run under a lock and the mark
     * is read from the database, not from the configuration cache the processes loaded when they started.
     *
     * @param string $key Config name that holds the end of the window already notified.
     * @param int $resetat End of the current window.
     * @return bool
     */
    private static function claim_notice(string $key, int $resetat): bool {
        global $DB;

        $lock = \core\lock\lock_config::get_lock_factory('local_forum_ai')->get_lock($key, 10);
        if (!$lock) {
            return false;
        }
        try {
            $notified = (int) $DB->get_field('config_plugins', 'value', ['plugin' => 'local_forum_ai', 'name' => $key]);
            if ($notified > time()) {
                return false;
            }
            set_config($key, $resetat, 'local_forum_ai');
            return true;
        } finally {
            $lock->release();
        }
    }
}
