<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

$_table = NV_PREFIXLANG . '_' . $mod_data;
$_admin = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod;
$number = $db->query('SELECT COUNT(*) FROM ' . $_table . "_orders WHERE status IN ('paid', 'processing')")->fetchColumn();
if ($number > 0) {
    $pendinginfo[] = ['key' => $nv_Lang->getModule('siteinfo_to_ship'), 'value' => nv_number_format($number), 'link' => $_admin . '&amp;status=paid'];
}
$number = $db->query('SELECT COUNT(*) FROM ' . $_table . '_reviews WHERE status = 0')->fetchColumn();
if ($number > 0) {
    $pendinginfo[] = ['key' => $nv_Lang->getModule('siteinfo_reviews'), 'value' => nv_number_format($number), 'link' => $_admin . '&amp;' . NV_OP_VARIABLE . '=reviews'];
}
$number = $db->query('SELECT COUNT(*) FROM ' . $_table . '_products WHERE status = 1')->fetchColumn();
$siteinfo[] = ['key' => $nv_Lang->getModule('siteinfo_products'), 'value' => nv_number_format($number)];
