<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Tăng số này mỗi khi sửa file .tpl của module: Smarty không tự biên dịch lại file mẫu trên site đang chạy
const NV_HOME_TPL_VERSION = 'home110';

// Kiểu dữ liệu của một dòng thông tin công ty
const NV_HOME_TYPES = ['text', 'textarea', 'image', 'link', 'email', 'phone'];

/**
 * Tên bảng của module
 */
function nv_home_table($module_data, $suffix)
{
    return NV_PREFIXLANG . '_' . $module_data . '_' . $suffix;
}

/**
 * Tất cả danh mục (có lưu đệm), key là id
 */
function nv_home_cats($module_data, $module_name)
{
    global $nv_Cache;

    return $nv_Cache->db('SELECT * FROM ' . nv_home_table($module_data, 'cat') . ' ORDER BY weight ASC, id ASC', 'id', $module_name) ?: [];
}

/**
 * Các bài viết đang hiện của một danh mục (có lưu đệm)
 */
function nv_home_posts($module_data, $module_name, $catid, $limit)
{
    global $nv_Cache;

    return $nv_Cache->db('SELECT * FROM ' . nv_home_table($module_data, 'rows') . ' WHERE catid = ' . (int) $catid . ' AND status = 1 ORDER BY weight ASC, id ASC LIMIT ' . (int) $limit, 'id', $module_name) ?: [];
}

/**
 * Các dòng thông tin công ty (có lưu đệm), key là mã của dòng
 */
function nv_home_info_rows($module_data, $module_name)
{
    global $nv_Cache;

    return $nv_Cache->db('SELECT * FROM ' . nv_home_table($module_data, 'info') . ' ORDER BY weight ASC, id ASC', 'code', $module_name) ?: [];
}

/**
 * Địa chỉ ảnh để in ra, ảnh lưu theo đường dẫn tính từ thư mục gốc của site
 */
function nv_home_image($path)
{
    return $path === '' ? '' : NV_BASE_SITEURL . $path;
}

/**
 * Thêm địa chỉ ảnh đầy đủ và cờ có nội dung cho danh mục, bài viết
 */
function nv_home_row(array $row)
{
    // Dữ liệu bản 1.0.00 chưa nâng cấp: tiêu đề 3 của mục có link là chữ trên nút
    if (!isset($row['link_text'])) {
        $row += ['title4' => '', 'link' => '', 'newtab' => 0];
        $row['link_text'] = $row['link'] !== '' ? $row['title3'] : '';
        $row['link'] !== '' and $row['title3'] = '';
    }
    $row['image1'] = nv_home_image($row['image1']);
    $row['image2'] = nv_home_image($row['image2']);
    $row['has_body'] = nv_home_has_html($row['bodyhtml']);

    return $row;
}

/**
 * Nội dung soạn thảo có gì để hiện không
 */
function nv_home_has_html($html)
{
    return trim(str_replace('&nbsp;', ' ', strip_tags($html, '<img><iframe><video><audio><table><hr>'))) !== '';
}

/**
 * Dữ liệu chung cho phần cấu hình các block lấy bài theo danh mục
 */
function nv_home_block_config_tpl($file, $module, array $data_block, array $assign = [])
{
    global $nv_Lang, $site_mods;

    [, $dir] = get_block_tpl_dir($file, true, $module);
    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setCompileId(NV_HOME_TPL_VERSION);
    $tpl->setTemplateDir($dir);
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('CONFIG', $data_block);
    $tpl->assign('CATS', nv_home_cats($site_mods[$module]['module_data'], $module));
    foreach ($assign as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Dựng block từ file mẫu, kèm CSS của module
 */
function nv_home_block_tpl($file, $module, array $assign)
{
    global $nv_Lang, $site_mods;
    static $loaded = [];

    if (!isset($loaded[$module])) {
        addition_module_assets($module, 'css');
        $loaded[$module] = true;
    }
    $nv_Lang->loadModule($site_mods[$module]['module_file'], false, true);
    [, $dir] = get_block_tpl_dir($file, true, $module);
    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setCompileId(NV_HOME_TPL_VERSION);
    $tpl->setTemplateDir($dir);
    $tpl->assign('LANG', $nv_Lang);
    foreach ($assign as $key => $value) {
        $tpl->assign($key, $value);
    }
    $html = $tpl->fetch($file);
    $nv_Lang->changeLang();

    return $html;
}
