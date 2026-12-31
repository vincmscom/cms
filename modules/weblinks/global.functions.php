<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Địa chỉ chuyên mục không được trùng tên chức năng
const NV_WEBLINKS_RESERVED = ['go', 'report', 'check', 'sitemap', 'search', 'rss', 'detail', 'viewcat', 'main'];

// Thuộc tính rel của link ra ngoài: khoá lưu trong CSDL => giá trị
const NV_WEBLINKS_REL = ['nofollow' => 'nofollow noopener', 'sponsored' => 'sponsored nofollow noopener', 'follow' => 'noopener'];

// Lý do báo cáo
const NV_WEBLINKS_REASONS = [1, 2, 3, 4, 5];

// Lỗi liên tiếp từ mức này mới coi là link hỏng, tránh báo nhầm khi máy chủ kia tạm ngưng
const NV_WEBLINKS_BROKEN = 2;

// Phiên bản cấu trúc dữ liệu
const NV_WEBLINKS_DB = 2;

// Biểu tượng chọn được cho chuyên mục (Font Awesome)
const NV_WEBLINKS_ICONS = ['folder-open', 'gear', 'screwdriver-wrench', 'briefcase', 'handshake', 'book-open', 'graduation-cap', 'users', 'globe', 'code', 'cloud', 'shield-halved', 'newspaper', 'landmark', 'cart-shopping', 'star', 'heart', 'link'];

// Màu mặc định khi chuyên mục chưa chọn
const NV_WEBLINKS_COLORS = ['#0757c2', '#067d45', '#d9670c', '#6f42c1', '#0b7d99', '#c2255c'];

require_once __DIR__ . '/http.php';

/**
 * Tên bảng của module
 */
function nv_weblinks_table($module_data, $suffix, $lang = NV_LANG_SOURCE)
{
    global $db_config;

    return $db_config['prefix'] . '_' . $lang . '_' . $module_data . '_' . $suffix;
}

/**
 * Bổ sung cột và bảng mới cho bản đã cài từ 5.0, không động tới dữ liệu cũ
 */
function nv_weblinks_upgrade($module_data, $module_name)
{
    global $db, $module_config, $nv_Cache;

    if ((int) ($module_config[$module_name]['db_ver'] ?? 1) >= NV_WEBLINKS_DB) {
        return;
    }
    $add = [
        'cat' => ['icon' => "varchar(30) NOT NULL DEFAULT ''", 'color' => "varchar(7) NOT NULL DEFAULT ''"],
        'rows' => ['featured' => "tinyint unsigned NOT NULL DEFAULT '0'"]
    ];
    foreach ($add as $suffix => $columns) {
        $table = nv_weblinks_table($module_data, $suffix);
        $has = $db->query('SHOW COLUMNS FROM ' . $table)->fetchAll(PDO::FETCH_COLUMN);
        foreach ($columns as $name => $type) {
            in_array($name, $has, true) or $db->exec('ALTER TABLE ' . $table . ' ADD ' . $name . ' ' . $type);
        }
    }
    $db->exec('CREATE TABLE IF NOT EXISTS ' . nv_weblinks_table($module_data, 'stats') . " (
     id int unsigned NOT NULL,
     day int unsigned NOT NULL,
     hits int unsigned NOT NULL DEFAULT '0',
     PRIMARY KEY (id, day),
     KEY day (day)
    ) ENGINE=InnoDB");
    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES (:lang, :module, 'db_ver', '" . NV_WEBLINKS_DB . "')");
    $sth->execute([':lang' => NV_LANG_SOURCE, ':module' => $module_name]);
    $module_config[$module_name]['db_ver'] = NV_WEBLINKS_DB;
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
}

/**
 * Số liên kết đang hiển thị của từng chuyên mục, gồm cả chuyên mục con
 */
function nv_weblinks_counts($module_data, $module_name, array $cats)
{
    global $nv_Cache;

    $own = $nv_Cache->db('SELECT catid, COUNT(*) AS num FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE status = 1 GROUP BY catid', 'catid', $module_name, '', 300);
    $counts = [];
    foreach ($cats as $catid => $cat) {
        $num = (int) ($own[$catid]['num'] ?? 0);
        foreach (array_keys(nv_weblinks_tree($cats, $catid)) as $sub) {
            $num += (int) ($own[$sub]['num'] ?? 0);
        }
        $counts[$catid] = $num;
    }

    return $counts;
}

/**
 * Bổ sung biểu tượng và màu cho chuyên mục
 */
function nv_weblinks_cat_style(array $cat)
{
    $cat['icon'] = in_array($cat['icon'] ?? '', NV_WEBLINKS_ICONS, true) ? $cat['icon'] : 'folder-open';
    $cat['color'] = preg_match('/^#[0-9a-f]{6}$/i', $cat['color'] ?? '') ? $cat['color'] : NV_WEBLINKS_COLORS[$cat['catid'] % count(NV_WEBLINKS_COLORS)];

    return $cat;
}

/**
 * Số lượt viết gọn: 1385 => 1.4k
 */
function nv_weblinks_short($num)
{
    return $num < 1000 ? (string) $num : rtrim(rtrim(number_format($num / 1000, 1, '.', ''), '0'), '.') . 'k';
}

/**
 * Nạp CSS và JS của module vào trang, kể cả khi block nằm ở module khác
 */
function nv_weblinks_assets($module_name)
{
    global $my_head, $my_footer;
    static $done = false;

    if ($done) {
        return;
    }
    $done = true;
    $asset = addition_module_assets($module_name, 'both', false);
    if ($asset['css'] !== '') {
        $my_head .= '<link rel="stylesheet" href="' . $asset['css'] . '?v=' . filemtime(NV_ROOTDIR . '/' . $asset['css_path']) . '">' . PHP_EOL;
    }
    if ($asset['js'] !== '') {
        $my_footer .= '<script src="' . $asset['js'] . '?v=' . filemtime(NV_ROOTDIR . '/' . $asset['js_path']) . '"' . (defined('NV_SCRIPT_NONCE') ? ' nonce="' . NV_SCRIPT_NONCE . '"' : '') . '></script>' . PHP_EOL;
    }
}

/**
 * Tất cả chuyên mục (có lưu đệm), key là catid
 */
function nv_weblinks_categories($module_data, $module_name)
{
    global $nv_Cache;

    return $nv_Cache->db('SELECT * FROM ' . nv_weblinks_table($module_data, 'cat') . ' ORDER BY weight ASC, catid ASC', 'catid', $module_name) ?: [];
}

/**
 * Sắp chuyên mục theo cây, thêm khoá lev
 */
function nv_weblinks_tree(array $cats, $parentid = 0, $lev = 0)
{
    $tree = [];
    foreach ($cats as $catid => $cat) {
        if ($cat['parentid'] == $parentid and $lev < 5) {
            $tree[$catid] = $cat + ['lev' => $lev];
            $tree += nv_weblinks_tree($cats, $catid, $lev + 1);
        }
    }

    return $tree;
}

/**
 * Các chuyên mục được hiển thị: đang bật và mọi chuyên mục cha cũng đang bật
 */
function nv_weblinks_visible_cats($module_data, $module_name)
{
    $all = nv_weblinks_categories($module_data, $module_name);
    $show = [];
    foreach ($all as $catid => $cat) {
        $node = $cat;
        for ($i = 0; $i < 6 and $node; ++$i) {
            if ($node['status'] != 1) {
                continue 2;
            }
            $node = $node['parentid'] ? ($all[$node['parentid']] ?? null) : false;
        }
        $node === false and $show[$catid] = $cat;
    }

    return $show;
}

/**
 * Đường dẫn ảnh của một liên kết hoặc chuyên mục
 */
function nv_weblinks_image($module_upload, $image)
{
    if (empty($image) or nv_is_url($image)) {
        return (string) $image;
    }

    return NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $image;
}

/**
 * Địa chỉ trong module (chưa rewrite)
 */
function nv_weblinks_url($module_name, $path = '')
{
    return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . ($path === '' ? '' : '&amp;' . NV_OP_VARIABLE . '=' . $path);
}

/**
 * Bổ sung địa chỉ, ảnh, tên miền cho một liên kết trong danh sách
 */
function nv_weblinks_item(array $row, array $cats, $module_name, $module_upload)
{
    global $global_config, $module_config;

    $row['link'] = nv_weblinks_url($module_name, $cats[$row['catid']]['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl']);
    $row['go'] = nv_weblinks_url($module_name, 'go/' . $row['id']);
    $row['rel'] = NV_WEBLINKS_REL[$row['rel']] ?? NV_WEBLINKS_REL['nofollow'];
    $row['image'] = nv_weblinks_image($module_upload, $row['image']);
    $row['domain'] = preg_replace('/^www\./i', '', (string) parse_url(nv_unhtmlspecialchars($row['url']), PHP_URL_HOST));
    $cat = nv_weblinks_cat_style($cats[$row['catid']]);
    $row['cat_title'] = $cat['title'];
    $row['cat_link'] = nv_weblinks_url($module_name, $cat['alias']);
    $row['color'] = $cat['color'];
    $row['letter'] = nv_htmlspecialchars(nv_strtoupper(nv_substr(nv_unhtmlspecialchars($row['title']), 0, 1)));
    $row['hits'] = nv_weblinks_short($row['hitstotal']);
    $warn = max(1, (int) ($module_config[$module_name]['report_warn'] ?? 3));
    $row['warning'] = ($row['reports'] >= $warn or $row['check_fail'] >= NV_WEBLINKS_BROKEN);
    // Chỉ ghi "Hoạt động" khi lần kiểm tra gần nhất thật sự thành công
    $row['state'] = $row['warning'] ? 'warning' : (($row['check_time'] and !$row['check_fail'] and $row['check_code'] >= 200 and $row['check_code'] < 300) ? 'ok' : '');

    return $row;
}

const NV_WEBLINKS_FIELDS = 'id, catid, title, alias, url, image, hometext, rel, addtime, hitstotal, reports, check_fail, check_time, check_code, edittime, featured';

/**
 * Liên kết đang hiển thị
 *
 * @param array $opt catid, hits (sắp theo lượt truy cập), featured, q (từ khoá), offset, limit, count (chỉ đếm)
 * @return array|int
 */
function nv_weblinks_query($module_data, $module_name, $module_upload, array $opt = [])
{
    global $db, $nv_Cache;

    $cats = nv_weblinks_visible_cats($module_data, $module_name);
    $ids = array_keys($cats);
    if (!empty($opt['catid'])) {
        $ids = isset($cats[$opt['catid']]) ? array_merge([(int) $opt['catid']], array_keys(nv_weblinks_tree($cats, (int) $opt['catid']))) : [];
    }
    if (empty($ids)) {
        return empty($opt['count']) ? [] : 0;
    }
    $from = ' FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE status = 1 AND catid IN (' . implode(',', array_map('intval', $ids)) . ')';
    empty($opt['featured']) or $from .= ' AND featured = 1';
    if (($opt['q'] ?? '') !== '') {
        // Cột chữ lưu dạng mã hoá HTML nên từ khoá cũng phải mã hoá
        $like = $db->quote('%' . addcslashes(nv_htmlspecialchars($opt['q']), '_%\\') . '%');
        $from .= ' AND (title LIKE ' . $like . ' OR hometext LIKE ' . $like . ' OR url LIKE ' . $like . ')';
    }
    if (!empty($opt['count'])) {
        return (int) $db->query('SELECT COUNT(*)' . $from)->fetchColumn();
    }
    $order = empty($opt['hits']) ? 'addtime DESC, id DESC' : 'hitstotal DESC, id DESC';
    $sql = 'SELECT ' . NV_WEBLINKS_FIELDS . $from . ' ORDER BY ' . $order . ' LIMIT ' . max(0, (int) ($opt['offset'] ?? 0)) . ', ' . max(1, min(1000, (int) ($opt['limit'] ?? 10)));
    // Kết quả tìm kiếm không lưu đệm để khỏi sinh quá nhiều file
    $rows = ($opt['q'] ?? '') !== '' ? $db->query($sql)->fetchAll() : $nv_Cache->db($sql, '', $module_name, '', 300);
    $items = [];
    foreach ($rows as $row) {
        $items[] = nv_weblinks_item($row, $cats, $module_name, $module_upload);
    }

    return $items;
}

/**
 * Kiểm tra một đợt liên kết đến hạn, cũ nhất trước
 *
 * @return int số liên kết đã kiểm tra
 */
function nv_weblinks_check_batch($module_data, $days, $limit = 3, $seconds = 20)
{
    global $db;

    $table = nv_weblinks_table($module_data, 'rows');
    $due = NV_CURRENTTIME - max(1, (int) $days) * 86400;
    $rows = $db->query('SELECT id, url, check_fail FROM ' . $table . ' WHERE status = 1 AND check_time < ' . $due . ' ORDER BY check_time ASC, id ASC LIMIT ' . (int) $limit)->fetchAll();
    // Số liệu theo ngày chỉ giữ 90 ngày
    $db->query('DELETE FROM ' . nv_weblinks_table($module_data, 'stats') . ' WHERE day < ' . (int) date('Ymd', NV_CURRENTTIME - 90 * 86400));
    $start = time();
    $done = 0;
    foreach ($rows as $row) {
        if (time() - $start >= $seconds) {
            break;
        }
        nv_weblinks_check_one($module_data, $row);
        ++$done;
    }

    return $done;
}

/**
 * Kiểm tra một liên kết và ghi kết quả
 */
function nv_weblinks_check_one($module_data, array $row)
{
    global $db;

    $res = nv_weblinks_fetch(nv_unhtmlspecialchars($row['url']), 16384, 8);
    $state = nv_weblinks_state($res);
    // Không xác định được (bị chặn, giới hạn tần suất) thì giữ nguyên số lần lỗi
    $fail = $state === 'ok' ? 0 : ($state === 'broken' ? min(250, $row['check_fail'] + 1) : (int) $row['check_fail']);
    $db->query('UPDATE ' . nv_weblinks_table($module_data, 'rows') . ' SET check_time = ' . time() . ', check_code = ' . (int) $res['code'] . ', check_fail = ' . $fail . ' WHERE id = ' . (int) $row['id']);

    return ['state' => $state, 'code' => (int) $res['code'], 'fail' => $fail];
}

/**
 * Dữ liệu có cấu trúc ItemList cho trang danh sách
 */
function nv_weblinks_schema_list(array $items)
{
    $list = [];
    $seen = [];
    foreach ($items as $item) {
        if (!isset($seen[$item['id']])) {
            $seen[$item['id']] = 1;
            $list[] = [
                '@type' => 'ListItem',
                'position' => count($list) + 1,
                'name' => nv_unhtmlspecialchars($item['title']),
                'url' => NV_MY_DOMAIN . nv_url_rewrite($item['link'], true)
            ];
        }
    }

    return ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $list];
}
