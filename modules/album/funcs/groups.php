<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_ALBUM')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;

if (count($array_op) < 2) {
    nv_redirect_location($base_url);
}

$stmt = $db->prepare('SELECT * FROM ' . NV_PREFIXLANG . '_' . $module_data . '_block_cat WHERE alias = :alias');
$stmt->bindValue(':alias', $array_op[1], PDO::PARAM_STR);
$stmt->execute();
$group = $stmt->fetch();
$stmt->closeCursor();

$valid = !empty($group);
if (isset($array_op[2])) {
    if (preg_match('/^page\-([0-9]+)$/', $array_op[2], $m)) {
        $page = (int) $m[1];
    } else {
        $valid = false;
    }
}
if (!$valid or isset($array_op[3])) {
    nv_error404();
}

$base_url = $page_url = Albums::groupLink($module_name, $group['alias']);
$bid = (int) $group['bid'];
$opts = ['bid' => $bid];
if (!nv_album_filtering()) {
    betweenURLs($page, ceil(Albums::countAlbums($module_name, $global_array_cat, $opts) / $album_config['cat_per_page']), $base_url, '/page-', $prevPage, $nextPage);
    if ($page > 1) {
        $page_url .= '/page-' . $page;
    }
}
$canonicalUrl = getCanonicalUrl($page_url);

$page_title = $group['title'];
$key_words = $group['keywords'];
$description = strip_tags((string) $group['description']);
$array_mod_title[] = [
    'catid' => 0,
    'title' => $group['title'],
    'link' => $base_url
];

$contents = nv_album_list($opts, [
    'title' => $group['title'],
    'intro' => $group['description'],
    'catid' => 0,
    'group' => true,
    'op' => ($module_info['alias']['groups'] ?? 'groups') . '/' . $group['alias']
], $base_url, $page);

if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
