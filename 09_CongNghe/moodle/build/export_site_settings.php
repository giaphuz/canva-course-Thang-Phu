<?php
// Xuất phần cài đặt cấp site mà file .mbz không chứa ra JSON, để máy khác nạp lại bằng import_site_settings.php.
// Không xuất mật khẩu, token, khoá bí mật (lọc theo tên cài đặt).
//
//   php 09_CongNghe/moodle/build/export_site_settings.php [--out=09_CongNghe/moodle/build/site_settings.json]
//
// Gồm: theme và cài đặt theme (Boost, Boost Union: logo, màu, chân trang, favicon), menu trên cùng và menu người dùng,
// đăng nhập/đăng ký, cài đặt local_edtech, block_edtech, mod_customcert, block_xp, trường hồ sơ "vai trò",
// tên trang chủ, nhóm lộ trình của khoá, và các tệp ảnh của logo/favicon.

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->libdir . '/clilib.php');

[$opt] = cli_get_params(['out' => __DIR__ . '/site_settings.json', 'shortname' => 'CANVA-EDTECH-01']);
$course = $DB->get_record('course', ['shortname' => $opt['shortname']], '*', MUST_EXIST);

/** Tên cài đặt có thể là bí mật: không bao giờ xuất. */
function edtech_secret(string $name): bool {
    return (bool) preg_match('/pass|secret|token|apikey|api_key|privatekey|private_key|salt|smtp|clientid|client_id|webhook|license|vdocipher/i', $name);
}

/** Thay id khoá bằng chỗ giữ {{COURSEID}} để máy khác thay bằng id của mình. */
function edtech_course_placeholder($value, int $courseid) {
    if (!is_string($value)) {
        return $value;
    }
    return preg_replace('~(/course/view\.php\?id=)' . $courseid . '(?!\d)~', '$1{{COURSEID}}', $value);
}

$core = ['theme', 'custommenuitems', 'customusermenuitems', 'alternateloginurl', 'registerauth', 'authloginviaemail',
    'allowemailaddresses', 'autolang', 'auth', 'enablecompletion', 'enablebadges', 'defaulthomepage', 'lang', 'timezone',
    'forcetimezone', 'langmenu', 'navshowallcourses', 'frontpage', 'frontpageloggedin'];
$plugins = ['theme_boost', 'theme_boost_union', 'local_edtech', 'block_edtech', 'customcert', 'mod_customcert', 'block_xp',
    'block_completion_progress', 'mod_interactivevideo'];

$out = ['exported' => date('c'), 'moodle' => $CFG->release, 'course' => $course->shortname, 'core' => [], 'plugins' => [],
    'files' => [], 'profilefields' => [], 'groups' => [], 'site' => []];
$skipped = [];

foreach ($core as $name) {
    if (isset($CFG->config_php_settings[$name])) {
        continue; // Đặt trong config.php của máy này, không phải trong CSDL.
    }
    $v = get_config('core', $name);
    if ($v !== false) {
        $out['core'][$name] = edtech_course_placeholder($v, $course->id);
    }
}
foreach ($plugins as $plugin) {
    $conf = (array) get_config($plugin);
    unset($conf['version']);
    if (!$conf) {
        continue;
    }
    $vals = [];
    foreach ((array) $conf as $name => $v) {
        if ($name === 'version' || strpos($name, '_') === 0) {
            continue;
        }
        if (edtech_secret($name)) {
            $skipped[] = "$plugin/$name";
            continue;
        }
        $vals[$name] = edtech_course_placeholder($v, $course->id);
    }
    if ($plugin === 'local_edtech' && isset($vals['courseid'])) {
        $vals['courseid'] = '{{COURSEID}}';
    }
    ksort($vals);
    $out['plugins'][$plugin] = $vals;
}

// Tệp ảnh của cài đặt site (logo, favicon, ảnh nền đăng nhập ...).
$sysctx = context_system::instance();
$fs = get_file_storage();
foreach (['core_admin', 'theme_boost_union', 'theme_boost'] as $component) {
    foreach ($DB->get_records_select('files', "contextid = ? AND component = ? AND filename <> '.'", [$sysctx->id, $component],
            'filearea, itemid, filepath, filename') as $f) {
        $file = $fs->get_file_instance($f);
        $out['files'][] = ['component' => $component, 'filearea' => $f->filearea, 'itemid' => (int) $f->itemid,
            'filepath' => $f->filepath, 'filename' => $f->filename, 'mimetype' => $f->mimetype,
            'content' => base64_encode($file->get_content())];
    }
}

// Trường hồ sơ người dùng (vd "Bạn đăng ký với vai trò").
foreach ($DB->get_records('user_info_field', null, 'sortorder') as $field) {
    $cat = $DB->get_field('user_info_category', 'name', ['id' => $field->categoryid]);
    $rec = (array) $field;
    unset($rec['id'], $rec['categoryid']);
    $rec['categoryname'] = $cat;
    $out['profilefields'][] = $rec;
}

// Nhóm lộ trình của khoá (cũng có trong .mbz; giữ ở đây để nạp lại khi khoá dựng bằng cách khác).
foreach ($DB->get_records('groups', ['courseid' => $course->id], 'idnumber') as $g) {
    $out['groups'][] = ['idnumber' => $g->idnumber, 'name' => $g->name, 'description' => $g->description,
        'descriptionformat' => (int) $g->descriptionformat];
}

$site = get_site();
$out['site'] = ['fullname' => $site->fullname, 'shortname' => $site->shortname, 'summary' => $site->summary];

file_put_contents($opt['out'], json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
printf("Đã xuất %d cài đặt lõi, %d plugin, %d tệp, %d trường hồ sơ, %d nhóm → %s\n", count($out['core']), count($out['plugins']),
    count($out['files']), count($out['profilefields']), count($out['groups']), $opt['out']);
if ($skipped) {
    echo 'Bỏ qua (có thể là bí mật): ' . implode(', ', $skipped) . "\n";
}
