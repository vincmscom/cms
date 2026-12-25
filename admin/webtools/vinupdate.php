<?php

/**
 * Cài bản cập nhật VinCMS
 */

if (!defined('NV_IS_FILE_WEBTOOLS') or !defined('NV_IS_GODADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/includes/core/vincms_update.php';

$page_title = $nv_Lang->getModule('checkupdate');
$back = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=checkupdate';

// Bật tắt việc báo tên miền và phiên bản về vincms.com
if ($nv_Request->isset_request('report', 'post') and csrf_check($nv_Request->get_string('checkss', 'post', ''), $admin_info['admin_id'] . '_' . $module_name . '_vinupdate')) {
    require_once NV_ROOTDIR . '/includes/core/vincms_report.php';
    $state = vincms_report_state();
    $state['off'] = $nv_Request->get_int('report', 'post', 0) ? 0 : 1;
    $state['next'] = 0;
    vincms_report_save($state);
    nv_redirect_location(str_replace('&amp;', '&', $back));
}

// Web do hệ thống tạo website quản lý thì hệ thống cập nhật, không tự cập nhật
if (is_file(NV_ROOTDIR . '/data/config/wbconnect.php') or !$nv_Request->isset_request('confirm', 'post') or !csrf_check($nv_Request->get_string('checkss', 'post', ''), $admin_info['admin_id'] . '_' . $module_name . '_vinupdate')) {
    nv_redirect_location(str_replace('&amp;', '&', $back));
}

set_time_limit(600);
$release = vincms_release_info();
$result = empty($release) ? ['error' => 'vup_err_download', 'detail' => '', 'backup' => ''] : vincms_update_apply($release);

if ($result['error'] === '') {
    nv_insert_logs(NV_LANG_DATA, $module_name, 'VinCMS update', VINCMS_VERSION . ' => ' . $release['version'], $admin_info['userid']);
    $message = $nv_Lang->getModule('vup_done', $release['version'], $result['backup']);
} else {
    $message = $nv_Lang->getModule($result['error']) . ($result['detail'] !== '' ? ': ' . nv_htmlspecialchars($result['detail']) : '');
    $result['backup'] !== '' and $message .= '<br>' . $nv_Lang->getModule('vup_restored', $result['backup']);
}
$contents = nv_theme_alert($page_title, $message . '<br><a href="' . $back . '">' . $nv_Lang->getGlobal('back') . '</a>', $result['error'] === '' ? 'success' : 'danger');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
