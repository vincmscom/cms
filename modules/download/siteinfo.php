<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

$prefix = NV_PREFIXLANG . '_' . $mod_data;
$siteinfo[] = [
    'key' => $nv_Lang->getModule('siteinfo_items'),
    'value' => nv_number_format($db->query('SELECT COUNT(*) FROM ' . $prefix . '_rows WHERE status = 1')->fetchColumn())
];
$reports = $db->query('SELECT COUNT(*) FROM ' . $prefix . '_report WHERE status = 0')->fetchColumn();
if ($reports > 0) {
    $pendinginfo[] = [
        'key' => $nv_Lang->getModule('siteinfo_reports'),
        'value' => nv_number_format($reports),
        'link' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod . '&amp;' . NV_OP_VARIABLE . '=report'
    ];
}
