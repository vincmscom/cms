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

use NukeViet\Module\shop\Shared\CarrierApiInterface;
use NukeViet\Module\shop\Shared\Payment;
use NukeViet\Module\shop\Shared\Shipment;
use NukeViet\Module\shop\Shared\Shipping;
use NukeViet\Module\shop\Shared\Shop;

$id = $nv_Request->get_absint('id', 'get,post', 0);
$order = $id ? Shop::order($module_name, $id) : [];
empty($order) && nv_redirect_location($vs_admin_url);
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=order&id=' . $id;
$order = Shop::syncPayment($module_name, $order);

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    if (!vs_admin_check_csrf()) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    $note = nv_substr($nv_Request->get_title('note', 'post', ''), 0, 255);
    $aid = (int) $admin_info['admin_id'];
    try {
        switch ($action) {
            case 'processing':
                in_array(Shop::PROCESSING, Shop::FLOW[$order['status']], true) || throw new RuntimeException($nv_Lang->getModule('err_flow'));
                Shop::setStatus($module_name, $order, Shop::PROCESSING, $note !== '' ? $note : $nv_Lang->getModule('log_processing'), $aid);
                break;
            case 'shipping':
                in_array(Shop::SHIPPING, Shop::FLOW[$order['status']], true) || throw new RuntimeException($nv_Lang->getModule('err_flow'));
                $tracking = nv_substr($nv_Request->get_title('tracking_code', 'post', ''), 0, 50);
                // Đơn vị vận chuyển có API thì tự tạo vận đơn
                $tracking === '' && $tracking = Shipping::createShipment($module_name, $order, Shop::items($module_name, $order['id']));
                Shop::setStatus($module_name, $order, Shop::SHIPPING, ($note !== '' ? $note : $nv_Lang->getModule('log_shipping')) . ($tracking !== '' ? ' (' . $tracking . ')' : ''), $aid, ['tracking_code' => $tracking]);
                break;
            case 'completed':
                in_array(Shop::COMPLETED, Shop::FLOW[$order['status']], true) || throw new RuntimeException($nv_Lang->getModule('err_flow'));
                Shop::setStatus($module_name, $order, Shop::COMPLETED, $note !== '' ? $note : $nv_Lang->getModule('log_completed'), $aid);
                break;
            case 'mark_paid':
                // Chuyển khoản thủ công: quản trị đã kiểm tra tài khoản ngân hàng
                $order['status'] == Shop::PENDING || throw new RuntimeException($nv_Lang->getModule('err_flow'));
                Shop::markPaid($module_name, $order, $aid);
                break;
            case 'cancel':
                ($order['status'] == Shop::PENDING or $order['is_cod']) || throw new RuntimeException($nv_Lang->getModule('err_flow'));
                if (!Payment::of($module_name, $order['pay_method'])->cancel($module_name, $order)) {
                    Shop::syncPayment($module_name, $order);
                    throw new RuntimeException($nv_Lang->getModule('err_already_paid'));
                }
                // Vận đơn bên hãng chưa lấy hàng thì hủy luôn
                if (($sh = Shipment::ofOrder($module_name, $id, true)) and $sh['phase'] === 'pending' and ($c = Shipping::carrier($module_name, $sh['carrier'])) instanceof CarrierApiInterface) {
                    $c->cancel($sh['code']);
                    Shipment::update($module_name, $sh, 'cancel', 'cancelled');
                }
                Shop::setStatus($module_name, $order, Shop::CANCELLED, $nv_Lang->getModule('log_admin_cancel') . ($note !== '' ? ': ' . $note : ''), $aid, ['cancel_reason' => $note]);
                break;
            case 'refund':
                in_array(Shop::REFUNDED, Shop::FLOW[$order['status']], true) || throw new RuntimeException($nv_Lang->getModule('err_flow'));
                $note === '' && throw new RuntimeException($nv_Lang->getModule('err_refund_reason'));
                // Đơn đã giao: quản trị đánh dấu nếu khách đã gửi trả hàng về kho
                Shop::refund($module_name, $order, $note, $aid, $order['status'] == Shop::COMPLETED && $nv_Request->get_int('restock', 'post', 0) == 1);
                break;
            case 'ship_refresh':
            case 'ship_cancel':
            case 'ship_print':
                // Vận đơn của hãng có API: hỏi trạng thái, hủy, in nhãn
                $sh = Shipment::ofOrder($module_name, $id, true);
                $c = $sh ? Shipping::carrier($module_name, $sh['carrier']) : null;
                ($c instanceof CarrierApiInterface) || throw new RuntimeException($nv_Lang->getModule('err_no_shipment'));
                if ($action === 'ship_print') {
                    nv_redirect_location($c->printUrl([$sh['code']], $nv_Request->get_title('size', 'post', 'A5')));
                }
                if ($action === 'ship_cancel') {
                    $sh['phase'] === 'pending' || throw new RuntimeException($nv_Lang->getModule('err_ship_cancel'));
                    $c->cancel($sh['code']);
                    Shipment::update($module_name, $sh, 'cancel', 'cancelled');
                    // Đơn quay về "đang xử lý" để tạo vận đơn khác hoặc giao bằng cách khác
                    $order = Shop::order($module_name, $id);
                    $order['status'] === Shop::SHIPPING && $db->query('UPDATE ' . $vs_table . "_orders SET status = '" . Shop::PROCESSING . "', tracking_code = '', edit_time = " . NV_CURRENTTIME . ' WHERE id = ' . $id);
                    Shop::log($module_name, $id, Shop::PROCESSING, $nv_Lang->getModule('log_ship_cancel', $sh['code']), $aid);
                } else {
                    [$st, $phase] = $c->track($sh['code']);
                    $st !== '' && Shipment::update($module_name, $sh, $st, $phase);
                }
                break;
            case 'tracking':
                $db->prepare('UPDATE ' . $vs_table . '_orders SET tracking_code = :c, edit_time = ' . NV_CURRENTTIME . ' WHERE id = ' . $id)->execute([':c' => nv_substr($nv_Request->get_title('tracking_code', 'post', ''), 0, 50)]);
                break;
            case 'admin_note':
                $db->prepare('UPDATE ' . $vs_table . '_orders SET admin_note = :n WHERE id = ' . $id)->execute([':n' => nv_substr($nv_Request->get_textarea('admin_note', '', ''), 0, 5000)]);
                break;
            case 'resend':
                Shop::mail($module_name, $order, $order['status'] == Shop::PENDING ? 'new' : $order['status']);
                break;
            default:
                throw new RuntimeException('Unknown action');
        }
        nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_order_' . $action, $order['code'], $admin_info['userid']);
        vs_admin_redirect($self, $nv_Lang->getGlobal('save_success'));
    } catch (Throwable $e) {
        vs_admin_redirect($self, $e->getMessage(), 'danger');
    }
}

$query = ['code' => $order['code']] + ($order['userid'] ? [] : ['t' => $order['token']]);

$page_title = $nv_Lang->getModule('order_title', $order['code']);
$tpl = vs_admin_tpl('order.tpl');
$tpl->assign('ORDER', $order);
$tpl->assign('ADDON_HTML', \NukeViet\Module\shop\Shared\Addon::html($module_name, 'admin_order', ['order' => $order]));
$tpl->assign('ITEMS', Shop::items($module_name, $order['id']));
$tpl->assign('LOGS', Shop::logs($module_name, $order['id']));
$tpl->assign('FLOW', Shop::FLOW[$order['status']]);
// Thông tin từ cổng thanh toán (addon thanh toán: mã giao dịch...)
$tpl->assign('PAY_INFO', Payment::of($module_name, $order['pay_method'])->adminInfo($module_name, $order));
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
$tpl->assign('VIEW_LINK', nv_url_rewrite(Shop::link($module_name, Shop::op($module_name, 'order'), $query), true));
$tpl->assign('PRINT_LINK', nv_url_rewrite(Shop::link($module_name, Shop::op($module_name, 'invoice'), $query), true));
$tpl->assign('CARRIER', Shipping::carriers($module_name)[$order['carrier']] ?? $order['carrier']);
$tpl->assign('SHIPMENT', Shipment::ofOrder($module_name, $id));
vs_admin_output($tpl->fetch('order.tpl'));
