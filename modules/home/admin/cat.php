<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

if ($nv_Request->isset_request('action', 'post')) {
    nv_home_list_action(true);
}

$items = nv_home_cats($module_data, $module_name);
$nums = $db->query('SELECT catid, COUNT(*) FROM ' . nv_home_table($module_data, 'rows') . ' GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);
foreach ($items as $id => $row) {
    $items[$id]['image1'] = nv_home_image($row['image1']);
    $items[$id]['num'] = $nums[$id] ?? 0;
}

$page_title = $nv_Lang->getModule('categories');
nv_home_admin_page('cat.tpl', ['ITEMS' => $items]);
