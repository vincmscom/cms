<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_RSS')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $mod_file . '/global.functions.php';

$rssarray = [];
foreach (nv_news_categories($mod_data, $mod_name) as $value) {
    if ($value['status'] == 1) {
        $base = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $mod_name . '&amp;' . NV_OP_VARIABLE . '=';
        $value['link'] = $base . $mod_info['alias']['rss'] . '/' . $value['alias'];
        $value['url'] = $base . $value['alias'];
        $rssarray[] = $value;
    }
}
