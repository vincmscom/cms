<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_SYSTEM')) {
    exit('Stop!!!');
}

use NukeViet\Module\video\Shared\Videos;

define('NV_IS_MOD_VIDEO', true);

Videos::upgrade($module_name);
Videos::notify($module_name);

$video_config = $module_config[$module_name];
$base_url = Videos::baseUrl($module_name);
$global_array_cat = Videos::getCats($module_name);
$per_page = max(1, (int) $video_config['per_page']);
$page = 1;
$catid = 0;
$video_id = 0;

// Trang con của trang chủ module: video đã lưu
$video_page = '';

// Bộ lọc. Địa chỉ trang lọc dùng tham số page thay cho /page-2
$video_filter = [
    'q' => $nv_Request->get_title('q', 'get', '', 100), // cùng cách mã hóa ký tự với tiêu đề trong CSDL
    'cat' => $nv_Request->get_absint('cat', 'get', 0),
    'sort' => $nv_Request->get_title('sort', 'get', 'new'),
    'time' => $nv_Request->get_title('time', 'get', 'all'),
    'show' => $nv_Request->get_title('show', 'get', '')
];
isset(Videos::SORTS[$video_filter['sort']]) || $video_filter['sort'] = 'new';
isset(Videos::TIMES[$video_filter['time']]) || $video_filter['time'] = 'all';
isset($global_array_cat[$video_filter['cat']]) || $video_filter['cat'] = 0;
in_array($video_filter['show'], ['cat', 'all'], true) || $video_filter['show'] = '';
if (nv_video_filtering() or $video_filter['show'] !== '') {
    $page = max(1, $nv_Request->get_absint('page', 'get', 1));
}

// Dạng lưới hoặc danh sách người xem đã chọn, do video.js ghi. Đọc ở máy chủ để trang không bị nhảy khi tải
$video_view = (string) filter_input(INPUT_COOKIE, 'nvv_view');
in_array($video_view, ['grid', 'list'], true) || $video_view = $video_config['default_view'];

// Điều hướng: chuyen-muc, chuyen-muc/page-2, chuyen-muc/ten-video-12.html
if ($op == 'main' and !empty($array_op)) {
    if (preg_match('/^page\-([0-9]+)$/', $array_op[0], $m)) {
        $page = (int) $m[1];
        if (count($array_op) > 1 or $page < 2) {
            nv_redirect_location($base_url);
        }
    } elseif ($array_op[0] === 'saved' and count($array_op) == 1) {
        $video_page = 'saved';
        $page = max(1, $nv_Request->get_absint('page', 'get', 1));
    } else {
        foreach ($global_array_cat as $_cat) {
            if ($_cat['alias'] === $array_op[0]) {
                $catid = $_cat['catid'];
                break;
            }
        }
        if (count($array_op) == 1 and $catid) {
            $op = 'viewcat';
        } elseif (count($array_op) == 2 and $catid and preg_match('/^page\-([0-9]+)$/', $array_op[1], $m)) {
            $op = 'viewcat';
            $page = (int) $m[1];
        } elseif (count($array_op) == 2 and preg_match('/^(?:.*\-)?([0-9]+)$/', $array_op[1], $m)) {
            // Chuyên mục trong liên kết sai thì trang chi tiết tự chuyển về liên kết đúng
            $op = 'detail';
            $video_id = (int) $m[1];
        } else {
            nv_error404();
        }
    }
} elseif ($op == 'viewcat' or $op == 'detail') {
    // Không truy cập trực tiếp
    nv_redirect_location($base_url);
}

// Menu dọc và RSS
foreach ($global_array_cat as $_cat) {
    if ($_cat['parentid'] == 0) {
        $_sub = [];
        foreach ($global_array_cat as $_child) {
            if ($_child['parentid'] == $_cat['catid']) {
                $_sub[] = [$_child['title'], $_child['link'], (int) ($_child['catid'] == $catid)];
            }
        }
        $nv_vertical_menu[] = [$_cat['title'], $_cat['link'], (int) in_array($catid, $_cat['tree'], true), 'submenu' => $_sub];
    }
}
if (!empty($module_info['rss'])) {
    $rss[] = [
        'title' => $module_info['custom_title'],
        'src' => $base_url . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['rss']
    ];
    if ($catid) {
        $rss[] = [
            'title' => $module_info['custom_title'] . ' - ' . $global_array_cat[$catid]['title'],
            'src' => $base_url . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['rss'] . '/' . $global_array_cat[$catid]['alias']
        ];
    }
}
unset($_cat, $_child, $_sub);

/**
 * Đưa chuyên mục và các chuyên mục cha vào thanh điều hướng
 *
 * @param int $catid
 */
function nv_video_breadcrumb(int $catid): void
{
    global $global_array_cat, $array_mod_title;

    while (isset($global_array_cat[$catid])) {
        array_unshift($array_mod_title, [
            'catid' => $catid,
            'title' => $global_array_cat[$catid]['title'],
            'link' => $global_array_cat[$catid]['link']
        ]);
        $catid = $global_array_cat[$catid]['parentid'];
    }
}

/**
 * Lấy danh sách video
 *
 * @param string $where
 * @param int    $limit
 * @param int    $offset
 * @param string $order
 * @param string $join
 * @return array
 */
function nv_video_list(string $where, int $limit, int $offset = 0, string $order = 't1.publtime DESC, t1.id DESC', string $join = ''): array
{
    global $db, $module_data, $module_name, $global_array_cat;

    $result = $db->query('SELECT t1.id, t1.catid, t1.title, t1.alias, t1.source, t1.source_id, t1.ratio, t1.duration, t1.image, t1.hometext, t1.hitstotal, t1.publtime
        FROM ' . NV_PREFIXLANG . '_' . $module_data . '_rows t1 ' . $join . '
        WHERE ' . $where . ' ORDER BY ' . $order . ' LIMIT ' . $limit . ' OFFSET ' . $offset);
    $list = [];
    while ($row = $result->fetch()) {
        $list[] = nv_video_admin_tools(Videos::extend($row, $global_array_cat, $module_name));
    }
    $result->closeCursor();

    return $list;
}

/**
 * Bổ sung liên kết sửa, xóa cho người quản trị
 *
 * @param array $row
 * @return array
 */
function nv_video_admin_tools(array $row): array
{
    global $admin_info, $module_name;

    if (defined('NV_IS_MODADMIN')) {
        $row['admin_checkss'] = csrf_create($admin_info['admin_id'] . '_' . $module_name . '_video');
        $row['admin_edit'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $row['id'];
    }

    return $row;
}

/**
 * Người xem có đang tìm kiếm, lọc hoặc đổi thứ tự không
 */
function nv_video_filtering(): bool
{
    global $video_filter;

    return $video_filter['q'] !== '' or $video_filter['cat'] or $video_filter['sort'] != 'new' or $video_filter['time'] != 'all';
}

/**
 * Tham số bộ lọc để nối vào địa chỉ trang
 */
function nv_video_filter_query(): string
{
    global $video_filter;

    $query = '';
    $video_filter['q'] !== '' && $query .= '&amp;q=' . urlencode(nv_unhtmlspecialchars($video_filter['q']));
    $video_filter['cat'] && $query .= '&amp;cat=' . $video_filter['cat'];
    $video_filter['sort'] != 'new' && $query .= '&amp;sort=' . $video_filter['sort'];
    $video_filter['time'] != 'all' && $query .= '&amp;time=' . $video_filter['time'];

    return $query;
}

/**
 * Điều kiện SQL của trang danh sách, gồm quyền xem và bộ lọc
 *
 * @param array|null $catids
 * @return string
 */
function nv_video_filter_where(?array $catids = null): string
{
    global $db, $video_filter, $global_array_cat;

    $where = Videos::where($global_array_cat, 't1.', $catids);
    if ($video_filter['q'] !== '') {
        $like = $db->quote('%' . $db->dblikeescape($video_filter['q'], true) . '%');
        $where .= ' AND (t1.title LIKE ' . $like . ' OR t1.hometext LIKE ' . $like . ' OR t1.keywords LIKE ' . $like . ')';
    }
    if ($video_filter['time'] != 'all') {
        $where .= ' AND ' . Videos::TIMES[$video_filter['time']];
    }

    return $where;
}

/**
 * Lấy một trang danh sách kèm phân trang, dùng cho trang chủ, chuyên mục và nhóm tin
 *
 * @param string $url    Địa chỉ trang khi chưa lọc
 * @param string $amp    Phần nối trước số trang khi chưa lọc
 * @param string $where
 * @param string $join
 * @param string $order  Thứ tự khi người xem chưa chọn
 * @return array         items, total, pages, page_url
 */
function nv_video_page(string $url, string $amp, string $where, string $join = '', string $order = ''): array
{
    global $db, $module_data, $page, $per_page, $video_filter, $nv_BotManager, $prevPage, $nextPage;

    $total = (int) $db->query('SELECT COUNT(*) FROM ' . NV_PREFIXLANG . '_' . $module_data . '_rows t1 ' . $join . ' WHERE ' . $where)->fetchColumn();
    $page_url = $url;
    if (nv_video_filtering()) {
        // Trang lọc có vô số tổ hợp, không cho máy tìm kiếm lập chỉ mục
        $nv_BotManager->setPrivate();
        $pages = nv_generate_page($url . nv_video_filter_query(), $total, $per_page, $page);
    } else {
        betweenURLs($page, ceil($total / $per_page), $url, $amp, $prevPage, $nextPage);
        $page > 1 && $page_url .= $amp . $page;
        $pages = nv_generate_page(['link' => $url, 'amp' => $amp], $total, $per_page, $page);
    }
    $sort = ($order !== '' and $video_filter['sort'] == 'new') ? $order : Videos::SORTS[$video_filter['sort']];

    return [
        'items' => nv_video_list($where, $per_page, ($page - 1) * $per_page, $sort, $join),
        'total' => $total,
        'pages' => $pages,
        'page_url' => $page_url
    ];
}

/**
 * Liên kết đăng nhập rồi quay lại trang đang xem
 *
 * @param string $url
 * @return string
 */
function nv_video_login_url(string $url): string
{
    return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=users&amp;' . NV_OP_VARIABLE . '=login&amp;nv_redirect=' . nv_redirect_encrypt(nv_url_rewrite(str_replace('&amp;', '&', $url), true));
}
