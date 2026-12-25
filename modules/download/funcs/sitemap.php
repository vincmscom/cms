<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

$url = [];
foreach ($dl_cats as $cat) {
    $url[] = ['link' => $cat['link'], 'publtime' => NV_CURRENTTIME, 'changefreq' => 'daily', 'priority' => '0.6'];
}
$sth = $db->query('SELECT id, catid, alias, addtime, edittime FROM ' . nv_download_table($module_data, 'rows') . ' WHERE status = 1 ORDER BY addtime DESC LIMIT 5000');
while ($row = $sth->fetch()) {
    if (isset($dl_cats[$row['catid']])) {
        $url[] = [
            'link' => $dl_cats[$row['catid']]['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'],
            'publtime' => max($row['addtime'], $row['edittime']),
            'changefreq' => 'weekly',
            'priority' => '0.8'
        ];
    }
}

nv_xmlSitemap_generate($url);
exit();
