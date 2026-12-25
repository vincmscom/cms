<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

if (!function_exists('vin_api_news_list')) {
    function vin_api_news_url(string $path): string
    {
        $path = str_replace('&amp;', '&', $path);

        return ($path === '' or nv_is_url($path)) ? $path : NV_MY_DOMAIN . $path;
    }

    function vin_api_news_item(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'category_id' => (int) $row['catid'],
            'category' => vin_api_text($row['cat_title']),
            'title' => vin_api_text($row['title']),
            'summary' => vin_api_text($row['hometext']),
            'image' => vin_api_news_url($row['image']),
            'url' => vin_api_news_url(nv_url_rewrite($row['link'], true)),
            'published_at' => date('c', (int) $row['publtime']),
            'views' => (int) $row['hitstotal']
        ];
    }

    function vin_api_news_categories(): array
    {
        global $module_data, $module_name;

        $list = [];
        foreach (nv_news_cat_tree(nv_news_categories($module_data, $module_name)) as $id => $cat) {
            if ($cat['status'] == 1) {
                $list[] = ['id' => (int) $id, 'parent_id' => (int) $cat['parentid'], 'title' => vin_api_text($cat['title']), 'description' => vin_api_text($cat['description'])];
            }
        }

        return ['categories' => $list];
    }

    function vin_api_news_list(): array
    {
        global $nv_Request, $module_data, $module_name, $module_upload;

        $page = max(1, min(10000, $nv_Request->get_int('page', 'get', 1)));
        $per_page = max(1, min(50, $nv_Request->get_int('per_page', 'get', 12)));
        $opt = [
            'catid' => $nv_Request->get_absint('category_id', 'get', 0),
            'gid' => $nv_Request->get_absint('group_id', 'get', 0),
            'tag' => $nv_Request->get_title('tag', 'get', '', 120),
            'q' => $nv_Request->get_title('q', 'get', '', 100)
        ];
        $total = nv_news_query($module_data, $module_name, $module_upload, $opt + ['count' => true]);
        $items = nv_news_query($module_data, $module_name, $module_upload, $opt + ['offset' => ($page - 1) * $per_page, 'limit' => $per_page]);

        return ['total' => $total, 'page' => $page, 'per_page' => $per_page, 'items' => array_map('vin_api_news_item', $items)];
    }

    function vin_api_news_detail(): array
    {
        global $db, $nv_Request, $module_data, $module_name, $module_upload;

        $id = $nv_Request->get_absint('id', 'get', 0);
        $sth = $db->prepare('SELECT r.*, c.bodyhtml FROM ' . nv_news_table($module_data, 'rows') . ' r INNER JOIN ' . nv_news_table($module_data, 'content') . ' c ON c.id = r.id WHERE r.id = :id AND r.status = 1 AND r.publtime <= ' . NV_CURRENTTIME);
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        $row = $sth->fetch();
        $cats = nv_news_categories($module_data, $module_name);
        if (empty($row) or empty($cats[$row['catid']]) or $cats[$row['catid']]['status'] != 1) {
            vin_api_fail('not_found', 'Bài viết không tồn tại.', 404);
        }
        $row['cat_title'] = $cats[$row['catid']]['title'];
        $row['link'] = nv_news_link($module_name, $cats[$row['catid']]['alias'], $row['alias'], $row['id']);
        $row['image'] = nv_news_image($module_upload, $row['image'], 'l');
        nv_news_hit($module_data, $id);

        // Ảnh và liên kết trong bài đổi sang địa chỉ đầy đủ cho ứng dụng
        $html = preg_replace('#\b(src|href)=(["\'])/(?!/)#i', '$1=$2' . NV_MY_DOMAIN . '/', $row['bodyhtml']);

        return vin_api_news_item($row) + ['body_html' => $html, 'tags' => array_map('vin_api_text', array_values(nv_news_tags($row['keywords'])))];
    }
}

return [
    'categories' => ['method' => 'GET', 'auth' => 'none', 'handler' => static fn (): array => vin_api_news_categories()],
    'list' => ['method' => 'GET', 'auth' => 'none', 'handler' => static fn (): array => vin_api_news_list()],
    'detail' => ['method' => 'GET', 'auth' => 'none', 'handler' => static fn (): array => vin_api_news_detail()]
];
