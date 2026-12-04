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

    if ($oldversion < 2026120509) {
        // Xác nhận Gmail: trường hồ sơ ẩn, tài khoản cũ coi như đã xác nhận, chứng nhận chỉ mở khi đã xác nhận.
        \local_edtech\local\verify::ensure_field();
        \local_edtech\local\verify::backfill();
        $courseid = \local_edtech\local\util::courseid();
        if ($DB->record_exists('course', ['id' => $courseid])) {
            \local_edtech\local\verify::gate_certificates($courseid);
        }
        upgrade_plugin_savepoint(true, 2026120509, 'local', 'edtech');
    }
    return true;
}
