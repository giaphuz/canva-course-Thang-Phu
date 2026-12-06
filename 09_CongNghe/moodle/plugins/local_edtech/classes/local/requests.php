<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Đơn xin vào khoá: học viên gửi đơn, admin / giáo viên của khoá duyệt (từng người, hàng loạt hoặc bằng file Excel).
 *
 * Mỗi khoá có cài đặt nhận đơn riêng: bật/tắt, thời gian mở - đóng, số chỗ tối đa. Hết chỗ thì đơn vào danh sách chờ.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class requests {

    /** Đang chờ duyệt. */
    const PENDING = 0;
    /** Đã duyệt (đã ghi danh). */
    const APPROVED = 1;
    /** Bị từ chối. */
    const REJECTED = 2;
    /** Hết chỗ: chờ có chỗ. */
    const WAITLIST = 3;
    /** Học viên tự huỷ. */
    const CANCELLED = 4;

    /** Tên trạng thái. */
    const STATUS = [
        self::PENDING => 'Chờ duyệt',
        self::APPROVED => 'Đã duyệt',
        self::REJECTED => 'Từ chối',
        self::WAITLIST => 'Danh sách chờ',
        self::CANCELLED => 'Đã huỷ',
    ];

    /** Cách duyệt đơn của khoá. */
    const MODES = [
        'manual' => 'Duyệt tay',
        'auto' => 'Tự duyệt tất cả',
        'code' => 'Tự duyệt theo mã',
    ];

    /** "Bạn biết khoá qua đâu?" */
    const SOURCES = [
        'teacher' => 'Giáo viên giới thiệu',
        'post' => 'Bài đăng / Fanpage',
        'friend' => 'Bạn bè giới thiệu',
        'school' => 'Trường / CLB',
        'other' => 'Khác',
    ];

    // ------------------------------------------------------------------ cài đặt từng khoá

    /**
     * Cài đặt nhận đơn của khoá (giá trị mặc định nếu chưa có).
     *
     * @param int $courseid
     * @return \stdClass
     */
    public static function config(int $courseid): \stdClass {
        global $DB;
        $rec = $DB->get_record('local_edtech_coursecfg', ['courseid' => $courseid]);
        return $rec ?: (object) ['id' => 0, 'courseid' => $courseid, 'incatalog' => 0, 'acceptrequests' => 0,
            'timeopen' => 0, 'timeclose' => 0, 'maxstudents' => 0, 'isdemo' => 0, 'approvalmode' => 'manual', 'timemodified' => 0];
    }

    /**
     * Lưu cài đặt nhận đơn.
     *
     * @param int $courseid
     * @param array $values
     */
    public static function save_config(int $courseid, array $values): void {
        global $DB;
        $rec = $DB->get_record('local_edtech_coursecfg', ['courseid' => $courseid]);
        $fields = ['incatalog', 'acceptrequests', 'timeopen', 'timeclose', 'maxstudents', 'isdemo'];
        $data = $rec ?: (object) ['courseid' => $courseid, 'incatalog' => 1, 'acceptrequests' => 1, 'timeopen' => 0,
            'timeclose' => 0, 'maxstudents' => 0, 'isdemo' => 0];
        foreach ($fields as $f) {
            if (array_key_exists($f, $values)) {
                $data->$f = max(0, (int) $values[$f]);
            }
        }
        if (array_key_exists('approvalmode', $values)) {
            $data->approvalmode = array_key_exists((string) $values['approvalmode'], self::MODES) ? (string) $values['approvalmode'] : 'manual';
        } else if (empty($data->approvalmode)) {
            $data->approvalmode = 'manual';
        }
        $data->timemodified = time();
        if ($rec) {
            $DB->update_record('local_edtech_coursecfg', $data);
        } else {
            $DB->insert_record('local_edtech_coursecfg', $data);
        }
    }

    /**
     * Tình trạng nhận đơn lúc này: open, notyet, ended, off.
     *
     * @param \stdClass $cfg
     * @return string
     */
    public static function window(\stdClass $cfg): string {
        $now = time();
        if (empty($cfg->acceptrequests)) {
            return 'off';
        }
        if ($cfg->timeopen && $now < $cfg->timeopen) {
            return 'notyet';
        }
        if ($cfg->timeclose && $now > $cfg->timeclose) {
            return 'ended';
        }
        return 'open';
    }

    /**
     * Số học viên đang học trong khoá.
     *
     * @param int $courseid
     * @return int
     */
    public static function count_students(int $courseid): int {
        global $DB;
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        $role = $DB->get_field('role', 'id', ['shortname' => 'student']);
        if (!$context || !$role) {
            return 0;
        }
        return (int) $DB->count_records_sql(
            "SELECT COUNT(DISTINCT ue.userid)
               FROM {user_enrolments} ue
               JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = :courseid
               JOIN {role_assignments} ra ON ra.userid = ue.userid AND ra.contextid = :ctx AND ra.roleid = :role
               JOIN {user} u ON u.id = ue.userid AND u.deleted = 0
              WHERE ue.status = 0", ['courseid' => $courseid, 'ctx' => $context->id, 'role' => $role]);
    }

    /**
     * Khoá còn chỗ không?
     *
     * @param \stdClass $cfg
     * @return bool
     */
    public static function has_seat(\stdClass $cfg): bool {
        return empty($cfg->maxstudents) || self::count_students((int) $cfg->courseid) < (int) $cfg->maxstudents;
    }

    /**
     * Các khoá hiện ở mục "Các khoá của CLB": khoá chính trước, rồi đến khoá khác theo tên.
     *
     * @return array of {course, cfg}
     */
    public static function catalog(): array {
        global $DB;
        $rows = $DB->get_records_sql(
            "SELECT c.id, c.fullname, c.shortname, c.summary, c.summaryformat, c.visible, c.category, c.sortorder
               FROM {course} c
               JOIN {local_edtech_coursecfg} g ON g.courseid = c.id
              WHERE g.incatalog = 1 AND c.id <> :site
           ORDER BY c.fullname", ['site' => SITEID]);
        $main = util::courseid();
        $out = [];
        foreach ($rows as $c) {
            if (!$c->visible && !has_capability('moodle/course:viewhiddencourses', \context_course::instance($c->id))) {
                continue;
            }
            $out[] = ['course' => $c, 'cfg' => self::config((int) $c->id)];
        }
        usort($out, fn($a, $b) => ((int) ($b['course']->id == $main)) <=> ((int) ($a['course']->id == $main)));
        return $out;
    }

    // ------------------------------------------------------------------ phía học viên

    /**
     * Đơn gần nhất (còn hiệu lực) của người này cho khoá.
     *
     * @param int $userid
     * @param int $courseid
     * @return \stdClass|null
     */
    public static function latest(int $userid, int $courseid): ?\stdClass {
        global $DB;
        $recs = $DB->get_records('local_edtech_request', ['userid' => $userid, 'courseid' => $courseid], 'timecreated DESC, id DESC', '*', 0, 1);
        return $recs ? reset($recs) : null;
    }

    // ------------------------------------------------------------------ mã lớp

    /** Chuẩn hoá mã: viết hoa, bỏ dấu cách và ký tự lạ (giữ chữ, số, gạch). */
    public static function normalize_code(string $code): string {
        $code = \core_text::strtoupper(trim($code));
        $code = preg_replace('/[^\p{L}\p{N}_-]+/u', '', $code);
        return \core_text::substr((string) $code, 0, 40);
    }

    /** Số đơn đã dùng mã này (chờ, danh sách chờ, đã duyệt). */
    public static function code_uses(\stdClass $rec): int {
        global $DB;
        [$in, $params] = $DB->get_in_or_equal([self::PENDING, self::WAITLIST, self::APPROVED], SQL_PARAMS_NAMED);
        return (int) $DB->count_records_select('local_edtech_request', "courseid = :cid AND code = :code AND status $in",
            ['cid' => $rec->courseid, 'code' => $rec->code] + $params);
    }

    /**
     * Mã đang dùng được của khoá (đúng mã, chưa tắt); null nếu không có.
     *
     * @return \stdClass|null
     */
    public static function find_code(int $courseid, string $code): ?\stdClass {
        global $DB;
        $code = self::normalize_code($code);
        if ($code === '') {
            return null;
        }
        $rec = $DB->get_record('local_edtech_regcode', ['courseid' => $courseid, 'code' => $code, 'disabled' => 0]);
        return $rec ?: null;
    }

    /** Mã còn lượt dùng không. */
    public static function code_usable(\stdClass $rec): bool {
        return empty($rec->maxuses) || self::code_uses($rec) < (int) $rec->maxuses;
    }

    /**
     * Mọi mã của khoá, kèm số lượt dùng và số đơn đang chờ.
     *
     * @return array of \stdClass (id, code, label, maxuses, disabled, uses, pending)
     */
    public static function codes(int $courseid): array {
        global $DB;
        $out = [];
        foreach ($DB->get_records('local_edtech_regcode', ['courseid' => $courseid], 'timecreated ASC, id ASC') as $r) {
            $r->uses = self::code_uses($r);
            $r->pending = (int) $DB->count_records_select('local_edtech_request', 'courseid = ? AND code = ? AND status IN (?, ?)',
                [$courseid, $r->code, self::PENDING, self::WAITLIST]);
            $out[(int) $r->id] = $r;
        }
        return $out;
    }

    /**
     * Thêm mã lớp (để trống mã thì tự sinh).
     *
     * @return array{ok: bool, message: string}
     */
    public static function add_code(int $courseid, string $code, string $label, int $maxuses): array {
        global $DB;
        $code = self::normalize_code($code);
        if ($code === '') {
            do {
                $code = \core_text::strtoupper(random_string(3)) . random_int(100, 999);
            } while ($DB->record_exists('local_edtech_regcode', ['courseid' => $courseid, 'code' => $code]));
        }
        if ($DB->record_exists('local_edtech_regcode', ['courseid' => $courseid, 'code' => $code])) {
            return ['ok' => false, 'message' => "Mã {$code} đã có trong khoá này."];
        }
        $DB->insert_record('local_edtech_regcode', (object) ['courseid' => $courseid, 'code' => $code,
            'label' => \core_text::substr(trim($label), 0, 100), 'maxuses' => max(0, $maxuses), 'disabled' => 0, 'timecreated' => time()]);
        return ['ok' => true, 'message' => "Đã tạo mã {$code}."];
    }

    /** Bật / tắt một mã. */
    public static function toggle_code(int $courseid, int $id): void {
        global $DB;
        $rec = $DB->get_record('local_edtech_regcode', ['id' => $id, 'courseid' => $courseid]);
        if ($rec) {
            $DB->set_field('local_edtech_regcode', 'disabled', $rec->disabled ? 0 : 1, ['id' => $id]);
        }
    }

    /** Xoá một mã (đơn đã dùng mã vẫn giữ chữ mã để lọc). */
    public static function delete_code(int $courseid, int $id): void {
        global $DB;
        $DB->delete_records('local_edtech_regcode', ['id' => $id, 'courseid' => $courseid]);
    }

    /**
     * Ghi danh học viên của một đơn rồi báo đã duyệt.
     *
     * @param \stdClass $req
     * @param int $byuserid người duyệt (0 nếu hệ thống tự duyệt)
     * @param bool $auto
     * @return bool false nếu khoá không ghi danh được
     */
    protected static function enrol_request(\stdClass $req, int $byuserid, bool $auto = false): bool {
        global $DB;
        $instance = self::manual_instance((int) $req->courseid);
        $plugin = enrol_get_plugin('manual');
        $role = $DB->get_field('role', 'id', ['shortname' => 'student']);
        if (!$instance || !$plugin || !$role) {
            return false;
        }
        $plugin->enrol_user($instance, (int) $req->userid, $role);
        $DB->update_record('local_edtech_request', (object) ['id' => $req->id, 'status' => self::APPROVED,
            'decidedby' => $byuserid, 'auto' => $auto ? 1 : 0, 'reason' => '', 'timemodified' => time()]);
        self::notify_student($req, true, '');
        return true;
    }

    /**
     * Đơn này có được hệ thống tự duyệt không (theo cách duyệt của khoá, mã lớp, thời hạn và số chỗ).
     */
    protected static function try_auto(\stdClass $req, \stdClass $cfg, ?\stdClass $code): bool {
        $mode = $cfg->approvalmode ?? 'manual';
        $ok = $mode === 'auto' || ($mode === 'code' && $code && self::code_usable($code));
        if (!$ok || self::window($cfg) !== 'open' || !self::has_seat($cfg)) {
            return false;
        }
        return self::enrol_request($req, 0, true);
    }

    /**
     * Tình trạng của người này với khoá: enrolled, pending, waitlist, rejected, none.
     *
     * @param int $userid
     * @param int $courseid
     * @return array{state: string, request: ?\stdClass}
     */
    public static function user_state(int $userid, int $courseid): array {
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        if ($context && (is_enrolled($context, $userid, '', true) || self::can_approve($courseid, $userid))) {
            return ['state' => 'enrolled', 'request' => null];
        }
        $req = self::latest($userid, $courseid);
        $map = [self::PENDING => 'pending', self::WAITLIST => 'waitlist', self::REJECTED => 'rejected'];
        return ['state' => $req && isset($map[(int) $req->status]) ? $map[(int) $req->status] : 'none', 'request' => $req];
    }

    /**
     * Gửi đơn (hoặc sửa ghi chú của đơn đang chờ).
     *
     * @param int $userid
     * @param int $courseid
     * @param string $source
     * @param string $note
     * @param bool $notify báo người duyệt
     * @return array{ok: bool, message: string}
     */
    public static function submit(int $userid, int $courseid, string $source, string $note, bool $notify = true, string $code = ''): array {
        global $DB;
        $source = array_key_exists($source, self::SOURCES) ? $source : '';
        $note = \core_text::substr(trim(preg_replace('/\s+/u', ' ', $note)), 0, 500);
        $cfg = self::config($courseid);
        if (!$DB->record_exists('course', ['id' => $courseid]) || !$cfg->id) {
            return ['ok' => false, 'message' => 'Khoá này không nhận đơn.'];
        }
        $state = self::user_state($userid, $courseid);
        if ($state['state'] === 'enrolled') {
            return ['ok' => false, 'message' => 'Bạn đã ở trong khoá này rồi.'];
        }
        $code = self::normalize_code($code);
        $coderec = null;
        if ($code !== '') {
            $coderec = self::find_code($courseid, $code);
            if (!$coderec) {
                return ['ok' => false, 'message' => 'Mã lớp không đúng. Bạn kiểm tra lại, hoặc để trống ô mã nếu chưa có.'];
            }
            if (!self::code_usable($coderec)) {
                return ['ok' => false, 'message' => 'Mã lớp này đã dùng hết lượt. Bạn liên hệ người phát mã nhé.'];
            }
        }
        if (in_array($state['state'], ['pending', 'waitlist'], true)) {
            $req = $state['request'];
            $req->source = $source;
            $req->note = $note;
            $req->code = $code;
            $req->timemodified = time();
            $DB->update_record('local_edtech_request', $req);
            if (self::try_auto($req, $cfg, $coderec)) {
                return ['ok' => true, 'message' => 'Mã hợp lệ, bạn đã vào khoá. Chúc bạn học vui!'];
            }
            return ['ok' => true, 'message' => 'Đã cập nhật đơn của bạn.'];
        }
        $window = self::window($cfg);
        if ($window !== 'open') {
            $msg = ['off' => 'Khoá đang tạm đóng nhận đơn.', 'notyet' => 'Khoá chưa mở nhận đơn.', 'ended' => 'Khoá đã hết hạn nhận đơn.'];
            return ['ok' => false, 'message' => $msg[$window]];
        }
        $now = time();
        $status = self::has_seat($cfg) ? self::PENDING : self::WAITLIST;
        $req = (object) ['userid' => $userid, 'courseid' => $courseid, 'source' => $source, 'note' => $note, 'code' => $code,
            'status' => $status, 'decidedby' => 0, 'auto' => 0, 'reason' => '', 'timecreated' => $now, 'timemodified' => $now];
        $req->id = $DB->insert_record('local_edtech_request', $req);
        if (self::try_auto($req, $cfg, $coderec)) {
            return ['ok' => true, 'message' => 'Bạn đã vào khoá. Chúc bạn học vui!'];
        }
        if ($notify) {
            self::notify_approvers($req);
        }
        return ['ok' => true, 'message' => $status === self::WAITLIST
            ? 'Khoá đã đủ chỗ, đơn của bạn đang ở danh sách chờ.'
            : ((($cfg->approvalmode ?? 'manual') === 'code' && !$coderec)
                ? 'Đã gửi đơn. Khoá này tự duyệt khi có mã lớp; chưa có mã thì bạn chờ người duyệt nhé.'
                : 'Đã gửi đơn. Bạn sẽ nhận thông báo khi được duyệt.')];
    }

    /**
     * Học viên tự huỷ đơn đang chờ.
     *
     * @param int $userid
     * @param int $requestid
     * @return bool
     */
    public static function cancel(int $userid, int $requestid): bool {
        global $DB;
        $req = $DB->get_record('local_edtech_request', ['id' => $requestid, 'userid' => $userid]);
        if (!$req || !in_array((int) $req->status, [self::PENDING, self::WAITLIST], true)) {
            return false;
        }
        $DB->update_record('local_edtech_request', (object) ['id' => $req->id, 'status' => self::CANCELLED, 'timemodified' => time()]);
        return true;
    }

    // ------------------------------------------------------------------ phía người duyệt

    /**
     * Người này duyệt được đơn của khoá không (admin, hoặc giáo viên của khoá).
     *
     * @param int $courseid
     * @param int|null $userid
     * @return bool
     */
    public static function can_approve(int $courseid, ?int $userid = null): bool {
        global $USER;
        $userid = $userid ?? (int) $USER->id;
        if (is_siteadmin($userid)) {
            return true;
        }
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        return $context && has_capability('local/edtech:approverequests', $context, $userid);
    }

    /**
     * Các khoá người này duyệt được (id => tên).
     *
     * @param int|null $userid
     * @return array
     */
    public static function approver_courses(?int $userid = null): array {
        global $DB, $USER;
        $userid = $userid ?? (int) $USER->id;
        $out = [];
        $rows = $DB->get_records_sql(
            "SELECT c.id, c.fullname FROM {course} c
              WHERE c.id <> :site AND (c.id IN (SELECT courseid FROM {local_edtech_coursecfg})
                    OR c.id IN (SELECT courseid FROM {local_edtech_request}))
           ORDER BY c.fullname", ['site' => SITEID]);
        foreach ($rows as $c) {
            if (self::can_approve((int) $c->id, $userid)) {
                $out[(int) $c->id] = format_string($c->fullname, true, ['context' => \context_course::instance((int) $c->id)]);
            }
        }
        return $out;
    }

    /**
     * Tìm đơn theo bộ lọc, chỉ trong các khoá người xem duyệt được.
     *
     * @param array $f courseid, status (-1 = tất cả), q, source
     * @param array $courseids khoá người xem duyệt được
     * @return array
     */
    public static function search(array $f, array $courseids): array {
        global $DB;
        if (!$courseids) {
            return [];
        }
        $where = [];
        $params = [];
        if (!empty($f['courseid']) && in_array((int) $f['courseid'], $courseids, true)) {
            $where[] = 'r.courseid = :courseid';
            $params['courseid'] = (int) $f['courseid'];
        } else {
            [$in, $inparams] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
            $where[] = 'r.courseid ' . $in;
            $params += $inparams;
        }
        if (isset($f['status']) && (int) $f['status'] >= 0) {
            $where[] = 'r.status = :status';
            $params['status'] = (int) $f['status'];
        }
        if (!empty($f['source'])) {
            $where[] = 'r.source = :source';
            $params['source'] = (string) $f['source'];
        }
        if (!empty($f['code'])) {
            $where[] = 'r.code = :code';
            $params['code'] = self::normalize_code((string) $f['code']);
        }
        $q = trim((string) ($f['q'] ?? ''));
        if ($q !== '') {
            $like = [];
            foreach (['u.firstname', 'u.lastname', 'u.email', 'r.note', 'r.code',
                    $DB->sql_concat('u.lastname', "' '", 'u.firstname'), $DB->sql_concat('u.firstname', "' '", 'u.lastname')] as $i => $col) {
                $like[] = $DB->sql_like($col, ':q' . $i, false, false);
                $params['q' . $i] = '%' . $DB->sql_like_escape($q) . '%';
            }
            $where[] = '(' . implode(' OR ', $like) . ')';
        }
        return $DB->get_records_sql(
            "SELECT r.*, u.firstname, u.lastname, u.email, c.fullname AS coursename
               FROM {local_edtech_request} r
               JOIN {user} u ON u.id = r.userid AND u.deleted = 0
               JOIN {course} c ON c.id = r.courseid
              WHERE " . implode(' AND ', $where) . "
           ORDER BY r.status = 0 DESC, r.timecreated ASC, r.id ASC", $params);
    }

    /**
     * Số đơn đang chờ trong các khoá người này duyệt được.
     *
     * @param array $courseids
     * @return int
     */
    public static function count_pending(array $courseids): int {
        global $DB;
        if (!$courseids) {
            return 0;
        }
        [$in, $params] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED);
        return (int) $DB->count_records_select('local_edtech_request', "status = 0 AND courseid $in", $params);
    }

    /**
     * Duyệt các đơn: ghi danh vào khoá; khoá hết chỗ thì chuyển đơn sang danh sách chờ.
     *
     * @param array $ids
     * @param int $byuserid
     * @return array{approved: int, waitlist: int, skipped: int}
     */
    public static function approve(array $ids, int $byuserid): array {
        global $DB;
        $res = ['approved' => 0, 'waitlist' => 0, 'skipped' => 0];
        foreach (self::load($ids) as $req) {
            if (!in_array((int) $req->status, [self::PENDING, self::WAITLIST, self::REJECTED], true)
                    || !self::can_approve((int) $req->courseid, $byuserid)
                    || !$DB->record_exists('user', ['id' => $req->userid, 'deleted' => 0])) {
                $res['skipped']++;
                continue;
            }
            $cfg = self::config((int) $req->courseid);
            if (!self::has_seat($cfg)) {
                if ((int) $req->status !== self::WAITLIST) {
                    $DB->update_record('local_edtech_request', (object) ['id' => $req->id, 'status' => self::WAITLIST,
                        'decidedby' => $byuserid, 'timemodified' => time()]);
                }
                $res['waitlist']++;
                continue;
            }
            if (!self::enrol_request($req, $byuserid)) {
                $res['skipped']++;
                continue;
            }
            $res['approved']++;
        }
        return $res;
    }

    /**
     * Từ chối các đơn.
     *
     * @param array $ids
     * @param int $byuserid
     * @param string $reason
     * @return array{rejected: int, skipped: int}
     */
    public static function reject(array $ids, int $byuserid, string $reason = ''): array {
        global $DB;
        $reason = \core_text::substr(trim($reason), 0, 250);
        $res = ['rejected' => 0, 'skipped' => 0];
        foreach (self::load($ids) as $req) {
            if (!in_array((int) $req->status, [self::PENDING, self::WAITLIST], true) || !self::can_approve((int) $req->courseid, $byuserid)) {
                $res['skipped']++;
                continue;
            }
            $DB->update_record('local_edtech_request', (object) ['id' => $req->id, 'status' => self::REJECTED,
                'decidedby' => $byuserid, 'reason' => $reason, 'timemodified' => time()]);
            $res['rejected']++;
            self::notify_student($req, false, $reason);
        }
        return $res;
    }

    /**
     * Đọc các đơn theo id.
     *
     * @param array $ids
     * @return array
     */
    protected static function load(array $ids): array {
        global $DB;
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (!$ids) {
            return [];
        }
        [$in, $params] = $DB->get_in_or_equal($ids);
        return $DB->get_records_select('local_edtech_request', "id $in", $params, 'timecreated ASC, id ASC');
    }

    /**
     * Phương thức ghi danh thủ công của khoá (tạo nếu chưa có).
     *
     * @param int $courseid
     * @return \stdClass|null
     */
    public static function manual_instance(int $courseid): ?\stdClass {
        global $DB;
        $instance = $DB->get_record('enrol', ['courseid' => $courseid, 'enrol' => 'manual'], '*', IGNORE_MULTIPLE);
        if (!$instance) {
            $plugin = enrol_get_plugin('manual');
            $course = $DB->get_record('course', ['id' => $courseid]);
            if (!$plugin || !$course) {
                return null;
            }
            $id = $plugin->add_default_instance($course);
            $instance = $id ? $DB->get_record('enrol', ['id' => $id]) : null;
        }
        return $instance ?: null;
    }

    // ------------------------------------------------------------------ Excel

    /**
     * Tải danh sách đơn về dạng .xlsx (cột "Duyệt" để trống cho người duyệt điền).
     *
     * @param array $rows kết quả search()
     * @param string $filename
     */
    public static function export_xlsx(array $rows, string $filename): void {
        global $CFG;
        require_once($CFG->libdir . '/excellib.class.php');
        $book = new \MoodleExcelWorkbook($filename);
        $sheet = $book->add_worksheet('Don vao khoa');
        $head = $book->add_format(['bold' => 1, 'bg_color' => '#00C4CC', 'color' => '#06222A', 'border' => 1, 'text_wrap' => 1]);
        $hint = $book->add_format(['italic' => 1, 'color' => '#6F6F6F']);
        $decide = $book->add_format(['bg_color' => '#FFF6D6', 'border' => 1, 'bold' => 1]);
        $sheet->write_string(0, 0, 'Điền cột "Duyệt": CÓ để duyệt, KHÔNG để từ chối, để trống thì bỏ qua. '
            . 'Cột "Lời nhắn" (tuỳ chọn) gửi kèm khi từ chối. Không sửa cột "Mã đơn". Lưu file rồi tải lên lại ở trang Đơn vào khoá.', $hint);
        $cols = ['Mã đơn', 'Duyệt', 'Lời nhắn', 'Họ tên', 'Gmail', 'Khoá', 'Biết khoá qua', 'Ghi chú', 'Ngày gửi', 'Trạng thái', 'Mã lớp'];
        $widths = [9, 10, 24, 24, 30, 34, 20, 40, 17, 14, 14];
        foreach ($cols as $i => $c) {
            $sheet->write_string(2, $i, $c, $head);
            $sheet->set_column($i, $i, $widths[$i]);
        }
        $r = 3;
        foreach ($rows as $row) {
            $sheet->write_number($r, 0, (int) $row->id);
            $sheet->write_blank($r, 1, $decide);
            $sheet->write_blank($r, 2);
            $sheet->write_string($r, 3, trim($row->lastname . ' ' . $row->firstname));
            $sheet->write_string($r, 4, (string) $row->email);
            $sheet->write_string($r, 5, format_string($row->coursename));
            $sheet->write_string($r, 6, self::SOURCES[$row->source] ?? '');
            $sheet->write_string($r, 7, (string) $row->note);
            $sheet->write_string($r, 8, userdate((int) $row->timecreated, '%d/%m/%Y %H:%M'));
            $sheet->write_string($r, 9, self::STATUS[(int) $row->status] ?? '');
            $sheet->write_string($r, 10, (string) ($row->code ?? ''));
            $r++;
        }
        $book->close();
    }

    /**
     * Đọc file Excel (.xlsx) hoặc .csv đã điền cột "Duyệt".
     *
     * @param string $path
     * @return array{rows: array, error: string} rows: [id => ['decision' => approve|reject, 'reason' => string]]
     */
    public static function parse_decisions(string $path): array {
        // Chọn bộ đọc theo đuôi tệp: Moodle bỏ bộ đọc .xls (Excel cũ) khỏi thư viện nên không "tự đoán loại tệp" được.
        $readers = ['xlsx' => 'Xlsx', 'csv' => 'Csv', 'ods' => 'Ods'];
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!isset($readers[$ext])) {
            return ['rows' => [], 'error' => 'Chỉ nhận tệp Excel (.xlsx), .csv hoặc .ods.'];
        }
        try {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($readers[$ext]);
            $reader->setReadDataOnly(true);
            $book = $reader->load($path);
        } catch (\Throwable $e) {
            return ['rows' => [], 'error' => 'Không đọc được file. Hãy lưu dạng Excel (.xlsx) rồi tải lên lại.'];
        }
        $data = $book->getActiveSheet()->toArray(null, true, false, false);
        $norm = fn($v) => \core_text::strtolower(trim(preg_replace('/\s+/u', ' ', (string) $v)));
        $hrow = -1;
        $cid = $cdec = $creason = -1;
        foreach ($data as $i => $row) {
            foreach ($row as $j => $cell) {
                $t = $norm($cell);
                if ($t === 'mã đơn') {
                    $cid = $j;
                } else if ($t === 'duyệt') {
                    $cdec = $j;
                } else if ($t === 'lời nhắn') {
                    $creason = $j;
                }
            }
            if ($cid >= 0 && $cdec >= 0) {
                $hrow = $i;
                break;
            }
            $cid = $cdec = $creason = -1;
        }
        if ($hrow < 0) {
            return ['rows' => [], 'error' => 'File thiếu cột "Mã đơn" hoặc "Duyệt". Hãy dùng file tải về từ trang Đơn vào khoá.'];
        }
        $yes = ['có', 'co', 'c', 'x', '1', 'yes', 'y', 'ok', 'duyệt', 'duyet', 'đồng ý'];
        $no = ['không', 'khong', 'k', '0', 'no', 'n', 'từ chối', 'tu choi'];
        $out = [];
        foreach (array_slice($data, $hrow + 1) as $row) {
            $id = (int) ($row[$cid] ?? 0);
            $d = $norm($row[$cdec] ?? '');
            if ($id <= 0 || $d === '') {
                continue;
            }
            if (in_array($d, $yes, true)) {
                $out[$id] = ['decision' => 'approve', 'reason' => ''];
            } else if (in_array($d, $no, true)) {
                $out[$id] = ['decision' => 'reject', 'reason' => $creason >= 0 ? trim((string) ($row[$creason] ?? '')) : ''];
            }
        }
        return ['rows' => $out, 'error' => ''];
    }

    // ------------------------------------------------------------------ thông báo

    /**
     * Báo người duyệt (admin + giáo viên của khoá) có đơn mới.
     *
     * @param \stdClass $req
     */
    public static function notify_approvers(\stdClass $req): void {
        global $DB;
        $user = \core_user::get_user($req->userid);
        $course = $DB->get_record('course', ['id' => $req->courseid], 'id, fullname');
        if (!$user || !$course) {
            return;
        }
        $to = [];
        foreach (get_admins() as $a) {
            $to[$a->id] = $a;
        }
        $context = \context_course::instance($course->id);
        foreach (get_enrolled_users($context, 'local/edtech:approverequests', 0, 'u.*') as $t) {
            $to[$t->id] = $t;
        }
        $url = new \moodle_url('/local/edtech/requests.php', ['courseid' => $course->id]);
        $note = trim((string) $req->note);
        $text = fullname($user) . ' (' . $user->email . ') xin vào khoá "' . format_string($course->fullname) . '"'
            . ($note !== '' ? '. Ghi chú: ' . $note : '')
            . (trim((string) ($req->code ?? '')) !== '' ? '. Mã lớp: ' . $req->code : '') . '.';
        foreach ($to as $u) {
            self::send($u, 'courserequest', 'Đơn vào khoá mới: ' . fullname($user), $text, $url, 'Duyệt đơn vào khoá');
        }
    }

    /**
     * Báo học viên kết quả duyệt.
     *
     * @param \stdClass $req
     * @param bool $approved
     * @param string $reason
     */
    protected static function notify_student(\stdClass $req, bool $approved, string $reason): void {
        global $DB;
        $user = \core_user::get_user($req->userid);
        $course = $DB->get_record('course', ['id' => $req->courseid], 'id, fullname');
        if (!$user || !$course) {
            return;
        }
        $name = format_string($course->fullname);
        if ($approved) {
            $url = new \moodle_url('/course/view.php', ['id' => $course->id]);
            self::send($user, 'requestdecision', 'Bạn đã được duyệt vào khoá ' . $name,
                'Chào ' . $user->firstname . ', đơn vào khoá "' . $name . '" của bạn đã được duyệt. Vào học ngay nhé!', $url, 'Vào học');
        } else {
            $url = new \moodle_url('/local/edtech/tongquan.php', [], 'cac-khoa');
            self::send($user, 'requestdecision', 'Đơn vào khoá ' . $name . ' chưa được duyệt',
                'Chào ' . $user->firstname . ', đơn vào khoá "' . $name . '" của bạn chưa được duyệt lần này.'
                . ($reason !== '' ? ' Lời nhắn: ' . $reason : ''), $url, 'Xem các khoá');
        }
    }

    /**
     * Gửi một thông báo Moodle (trong web + email theo cài đặt của người nhận).
     */
    protected static function send(\stdClass $to, string $name, string $subject, string $text, \moodle_url $url, string $urlname): void {
        $m = new \core\message\message();
        $m->component = 'local_edtech';
        $m->name = $name;
        $m->userfrom = \core_user::get_noreply_user();
        $m->userto = $to;
        $m->subject = $subject;
        $m->fullmessage = $text . "\n\n" . $url->out(false);
        $m->fullmessageformat = FORMAT_PLAIN;
        $m->fullmessagehtml = '<p>' . s($text) . '</p><p><a href="' . $url->out() . '">' . s($urlname) . '</a></p>';
        $m->smallmessage = $subject;
        $m->notification = 1;
        $m->contexturl = $url->out(false);
        $m->contexturlname = $urlname;
        try {
            message_send($m);
        } catch (\Throwable $e) {
            debugging('local_edtech: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }
}
