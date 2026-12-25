<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_HOME')) {
    exit('Stop!!!');
}

// Module chỉ có một trang, địa chỉ con đều không tồn tại
empty($array_op) or nv_error404();

$page_url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA;
if (!$home and $global_config['site_home_module'] == $module_name) {
    // Đang là trang chủ của site thì chỉ dùng một địa chỉ
    nv_redirect_location($page_url);
}
$canonicalUrl = getCanonicalUrl($page_url . ($home ? '' : '&amp;' . NV_NAME_VARIABLE . '=' . $module_name));

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = $module_info['description'] ?? '';

// Hàm main không xuất nội dung, trang chủ do các block đặt trong giao diện tạo nên
include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme('');
include NV_ROOTDIR . '/includes/footer.php';
