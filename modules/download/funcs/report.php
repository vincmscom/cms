<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

if (!$nv_Request->isset_request('fid', 'post')) {
    nv_redirect_location(nv_url_rewrite(str_replace('&amp;', '&', $dl_base . 'main'), true));
}
$reply = function ($status, $mess) {
    nv_jsonOutput(['status' => $status, 'mess' => $mess]);
};

if (!csrf_check($nv_Request->get_string('checkss', 'post'), $module_name . '_report', NV_CHECK_SESSION, 43200)) {
    $reply('error', $nv_Lang->getGlobal('error_checkss'));
}
// Chấm sao: ai cũng được chấm, mỗi thành viên hoặc mỗi IP giữ một điểm cho một tài nguyên
if ($nv_Request->get_title('action', 'post', '') == 'rate') {
    $rid = $nv_Request->get_int('fid', 'post', 0);
    $score = $nv_Request->get_int('score', 'post', 0);
    $row = $db->query('SELECT id, catid FROM ' . nv_download_table($module_data, 'rows') . ' WHERE status = 1 AND id = ' . $rid)->fetch();
    if (empty($row) or !isset($dl_cats[$row['catid']]) or $score < 1 or $score > 5) {
        $reply('error', $nv_Lang->getModule('report_error'));
    }
    $userid = defined('NV_IS_USER') ? (int) $user_info['userid'] : 0;
    $rating = nv_download_table($module_data, 'rating');
    $sth = $db->prepare('REPLACE INTO ' . $rating . ' (id, userid, ip, score, addtime) VALUES (' . $rid . ', ' . $userid . ', :ip, ' . $score . ', ' . NV_CURRENTTIME . ')');
    $sth->execute([':ip' => $userid ? '' : NV_CLIENT_IP]);
    $sum = $db->query('SELECT COUNT(*) num, SUM(score) total FROM ' . $rating . ' WHERE id = ' . $rid)->fetch();
    $db->query('UPDATE ' . nv_download_table($module_data, 'rows') . ' SET rating_num = ' . (int) $sum['num'] . ', rating_total = ' . (int) $sum['total'] . ' WHERE id = ' . $rid);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('rating_saved'), 'score' => number_format($sum['total'] / $sum['num'], 1), 'num' => (int) $sum['num']]);
}
if (!nv_capcha_txt($nv_Request->get_title('fcode', 'post', ''))) {
    $reply('error', $nv_Lang->getGlobal('securitycodeincorrect'));
}
$fid = $nv_Request->get_int('fid', 'post', 0);
$reason = $nv_Request->get_int('reason', 'post', 0);
$note = $nv_Request->get_title('note', 'post', '', 500);
in_array($reason, NV_DOWNLOAD_REASONS, true) or $reply('error', $nv_Lang->getModule('report_error'));

$file = $db->query('SELECT f.fid, f.id, f.title, r.title AS item_title, r.catid FROM ' . nv_download_table($module_data, 'files') . ' f INNER JOIN ' . nv_download_table($module_data, 'rows') . ' r ON r.id = f.id WHERE r.status = 1 AND f.fid = ' . $fid)->fetch();
if (empty($file) or !isset($dl_cats[$file['catid']])) {
    $reply('error', $nv_Lang->getModule('report_error'));
}

$table = nv_download_table($module_data, 'report');
// Đang chờ xử lý rồi thì không ghi thêm
$sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE status = 0 AND fid = ' . $fid . ' AND ip = :ip');
$sth->execute([':ip' => NV_CLIENT_IP]);
if ($sth->fetchColumn()) {
    $reply('success', $nv_Lang->getModule('report_success'));
}
// Mỗi địa chỉ IP tối đa 5 báo lỗi một giờ
$sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE ip = :ip AND addtime > ' . (NV_CURRENTTIME - 3600));
$sth->execute([':ip' => NV_CLIENT_IP]);
if ($sth->fetchColumn() >= 5) {
    $reply('error', $nv_Lang->getModule('report_limit'));
}

$userid = defined('NV_IS_USER') ? (int) $user_info['userid'] : 0;
$sth = $db->prepare('INSERT INTO ' . $table . ' (id, fid, userid, ip, reason, note, addtime) VALUES (' . (int) $file['id'] . ', ' . $fid . ', ' . $userid . ', :ip, ' . $reason . ', :note, ' . NV_CURRENTTIME . ')');
$sth->execute([':ip' => NV_CLIENT_IP, ':note' => $note]);
nv_insert_notification($module_name, 'report_new', ['title' => $file['item_title'], 'file' => $file['title']], (int) $db->lastInsertId());

$reply('success', $nv_Lang->getModule('report_success'));
