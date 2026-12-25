<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

if ($nv_Request->isset_request('action', 'post')) {
    nv_home_list_action(false);
}

$cats = nv_home_cats($module_data, $module_name);
$catid = $nv_Request->get_int('catid', 'get', 0);
isset($cats[$catid]) or $catid = 0;

$nums = $db->query('SELECT catid, COUNT(*) FROM ' . nv_home_table($module_data, 'rows') . ' GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);

// Danh sách gom theo danh mục vì thứ tự bài viết tính riêng trong từng danh mục
$groups = [];
$result = $db->query('SELECT id, catid, title1, title2, image1, link, weight, status FROM ' . nv_home_table($module_data, 'rows') . ($catid ? ' WHERE catid = ' . $catid : '') . ' ORDER BY weight ASC, id ASC');
while ($row = $result->fetch()) {
    $row['image1'] = nv_home_image($row['image1']);
    $groups[$row['catid']][] = $row;
}

$page_title = $module_info['custom_title'];
nv_home_admin_page('main.tpl', [
    'CATS' => $cats,
    'CATID' => $catid,
    'NUMS' => $nums,
    'GROUPS' => $groups,
    'SEARCH_HIDDEN' => [NV_LANG_VARIABLE => NV_LANG_DATA, NV_NAME_VARIABLE => $module_name],
    'ADMIN_SCRIPT' => NV_BASE_ADMINURL . 'index.php'
]);
