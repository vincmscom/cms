<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_ADMIN') or !defined('NV_IS_SPADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;

$page_title = $nv_Lang->getModule('config');

if ($nv_Request->isset_request('save', 'post')) {
    nv_album_check_token($csrf_key);

    $config = [];

    // Lựa chọn cố định, giá trị lạ thì về mặc định
    foreach ([
        'home_type' => [Albums::HOME_TYPES, 'cat'],
        'detail_type' => [Albums::DETAIL_TYPES, 'grid'],
        'slide_effect' => [Albums::EFFECTS, 'slide'],
        'default_view' => [Albums::VIEWS, 'grid']
    ] as $key => [$values, $default]) {
        $value = $nv_Request->get_title($key, 'post', '');
        $config[$key] = in_array($value, $values, true) ? $value : $default;
    }

    // Số nguyên trong khoảng cho phép
    foreach ([
        'home_album' => [0, 4294967295],
        'home_per_page' => [1, 200],
        'home_cat_num' => [1, 50],
        'home_cats_page' => [1, 50],
        'images_per_page' => [4, 200],
        'cat_per_page' => [1, 100],
        'related_num' => [0, 50],
        'slide_time' => [1, 60],
        'max_size' => [600, 6000],
        'thumb_size' => [150, 1200],
        'quality' => [40, 100],
        'slide_thumbs' => [0, 1],
        'alias_lower' => [0, 1],
        'show_banner' => [0, 1],
        'show_sidebar' => [0, 1],
        'allow_download' => [0, 1],
        'keep_original' => [0, 1]
    ] as $key => [$min, $max]) {
        $config[$key] = min($max, max($min, $nv_Request->get_int($key, 'post', 0)));
    }

    foreach (['banner_title', 'banner_intro', 'author'] as $key) {
        $config[$key] = $nv_Request->get_title($key, 'post', '', 150);
    }
    $config['audio'] = nv_album_audio($nv_Request->get_title('audio', 'post', '', 255));

    $stmt = $db->prepare('UPDATE ' . NV_ALBUM_TABLE . '_config SET config_value = :config_value WHERE config_name = :config_name');
    foreach ($config as $key => $value) {
        $stmt->bindValue(':config_name', $key, PDO::PARAM_STR);
        $stmt->bindValue(':config_value', (string) $value, PDO::PARAM_STR);
        $stmt->execute();
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'Change config', '', $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK', $nv_Lang->getGlobal('save_success'), ['refresh' => 1]);
}

$tpl = nv_album_tpl('config.tpl');
$tpl->assign('DATA', $album_config);
$tpl->assign('ALBUMS', $db->query('SELECT id, title, num_images FROM ' . NV_ALBUM_TABLE . '_rows WHERE status = 1 ORDER BY add_time DESC, id DESC LIMIT 1000')->fetchAll());
$contents = $tpl->fetch('config.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
