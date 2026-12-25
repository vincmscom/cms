<?php

/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

use NukeViet\Template\Config;

// Nạp sớm chuỗi ngôn ngữ để các trang tổng quan dùng được trước khi dựng khung
$nv_Lang->loadFile(NV_ROOTDIR . '/themes/admin_default/language/' . NV_LANG_INTERFACE . '.php');

// Thiết lập config riêng của giao diện
if (!empty($nv_Request) and $nv_Request->isset_request('store_theme_config', 'post')) {
    $respon = [
        'error' => 1,
        'message' => 'Unknow error'
    ];
    if (!defined('NV_IS_AJAX')) {
        $respon['message'] = 'Wrong ajax!!!';
        nv_jsonOutput($respon);
    }
    if (!csrf_check($nv_Request->get_string('store_theme_config', 'post'), $admin_info['admin_id'] . '_' . $admin_info['admin_theme'] . '_config')) {
        $respon['message'] = 'Wrong session!!!';
        nv_jsonOutput($respon);
    }

    $config_name = $nv_Request->get_title('config_name', 'post', '');
    $config_value = $nv_Request->get_title('config_value', 'post', '');

    $sql = "SELECT * FROM " . NV_AUTHORS_GLOBALTABLE . "_vars WHERE admin_id=" . $admin_info['admin_id'] . "
    AND theme=" . $db->quote($admin_info['admin_theme']) . " AND config_name=" . $db->quote($config_name);
    $row = $db->query($sql)->fetch();

    if (empty($row)) {
        $sql = "INSERT INTO " . NV_AUTHORS_GLOBALTABLE . "_vars (
            admin_id, theme, config_name, config_value
        ) VALUES (
            " . $admin_info['admin_id'] . ", " . $db->quote($admin_info['admin_theme']) . ",
            " . $db->quote($config_name) . ", " . $db->quote($config_value) . "
        )";
    } else {
        $sql = "UPDATE " . NV_AUTHORS_GLOBALTABLE . "_vars SET config_value=" . $db->quote($config_value) . " WHERE id=" . $row['id'];
    }
    $db->query($sql);

    $respon['error'] = 0;
    nv_jsonOutput($respon);
}

/**
 * Dựng menu dọc theo nhóm và danh sách chức năng cho ô tìm nhanh
 *
 * @param array $theme_config
 * @return array
 */
function vin_admin_nav($theme_config)
{
    global $global_config, $nv_Lang, $module_name, $op, $site_mods, $admin_mods, $admin_menu_mods, $submenu, $set_active_op;

    $base = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=';
    $current_op = (isset($set_active_op) and $set_active_op !== '') ? $set_active_op : ($op ?: 'main');
    $icons = [
        'settings' => 'fa-solid fa-gear', 'authors' => 'fa-solid fa-user-shield', 'database' => 'fa-solid fa-database',
        'emailtemplates' => 'fa-solid fa-envelope-open-text', 'extensions' => 'fa-solid fa-puzzle-piece', 'language' => 'fa-solid fa-language',
        'modules' => 'fa-solid fa-cubes', 'seotools' => 'fa-solid fa-magnifying-glass-chart', 'themes' => 'fa-solid fa-palette',
        'upload' => 'fa-solid fa-folder-open', 'webtools' => 'fa-solid fa-screwdriver-wrench', 'zalo' => 'fa-solid fa-comment-dots',
        'users' => 'fa-solid fa-users', 'contact' => 'fa-solid fa-envelope', 'news' => 'fa-solid fa-newspaper',
        'page' => 'fa-solid fa-file-lines', 'comment' => 'fa-solid fa-comments', 'inform' => 'fa-solid fa-bell',
        'banners' => 'fa-solid fa-rectangle-ad', 'statistics' => 'fa-solid fa-chart-column', 'feeds' => 'fa-solid fa-rss',
        'menu' => 'fa-solid fa-bars-staggered', 'voting' => 'fa-solid fa-square-poll-vertical', 'myapi' => 'fa-solid fa-key'
    ];
    $search = [];
    $link = function ($m, $o) use ($base) {
        return preg_match('/^\#/', (string) $o) ? '#' : $base . $m . '&amp;' . NV_OP_VARIABLE . '=' . $o;
    };

    $make = function ($m, $title) use ($base, $link, $icons, &$search, $module_name, $current_op, $site_mods, $admin_mods, $submenu) {
        $current = $m === $module_name;
        $list = $current ? (array) $submenu : (isset($site_mods[$m]) ? nv_get_submenu_mod($m) : nv_get_submenu($m));
        $item = [
            'title' => $title,
            'link' => $base . $m,
            'icon' => !empty($site_mods[$m]['icon']) ? $site_mods[$m]['icon'] : (!empty($admin_mods[$m]['icon']) ? $admin_mods[$m]['icon'] : ($icons[$m] ?? 'fa-solid fa-cube')),
            'active' => $current,
            'subs' => []
        ];
        $search[] = ['title' => $title, 'group' => '', 'link' => $item['link']];
        foreach ($list as $o => $t) {
            $sub = ['link' => $link($m, $o), 'active' => ($current and $current_op == $o), 'subs' => []];
            if (is_array($t)) {
                $sub['title'] = $t['title'] ?? $o;
                foreach (($t['submenu'] ?? []) as $so => $st) {
                    $active = ($current and $current_op == $so);
                    $sub['active'] = ($sub['active'] or $active);
                    $sub['subs'][] = ['title' => $st, 'link' => $link($m, $so), 'active' => $active];
                    $search[] = ['title' => $st, 'group' => $title, 'link' => $link($m, $so)];
                }
            } else {
                $sub['title'] = $t;
            }
            if ($sub['link'] != '#') {
                $search[] = ['title' => $sub['title'], 'group' => $title, 'link' => $sub['link']];
            }
            $item['subs'][] = $sub;
        }

        return $item;
    };

    $others = [];
    foreach ($admin_menu_mods as $m => $title) {
        if (isset($site_mods[$m])) {
            $others[$m] = $title;
        }
    }

    // Module được ghim: chuỗi rỗng nghĩa là quản trị đã bỏ ghim hết
    $pins = isset($theme_config['pinned_mods']) ? explode(',', $theme_config['pinned_mods']) : ['news', 'users', 'contact'];
    $pinned = [];
    foreach ($pins as $m) {
        if (isset($others[$m])) {
            $pinned[] = $make($m, $others[$m]) + ['name' => $m, 'pinned' => true];
            unset($others[$m]);
        }
    }

    $sections = [];
    // Nhóm do quản trị tự cấu hình được giữ nguyên
    foreach (nv_admin_menu_groups($theme_config['menu_groups'] ?? ($global_config['admin_menu_groups'] ?? ''), array_keys($others)) as $group) {
        $items = [];
        foreach ($group['mods'] as $m) {
            if (isset($others[$m])) {
                $items[] = $make($m, $others[$m]) + ['name' => $m, 'pinned' => false];
                unset($others[$m]);
            }
        }
        $sections[] = ['title' => $group['title'], 'items' => $items];
    }
    $items = [];
    foreach ($others as $m => $title) {
        $items[] = $make($m, $title) + ['name' => $m, 'pinned' => false];
    }
    if (!empty($items)) {
        $sections[] = ['title' => $nv_Lang->getGlobal('vin_other'), 'items' => $items];
    }

    // Chức năng hệ thống nằm ở cột biểu tượng
    $system = [];
    foreach ($admin_mods as $m => $info) {
        if ($m != 'siteinfo' and !isset($site_mods[$m]) and !empty($info['custom_title'])) {
            $system[] = $make($m, $info['custom_title']) + ['name' => $m];
        }
    }
    if (isset($admin_mods['siteinfo'])) {
        $system[] = $make('siteinfo', $admin_mods['siteinfo']['custom_title']) + ['name' => 'siteinfo'];
    }

    $unique = [];
    foreach ($search as $row) {
        $unique[$row['link'] . '|' . $row['title']] = $row;
    }

    return [$pinned, $sections, $system, array_values($unique)];
}

/**
 * Dữ liệu cho trang tổng quan: lời chào, lối tắt, hoạt động gần đây
 *
 * @return array
 */
function vin_admin_home()
{
    global $db, $db_config, $nv_Lang, $admin_info, $site_mods, $admin_mods;

    $base = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=';
    $quick = [];
    foreach ([
        ['news', 'content', 'vin_q_post', 'vin_q_post_note', 'fa-solid fa-pen-to-square', 'blue'],
        ['users', '', 'vin_q_users', 'vin_q_users_note', 'fa-solid fa-users', 'green'],
        ['contact', '', 'vin_q_contact', 'vin_q_contact_note', 'fa-solid fa-envelope', 'amber'],
        ['settings', '', 'vin_q_settings', 'vin_q_settings_note', 'fa-solid fa-gear', 'violet']
    ] as [$m, $o, $title, $note, $icon, $tone]) {
        if (isset($site_mods[$m]) or isset($admin_mods[$m])) {
            $quick[] = [
                'title' => $nv_Lang->getGlobal($title),
                'note' => $nv_Lang->getGlobal($note),
                'link' => $base . $m . ($o ? '&amp;' . NV_OP_VARIABLE . '=' . $o : ''),
                'icon' => $icon,
                'tone' => $tone
            ];
        }
    }

    $recent = [];
    if (defined('NV_IS_SPADMIN')) {
        $sth = $db->prepare('SELECT a.module_name, a.name_key, a.log_time, b.username FROM ' . $db_config['prefix'] . '_logs a
            LEFT JOIN ' . NV_USERS_GLOBALTABLE . ' b ON a.userid=b.userid
            WHERE a.lang=:lang ORDER BY a.id DESC LIMIT 6');
        $sth->execute([':lang' => NV_LANG_DATA]);
        while ($row = $sth->fetch()) {
            $m = $row['module_name'];
            $recent[] = [
                'module' => $site_mods[$m]['custom_title'] ?? $admin_mods[$m]['custom_title'] ?? ($m == 'login' ? $nv_Lang->getGlobal('vin_login') : $m),
                'action' => strip_tags($row['name_key']),
                'user' => $row['username'] ?: '—',
                'time' => nv_datetime_format($row['log_time'])
            ];
        }
    }

    return [
        'name' => $admin_info['full_name'] ?: $admin_info['username'],
        'quick' => $quick,
        'recent' => $recent,
        'logs_link' => $base . 'siteinfo&amp;' . NV_OP_VARIABLE . '=logs'
    ];
}

/**
 * @param string $contents
 * @param int $head_site
 * @return string
 */
function nv_admin_theme(?string $contents, $head_site = 1)
{
    global $admin_info, $nv_Lang, $global_config, $module_info, $page_title, $module_file, $module_name, $op, $client_info, $site_mods, $admin_mods, $db, $array_lang_admin, $select_options, $admin_menu_mods, $submenu, $set_active_op, $array_url_instruction, $array_mod_title, $my_head, $my_footer;

    $file_name_tpl = $head_site == 1 ? 'main.tpl' : 'content.tpl';
    $tpl_dir = get_tpl_dir($admin_info['admin_theme'], NV_DEFAULT_ADMIN_THEME, '/system/' . $file_name_tpl);

    $sql = "SELECT config_name, config_value FROM " . NV_AUTHORS_GLOBALTABLE . "_vars WHERE admin_id=" . $admin_info['admin_id'] . "
    AND theme=" . $db->quote($admin_info['admin_theme']) . " AND (lang='all' OR lang=" . $db->quote(NV_LANG_DATA) . ")";
    $theme_config = $db->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    !isset($theme_config['color_mode']) && $theme_config['color_mode'] = 'auto';
    !isset($theme_config['dir']) && ($theme_config['dir'] = Config::isRtl() ? 'rtl' : 'ltr');

    $nv_Lang->loadFile(NV_ROOTDIR . '/themes/' . $tpl_dir . '/language/' . NV_LANG_INTERFACE . '.php');

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->registerPlugin('modifier', 'datetime_format', 'nv_datetime_format');
    $tpl->registerPlugin('modifier', 'submenu', 'nv_get_submenu');
    $tpl->registerPlugin('modifier', 'submenumod', 'nv_get_submenu_mod');
    $tpl->setTemplateDir(NV_ROOTDIR . '/themes/' . $tpl_dir . '/system');
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('GCONFIG', $global_config);
    $tpl->assign('MODULE_INFO', $module_info);
    $tpl->assign('PAGE_TITLE', $page_title ?: $nv_Lang->getGlobal('admin_page'));
    $tpl->assign('BREADCRUMBS', $array_mod_title);
    $tpl->assign('MODULE_FILE', $module_file);
    $tpl->assign('MODULE_NAME', $module_name);
    $tpl->assign('OP', $op);
    $tpl->assign('ADMIN_INFO', $admin_info);
    $tpl->assign('OUTDATED_BROWSER', nv_outdated_browser());
    $tpl->assign('CLIENT_INFO', $client_info);
    $tpl->assign('SITE_MODS', $site_mods);
    $tpl->assign('ADMIN_MODS', $admin_mods);
    $tpl->assign('TCONFIG', $theme_config);
    $tpl->assign('LANG_ADMIN', $array_lang_admin);
    $tpl->assign('SELECT_OPTIONS', $select_options);
    $tpl->assign('HELP_URLS', $array_url_instruction);
    $tpl->assign('CONFIG_CHECKSS', csrf_create($admin_info['admin_id'] . '_' . $admin_info['admin_theme'] . '_config'));
    $tpl->assign('UPLOAD_CHECKSS', csrf_create($admin_info['admin_id'] . '_upload'));

    // Biến này để sử dụng trên các tệp khác gọi tpl
    $tpl->assign('ADMIN_THEME', $admin_info['admin_theme']);

    // Menu dọc và danh sách tìm nhanh
    [$pinned, $sections, $system, $search] = vin_admin_nav($theme_config);
    $tpl->assign('NAV_PINNED', $pinned);
    $tpl->assign('NAV_SYSTEM', $system);
    $is_home = ($head_site == 1 and $module_name == 'siteinfo' and (empty($op) or $op == 'main') and empty($_GET['edit']));
    $tpl->assign('VIN_HOME', $is_home ? vin_admin_home() : []);
    $tpl->assign('NAV_SECTIONS', $sections);
    $tpl->assign('NAV_SEARCH', $search);

    // Nút tùy chỉnh nhóm module ở right-sidebar
    $menu_groups_url = '';
    if (isset($admin_mods['authors'])) {
        $menu_groups_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=authors&amp;' . NV_OP_VARIABLE . '=menu-groups';
        // Khóa CSRF giống $csrf_key của authors/menu-groups
        $tpl->assign('MENU_GROUPS_CHECKSS', csrf_create($admin_info['admin_id'] . '_authors_menu-groups'));
        $tpl->assign('MENU_GROUPS_PERSONAL', isset($theme_config['menu_groups']));
    }
    $tpl->assign('MENU_GROUPS_URL', $menu_groups_url);

    // Icon site
    $site_favicon = NV_BASE_SITEURL . 'favicon.ico';
    if (!empty($global_config['site_favicon']) and file_exists(NV_ROOTDIR . '/' . $global_config['site_favicon'])) {
        $site_favicon = NV_BASE_SITEURL . $global_config['site_favicon'];
    }
    $tpl->assign('FAVICON', $site_favicon);

    // CSS riêng của module
    $theme_tpl = get_tpl_dir([$admin_info['admin_theme'], NV_DEFAULT_ADMIN_THEME], '', '/css/' . $module_file . '.css');
    $css_module = '';
    if (!empty($theme_tpl)) {
        $css_module = $theme_tpl . '/css/' . $module_file . ($theme_config['dir'] == 'rtl' ? '.rtl' : '') . '.css';
        if ($theme_config['dir'] == 'rtl' and !theme_file_exists($css_module)) {
            $css_module = $theme_tpl . '/css/' . $module_file . '.css';
        }
    }
    $tpl->assign('CSS_MODULE', $css_module ? (NV_STATIC_URL . 'themes/' . $css_module) : '');

    // JS riêng của module
    $theme_tpl = get_tpl_dir([$admin_info['admin_theme'], NV_DEFAULT_ADMIN_THEME], '', '/js/' . $module_file . '.js');
    $js_module = '';
    if (!empty($theme_tpl)) {
        $js_module = NV_STATIC_URL . 'themes/' . $theme_tpl . '/js/' . $module_file . '.js';
    }
    $tpl->assign('JS_MODULE', $js_module);

    $whitelisted_attr = ['target'];
    if (!empty($global_config['allowed_html_tags']) and in_array('iframe', $global_config['allowed_html_tags'])) {
        $whitelisted_attr[] = 'frameborder';
        $whitelisted_attr[] = 'allowfullscreen';
    }
    $tpl->assign('WHITELISTED_ATTR', "['" . implode("', '", $whitelisted_attr). "']");
    $tpl->assign('JSDATE_GET', nv_region_config('jsdate_get'));
    $tpl->assign('JSDATE_POST', nv_region_config('jsdate_post'));
    $tpl->assign('JS_AM', nv_region_config('am_char'));
    $tpl->assign('JS_PM', nv_region_config('pm_char'));

    $tpl->assign('MODULE_CONTENT', $contents);

    $sitecontent = $tpl->fetch($file_name_tpl);
    $sitecontent = str_replace('[THEME_ERROR_INFO]', nv_error_info(), $sitecontent);

    if (!empty($my_head)) {
        $sitecontent = preg_replace('/(<\/head>)/i', $my_head . '\\1', $sitecontent, 1);
    }
    if (!empty($my_footer)) {
        $sitecontent = preg_replace('/(<\/body>)/i', $my_footer . '\\1', $sitecontent, 1);
    }

    return $sitecontent;
}

/**
 * @param string $mod
 * @return array
 */
function nv_get_submenu($mod)
{
    // Các biến global này cần dùng khi include nên không xóa
    global $module_name, $global_config, $admin_mods, $nv_Lang;

    $submenu = [];

    if (file_exists(NV_ROOTDIR . '/' . NV_ADMINDIR . '/' . $mod . '/admin.menu.php')) {
        $nv_Lang->loadModule($mod, true, true);
        include NV_ROOTDIR . '/' . NV_ADMINDIR . '/' . $mod . '/admin.menu.php';
        $nv_Lang->changeLang();
    }

    return $submenu;
}

/**
 * @param string $module_name
 * @return array
 */
function nv_get_submenu_mod($module_name)
{
    // Các biến global này cần dùng khi include nên không xóa
    global $global_config, $db, $site_mods, $admin_info, $db_config, $admin_mods, $nv_Lang;

    $submenu = [];
    if (isset($site_mods[$module_name])) {
        $module_info = $site_mods[$module_name];
        $module_file = $module_info['module_file'];
        $module_data = $module_info['module_data'];
        if (file_exists(NV_ROOTDIR . '/modules/' . $module_file . '/admin.menu.php')) {
            $nv_Lang->loadModule($module_file, false, true);
            include NV_ROOTDIR . '/modules/' . $module_file . '/admin.menu.php';
            $nv_Lang->changeLang();
        }
    }

    return $submenu;
}
