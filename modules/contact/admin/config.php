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

$fields = [
    'form_title' => 'text',
    'form_intro' => 'area',
    'hotline' => 'area',
    'emails' => 'area',
    'office' => 'area',
    'worktime' => 'area',
    'support_title' => 'text',
    'support_intro' => 'area',
    'emergency' => 'text',
    'facebook' => 'url',
    'linkedin' => 'url',
    'youtube' => 'url',
    'zalo' => 'url',
    'consent' => 'area'
];

if ($nv_Request->isset_request('save', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $values = [];
    foreach ($fields as $name => $type) {
        if ($type === 'area') {
            $values[$name] = $nv_Request->get_textarea($name, '', NV_ALLOWED_HTML_TAGS, true);
        } else {
            $values[$name] = $nv_Request->get_title($name, 'post', '', 250);
        }
        if ($type === 'url' and $values[$name] !== '' and !preg_match('#^https?://#i', $values[$name])) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_url') . ' ' . ucfirst($name)]);
        }
    }
    $values['notify_mail'] = (int) $nv_Request->get_bool('notify_mail', 'post', false);

    $sth = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = :value WHERE config_name = :name AND lang = :lang AND module = :module');
    foreach ($values as $name => $value) {
        $sth->execute([':value' => $value, ':name' => $name, ':lang' => NV_LANG_DATA, ':module' => $module_name]);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Change config module', '', $admin_info['userid']);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'OK',
        'mess' => $nv_Lang->getGlobal('save_success'),
        'redirect' => nv_url_rewrite(NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=config', true)
    ]);
}

$page_title = $nv_Lang->getModule('config');
$data = $module_config[$module_name];
foreach ($fields as $name => $type) {
    if ($type === 'area') {
        $data[$name] = nv_br2nl($data[$name]);
    }
}

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('config.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('CHECKSS', csrf_create($csrf_key));
$tpl->assign('PAGE_URL', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=config');
$tpl->assign('FIELDS', $fields);
$tpl->assign('DATA', $data);
$contents = $tpl->fetch('config.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
