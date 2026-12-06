<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Nâng cấp CSDL của local_edtech.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Nâng cấp.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_edtech_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026120500) {
        // Bảng mã "Giữ tôi đăng nhập".
        $table = new xmldb_table('local_edtech_remember');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('tokenhash', XMLDB_TYPE_CHAR, '64', null, XMLDB_NOTNULL, null, null);
        $table->add_field('expires', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_index('usertoken', XMLDB_INDEX_NOTUNIQUE, ['userid', 'tokenhash']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026120500, 'local', 'edtech');
    }
    if ($oldversion < 2026120600) {
        // Thẻ ôn tập có thêm nguồn (q: quiz, v: câu hỏi trong video) để mã câu hỏi của hai nơi không trùng nhau.
        $table = new xmldb_table('local_edtech_srs');
        $field = new xmldb_field('source', XMLDB_TYPE_CHAR, '1', null, XMLDB_NOTNULL, null, 'q', 'questionid');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $old = new xmldb_index('userquestion', XMLDB_INDEX_UNIQUE, ['userid', 'questionid']);
        if ($dbman->index_exists($table, $old)) {
            $dbman->drop_index($table, $old);
        }
        $new = new xmldb_index('usersrcquestion', XMLDB_INDEX_UNIQUE, ['userid', 'source', 'questionid']);
        if (!$dbman->index_exists($table, $new)) {
            $dbman->add_index($table, $new);
        }
        upgrade_plugin_savepoint(true, 2026120600, 'local', 'edtech');
    }
    return true;
}
