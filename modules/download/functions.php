<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_SYSTEM')) {
    exit('Stop!!!');
}

define('NV_IS_MOD_DOWNLOAD', true);

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

$dl_base = nv_download_base($module_name);
$dl_cats = [];
foreach (nv_download_categories($module_data, $module_name) as $_id => $_cat) {
    if ($_cat['status'] == 1) {
        $_cat['link'] = $dl_base . $_cat['alias'];
        $dl_cats[$_id] = $_cat;
    }
}
$per_page = max(1, (int) ($module_config[$module_name]['per_page'] ?? 12));
$page = 1;
$catid = 0;
$id = 0;

/**
 * Đọc page-N ở cuối địa chỉ, sai dạng thì trả 404
 */
$dl_page = function ($value) {
    if (!preg_match('/^page\-([0-9]{1,6})$/', (string) $value, $m) or $m[1] < 2) {
        nv_error404();
    }

    return (int) $m[1];
};

if ($op == 'main' and !empty($array_op)) {
    foreach ($dl_cats as $_id => $_cat) {
        if ($_cat['alias'] === $array_op[0]) {
            $catid = $_id;
            break;
        }
    }
    if (!$catid) {
        isset($array_op[1]) and nv_error404();
        $page = $dl_page($array_op[0]);
    } elseif (isset($array_op[2])) {
        nv_error404();
    } elseif (!isset($array_op[1])) {
        $op = 'viewcat';
    } elseif (str_starts_with($array_op[1], 'page-')) {
        $op = 'viewcat';
        $page = $dl_page($array_op[1]);
    } elseif (preg_match('/^.+\-([0-9]+)$/', $array_op[1], $m)) {
        $op = 'detail';
        $id = (int) $m[1];
    } else {
        nv_error404();
    }
}

// Menu chuyên mục cho giao diện ngoài site
foreach ($dl_cats as $_id => $_cat) {
    if ($_cat['parentid'] == 0) {
        $_sub = [];
        foreach ($dl_cats as $_sid => $_scat) {
            $_scat['parentid'] == $_id and $_sub[] = [$_scat['title'], $_scat['link'], (int) ($_sid == $catid)];
        }
        $nv_vertical_menu[] = [$_cat['title'], $_cat['link'], (int) ($_id == $catid), 'submenu' => $_sub];
    }
}
unset($_id, $_cat, $_sid, $_scat, $_sub);

/**
 * Dựng nội dung từ file mẫu
 */
function nv_download_tpl($file, array $data)
{
    global $nv_Lang, $module_name;

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir(get_module_tpl_dir($file));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('MODULE_NAME', $module_name);
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Bộ lọc người xem chọn trên địa chỉ
 */
function nv_download_filters()
{
    global $nv_Request;

    $fmt = $nv_Request->get_title('fmt', 'get', '', 10);
    $sort = $nv_Request->get_title('sort', 'get', '', 10);

    return [
        'fmt' => isset(NV_DOWNLOAD_FORMATS[$fmt]) ? $fmt : '',
        'sort' => in_array($sort, NV_DOWNLOAD_SORTS, true) ? $sort : 'new'
    ];
}

/**
 * Cột bên của các trang trong module
 */
function nv_download_sidebar(array $types, array $cfg = [])
{
    global $module_name, $module_info, $module_data, $module_upload, $module_file, $module_config;

    if (!($module_config[$module_name]['side_show'] ?? 1)) {
        return '';
    }
    $mod = ['module_data' => $module_data, 'module_upload' => $module_upload, 'module_file' => $module_file];
    $html = '';
    foreach ($types as $type) {
        if ($type == 'formats') {
            $list = nv_download_fmt_counts($module_data, $module_name, $cfg['catid'] ?? 0);
            $list and $html .= nv_download_tpl('formats.tpl', ['FORMATS' => $list, 'FMT' => $cfg['fmt'] ?? '', 'BASE' => $cfg['base']]);
        } elseif ($type == 'support') {
            $hotline = $module_config[$module_name]['hotline'] ?? '';
            $email = $module_config[$module_name]['support_email'] ?? '';
            ($hotline . $email) !== '' and $html .= nv_download_tpl('support.tpl', ['HOTLINE' => $hotline, 'EMAIL' => $email]);
        } else {
            $html .= nv_download_widget($type, $module_name, $mod, $cfg + ['boxed' => true, 'numrow' => $type == 'popular' ? 3 : 4]);
        }
    }

    return $html;
}

/**
 * Trang liệt kê: banner, thanh lọc, cột bên và danh sách
 *
 * @param array $o title, intro, stats, sections, items, children, tabs, base (địa chỉ để lọc), sidebar, generate_page, filters, q
 */
function nv_download_list_page(array $o)
{
    global $module_name, $module_config, $nv_Lang;

    $view = ($module_config[$module_name]['home_view'] ?? 'cat') == 'grid' ? 'grid' : 'list';

    return nv_download_tpl('main.tpl', [
        'TITLE' => $o['title'],
        'INTRO' => $o['intro'] ?? '',
        'STATS' => $o['stats'] ?? null,
        'UPLOAD_URL' => defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content' : '',
        'BASE' => $o['base'],
        'FILTERS' => $o['filters'],
        'Q' => $o['q'] ?? null,
        'FORMATS' => array_keys(NV_DOWNLOAD_FORMATS),
        'SORTS' => NV_DOWNLOAD_SORTS,
        'TABS' => $o['tabs'] ?? [],
        'SECTIONS' => $o['sections'] ?? null,
        'ITEMS' => $o['items'] ?? [],
        'VIEW' => $view,
        'SIDEBAR' => $o['sidebar'] ?? '',
        'GENERATE_PAGE' => $o['generate_page'] ?? ''
    ]);
}

/**
 * Nối tham số lọc vào địa chỉ
 */
function nv_download_filter_url($base, array $filters)
{
    $filters['fmt'] !== '' and $base .= '&amp;fmt=' . $filters['fmt'];
    $filters['sort'] !== 'new' and $base .= '&amp;sort=' . $filters['sort'];

    return $base;
}

/**
 * Dữ liệu cấu trúc kiểu danh sách cho trang liệt kê
 */
function nv_download_itemlist(array $items)
{
    $list = [];
    foreach ($items as $i => $item) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => NV_MY_DOMAIN . nv_url_rewrite(str_replace('&amp;', '&', $item['link']), true)];
    }

    return ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $list];
}
