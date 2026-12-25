<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_VIDEO')) {
    exit('Stop!!!');
}

use NukeViet\Module\video\Shared\Videos;

$channel = [
    'title' => $module_info['custom_title'],
    'link' => $base_url,
    'description' => $module_info['description'] ?: $global_config['site_description']
];
$atomlink = $base_url . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['rss'];
$items = [];
$catids = null;

if (!empty($array_op[1])) {
    foreach ($global_array_cat as $cat) {
        if ($cat['alias'] === $array_op[1] and $cat['allowed']) {
            $channel['title'] .= ' - ' . $cat['title'];
            $channel['link'] = $cat['link'];
            $channel['description'] = $cat['description'] ?: $cat['title'];
            $atomlink .= '/' . $cat['alias'];
            $catids = $cat['tree'];
            break;
        }
    }
}

if (!empty($module_info['rss'])) {
    foreach (nv_video_list(Videos::where($global_array_cat, 't1.', $catids), 30) as $row) {
        $items[] = [
            'title' => $row['title'],
            'link' => $row['link'],
            'guid' => $module_name . '_' . $row['id'],
            'description' => ($row['thumb'] ? '<img src="' . (str_starts_with($row['thumb'], 'https://') ? '' : NV_MY_DOMAIN) . $row['thumb'] . '" width="160" align="left" border="0" alt="' . $row['title'] . '">' : '') . $row['hometext'],
            'pubdate' => $row['publtime']
        ];
    }
}

nv_rss_generate($channel, $items, $atomlink);
exit();
