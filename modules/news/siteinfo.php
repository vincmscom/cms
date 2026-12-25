<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

$prefix = NV_PREFIXLANG . '_' . $mod_data . '_rows';
$published = $db->query('SELECT COUNT(*) FROM ' . $prefix . ' WHERE status = 1')->fetchColumn();
$drafts = $db->query('SELECT COUNT(*) FROM ' . $prefix . ' WHERE status = 0')->fetchColumn();

$siteinfo[] = [
    'key' => $nv_Lang->getModule('siteinfo_publtime'),
    'value' => nv_number_format($published)
];
if ($drafts > 0) {
    $pendinginfo[] = [
        'key' => $nv_Lang->getModule('siteinfo_drafts'),
        'value' => nv_number_format($drafts),
        'link' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod . '&amp;status=0'
    ];
}
