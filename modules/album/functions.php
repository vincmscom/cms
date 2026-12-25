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

use NukeViet\Module\album\Shared\Albums;

// Không cho truy cập trực tiếp vào op viewcat, detail
if (!in_array($op, ['viewcat', 'detail'], true)) {
    define('NV_IS_MOD_ALBUM', true);
}

$album_config = Albums::config($module_name);
$global_array_cat = Albums::cats($module_name);
$base_url = Albums::link($module_name);

// Bộ lọc của các trang danh sách
$album_filter = [
    'q' => $nv_Request->get_title('q', 'get', '', 100), // cùng cách mã hóa ký tự với tên album trong CSDL
    'sort' => $nv_Request->get_title('sort', 'get', 'new')
];
isset(Albums::SORTS[$album_filter['sort']]) || $album_filter['sort'] = 'new';

// Dạng lưới hoặc danh sách người xem đã chọn, do album.js ghi. Đọc ở máy chủ để trang không bị nhảy khi tải
$album_config['view'] = (string) filter_input(INPUT_COOKIE, 'nva_view');
in_array($album_config['view'], Albums::VIEWS, true) || $album_config['view'] = '';

$catid = 0;
$album_id = 0;
$page = ($album_filter['q'] !== '' or $album_filter['sort'] != 'new') ? $nv_Request->get_page('page', 'get', 1) : 1;

if ($op == 'main' and !empty($array_op)) {
    $count_op = count($array_op);
    $valid = false;

    if ($count_op == 1 and preg_match('/^page\-([0-9]+)$/', $array_op[0], $m)) {
        $page = (int) $m[1];
        $valid = true;
    } elseif ($count_op <= 2) {
        foreach ($global_array_cat as $_cat) {
            if ($_cat['alias'] === $array_op[0]) {
                $catid = $_cat['catid'];
                break;
            }
        }

        if ($count_op == 1) {
            $valid = $catid > 0;
            $valid && $op = 'viewcat';
        } elseif ($catid > 0 and preg_match('/^page\-([0-9]+)$/', $array_op[1], $m)) {
            $op = 'viewcat';
            $page = (int) $m[1];
            $valid = true;
        } elseif (preg_match('/^(.+)\-([0-9]+)$/', $array_op[1], $m)) {
            // Đường dẫn cũ sai chuyên mục sẽ được funcs/detail.php chuyển về đúng địa chỉ
            $op = 'detail';
            $album_id = (int) $m[2];
            $valid = true;
        }
    }

    if (!$valid) {
        nv_error404();
    }
    unset($count_op, $valid, $m, $_cat);
}

/**
 * Thêm chuyên mục và các chuyên mục cha vào thanh điều hướng
 */
function nv_album_breadcrumb(int $catid): void
{
    global $array_mod_title, $global_array_cat;

    $items = [];
    while ($catid > 0 and isset($global_array_cat[$catid])) {
        array_unshift($items, [
            'catid' => $catid,
            'title' => $global_array_cat[$catid]['title'],
            'link' => $global_array_cat[$catid]['link']
        ]);
        $catid = $global_array_cat[$catid]['parentid'];
    }
    $array_mod_title = $items;
}
