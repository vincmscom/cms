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

$page_title = $nv_Lang->getModule('setting');
$groups = $db->query('SELECT bid, title FROM ' . $video_table . '_block_cat ORDER BY weight ASC')->fetchAll(PDO::FETCH_KEY_PAIR);

if ($nv_Request->isset_request('save', 'post')) {
    nv_video_check_csrf();

    $config = [];
    $config['home_type'] = $nv_Request->get_title('home_type', 'post', 'cat') == 'all' ? 'all' : 'cat';
    $config['home_group'] = $nv_Request->get_absint('home_group', 'post', 0);
    !isset($groups[$config['home_group']]) && $config['home_group'] = 0;
    $config['per_page'] = min(60, max(1, $nv_Request->get_absint('per_page', 'post', 12)));
    $config['per_line'] = min(4, max(2, $nv_Request->get_absint('per_line', 'post', 3)));
    $config['related_num'] = min(30, $nv_Request->get_absint('related_num', 'post', 6));
    foreach (['autoplay', 'show_views', 'socialbutton', 'alias_lower', 'show_interact', 'allow_download', 'show_channel'] as $key) {
        $config[$key] = $nv_Request->get_int($key, 'post', 0) ? 1 : 0;
    }

    $config['default_view'] = $nv_Request->get_title('default_view', 'post', '') == 'list' ? 'list' : 'grid';
    $config['channel_name'] = $nv_Request->get_title('channel_name', 'post', '', 100);
    $config['channel_image'] = nv_video_upload_path($nv_Request->get_string('channel_image', 'post', ''));

    $stmt = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . " SET config_value = :config_value WHERE lang = '" . NV_LANG_DATA . "' AND module = :module_name AND config_name = :config_name");
    foreach ($config as $name => $value) {
        $stmt->bindValue(':config_value', (string) $value, PDO::PARAM_STR);
        $stmt->bindValue(':module_name', $module_name, PDO::PARAM_STR);
        $stmt->bindValue(':config_name', $name, PDO::PARAM_STR);
        $stmt->execute();
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'video_setting', '', $admin_info['userid']);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success'),
        'refresh' => 1
    ]);
}

$video_config['channel_image'] !== '' && $video_config['channel_image'] = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $video_config['channel_image'];

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('setting.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('FORM_ACTION', str_replace('&', '&amp;', $video_admin_url) . '&amp;' . NV_OP_VARIABLE . '=setting');
$tpl->assign('CHECKSS', csrf_create($video_csrf));
$tpl->assign('DATA', $video_config);
$tpl->assign('GROUPS', $groups);
$tpl->assign('UPLOAD_DIR', NV_UPLOADS_DIR . '/' . $module_upload);
$tpl->assign('NUM_SUB', nv_number_format((float) $db->query('SELECT COUNT(*) FROM ' . $video_table . "_user WHERE type = 'sub'")->fetchColumn()));

$contents = $tpl->fetch('setting.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
