<?php

/**
 * VinCMS - Đa ngôn ngữ kiểu "nội dung dùng chung" và dịch bằng AI
 * Dựa trên NukeViet 5, giấy phép GNU/GPL version 2 or any later version
 *
 * Cấu hình (lang='sys', module='global', lưu trong data/config/config_global.php):
 *   i18n_shared  1 = bật chế độ nội dung dùng chung
 *   i18n_source  ngôn ngữ gốc chứa dữ liệu, mặc định = site_lang
 *   i18n_langs   các ngôn ngữ ảo, cách nhau dấu phẩy, vd "en,zh"
 * Cấu hình AI (lang='sys', module='i18n'): provider, api_key (đã mã hóa), api_url, model, effort, glossary, tone, auto
 */

use NukeViet\I18n\Store;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Đọc cấu hình chế độ dùng chung, thêm ngôn ngữ ảo vào danh sách ngôn ngữ ngoài site.
 * Gọi ở mainfile trước khi xác định ngôn ngữ.
 */
function nv_i18n_setup_global_config()
{
    global $global_config;

    $global_config['i18n_langs_array'] = [];
    $global_config['i18n_shared'] = (!empty($global_config['i18n_shared']) and !empty($global_config['lang_multi'])) ? 1 : 0;
    $source = (string) ($global_config['i18n_source'] ?? '');
    if (!preg_match('/^[a-z]{2}$/', $source)) {
        $source = (string) $global_config['site_lang'];
    }
    $global_config['i18n_source'] = $source;

    if (!$global_config['i18n_shared']) {
        return;
    }

    $langs = array_filter(array_map('trim', explode(',', (string) ($global_config['i18n_langs'] ?? ''))));
    foreach ($langs as $lang) {
        // Ngôn ngữ ảo phải có file chữ giao diện includes/language/xx/global.php và functions.php
        if (preg_match('/^[a-z]{2}$/', $lang) and $lang !== $source and file_exists(NV_ROOTDIR . '/includes/language/' . $lang . '/global.php') and file_exists(NV_ROOTDIR . '/includes/language/' . $lang . '/functions.php')) {
            $global_config['i18n_langs_array'][] = $lang;
        }
    }
    if (empty($global_config['i18n_langs_array'])) {
        $global_config['i18n_shared'] = 0;

        return;
    }
    $allow = is_array($global_config['allow_sitelangs']) ? $global_config['allow_sitelangs'] : array_filter(explode(',', (string) $global_config['allow_sitelangs']));
    $global_config['allow_sitelangs'] = array_values(array_unique(array_merge($allow, $global_config['i18n_langs_array'])));
}

/**
 * Ngôn ngữ ảo: không có bộ bảng riêng, đọc dữ liệu của ngôn ngữ gốc
 */
function nv_i18n_is_virtual($lang)
{
    global $global_config;

    return !empty($global_config['i18n_shared']) and in_array($lang, $global_config['i18n_langs_array'] ?? [], true);
}

/**
 * Ngôn ngữ của bộ bảng dữ liệu ứng với ngôn ngữ $lang
 */
function nv_i18n_data_lang($lang)
{
    global $global_config;

    return nv_i18n_is_virtual($lang) ? (string) $global_config['i18n_source'] : $lang;
}

/**
 * Khởi động lớp dịch, gọi ở cuối mainfile sau khi có $sys_mods
 */
function nv_i18n_boot()
{
    global $global_config, $db, $db_config, $sys_mods, $module_config;

    if (empty($global_config['i18n_shared'])) {
        return;
    }
    Store::boot($db, $db_config['prefix'], NV_PREFIXLANG, NV_LANG_DATA, $global_config['i18n_source'], $global_config['i18n_langs_array'], $sys_mods, defined('NV_ADMIN'));

    if (!Store::$active) {
        // Ngôn ngữ gốc: ghi lại op hiện tại để tạo link sang các ngôn ngữ ảo
        if (!defined('NV_ADMIN')) {
            $module = isset($_GET[NV_NAME_VARIABLE]) && is_string($_GET[NV_NAME_VARIABLE]) ? $_GET[NV_NAME_VARIABLE] : '';
            $op = isset($_GET[NV_OP_VARIABLE]) && is_string($_GET[NV_OP_VARIABLE]) ? $_GET[NV_OP_VARIABLE] : '';
            if ($module !== '' and !isset($sys_mods[$module]) and !empty($global_config['rewrite_op_mod'])) {
                $op = $module . ($op !== '' ? '/' . $op : '');
            }
            Store::$currentOp = $op;
        }

        return;
    }

    // Tên module, tên chức năng
    $titles = [];
    foreach ($sys_mods as $title => $row) {
        $titles[] = ['title' => $title, 'custom_title' => $row['custom_title'], 'site_title' => $row['site_title'], 'description' => $row['description'] ?? '', 'keywords' => $row['keywords'] ?? ''];
    }
    $titles = Store::translateRows('global', 'modules', $titles);
    foreach ($titles as $row) {
        // Tiêu đề trang để trống trong quản trị thì lõi đã lấy tên module: dùng tên module đã dịch
        $sameTitle = isset($sys_mods[$row['title']]['site_title']) && $sys_mods[$row['title']]['site_title'] === $sys_mods[$row['title']]['custom_title'];
        foreach (['custom_title', 'site_title', 'description', 'keywords'] as $f) {
            if (isset($sys_mods[$row['title']][$f])) {
                $sys_mods[$row['title']][$f] = $row[$f];
            }
        }
        $sameTitle && $sys_mods[$row['title']]['site_title'] = $sys_mods[$row['title']]['custom_title'];
        if (!empty($sys_mods[$row['title']]['funcs'])) {
            foreach ($sys_mods[$row['title']]['funcs'] as $fn => $func) {
                foreach (['func_custom_name', 'func_site_title'] as $f) {
                    if (!empty($func[$f])) {
                        $sys_mods[$row['title']]['funcs'][$fn][$f] = Store::t($func[$f], 'global');
                    }
                }
            }
        }
    }

    // Thông tin chung của site
    foreach (['site_name', 'site_description', 'site_keywords', 'site_address'] as $key) {
        if (!empty($global_config[$key]) and is_string($global_config[$key])) {
            $global_config[$key] = Store::t($global_config[$key], 'global');
        }
    }

    // Đổi alias dịch trên URL về alias gốc để module tìm được dữ liệu
    nv_i18n_map_request();
}

/**
 * Đổi op trên URL (alias đã dịch) về op gốc. Module luôn làm việc với alias gốc.
 */
function nv_i18n_map_request()
{
    global $global_config, $sys_mods;

    $module = isset($_GET[NV_NAME_VARIABLE]) && is_string($_GET[NV_NAME_VARIABLE]) ? $_GET[NV_NAME_VARIABLE] : '';
    $op = isset($_GET[NV_OP_VARIABLE]) && is_string($_GET[NV_OP_VARIABLE]) ? $_GET[NV_OP_VARIABLE] : '';
    if ($module !== '' and !isset($sys_mods[$module]) and !empty($global_config['rewrite_op_mod'])) {
        // Dạng URL bỏ tên module (rewrite_op_mod)
        $op = $module . ($op !== '' ? '/' . $op : '');
        $mapped = Store::mapOpIn($global_config['rewrite_op_mod'], NV_LANG_DATA, $op);
        if ($mapped !== $op) {
            $parts = explode('/', $mapped, 2);
            $_GET[NV_NAME_VARIABLE] = $parts[0];
            if (isset($parts[1])) {
                $_GET[NV_OP_VARIABLE] = $parts[1];
            }
        }
        Store::$currentOp = $mapped;

        return;
    }
    if ($module === '' or $op === '') {
        Store::$currentOp = $op;

        return;
    }
    $mapped = Store::mapOpIn($module, NV_LANG_DATA, $op);
    if ($mapped !== $op) {
        $_GET[NV_OP_VARIABLE] = $mapped;
    }
    Store::$currentOp = $mapped;
}

/**
 * Dịch chuỗi viết thẳng trong code hoặc tpl (khóa là chính chuỗi tiếng gốc).
 * Trong tpl: {'Đặt lịch ngay'|t} hoặc {'Đặt lịch ngay'|t:'datlich'}
 *
 * @param string $text   Chuỗi ở ngôn ngữ gốc
 * @param string $module Nhóm chuỗi, thường là tên module
 * @return string
 */
function nv_t($text, $module = 'global')
{
    if (!class_exists('\\NukeViet\\I18n\\Store', false) or !Store::translating()) {
        return (string) $text;
    }

    return Store::t((string) $text, (string) $module);
}

/**
 * Thay bản dịch cho danh sách dòng không đi qua $db->query (vd đọc từ cache tự viết, JOIN nhiều bảng)
 *
 * @param string $module_name
 * @param string $type  Khóa khai báo trong modules/<module>/i18n.php
 * @param array  $rows
 * @return array
 */
function nv_i18n_lang_assets()
{
    global $global_config, $language_array;

    $langs = array_merge((array) ($global_config['allow_sitelangs'] ?? []), (array) ($global_config['allow_adminlangs'] ?? []), (array) ($global_config['i18n_langs_array'] ?? []));
    $langs = array_unique(array_filter($langs, 'is_string'));
    // Chỉ kiểm tra lại khi danh sách ngôn ngữ đổi
    $key = md5(implode(',', $langs));
    $flag = NV_ROOTDIR . '/' . NV_DATADIR . '/i18n_assets_' . $key . '.txt';
    if (is_file($flag)) {
        return;
    }
    foreach ($langs as $lang) {
        Store::langAssets($lang);
    }
    foreach (glob(NV_ROOTDIR . '/' . NV_DATADIR . '/i18n_assets_*.txt') ?: [] as $old) {
        @unlink($old);
    }
    @file_put_contents($flag, implode(',', $langs));
}

function nv_i18n_link($link)
{
    // Liên kết lưu sẵn trong CSDL (menu, khối HTML) thường ghi cứng language=<tiếng gốc>.
    // Trang ngôn ngữ ảo: đổi sang ngôn ngữ đang xem để khách không bị đưa về trang tiếng gốc
    if (!class_exists('\\NukeViet\\I18n\\Store', false) or !Store::$active or !defined('NV_LANG_SOURCE') or NV_LANG_DATA === NV_LANG_SOURCE) {
        return $link;
    }

    return (string) preg_replace('/((?:\?|&|&amp;)' . preg_quote(NV_LANG_VARIABLE, '/') . '=)' . preg_quote(NV_LANG_SOURCE, '/') . '(?=&|#|$)/', '${1}' . NV_LANG_DATA, (string) $link);
}

function nv_i18n_rows($module_name, $type, $rows)
{
    if (!class_exists('\\NukeViet\\I18n\\Store', false) or !Store::$active or empty($rows)) {
        return $rows;
    }

    return Store::translateRows($module_name, $type, $rows);
}

/**
 * Như nv_i18n_rows() cho một dòng
 */
function nv_i18n_row($module_name, $type, $row)
{
    if (!class_exists('\\NukeViet\\I18n\\Store', false) or !Store::$active or empty($row)) {
        return $row;
    }

    return Store::translateRows($module_name, $type, $row, true);
}

/**
 * Link trang hiện tại ở các ngôn ngữ, dùng cho hreflang và nút chuyển ngôn ngữ
 *
 * @return array lang => ['lang', 'name', 'url', 'current']
 */
function nv_i18n_language_links()
{
    global $global_config, $language_array, $module_name, $home, $op;
    static $links = null;

    if ($links !== null) {
        return $links;
    }
    $links = [];
    if (empty($global_config['lang_multi'])) {
        return $links;
    }

    if (!empty($global_config['i18n_shared']) and class_exists('\\NukeViet\\I18n\\Store', false) and Store::$enabled) {
        // Chế độ dùng chung: mọi trang có ở mọi ngôn ngữ, cùng op
        $query = [];
        foreach ($_GET as $k => $v) {
            if (!in_array($k, [NV_LANG_VARIABLE, NV_NAME_VARIABLE, NV_OP_VARIABLE], true) and is_scalar($v) and preg_match('/^[a-zA-Z0-9\_]+$/', $k)) {
                $query[$k] = $v;
            }
        }
        $curOp = Store::$currentOp !== '' ? Store::$currentOp : (string) ($op ?? '');
        if ($curOp !== '' and defined('NV_REWRITE_EXTURL') and !empty($global_config['rewrite_exturl']) and !str_ends_with($curOp, $global_config['rewrite_exturl'])) {
            $curOp .= $global_config['rewrite_exturl'];
        }
        $urls = Store::alternates((string) ($module_name ?? ''), $curOp, !empty($home), $query);
        foreach ($urls as $lang => $url) {
            $links[$lang] = [
                'lang' => $lang,
                'name' => $language_array[$lang]['name'] ?? $lang,
                'url' => $url,
                'current' => $lang === NV_LANG_DATA
            ];
        }

        return $links;
    }

    // Kiểu cũ: mỗi ngôn ngữ một site riêng, chuyển về trang chủ ngôn ngữ đó
    foreach ($global_config['allow_sitelangs'] as $lang) {
        $url = nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . $lang, true);
        $links[$lang] = [
            'lang' => $lang,
            'name' => $language_array[$lang]['name'] ?? $lang,
            'url' => str_starts_with($url, 'http') ? $url : NV_MAIN_DOMAIN . $url,
            'current' => $lang === NV_LANG_DATA
        ];
    }

    return $links;
}

/**
 * Thẻ hreflang cho trang hiện tại (chỉ chế độ dùng chung, vì kiểu cũ không biết trang tương ứng)
 *
 * @return array mảng các thẻ link dạng ['rel' => 'alternate', 'hreflang' => .., 'href' => ..]
 */
function nv_i18n_hreflang_links()
{
    global $global_config;

    if (empty($global_config['i18n_shared']) or !class_exists('\\NukeViet\\I18n\\Store', false) or !Store::$enabled or defined('NV_ADMIN')) {
        return [];
    }
    $links = nv_i18n_language_links();
    $out = [];
    foreach ($links as $lang => $l) {
        $out[] = ['rel' => 'alternate', 'hreflang' => $lang, 'href' => htmlspecialchars($l['url'], ENT_QUOTES)];
    }
    if (isset($links[$global_config['i18n_source']])) {
        $out[] = ['rel' => 'alternate', 'hreflang' => 'x-default', 'href' => htmlspecialchars($links[$global_config['i18n_source']]['url'], ENT_QUOTES)];
    }

    return $out;
}

/**
 * Câu dặn thêm vào lời nhắc của AI (giải quẻ, luận tử vi...) để AI trả lời bằng ngôn ngữ khách đang xem.
 * Ngôn ngữ gốc tiếng Việt thì trả chuỗi rỗng, lời nhắc giữ nguyên như cũ.
 */
function nv_i18n_ai_reply_rule()
{
    global $language_array;

    if (!defined('NV_LANG_DATA') or NV_LANG_DATA === 'vi' or defined('NV_ADMIN')) {
        return '';
    }
    $name = ($language_array[NV_LANG_DATA]['language'] ?? NV_LANG_DATA) . ' (' . NV_LANG_DATA . ')';

    return "\n\nQUAN TRỌNG VỀ NGÔN NGỮ: Khách đang xem trang bằng " . $name . '. Viết toàn bộ câu trả lời bằng ' . $name
        . ', thay cho yêu cầu viết tiếng Việt ở trên. Dùng cách xưng hô lịch sự, tự nhiên của ngôn ngữ đó thay cho "em", "anh/chị".'
        . ' Tên quẻ, tên sao, thuật ngữ Hán Việt có thể giữ nguyên kèm giải thích ngắn. Khi cần nhắc số điện thoại khẩn cấp, khuyên khách gọi số cấp cứu ở nơi họ đang sống.';
}
