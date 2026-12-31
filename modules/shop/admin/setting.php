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

use NukeViet\Module\shop\Shared\Addon;
use NukeViet\Module\shop\Shared\Shop;

$page_title = $nv_Lang->getModule('setting');
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=setting';
$groups = nv_groups_list();

if ($nv_Request->get_title('action', 'post', '') === 'save') {
    if (!vs_admin_check_csrf()) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    $values = [];
    foreach (['shop_name' => 100, 'shop_title' => 250, 'shop_desc' => 500, 'hotline' => 30, 'email' => 100, 'support_note' => 250, 'vat_note' => 50, 'bank_name' => 100, 'bank_account' => 30, 'bank_holder' => 100, 'bank_note' => 250] as $k => $len) {
        $values[$k] = nv_substr($nv_Request->get_title($k, 'post', ''), 0, $len);
    }
    $values['email'] !== '' && nv_check_valid_email($values['email']) !== '' && $values['email'] = '';
    $values['home_view'] = $nv_Request->get_title('home_view', 'post', 'grid');
    in_array($values['home_view'], ['grid', 'list', 'cat'], true) || $values['home_view'] = 'grid';
    $values['per_page'] = max(4, min(60, $nv_Request->get_int('per_page', 'post', 12)));
    $values['cat_home_num'] = max(4, min(24, $nv_Request->get_int('cat_home_num', 'post', 8)));
    $values['price_ranges'] = nv_substr($nv_Request->get_textarea('price_ranges', '', ''), 0, 2000);
    $values['trending'] = nv_substr($nv_Request->get_textarea('trending', '', ''), 0, 1000);
    foreach (['guest_checkout', 'pay_cod', 'pay_bank', 'reviews_auto', 'reviews_buyer_only'] as $k) {
        $values[$k] = $nv_Request->get_int($k, 'post', 0) ? '1' : '0';
    }
    $values['pay_hours'] = max(1, min(720, $nv_Request->get_int('pay_hours', 'post', 24)));
    $values['vat_rate'] = max(0, min(20, $nv_Request->get_int('vat_rate', 'post', 10)));
    $values['low_stock'] = max(0, min(1000, $nv_Request->get_int('low_stock', 'post', 5)));
    $values['max_qty'] = max(1, min(9999, $nv_Request->get_int('max_qty', 'post', 99)));
    $values['terms'] = $nv_Request->get_editor('terms', '', NV_ALLOWED_HTML_TAGS);
    $emails = array_filter(array_map('trim', explode(',', $nv_Request->get_title('notify_emails', 'post', ''))), fn ($e) => nv_check_valid_email($e) === '');
    $values['notify_emails'] = implode(', ', $emails);
    // Giảm giá theo nhóm thành viên: group_id|phần trăm|nhãn
    $lines = [];
    $g_ids = $nv_Request->get_typed_array('gd_group', 'post', 'int', []);
    $g_pct = $nv_Request->get_typed_array('gd_pct', 'post', 'title', []);
    $g_label = $nv_Request->get_typed_array('gd_label', 'post', 'title', []);
    foreach ($g_ids as $i => $gid) {
        $pct = (float) str_replace(',', '.', $g_pct[$i] ?? '0');
        if (!in_array($gid, [5, 6], true) and isset($groups[$gid]) and $pct > 0 and $pct < 100) {
            $lines[$gid] = $gid . '|' . rtrim(rtrim(number_format($pct, 2, '.', ''), '0'), '.') . '|' . str_replace('|', ' ', nv_substr($g_label[$i] ?? '', 0, 60));
        }
    }
    $values['group_discounts'] = implode("\n", $lines);
    Shop::saveConfig($module_name, $values);
    nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_setting', '', $admin_info['userid']);
    vs_admin_redirect($self, $nv_Lang->getGlobal('save_success'));
}

$rules = [];
foreach (Shop::groupDiscountRules($vs_config) as $gid => [$pct, $label]) {
    $rules[] = ['group' => $gid, 'pct' => $pct, 'label' => $label];
}
$rules[] = ['group' => 0, 'pct' => '', 'label' => ''];
// Nhóm thành viên (bỏ nhóm khách và nhóm tất cả)
$user_groups = [];
foreach ($groups as $gid => $title) {
    !in_array((int) $gid, [5, 6], true) && $user_groups[$gid] = strip_tags($title);
}

if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
}
$terms_editor = (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) ? nv_aleditor('terms', '100%', '160px', $vs_config['terms']) : '<textarea class="form-control" name="terms" rows="4">' . nv_htmlspecialchars(nv_editor_br2nl($vs_config['terms'])) . '</textarea>';

$tpl = vs_admin_tpl('setting.tpl');
$tpl->assign('RULES', $rules);
$tpl->assign('USER_GROUPS', $user_groups);
$tpl->assign('TERMS_EDITOR', $terms_editor);
// Gói mở rộng đang bật
$addons = [];
foreach (Addon::all($module_name) as $ad) {
    $addons[] = $ad + ['type_text' => Addon::TYPES[$ad['type']]];
}
$tpl->assign('ADDONS', $addons);
$tpl->assign('ADDONS_LINK', str_replace('&', '&amp;', $vs_admin_url) . '&amp;' . NV_OP_VARIABLE . '=addons');
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
vs_admin_output($tpl->fetch('setting.tpl'));
