<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

function nv_weblinks_tpl($file, array $data)
{
    global $nv_Lang, $module_name;

    nv_weblinks_assets($module_name);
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
 * Thanh tìm kiếm, lọc chuyên mục và đổi kiểu xem
 *
 * @param string $view cat, grid hoặc list
 */
function nv_weblinks_toolbar($view, $catid = 0, $q = '')
{
    global $wl_cats, $wl_base, $module_name;

    // Địa chỉ gửi form tìm kiếm: theo dạng đã rewrite, tham số sẵn có chuyển thành ô ẩn để không bị mất
    $parts = explode('?', nv_url_rewrite($wl_base, true), 2);
    $hidden = [];
    parse_str(str_replace('&amp;', '&', $parts[1] ?? ''), $hidden);

    $chips = [];
    foreach ($wl_cats as $_id => $_cat) {
        $_cat['parentid'] == 0 and $chips[] = ['title' => $_cat['title'], 'link' => $_cat['link'], 'active' => $_id == $catid];
    }

    return [
        'view' => $view,
        'base' => $wl_base,
        'q' => nv_htmlspecialchars($q),
        'chips' => $chips,
        'all' => !$catid,
        'hidden' => array_map('nv_htmlspecialchars', $hidden),
        'action' => $parts[0]
    ];
}
