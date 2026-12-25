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
use NukeViet\Module\album\Shared\Widgets;

/**
 * Dựng giao diện từ một tệp tpl của module
 */
function nv_album_theme(string $file, array $data): string
{
    global $module_name;

    $tpl = Widgets::tpl($module_name, $file);
    $tpl->assign('SPEEDS', Albums::speeds($data['SLIDER']['interval'] ?? 0));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Khung chung của trang chủ, chuyên mục và nhóm tin: banner, thanh chuyên mục, bộ lọc, cột bên
 *
 * @param array $page title, intro, catid (chuyên mục đang xem), op (tham số op của trang), view, shown, total, pages
 */
function nv_album_layout(string $body, array $page): string
{
    global $module_name, $global_array_cat, $album_config, $album_filter, $nv_Lang;

    $stats = Albums::stats($module_name, $global_array_cat);

    // Chuyên mục cấp 1 đang mở trên thanh chuyên mục
    $top = (int) $page['catid'];
    while ($top and $global_array_cat[$top]['parentid']) {
        $top = $global_array_cat[$top]['parentid'];
    }
    $tabs = [];
    foreach ($global_array_cat as $cat) {
        if (!$cat['parentid']) {
            $tabs[] = $cat + ['num' => $stats[$cat['catid']]['albums'], 'active' => $cat['catid'] == $top];
        }
    }

    $sidebar = '';
    if (!empty($album_config['show_sidebar'])) {
        $sidebar = Widgets::category($module_name, ['title' => $nv_Lang->getModule('site_cats'), 'framed' => true, 'compact' => true, 'show_num' => 1], (int) $page['catid']) .
            Widgets::albums($module_name, ['title' => $nv_Lang->getModule('site_newest'), 'framed' => true, 'compact' => true, 'numrow' => 3, 'style' => 'list'], [], '') .
            Widgets::slideshow($module_name, [
                'title' => $nv_Lang->getModule('site_slideshow'), 'framed' => true, 'compact' => true, 'thumbs' => 1, 'ratio' => '16-9',
                'album_id' => $album_config['home_album'], 'time' => $album_config['slide_time'], 'effect' => $album_config['slide_effect']
            ]);
    }

    // Gửi bộ lọc thẳng tới địa chỉ đã rewrite, nếu không hệ thống chuyển hướng và làm mất từ khóa.
    // Site tắt rewrite thì các tham số còn lại được đưa vào ô ẩn
    $action = explode('?', str_replace('&amp;', '&', nv_url_rewrite(Albums::link($module_name, $page['op']), true)), 2);
    parse_str($action[1] ?? '', $hidden);

    return nv_album_theme('layout.tpl', [
        'BODY' => $body,
        'PAGE' => $page,
        'CONFIG' => $album_config,
        'FILTER' => $album_filter,
        'SORTS' => array_keys(Albums::SORTS),
        'STATS' => $stats[$page['catid']] + ['ago' => Albums::ago($stats[$page['catid']]['last'])],
        'ACTION' => $action[0],
        'HIDDEN' => $hidden,
        'TOTAL' => $stats[0]['albums'],
        'TABS' => $tabs,
        'SUBCATS' => $page['catid'] ? array_filter($global_array_cat, fn ($cat) => $cat['parentid'] == $page['catid']) : [],
        'SIDEBAR' => $sidebar,
        'HOME_LINK' => Albums::link($module_name),
        'ADD_LINK' => defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content' : ''
    ]);
}

/**
 * Trang danh sách album: chuyên mục, nhóm tin hoặc kết quả tìm kiếm
 *
 * @param array $opts Điều kiện lọc của Albums::albums()
 * @param array $page Xem nv_album_layout()
 * @param string $base_url Địa chỉ trang khi chưa lọc
 */
function nv_album_list(array $opts, array $page, string $base_url, int $on_page): string
{
    global $module_name, $global_array_cat, $album_config, $album_filter;

    $opts += $album_filter;
    $per_page = (int) $album_config['cat_per_page'];
    $total = Albums::countAlbums($module_name, $global_array_cat, $opts);
    $albums = Albums::albums($module_name, $global_array_cat, $opts + ['limit' => $per_page, 'offset' => ($on_page - 1) * $per_page]);

    if (nv_album_filtering()) {
        $url = $base_url . ($album_filter['q'] !== '' ? '&amp;q=' . urlencode(nv_unhtmlspecialchars($album_filter['q'])) : '') . ($album_filter['sort'] != 'new' ? '&amp;sort=' . $album_filter['sort'] : '');
        $pages = nv_generate_page($url, $total, $per_page, $on_page);
    } else {
        $pages = nv_alias_page($page['title'], $base_url, $total, $per_page, $on_page);
    }
    $view = $album_config['view'] ?: ($global_array_cat[$page['catid']]['layout'] ?? '') ?: $album_config['default_view'];

    return nv_album_layout(nv_album_theme('list.tpl', ['ALBUMS' => $albums, 'VIEW' => $view]), $page + [
        'view' => $view,
        'shown' => count($albums),
        'total' => $total,
        'pages' => $pages
    ]);
}

/**
 * Người xem có đang tìm kiếm hoặc đổi thứ tự không
 */
function nv_album_filtering(): bool
{
    global $album_filter;

    return $album_filter['q'] !== '' or $album_filter['sort'] != 'new';
}
