<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=config';

if ($nv_Request->isset_request('save', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $values = [
        'banner_title' => $nv_Request->get_title('banner_title', 'post', '', 190),
        'banner_intro' => $nv_Request->get_title('banner_intro', 'post', '', 250),
        'trust_value' => $nv_Request->get_title('trust_value', 'post', '', 20),
        'trust_label' => $nv_Request->get_title('trust_label', 'post', '', 50),
        'show_result' => min(2, $nv_Request->get_absint('show_result', 'post', 0)),
        'captcha_type' => $nv_Request->get_bool('use_captcha', 'post', false) ? 'captcha' : ''
    ];
    // Giữ nguyên reCaptcha, Turnstile nếu đã chọn ở cấu hình chung
    if ($values['captcha_type'] !== '' and !empty($module_config[$module_name]['captcha_type'])) {
        $values['captcha_type'] = $module_config[$module_name]['captcha_type'];
    }
    $sth = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = :value WHERE config_name = :name AND lang = :lang AND module = :module');
    foreach ($values as $name => $value) {
        $sth->execute([':value' => $value, ':name' => $name, ':lang' => NV_LANG_DATA, ':module' => $module_name]);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Change config module', '', $admin_info['userid']);
    $nv_Cache->delMod('settings');
    nv_jsonOutput(['status' => 'OK', 'mess' => $nv_Lang->getGlobal('save_success'), 'redirect' => nv_url_rewrite($page_url, true)]);
}

$page_title = $nv_Lang->getModule('config');
$contents = vote_tpl('config.tpl', $module_name, ['DATA' => $module_config[$module_name], 'PAGE_URL' => $page_url, 'CHECKSS' => csrf_create($csrf_key)]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
