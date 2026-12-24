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

/**
 * Plugin upgrade steps are defined here.
 *
 * @package     local_forum_ai
 * @category    upgrade
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/upgradelib.php');

/**
 * Execute local_forum_ai upgrade from the given old version.
 *
 * @param int $oldversion The version to upgrade from.
 * @return bool
 */
function xmldb_local_forum_ai_upgrade($oldversion) {
    global $CFG, $DB;

    $dbman = $DB->get_manager();

    // For further information please read {@link https://docs.moodle.org/dev/Upgrade_API}.
    // You will also have to create the db/install.xml file by using the XMLDB Editor.
    // Documentation for the XMLDB Editor can be found at {@link https://docs.moodle.org/dev/XMLDB_editor}.

    if ($oldversion < 2025091611) {
        $table = new xmldb_table('local_forum_ai_config');

        // Adding fields to table local_forum_ai_config.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('forumid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('enabled', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('bot_userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('reply_message', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('ai_model', XMLDB_TYPE_CHAR, '100', null, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);

        // Adding keys to table local_forum_ai_config.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('forumid_unique', XMLDB_KEY_UNIQUE, ['forumid']);

        // Conditionally launch create table for local_forum_ai_config.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        $table = new xmldb_table('local_forum_ai_pending');

        // Adding fields to table local_forum_ai_pending.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('discussionid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('forumid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('creator_userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('bot_userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('subject', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('message', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'pending');
        $table->add_field('approval_token', XMLDB_TYPE_CHAR, '64', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('approved_at', XMLDB_TYPE_INTEGER, '10', null, null, null, null);

        // Adding keys to table local_forum_ai_pending.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('discussionid_fk', XMLDB_KEY_FOREIGN, ['discussionid'], 'forum_discussions', ['id']);
        $table->add_key('approval_token_unique', XMLDB_KEY_UNIQUE, ['approval_token']);

        // Conditionally launch create table for local_forum_ai_pending.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2025091611, 'local', 'forum_ai');
    }

    if ($oldversion < 2025110800) {
        // Define field parentpostid to be added to local_forum_ai_pending.
        $table = new xmldb_table('local_forum_ai_pending');
        $field = new xmldb_field('parentpostid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'forumid');

        // Conditionally launch add field parentpostid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025110800, 'local', 'forum_ai');
    }

    if ($oldversion < 2025111200) {
        // Define field enablediainitconversation to be added to local_forum_ai_config.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field('enablediainitconversation', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'enabled');

        // Conditionally launch add field enablediainitconversation.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025111200, 'local', 'forum_ai');
    }

    if ($oldversion < 2025111300) {
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field('allowedroles', XMLDB_TYPE_TEXT, null, null, null, null, null, 'enablediainitconversation');

        // Add field if it does not exist.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025111300, 'local', 'forum_ai');
    }

    if ($oldversion < 2025111503) {
        // Define field graderid to be added to local_forum_ai_config.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field('graderid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'require_approval');

        // Conditionally launch add field graderid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025111503, 'local', 'forum_ai');
    }

    if ($oldversion < 2025111505) {
        // Define field grade to be added to local_forum_ai_pending.
        $table = new xmldb_table('local_forum_ai_pending');
        $field = new xmldb_field('grade', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'message');

        // Conditionally launch add field grade.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025111505, 'local', 'forum_ai');
    }

    if ($oldversion < 2025121201) {
        // Define table local_forum_ai_queue to be created.
        $table = new xmldb_table('local_forum_ai_queue');

        // Adding fields to table local_forum_ai_queue.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('type', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
        $table->add_field('payload', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timetoprocess', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('processed', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table local_forum_ai_queue.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for local_forum_ai_queue.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025121201, 'local', 'forum_ai');
    }

    if ($oldversion < 2025121202) {
        // Define field usedelay to be added to local_forum_ai_config.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field('usedelay', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'timemodified');

        // Conditionally launch add field usedelay.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025121202, 'local', 'forum_ai');
    }

    if ($oldversion < 2025121203) {
        // Define field delayminutes to be added to local_forum_ai_config.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field('delayminutes', XMLDB_TYPE_INTEGER, '6', null, XMLDB_NOTNULL, null, '0', 'usedelay');

        // Conditionally launch add field delayminutes.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2025121203, 'local', 'forum_ai');
    }

    if ($oldversion < 2026050701) {
        // Define field questionturns to be added to local_forum_ai_config.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field(
            'questionturns',
            XMLDB_TYPE_INTEGER,
            '1',
            null,
            XMLDB_NOTNULL,
            null,
            '1',
            'enablediainitconversation'
        );

        // Conditionally launch add field questionturns.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        if (get_config('local_forum_ai', 'default_enablediainitconversation') === false) {
            set_config('default_enablediainitconversation', 0, 'local_forum_ai');
        }
        if (get_config('local_forum_ai', 'default_usedelay') === false) {
            set_config('default_usedelay', 0, 'local_forum_ai');
        }
        if (get_config('local_forum_ai', 'default_delayminutes') === false) {
            set_config('default_delayminutes', 60, 'local_forum_ai');
        }
        if (get_config('local_forum_ai', 'default_question_turns') === false) {
            set_config('default_question_turns', 1, 'local_forum_ai');
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026050701, 'local', 'forum_ai');
    }

    if ($oldversion < 2026050702) {
        $globalenabled = get_config('local_forum_ai', 'enableforumai');
        if ($globalenabled === false || $globalenabled === '') {
            set_config('enableforumai', 1, 'local_forum_ai');
        }

        // MDL-INT-033: only seed "Enable AI" when it was never stored. A 0 is an administrator's
        // deliberate choice to switch the AI off across the site and must survive the upgrade.
        $defaultenabled = get_config('local_forum_ai', 'default_enabled');
        if ($defaultenabled === false || $defaultenabled === '') {
            set_config('default_enabled', 1, 'local_forum_ai');
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026050702, 'local', 'forum_ai');
    }

    if ($oldversion < 2026072800) {
        // Define field replyinlocked to be added to local_forum_ai_config.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field('replyinlocked', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'delayminutes');

        // Conditionally launch add field replyinlocked.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        if (get_config('local_forum_ai', 'default_replyinlocked') === false) {
            set_config('default_replyinlocked', 0, 'local_forum_ai');
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026072800, 'local', 'forum_ai');
    }

    if ($oldversion < 2026072803) {
        // Queue rows are now deleted after dispatch; purge legacy dispatched rows.
        $DB->delete_records('local_forum_ai_queue', ['processed' => 1]);

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026072803, 'local', 'forum_ai');
    }

    if ($oldversion < 2026073000) {
        // Define field postid to be added to local_forum_ai_pending.
        $table = new xmldb_table('local_forum_ai_pending');
        $field = new xmldb_field('postid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'parentpostid');

        // Conditionally launch add field postid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // The observer marker lookup runs on every forum post site-wide: index it.
        $index = new xmldb_index('postid', XMLDB_INDEX_NOTUNIQUE, ['postid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026073000, 'local', 'forum_ai');
    }

    if ($oldversion < 2026080401) {
        $globalreplyinlocked = get_config('local_forum_ai', 'default_replyinlocked');
        $globalreplyinlocked = ($globalreplyinlocked === false || $globalreplyinlocked === '') ? 0 : (int) $globalreplyinlocked;

        // Legacy rows stored the site default as an explicit forum value. Convert
        // those rows to "inherit" so future global changes reach untouched forums.
        $DB->set_field_select(
            'local_forum_ai_config',
            'replyinlocked',
            \local_forum_ai\utils::REPLY_IN_LOCKED_INHERIT,
            'replyinlocked = :replyinlocked',
            ['replyinlocked' => $globalreplyinlocked]
        );

        if (get_config('local_forum_ai', 'default_replyinlocked') === false) {
            set_config('default_replyinlocked', 0, 'local_forum_ai');
        }

        upgrade_plugin_savepoint(true, 2026080401, 'local', 'forum_ai');
    }

    if ($oldversion < 2026080600) {
        // Define field action_userid to be added to local_forum_ai_pending.
        // Approval/rejection used to overwrite creator_userid with the acting
        // user, destroying the originating student's identity; the acting user
        // is now recorded in its own column.
        $table = new xmldb_table('local_forum_ai_pending');
        $field = new xmldb_field('action_userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'creator_userid');

        // Conditionally launch add field action_userid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026080600, 'local', 'forum_ai');
    }

    if ($oldversion < 2026080700) {
        // The 2026072800 step created replyinlocked with default '0' while install.xml
        // declares REPLY_IN_LOCKED_INHERIT, so upgraded and freshly installed sites
        // disagreed on the meaning of a row inserted without the field. Align the
        // upgraded column with install.xml.
        $table = new xmldb_table('local_forum_ai_config');
        $field = new xmldb_field(
            'replyinlocked',
            XMLDB_TYPE_INTEGER,
            '1',
            null,
            XMLDB_NOTNULL,
            null,
            (string) \local_forum_ai\utils::REPLY_IN_LOCKED_INHERIT,
            'delayminutes'
        );

        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_default($table, $field);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026080700, 'local', 'forum_ai');
    }

    if ($oldversion < 2026093000) {
        // Automatic mode stored the grader as creator of the history rows. Move the grader to
        // action_userid and restore the originating student as creator.
        require_once($CFG->dirroot . '/local/forum_ai/locallib.php');
        local_forum_ai_repair_auto_mode_identities();

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026093000, 'local', 'forum_ai');
    }

    if ($oldversion < 2026100600) {
        // An empty allowed-roles list used to enable the AI for every role; it now denies every
        // role. Keep existing forums working by migrating empty lists to the student-archetype
        // roles, the same default the forum form offers. Rows with an explicit list are untouched.
        $studentroleids = array_keys($DB->get_records('role', ['archetype' => 'student'], 'id', 'id'));
        if ($studentroleids) {
            $DB->set_field_select(
                'local_forum_ai_config',
                'allowedroles',
                implode(',', $studentroleids),
                'allowedroles IS NULL OR ' . $DB->sql_compare_text('allowedroles') . ' = :empty',
                ['empty' => '']
            );
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026100600, 'local', 'forum_ai');
    }

    if ($oldversion < 2026101300) {
        // Tenant scoped defaults for the plugin settings (Moodle Workplace). No data is copied from the site settings.
        $table = new xmldb_table('local_forum_ai_tenant_config');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('tenantid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('value', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('tenantid_name_uniq', XMLDB_KEY_UNIQUE, ['tenantid', 'name']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026101300, 'local', 'forum_ai');
    }

    if ($oldversion < 2026101301) {
        // Allow tenant administrators to manage their tenant settings (only when Workplace is present).
        if (class_exists('\tool_tenant\manager')) {
            // The capability must exist before it can be assigned; core registers it only after this step.
            update_capabilities('local_forum_ai');
            \tool_tenant\manager::add_plugin_capabilities_to_tenant_admin_role('local_forum_ai');
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026101301, 'local', 'forum_ai');
    }

    if ($oldversion < 2026101302) {
        // The ai_failure message provider (db/messages.php) is registered by the plugin version change itself.
        upgrade_plugin_savepoint(true, 2026101302, 'local', 'forum_ai');
    }

    if ($oldversion < 2026101303) {
        // Moodle Workplace: hand the former site settings to the default tenant, so its users keep the configuration
        // they had; the other tenants start from the plugin defaults. Nothing is done on a plain Moodle LMS.
        \local_forum_ai\local\tenant_migration::migrate_site_data_to_default_tenant();

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026101303, 'local', 'forum_ai');
    }

    if ($oldversion < 2026101500) {
        // Pending approvals are now reminded to the approvers: remember when the last reminder went out.
        $table = new xmldb_table('local_forum_ai_pending');
        $field = new xmldb_field('timeremindered', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'approved_at');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // The non-editing teacher archetype now holds the approval capability by default. Roles that
        // already have a decision recorded for it at system level are left untouched.
        $systemid = context_system::instance()->id;
        foreach ($DB->get_records('role', ['archetype' => 'teacher'], '', 'id') as $role) {
            $decided = $DB->record_exists('role_capabilities', [
                'roleid' => $role->id,
                'capability' => 'local/forum_ai:approveresponses',
                'contextid' => $systemid,
            ]);
            if (!$decided) {
                assign_capability('local/forum_ai:approveresponses', CAP_ALLOW, $role->id, $systemid);
            }
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026101500, 'local', 'forum_ai');
    }

    if ($oldversion < 2026101600) {
        // Responding to (and grading) the opening post of each discussion is now on by default for
        // new forums. Move the stored global default from "off" to "on"; an unset value is seeded.
        // Per-forum rows in local_forum_ai_config are intentionally left untouched.
        $current = get_config('local_forum_ai', 'default_enablediainitconversation');
        if ($current === false || $current === '' || (int) $current === 0) {
            set_config('default_enablediainitconversation', 1, 'local_forum_ai');
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026101600, 'local', 'forum_ai');
    }

    if ($oldversion < 2026110600) {
        // The "Enabled" switch of the plugin is now kept by the Datacurso AI provider, which copied
        // the value of enableforumai into its own setting before this upgrade, so the old setting is removed.
        // Moodle Workplace: copy the site and tenant values into the provider first (never overwriting a value the
        // provider already holds), so a deliberately disabled switch is not lost when the provider did not copy it.
        \local_forum_ai\local\provider_switch_migration::migrate();
        unset_config('enableforumai', 'local_forum_ai');

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026110600, 'local', 'forum_ai');
    }

    if ($oldversion < 2026110902) {
        // Forum AI is now switched on and off, per tenant, only from the Datacurso AI provider. Copy the former
        // "Enable Forum AI" values (per tenant, and the site value) into the provider without overwriting a value the
        // provider already holds, then remove them. Nothing is done while the provider is missing.
        \local_forum_ai\local\provider_switch_migration::migrate();

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026110902, 'local', 'forum_ai');
    }

    if ($oldversion < 2026111201) {
        // Moodle Workplace: a site already on 1.1.3-wp or 1.1.4-wp (2026101300 to 2026110902) skipped the steps
        // 2026101500 and 2026101600 that 1.1.7 brings, because their version numbers are lower. Apply them again;
        // every change below is safe to repeat.
        $table = new xmldb_table('local_forum_ai_pending');
        $field = new xmldb_field('timeremindered', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'approved_at');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // The non-editing teacher archetype holds the approval capability by default. Roles that already have a
        // decision recorded for it at system level are left untouched.
        $systemid = context_system::instance()->id;
        foreach ($DB->get_records('role', ['archetype' => 'teacher'], '', 'id') as $role) {
            $decided = $DB->record_exists('role_capabilities', [
                'roleid' => $role->id,
                'capability' => 'local/forum_ai:approveresponses',
                'contextid' => $systemid,
            ]);
            if (!$decided) {
                assign_capability('local/forum_ai:approveresponses', CAP_ALLOW, $role->id, $systemid);
            }
        }

        // Responding to the opening post is on by default: move each tenant default from "off" to "on", as
        // 2026101600 does for the site default. Per-forum rows in local_forum_ai_config are left untouched.
        if ($dbman->table_exists('local_forum_ai_tenant_config')) {
            $rows = $DB->get_records('local_forum_ai_tenant_config', ['name' => 'default_enablediainitconversation']);
            foreach ($rows as $row) {
                if ($row->value === null || $row->value === '' || (int) $row->value === 0) {
                    $DB->update_record('local_forum_ai_tenant_config', (object) [
                        'id' => $row->id,
                        'value' => '1',
                        'timemodified' => time(),
                    ]);
                }
            }
        }

        // Forum_ai savepoint reached.
        upgrade_plugin_savepoint(true, 2026111201, 'local', 'forum_ai');
    }

    return true;
}
