<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_RSS')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $mod_file . '/global.functions.php';

$rssarray = [];
foreach (nv_weblinks_visible_cats($mod_data, $mod_name) as $value) {
    $value['link'] = nv_weblinks_url($mod_name, ($mod_info['alias']['rss'] ?? 'rss') . '/' . $value['alias']);
    $value['url'] = nv_weblinks_url($mod_name, $value['alias']);
    $rssarray[] = $value;
}
