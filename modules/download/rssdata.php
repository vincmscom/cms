<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_RSS')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $mod_file . '/global.functions.php';

$rssarray = [];
foreach (nv_download_categories($mod_data, $mod_name) as $value) {
    if ($value['status'] == 1) {
        $value['link'] = nv_download_base($mod_name) . $mod_info['alias']['rss'] . '/' . $value['alias'];
        $value['url'] = nv_download_base($mod_name) . $value['alias'];
        $rssarray[] = $value;
    }
}
