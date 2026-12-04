<?php
// Nạp lại cài đặt cấp site từ site_settings.json (do export_site_settings.php tạo). Chạy lại nhiều lần được.
//
//   php 09_CongNghe/moodle/build/import_site_settings.php [--in=09_CongNghe/moodle/build/site_settings.json]
//
// Plugin chưa cài trên máy này: bỏ qua phần cài đặt của plugin đó và báo cảnh báo.
// {{COURSEID}} trong cài đặt được thay bằng id khoá (tìm theo shortname ghi trong file JSON) trên máy này.

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/group/lib.php');

[$opt] = cli_get_params(['in' => __DIR__ . '/site_settings.json']);
$data = json_decode((string) file_get_contents($opt['in']), true);
if (!$data) {
    cli_error('Không đọc được ' . $opt['in']);
}
\core\session\manager::set_user(get_admin());

$courseid = (int) $DB->get_field('course', 'id', ['shortname' => $data['course']]);
if (!$courseid) {
    cli_problem("Cảnh báo: chưa có khoá '{$data['course']}'. Các link tới khoá và nhóm lộ trình sẽ bị bỏ qua; khôi phục khoá rồi chạy lại.");
}
$fill = fn($v) => is_string($v) && $courseid ? str_replace('{{COURSEID}}', (string) $courseid, $v) : $v;
$installed = fn(string $component) => core_component::get_component_directory($component) !== null
    && get_config($component, 'version') !== false;
// Tên lưu cài đặt khác tên plugin.
$owner = ['customcert' => 'mod_customcert'];

// 1. Cài đặt lõi.
$n = 0;
foreach ($data['core'] as $name => $value) {
    if (isset($CFG->config_php_settings[$name])) {
        continue; // config.php của máy này ghi đè, không đổi.
    }
    if ($name === 'theme' && !$installed('theme_' . $value)) {
        cli_problem("Cảnh báo: chưa cài theme_$value, giữ theme hiện tại.");
        continue;
    }
    if ($name === 'auth') {
        // Chỉ bật các cách đăng nhập có trên máy này.
        $value = implode(',', array_filter(explode(',', $value), fn($a) => $a !== '' && $installed('auth_' . $a)));
    }
    if (is_string($value) && strpos($value, '{{COURSEID}}') !== false && !$courseid) {
        continue;
    }
    set_config($name, $fill($value));
    $n++;
}
echo "• Cài đặt lõi: $n\n";

// 2. Cài đặt plugin.
foreach ($data['plugins'] as $plugin => $values) {
    if (!$installed($owner[$plugin] ?? $plugin)) {
        cli_problem("Cảnh báo: chưa cài $plugin, bỏ qua " . count($values) . ' cài đặt (xem PLUGINS.md).');
        continue;
    }
    foreach ($values as $name => $value) {
        if ($value === '{{COURSEID}}' && !$courseid) {
            continue;
        }
        set_config($name, $fill($value), $plugin);
    }
    echo "• $plugin: " . count($values) . " cài đặt\n";
}

// 3. Tệp ảnh (logo, favicon, ...).
$sysctx = context_system::instance();
$fs = get_file_storage();
$areas = [];
foreach ($data['files'] as $f) {
    if ($f['component'] !== 'core_admin' && !$installed($f['component'])) {
        continue;
    }
    $key = $f['component'] . '/' . $f['filearea'];
    if (!isset($areas[$key])) {
        $fs->delete_area_files($sysctx->id, $f['component'], $f['filearea']);
        $areas[$key] = true;
    }
    $fs->create_file_from_string(['contextid' => $sysctx->id, 'component' => $f['component'], 'filearea' => $f['filearea'],
        'itemid' => $f['itemid'], 'filepath' => $f['filepath'], 'filename' => $f['filename'], 'mimetype' => $f['mimetype']],
        base64_decode($f['content']));
}
echo '• Tệp: ' . count($data['files']) . "\n";

// 4. Trường hồ sơ người dùng.
foreach ($data['profilefields'] as $field) {
    $catid = $DB->get_field('user_info_category', 'id', ['name' => $field['categoryname']]);
    if (!$catid) {
        $catid = $DB->insert_record('user_info_category', (object) ['name' => $field['categoryname'],
            'sortorder' => $DB->count_records('user_info_category') + 1]);
    }
    $rec = $field;
    unset($rec['categoryname']);
    $rec['categoryid'] = $catid;
    if ($id = $DB->get_field('user_info_field', 'id', ['shortname' => $field['shortname']])) {
        $rec['id'] = $id;
        $DB->update_record('user_info_field', (object) $rec);
    } else {
        $DB->insert_record('user_info_field', (object) $rec);
    }
}
echo '• Trường hồ sơ: ' . count($data['profilefields']) . "\n";

// 5. Nhóm lộ trình của khoá.
if ($courseid) {
    foreach ($data['groups'] as $g) {
        if ($g['idnumber'] !== '' && $DB->record_exists('groups', ['courseid' => $courseid, 'idnumber' => $g['idnumber']])) {
            continue;
        }
        if ($DB->record_exists('groups', ['courseid' => $courseid, 'name' => $g['name']])) {
            continue;
        }
        groups_create_group((object) ($g + ['courseid' => $courseid]));
    }
    echo '• Nhóm: ' . count($data['groups']) . "\n";
}

// 6. Tên trang chủ.
$site = (object) ['id' => SITEID, 'fullname' => $data['site']['fullname'], 'shortname' => $data['site']['shortname'],
    'summary' => $data['site']['summary']];
$DB->update_record('course', $site);

theme_reset_all_caches();
purge_caches();
echo "Xong. Đã nạp cài đặt site từ {$opt['in']}" . ($courseid ? " (khoá id $courseid)" : '') . ".\n";
