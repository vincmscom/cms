<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

$catid = 0;
if (isset($array_op[1])) {
    foreach ($dl_cats as $_id => $_cat) {
        $_cat['alias'] === $array_op[1] and $catid = $_id;
    }
    (!$catid or isset($array_op[2])) and nv_error404();
}

$channel = [
    'title' => $module_info['custom_title'] . ($catid ? ' - ' . $dl_cats[$catid]['title'] : ''),
    'link' => $catid ? $dl_cats[$catid]['link'] : $dl_base . 'main',
    'description' => ($catid ? $dl_cats[$catid]['description'] : ($module_info['description'] ?? '')) ?: $global_config['site_description']
];

$items = [];
if (!empty($module_info['rss'])) {
    foreach (nv_download_query($module_data, $module_name, $module_upload, ['catid' => $catid, 'limit' => 30]) as $row) {
        $items[] = [
            'title' => $row['title'],
            'link' => $row['link'],
            'guid' => $module_name . '_' . $row['id'],
            'description' => ($row['image'] !== '' ? '<img src="' . NV_MY_DOMAIN . $row['image'] . '" width="100" align="left" alt="">' : '') . $row['hometext'],
            'pubdate' => $row['addtime']
        ];
    }
}

nv_rss_generate($channel, $items, $dl_base . 'rss' . ($catid ? '/' . $dl_cats[$catid]['alias'] : ''));
exit();
