<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

$prefix = NV_PREFIXLANG . '_' . $mod_data . '_rows';
$base = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod;
$siteinfo[] = ['key' => $nv_Lang->getModule('siteinfo_links'), 'value' => nv_number_format($db->query('SELECT COUNT(*) FROM ' . $prefix . ' WHERE status = 1')->fetchColumn())];
foreach (['siteinfo_reported' => ['reports > 0', '&amp;' . NV_OP_VARIABLE . '=reports'], 'siteinfo_broken' => ['status = 1 AND check_fail >= 2', '&amp;filter=broken']] as $_key => $_q) {
    $_num = $db->query('SELECT COUNT(*) FROM ' . $prefix . ' WHERE ' . $_q[0])->fetchColumn();
    $_num > 0 and $pendinginfo[] = ['key' => $nv_Lang->getModule($_key), 'value' => nv_number_format($_num), 'link' => $base . $_q[1]];
}
