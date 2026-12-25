<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

$url = [];
$sth = $db->query('SELECT id, catid, alias, publtime FROM ' . nv_news_table($module_data, 'rows') . ' WHERE status = 1 AND publtime <= ' . NV_CURRENTTIME . ' ORDER BY publtime DESC LIMIT 1000');
while ($row = $sth->fetch()) {
    if (isset($news_cats[$row['catid']])) {
        $url[] = [
            'link' => $news_cats[$row['catid']]['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'],
            'publtime' => $row['publtime'],
            'changefreq' => 'daily',
            'priority' => '0.8'
        ];
    }
}

nv_xmlSitemap_generate($url);
exit();
