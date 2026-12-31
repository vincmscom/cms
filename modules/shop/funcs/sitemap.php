<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_MOD_SHOP')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Shop;

$url = [];
$cache_file = NV_LANG_DATA . '_sitemap_' . NV_CACHE_PREFIX . '.cache';
if (($cache = $nv_Cache->getItem($module_name, $cache_file)) != false) {
    $url = unserialize($cache);
} else {
    foreach ($vs_cats as $cat) {
        $cat['status'] && $url[] = ['link' => $cat['link'], 'publtime' => (int) $cat['add_time']];
    }
    $result = $db->query('SELECT id, catid, alias, edit_time FROM ' . Shop::table($module_name) . '_products WHERE status = 1 ORDER BY id DESC LIMIT 1000');
    while ($row = $result->fetch()) {
        $url[] = ['link' => Shop::link($module_name, ($vs_cats[$row['catid']]['alias'] ?? 'p') . '/' . $row['alias']), 'publtime' => (int) $row['edit_time']];
    }
    $nv_Cache->setItem($module_name, $cache_file, serialize($url));
}

nv_xmlSitemap_generate($url);
exit();
