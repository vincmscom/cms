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

$table = NV_PREFIXLANG . '_' . $module_data;
$page_url = $groups_url = $base_url . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['groups'];

if (empty($array_op[1])) {
    // Danh sách các nhóm tin
    $canonicalUrl = getCanonicalUrl($page_url);
    $page_title = $module_info['funcs'][$op]['func_site_title'] ?: $nv_Lang->getModule('groups');
    $key_words = $module_info['keywords'];
    $array_mod_title[] = [
        'title' => $nv_Lang->getModule('groups'),
        'link' => $groups_url
    ];

    $groups = [];
    $result = $db->query('SELECT * FROM ' . $table . '_block_cat ORDER BY weight ASC');
    while ($row = $result->fetch()) {
        $row['link'] = $groups_url . '/' . $row['alias'];
        $row['items'] = nv_video_list(Videos::where($global_array_cat, 't1.'), (int) $video_config['per_line'], 0, 't2.weight ASC', 'INNER JOIN ' . $table . '_block t2 ON t1.id = t2.id AND t2.bid = ' . (int) $row['bid']);
        !empty($row['items']) && $groups[] = $row;
    }
    $contents = nv_video_theme_groups($groups);
} else {
    $stmt = $db->prepare('SELECT * FROM ' . $table . '_block_cat WHERE alias = :alias');
    $stmt->bindValue(':alias', $array_op[1], PDO::PARAM_STR);
    $stmt->execute();
    $group = $stmt->fetch();
    $stmt->closeCursor();
    if (empty($group) or count($array_op) > 3) {
        nv_error404();
    }
    if (isset($array_op[2])) {
        if (!preg_match('/^page\-([0-9]+)$/', $array_op[2], $m)) {
            nv_error404();
        }
        $page = (int) $m[1];
    }

    $group_url = $groups_url . '/' . $group['alias'];
    $page_title = $group['title'];
    $key_words = $group['keywords'];
    $description = strip_tags((string) $group['description']);
    $array_mod_title[] = [
        'title' => $nv_Lang->getModule('groups'),
        'link' => $groups_url
    ];
    $array_mod_title[] = [
        'title' => $group['title'],
        'link' => $group_url
    ];

    $list = nv_video_page($group_url, '/page-', nv_video_filter_where(), 'INNER JOIN ' . $table . '_block t2 ON t1.id = t2.id AND t2.bid = ' . (int) $group['bid'], 't2.weight ASC');
    $canonicalUrl = getCanonicalUrl($list['page_url']);

    if (!empty($group['image'])) {
        $_img = Videos::thumb($group['image'], $module_upload, true);
        $_img && $meta_property['og:image'] = NV_MY_DOMAIN . $_img;
    }

    if ($page > 1) {
        $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
    }
    $contents = nv_video_theme_list(['title' => $group['title'], 'description' => $group['description'], 'form' => $group_url], [], $list);
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
