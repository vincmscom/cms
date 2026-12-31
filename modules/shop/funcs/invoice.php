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

/*
 * Hóa đơn và biên lai bản in. Nút "Tải hóa đơn PDF" mở trang này và gọi hộp thoại in của trình duyệt,
 * khách chọn "Lưu thành PDF" để có tệp PDF.
 */
$order = Shop::order($module_name, 0, $nv_Request->get_title('code', 'get', ''));
if (!Shop::canView($order, $nv_Request->get_title('t', 'get', ''))) {
    nv_error404();
}
$order = Shop::syncPayment($module_name, $order);

$tpl = Shop::tpl($module_name, 'invoice.tpl');
$tpl->assign('ORDER', $order);
$tpl->assign('ITEMS', Shop::items($module_name, $order['id']));
$tpl->assign('CONFIG', $vs_config);
$tpl->assign('SITE_NAME', $global_config['site_name']);
$tpl->assign('ORDER_LINK', Shop::orderLink($module_name, $order));
$tpl->assign('CSS', NV_STATIC_URL . 'themes/default/css/shop.css?v=' . filemtime(NV_ROOTDIR . '/themes/default/css/shop.css'));
$tpl->assign('JS', NV_STATIC_URL . 'themes/default/js/shop.js?v=' . filemtime(NV_ROOTDIR . '/themes/default/js/shop.js'));
$tpl->assign('DATE', nv_date('d/m/Y H:i', $order['add_time']));

header('X-Robots-Tag: noindex');
echo $tpl->fetch('invoice.tpl');
exit();
