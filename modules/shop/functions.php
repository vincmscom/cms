<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_SYSTEM')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Shop;

// Module viết riêng cho VinCMS
if (!defined('VINCMS_VERSION')) {
    nv_error404();
}

define('NV_IS_MOD_SHOP', true);

// VinCMS lưu đệm danh sách tệp giao diện. Tệp của module chép lên sau khi bộ đệm đã tạo thì shop.js, shop.css
// không được nạp và form sẽ gửi kiểu thường. Phát hiện thì xóa bộ đệm để lần nạp này dò lại tệp.
if (!theme_file_exists('default/js/shop.js') and is_file(NV_ROOTDIR . '/themes/default/js/shop.js')) {
    $nv_Cache->delItem('sys', 'themefiles_' . NV_CACHE_PREFIX . '.cache');
    $themefilelist = [];
    if (!is_dir(NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_info['module_theme'])) {
        $module_info['template'] = 'default';
    }
}

$vs_config = Shop::config($module_name);
Shop::maintain($module_name);
Shop::cartMerge($module_name);
$vs_cats = Shop::cats($module_name);

// Định tuyến: /shop/chuyen-muc/ là trang chuyên mục, /shop/chuyen-muc/san-pham/ là chi tiết sản phẩm
$vs_catid = 0;
$vs_product_alias = '';
if ($op == 'main' and !empty($array_op)) {
    if (preg_match('/^page\-([0-9]+)$/', $array_op[0])) {
        // Phân trang của trang chính
    } else {
        foreach ($vs_cats as $_cat) {
            if ($_cat['alias'] === $array_op[0] and $_cat['status']) {
                $vs_catid = $_cat['id'];
                break;
            }
        }
        if (isset($array_op[1]) and !preg_match('/^page\-([0-9]+)$/', $array_op[1])) {
            $vs_product_alias = $array_op[1];
            $op = 'detail';
        } elseif (!$vs_catid and $array_op[0] !== 'p') {
            nv_error404();
        }
    }
} elseif ($op == 'detail') {
    $vs_product_alias = $array_op[2] ?? ($array_op[1] ?? '');
}
unset($_cat);

/**
 * Yêu cầu gửi bằng JavaScript (fetch) hay gửi form thường
 */
function vs_is_ajax(): bool
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
}

/**
 * Trả kết quả: JSON khi gửi bằng JavaScript; gửi form thường thì chuyển trang (thành công) hoặc lưu lỗi rồi quay lại
 */
function vs_respond(array $res, string $back = ''): void
{
    global $nv_Request, $module_name;

    if (vs_is_ajax()) {
        nv_jsonOutput($res);
    }
    $back = $back !== '' ? $back : ($res['redirect'] ?? ($_SERVER['HTTP_REFERER'] ?? Shop::url($module_name)));
    if (($res['status'] ?? '') !== 'success') {
        // Lỗi hiện ngay trên trang quay về
        $nv_Request->set_Session('shop_flash', json_encode(['type' => 'danger', 'mess' => $res['mess'] ?? 'Error'], JSON_UNESCAPED_UNICODE));
    } elseif (!empty($res['mess'])) {
        $nv_Request->set_Session('shop_flash', json_encode(['type' => 'success', 'mess' => $res['mess']], JSON_UNESCAPED_UNICODE));
    }
    $target = ($res['status'] ?? '') === 'success' && !empty($res['redirect']) ? $res['redirect'] : $back;
    // Chỉ chuyển về địa chỉ nội bộ. Địa chỉ ngoài (trang cổng thanh toán khi trình duyệt tắt JavaScript): về trang quay lại, ví dụ trang đơn có nút "Thanh toán ngay"
    $internal = fn ($u) => str_starts_with($u, NV_BASE_SITEURL) or str_starts_with($u, NV_MY_DOMAIN . NV_BASE_SITEURL);
    if (!$internal($target)) {
        $target = $internal($back) ? $back : Shop::url($module_name);
    }
    http_response_code(303);
    header('Location: ' . str_replace('&amp;', '&', $target));
    exit();
}

/**
 * Thông báo một lần (sau khi gửi form không có JavaScript)
 */
function vs_flash(): array
{
    global $nv_Request;

    $flash = $nv_Request->get_string('shop_flash', 'session', '');
    if ($flash === '') {
        return [];
    }
    $nv_Request->unset_request('shop_flash', 'session');

    return (array) json_decode($flash, true);
}

/**
 * Kiểm tra mã chống giả mạo của form ngoài site
 */
function vs_check_csrf(): bool
{
    global $nv_Request, $module_name;

    return csrf_check($nv_Request->get_title('checkss', 'post,get', ''), $module_name . '_shop');
}

/**
 * In trang
 */
function vs_output(string $contents): void
{
    include NV_ROOTDIR . '/includes/header.php';
    echo nv_site_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}

