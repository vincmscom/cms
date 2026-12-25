<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

$url = [];
foreach ($wl_cats as $cat) {
    $url[] = ['link' => $cat['link'], 'publtime' => NV_CURRENTTIME, 'changefreq' => 'weekly', 'priority' => '0.6'];
}
$result = $db->query('SELECT id, catid, alias, addtime, edittime FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE status = 1 ORDER BY addtime DESC LIMIT 1000');
while ($row = $result->fetch()) {
    if (isset($wl_cats[$row['catid']])) {
        $url[] = [
            'link' => $wl_cats[$row['catid']]['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'],
            'publtime' => max($row['addtime'], $row['edittime']),
            'changefreq' => 'weekly',
            'priority' => '0.8'
        ];
    }
}

nv_xmlSitemap_generate($url);
exit();
