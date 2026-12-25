<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_SYSTEM')) {
    exit('Stop!!!');
}

define('NV_IS_MOD_NEWS', true);

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

$news_base = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name;
$news_cats = [];
foreach (nv_news_categories($module_data, $module_name) as $_id => $_cat) {
    if ($_cat['status'] == 1) {
        $_cat['link'] = $news_base . '&amp;' . NV_OP_VARIABLE . '=' . $_cat['alias'];
        $news_cats[$_id] = $_cat;
    }
}
$per_page = max(1, (int) ($module_config[$module_name]['per_page'] ?? 12));
$page = 1;
$catid = 0;
$id = 0;
$group_alias = '';
$tag_alias = '';

/**
 * Đọc page-N ở cuối địa chỉ, sai dạng thì trả 404
 */
$news_page = function ($value) {
    if (!preg_match('/^page\-([0-9]{1,6})$/', (string) $value, $m) or $m[1] < 2) {
        nv_error404();
    }

    return (int) $m[1];
};

if ($op == 'main' and !empty($array_op)) {
    foreach ($news_cats as $_id => $_cat) {
        if ($_cat['alias'] === $array_op[0]) {
            $catid = $_id;
            break;
        }
    }
    if (!$catid) {
        isset($array_op[1]) and nv_error404();
        $page = $news_page($array_op[0]);
    } elseif (isset($array_op[2])) {
        nv_error404();
    } elseif (!isset($array_op[1])) {
        $op = 'viewcat';
    } elseif (str_starts_with($array_op[1], 'page-')) {
        $op = 'viewcat';
        $page = $news_page($array_op[1]);
    } elseif (preg_match('/^.+\-([0-9]+)$/', $array_op[1], $m)) {
        $op = 'detail';
        $id = (int) $m[1];
    } else {
        nv_error404();
    }
} elseif ($op == 'groups') {
    // $array_op[0] là chính tên hàm 'groups'
    (empty($array_op[1]) or isset($array_op[3])) and nv_error404();
    $group_alias = $array_op[1];
    isset($array_op[2]) and $page = $news_page($array_op[2]);
} elseif ($op == 'tag') {
    // Địa chỉ /tag/... được lõi đưa vào tham số alias, dạng ?op=tag/... thì nằm trong array_op
    $_parts = isset($_GET['alias']) ? explode('/', trim($nv_Request->get_string('alias', 'get', ''), '/')) : array_slice($array_op, 1);
    (empty($_parts[0]) or isset($_parts[2])) and nv_error404();
    if ($global_config['rewrite_exturl'] !== '') {
        $_parts = str_replace($global_config['rewrite_exturl'], '', $_parts);
    }
    $tag_alias = nv_substr($_parts[0], 0, 120);
    isset($_parts[1]) and $page = $news_page($_parts[1]);
    unset($_parts);
}

// Menu chuyên mục cho giao diện ngoài site
foreach ($news_cats as $_id => $_cat) {
    if ($_cat['parentid'] == 0) {
        $_sub = [];
        foreach ($news_cats as $_sid => $_scat) {
            if ($_scat['parentid'] == $_id) {
                $_sub[] = [$_scat['title'], $_scat['link'], (int) ($_sid == $catid)];
            }
        }
        $nv_vertical_menu[] = [$_cat['title'], $_cat['link'], (int) ($_id == $catid), 'submenu' => $_sub];
    }
}
unset($_id, $_cat, $_sid, $_scat, $_sub);

$news_display = nv_news_display($module_config[$module_name] ?? []);

/**
 * Bổ sung địa chỉ, ảnh, ngày cho một bài trong danh sách
 */
function nv_news_item(array $row)
{
    global $module_upload, $news_cats, $global_config;

    $row['link'] = $news_cats[$row['catid']]['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'];
    $row['cat_title'] = $news_cats[$row['catid']]['title'];
    $row['cat_link'] = $news_cats[$row['catid']]['link'];
    $row['views'] = number_format((int) ($row['hitstotal'] ?? 0), 0, ',', '.');
    $row['image'] = nv_news_image($module_upload, $row['image'], 't');
    $row['imagealt'] = $row['imagealt'] ?: $row['title'];
    $row['date'] = nv_date_format(1, $row['publtime']);

    return $row;
}

/**
 * Các chuyên mục hiện ở trang chủ kèm bài mới nhất (gồm bài của chuyên mục con), chỉ dùng 1 truy vấn
 *
 * @param int $num số bài mặc định mỗi chuyên mục
 * @return array
 */
function nv_news_home_blocks($num, ?array $list = null)
{
    global $db, $module_data, $news_cats;

    $queries = $blocks = [];
    $auto = 0;
    foreach ($list ?? nv_news_home_order($news_cats) as $catid => $cat) {
        // Danh sách truyền vào (chuyên mục con) không phụ thuộc cấu hình trang chủ
        if ($list === null and empty($cat['home_show'] ?? 1)) {
            continue;
        }
        $ids = array_merge([$catid], array_keys(nv_news_cat_tree($news_cats, $catid)));
        $limit = max(1, min(12, (int) ($cat['home_num'] ?? 0) ?: $num));
        // Khối "bài của chính chuyên mục cha" không gộp bài chuyên mục con
        !empty($cat['own']) and $ids = [$catid];
        $children = [];
        foreach ($news_cats as $child) {
            $child['parentid'] == $catid and $children[] = ['title' => $child['title'], 'link' => $child['link']];
        }
        $blocks[$catid] = ['title' => $cat['title'], 'link' => $cat['link'], 'style' => (int) ($cat['home_style'] ?? 0), 'children' => empty($cat['own']) ? $children : [], 'own' => !empty($cat['own']), 'items' => []];
        $queries[] = '(SELECT ' . (int) $catid . ' AS bid, id, catid, title, alias, hometext, image, imagealt, publtime, hitstotal FROM ' . nv_news_table($module_data, 'rows') . ' WHERE status = 1 AND publtime <= ' . NV_CURRENTTIME . ' AND catid IN (' . implode(',', array_map('intval', $ids)) . ') ORDER BY publtime DESC, id DESC LIMIT ' . $limit . ')';
    }
    if (empty($queries)) {
        return [];
    }
    $result = $db->query(implode(' UNION ALL ', $queries));
    while ($row = $result->fetch()) {
        isset($news_cats[$row['catid']]) and $blocks[$row['bid']]['items'][] = nv_news_item($row);
    }
    $blocks = array_values(array_filter($blocks, fn($block) => !empty($block['items'])));
    foreach ($blocks as &$block) {
        // UNION không bảo đảm giữ thứ tự của từng phần
        usort($block['items'], fn($a, $b) => [$b['publtime'], $b['id']] <=> [$a['publtime'], $a['id']]);
        // Kiểu tự động: xoay vòng để hai khối liền nhau không giống nhau
        if ($block['style'] < 1 or $block['style'] > NV_NEWS_STYLES) {
            $block['style'] = $auto % NV_NEWS_STYLES + 1;
        }
        ++$auto;
    }
    unset($block);

    return $blocks;
}

/**
 * Một trang danh sách bài đã đăng: 2 truy vấn (đếm và lấy)
 *
 * @return array [$items, $total]
 */
function nv_news_list($where, array $params, $page, $per_page, $join = '', $hot = false)
{
    global $db, $module_data, $news_cats;

    $from = ' FROM ' . nv_news_table($module_data, 'rows') . ' r ' . $join . ' WHERE r.status = 1 AND r.publtime <= ' . NV_CURRENTTIME . $where;

    $sth = $db->prepare('SELECT COUNT(*)' . $from);
    $sth->execute($params);
    $total = (int) $sth->fetchColumn();

    $sth = $db->prepare('SELECT r.id, r.catid, r.title, r.alias, r.hometext, r.image, r.imagealt, r.publtime, r.hitstotal' . $from . ' ORDER BY ' . ($hot ? 'r.hitstotal DESC, ' : '') . 'r.publtime DESC, r.id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . (int) $per_page);
    $sth->execute($params);
    $items = [];
    while ($row = $sth->fetch()) {
        isset($news_cats[$row['catid']]) and $items[] = nv_news_item($row);
    }

    return [$items, $total];
}

/**
 * Điều kiện ẩn bài thuộc chuyên mục đã tắt
 */
function nv_news_visible()
{
    global $news_cats;

    return ' AND r.catid IN (' . (empty($news_cats) ? '0' : implode(',', array_map('intval', array_keys($news_cats)))) . ')';
}
