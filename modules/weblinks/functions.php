<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_SYSTEM')) {
    exit('Stop!!!');
}

define('NV_IS_MOD_WEBLINKS', true);

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

nv_weblinks_upgrade($module_data, $module_name);

$wl_base = nv_weblinks_url($module_name);
$wl_cats = [];
foreach (nv_weblinks_visible_cats($module_data, $module_name) as $_id => $_cat) {
    $_cat['link'] = nv_weblinks_url($module_name, $_cat['alias']);
    $wl_cats[$_id] = nv_weblinks_cat_style($_cat);
}
$per_page = max(1, (int) ($module_config[$module_name]['per_page'] ?? 12));
$page = 1;
$catid = 0;
$id = 0;

/**
 * Đọc page-N ở cuối địa chỉ, sai dạng thì trả 404
 */
$wl_page = function ($value) {
    if (!preg_match('/^page\-([0-9]{1,6})$/', (string) $value, $m) or $m[1] < 2) {
        nv_error404();
    }

    return (int) $m[1];
};

if ($op == 'main' and !empty($array_op)) {
    foreach ($wl_cats as $_id => $_cat) {
        if ($_cat['alias'] === $array_op[0]) {
            $catid = $_id;
            break;
        }
    }
    if (!$catid) {
        isset($array_op[1]) and nv_error404();
        $page = $wl_page($array_op[0]);
    } elseif (isset($array_op[2])) {
        nv_error404();
    } elseif (!isset($array_op[1])) {
        $op = 'viewcat';
    } elseif (str_starts_with($array_op[1], 'page-')) {
        $op = 'viewcat';
        $page = $wl_page($array_op[1]);
    } elseif (preg_match('/^.+\-([0-9]+)$/', $array_op[1], $m)) {
        $op = 'detail';
        $id = (int) $m[1];
    } else {
        nv_error404();
    }
} elseif ($op == 'go') {
    // $array_op[0] là chính tên hàm 'go'
    $id = (int) ($array_op[1] ?? 0);
}

// Menu chuyên mục cho giao diện ngoài site
foreach ($wl_cats as $_id => $_cat) {
    if ($_cat['parentid'] == 0) {
        $_sub = [];
        foreach ($wl_cats as $_sid => $_scat) {
            $_scat['parentid'] == $_id and $_sub[] = [$_scat['title'], $_scat['link'], (int) ($_sid == $catid)];
        }
        $nv_vertical_menu[] = [$_cat['title'], $_cat['link'], (int) ($_id == $catid), 'submenu' => $_sub];
    }
}
unset($_id, $_cat, $_sid, $_scat, $_sub);

// Tự kiểm tra link sau khi đã trả trang cho khách, tối đa 10 phút một đợt
if (in_array($op, ['main', 'viewcat', 'detail'], true) and !empty($module_config[$module_name]['check_auto']) and (function_exists('fastcgi_finish_request') or function_exists('litespeed_finish_request'))) {
    $_stamp = NV_ROOTDIR . '/' . NV_DATADIR . '/weblinks_check_' . NV_LANG_DATA . '_' . $module_data . '.time';
    if (!is_file($_stamp) or NV_CURRENTTIME - filemtime($_stamp) >= 600) {
        @touch($_stamp);
        $_days = (int) $module_config[$module_name]['check_days'];
        register_shutdown_function(function () use ($module_data, $_days) {
            session_write_close();
            function_exists('fastcgi_finish_request') ? fastcgi_finish_request() : litespeed_finish_request();
            nv_weblinks_check_batch($module_data, $_days, 3, 15);
        });
    }
}
