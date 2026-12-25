<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

$catid = 0;
if (isset($array_op[1])) {
    foreach ($news_cats as $_id => $_cat) {
        $_cat['alias'] === $array_op[1] and $catid = $_id;
    }
    (!$catid or isset($array_op[2])) and nv_error404();
}

$base = $news_base . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['rss'];
$channel = [
    'title' => $module_info['custom_title'] . ($catid ? ' - ' . $news_cats[$catid]['title'] : ''),
    'link' => $catid ? $news_cats[$catid]['link'] : $news_base,
    'description' => ($catid ? $news_cats[$catid]['description'] : ($module_info['description'] ?? '')) ?: $global_config['site_description']
];

$items = [];
if (!empty($module_info['rss'])) {
    foreach (nv_news_query($module_data, $module_name, $module_upload, ['catid' => $catid, 'limit' => 30]) as $row) {
        $image = $row['image'] === '' ? '' : (nv_is_url($row['image']) ? $row['image'] : NV_MY_DOMAIN . $row['image']);
        $items[] = [
            'title' => $row['title'],
            'link' => $row['link'],
            'guid' => $module_name . '_' . $row['id'],
            'description' => ($image !== '' ? '<img src="' . $image . '" width="100" align="left" alt="">' : '') . $row['hometext'],
            'pubdate' => $row['publtime']
        ];
    }
}

nv_rss_generate($channel, $items, $base . ($catid ? '/' . $news_cats[$catid]['alias'] : ''));
exit();
