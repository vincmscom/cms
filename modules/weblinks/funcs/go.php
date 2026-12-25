<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

$row = $db->query('SELECT id, catid, url, status FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE id = ' . (int) $id)->fetch();
if (empty($row) or $row['status'] != 1 or !isset($wl_cats[$row['catid']])) {
    nv_error404();
}
$url = nv_unhtmlspecialchars($row['url']);
nv_weblinks_valid_url($url) or nv_error404();

// Mỗi phiên tính một lượt cho một liên kết
if (empty($nv_Request->get_int($module_data . '_go_' . $id, 'session'))) {
    $nv_Request->set_Session($module_data . '_go_' . $id, NV_CURRENTTIME);
    $db->query('UPDATE ' . nv_weblinks_table($module_data, 'rows') . ' SET hitstotal = hitstotal + 1 WHERE id = ' . (int) $id);
    $db->query('INSERT INTO ' . nv_weblinks_table($module_data, 'stats') . ' (id, day, hits) VALUES (' . (int) $id . ', ' . (int) date('Ymd', NV_CURRENTTIME) . ', 1) ON DUPLICATE KEY UPDATE hits = hits + 1');
}

header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Location: ' . $url, true, 302);
exit();
