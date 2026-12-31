<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_MOD_SHOP')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Shop;

// Sản phẩm yêu thích: dành cho thành viên, lưu theo tài khoản
$page_title = $nv_Lang->getModule('wishlist_title');
$wish_url = Shop::url($module_name, Shop::op($module_name, 'wishlist'));
$array_mod_title[] = ['catid' => 0, 'title' => $page_title, 'link' => Shop::link($module_name, Shop::op($module_name, 'wishlist'))];

/**
 * Trang đăng nhập rồi quay lại địa chỉ đang xem
 */
function vs_wish_login_link(string $back): string
{
    return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=users&amp;' . NV_OP_VARIABLE . '=login&amp;nv_redirect=' . nv_redirect_encrypt(str_starts_with($back, 'http') ? $back : NV_MY_DOMAIN . $back);
}

// Bấm nút trái tim: thêm, bỏ hoặc đảo trạng thái
$action = $nv_Request->get_title('action', 'post', '');
if (in_array($action, ['toggle', 'add', 'remove'], true)) {
    $pid = $nv_Request->get_absint('product_id', 'post', 0);
    $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    $back = (str_starts_with($referer, NV_MY_DOMAIN . NV_BASE_SITEURL) or str_starts_with($referer, NV_BASE_SITEURL)) ? $referer : $wish_url;
    $res = ['status' => 'error', 'mess' => ''];
    if (!vs_check_csrf()) {
        $res['mess'] = $nv_Lang->getGlobal('error_checkss');
    } elseif (!defined('NV_IS_USER')) {
        $res['mess'] = $nv_Lang->getModule('wish_login');
        $res['login'] = str_replace('&amp;', '&', vs_wish_login_link($back));
    } else {
        $product = $pid ? Shop::product($module_name, $pid) : [];
        // Sản phẩm đã ngừng bán vẫn bỏ khỏi danh sách được
        if (empty($product) and $action !== 'remove') {
            $res['mess'] = $nv_Lang->getModule('err_product_missing');
        } else {
            try {
                $on = Shop::wishSet($module_name, (int) $user_info['userid'], $pid, $action === 'toggle' ? null : $action === 'add');
                $res = [
                    'status' => 'success',
                    'wished' => $on,
                    'id' => $pid,
                    'count' => count(Shop::wishIds($module_name)),
                    'mess' => $nv_Lang->getModule($on ? 'wish_added' : 'wish_removed', $product['title'] ?? '')
                ];
            } catch (RuntimeException $e) {
                $res['mess'] = $e->getMessage();
            }
        }
    }
    // Gửi form thường (tắt JavaScript): khách chưa đăng nhập thì sang trang đăng nhập
    if (!vs_is_ajax() and !empty($res['login'])) {
        $nv_Request->set_Session('shop_flash', json_encode(['type' => 'warning', 'mess' => $res['mess']], JSON_UNESCAPED_UNICODE));
        nv_redirect_location($res['login']);
    }
    $res['status'] === 'success' && $res['redirect'] = $back;
    vs_respond($res, $back);
}

$products = [];
if (defined('NV_IS_USER')) {
    $ids = array_keys(Shop::wishIds($module_name));
    if (!empty($ids)) {
        // Giữ thứ tự mới thêm trước; sản phẩm đã ẩn hoặc xóa không hiện
        $products = vs_with_member_price(Shop::products($module_name, 'p.id IN (' . implode(',', $ids) . ')', [], 'FIELD(p.id, ' . implode(',', $ids) . ')', Shop::WISH_MAX));
    }
}

$contents = vs_theme('wishlist.tpl', [
    'PRODUCTS' => $products,
    'LOGIN_LINK' => vs_wish_login_link($wish_url)
], 'wishlist');

vs_output($contents);
