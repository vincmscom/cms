<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

$reply = function ($status, $mess, $input = '') {
    nv_jsonOutput(['status' => $status, 'mess' => $mess, 'input' => $input]);
};

$config = $module_config[$module_name];
if (empty($config['report_on']) or !$nv_Request->isset_request('checkss', 'post')) {
    nv_error404();
}
csrf_check($nv_Request->get_string('checkss', 'post'), $module_name . '_report') or $reply('error', $nv_Lang->getGlobal('error_checkss'));

$captcha = nv_module_captcha($module_name);
$field = ['recaptcha' => 'g-recaptcha-response', 'turnstile' => 'cf-turnstile-response', 'captcha' => 'fcode'][$captcha] ?? '';
if ($field !== '' and !nv_capcha_txt($nv_Request->get_title($field, 'post', ''), $captcha)) {
    $reply('error', $nv_Lang->getGlobal($captcha == 'recaptcha' ? 'securitycodeincorrect1' : ($captcha == 'turnstile' ? 'securitycodeincorrect2' : 'securitycodeincorrect')), $captcha == 'captcha' ? 'fcode' : '');
}

$table = nv_weblinks_table($module_data, 'report');
$id = $nv_Request->get_int('id', 'post', 0);
$reason = $nv_Request->get_int('reason', 'post', 0);
$note = $nv_Request->get_title('note', 'post', '', 500);
in_array($reason, NV_WEBLINKS_REASONS, true) or $reply('error', $nv_Lang->getModule('error_reason'), 'reason');

$row = $db->query('SELECT id, catid, title FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE status = 1 AND id = ' . $id)->fetch();
(empty($row) or !isset($wl_cats[$row['catid']])) and $reply('error', $nv_Lang->getModule('error_link'));

$since = NV_CURRENTTIME - 86400;
$sth = $db->prepare('SELECT COUNT(*) AS total, SUM(id = ' . $id . ') AS same FROM ' . $table . ' WHERE ip = :ip AND addtime > ' . $since);
$sth->execute([':ip' => $client_info['ip']]);
$count = $sth->fetch();
$count['same'] > 0 and $reply('error', $nv_Lang->getModule('error_reported'));
$count['total'] >= (int) $config['report_limit'] and $reply('error', $nv_Lang->getModule('error_report_limit'));

$sth = $db->prepare('INSERT INTO ' . $table . ' (id, reason, note, ip, addtime) VALUES (' . $id . ', ' . $reason . ', :note, :ip, ' . NV_CURRENTTIME . ')');
$sth->execute([':note' => $note, ':ip' => $client_info['ip']]);

// Đếm theo IP để một người không tự đẩy liên kết lên mức cảnh báo
$num = (int) $db->query('SELECT COUNT(DISTINCT ip) FROM ' . $table . ' WHERE status = 0 AND id = ' . $id)->fetchColumn();
$db->query('UPDATE ' . nv_weblinks_table($module_data, 'rows') . ' SET reports = ' . min(60000, $num) . ' WHERE id = ' . $id);

// Mỗi liên kết chỉ giữ một thông báo quản trị
nv_delete_notification(NV_LANG_DATA, $module_name, 'report', $id);
nv_insert_notification($module_name, 'report', ['title' => $row['title'], 'num' => $num], $id, 0, $user_info['userid'] ?? 0, 1);
$nv_Cache->delMod($module_name);

$reply('success', $nv_Lang->getModule('report_thanks'));
