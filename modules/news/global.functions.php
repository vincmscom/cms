<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Địa chỉ chuyên mục không được trùng các đường dẫn đã dùng
// Kiểu hiển thị trang chủ: danh sách, lưới, theo chuyên mục
const NV_NEWS_HOME_VIEWS = ['list', 'grid', 'cat'];

// Màu chủ đạo, tỉ lệ ảnh, các mục có thể bật tắt
const NV_NEWS_COLORS = ['green', 'blue'];
const NV_NEWS_RATIOS = ['16x9', '4x3', '3x2'];
const NV_NEWS_SHOWS = ['date' => 1, 'views' => 0, 'summary' => 1, 'cat' => 1, 'author' => 1];
// Kiểu trang chuyên mục: 0 danh sách (mặc định), 1 lưới, 2 danh sách, 3 chia theo chuyên mục con
const NV_NEWS_CAT_VIEWS = [0 => 'list', 1 => 'grid', 2 => 'list', 3 => 'sub'];
// Số kiểu bố cục chuyên mục ở trang chủ
const NV_NEWS_STYLES = 6;

// Nguồn tin và kiểu hiển thị của block Khối tin
const NV_NEWS_BOX_SOURCES = ['latest', 'popular', 'group', 'cat'];
const NV_NEWS_BOX_STYLES = ['list', 'split', 'center', 'timeline', 'big'];

const NV_NEWS_RESERVED = ['tag', 'groups', 'sitemap', 'search', 'rss', 'detail', 'viewcat', 'main'];

/**
 * Tên bảng của module
 */
function nv_news_table($module_data, $suffix, $lang = NV_LANG_SOURCE)
{
    global $db_config;

    return $db_config['prefix'] . '_' . $lang . '_' . $module_data . '_' . $suffix;
}

/**
 * Tất cả chuyên mục (có lưu đệm), key là catid
 */
function nv_news_categories($module_data, $module_name)
{
    global $nv_Cache;

    $list = $nv_Cache->db('SELECT * FROM ' . nv_news_table($module_data, 'cat') . ' ORDER BY weight ASC, catid ASC', 'catid', $module_name);

    return $list ?: [];
}

/**
 * Sắp chuyên mục theo cây, thêm khoá lev
 */
function nv_news_cat_tree(array $cats, $parentid = 0, $lev = 0)
{
    $tree = [];
    foreach ($cats as $catid => $cat) {
        if ($cat['parentid'] == $parentid and $lev < 5) {
            $tree[$catid] = $cat + ['lev' => $lev];
            $tree += nv_news_cat_tree($cats, $catid, $lev + 1);
        }
    }

    return $tree;
}

/**
 * Đường dẫn ảnh đã thu nhỏ (WebP) nếu có, không thì ảnh gốc
 *
 * @param string $image đường dẫn tương đối trong thư mục tải lên của module
 * @param string $size t (danh sách) hoặc l (chi tiết)
 */
function nv_news_image($module_upload, $image, $size = 't')
{
    if (empty($image)) {
        return '';
    }
    if (nv_is_url($image)) {
        return $image;
    }
    $webp = NV_FILES_DIR . '/' . $module_upload . '/' . $image . '.' . $size . '.webp';
    if (is_file(NV_ROOTDIR . '/' . $webp)) {
        return NV_BASE_SITEURL . $webp;
    }

    return NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $image;
}

/**
 * Tạo ảnh WebP 480px và 1200px. Máy chủ không có GD/WebP thì bỏ qua, dùng ảnh gốc
 */
function nv_news_make_thumbs($module_upload, $image)
{
    $source = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $image;
    if (empty($image) or !function_exists('imagewebp') or !is_file($source)) {
        return;
    }
    $info = @getimagesize($source);
    // Ảnh quá lớn dễ làm tràn bộ nhớ trên hosting thông thường
    if (empty($info) or $info[0] * $info[1] > 24000000) {
        return;
    }
    $loaders = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_WEBP => 'imagecreatefromwebp'];
    if (!isset($loaders[$info[2]]) or !function_exists($loaders[$info[2]])) {
        return;
    }
    $src = @$loaders[$info[2]]($source);
    if (!$src) {
        return;
    }
    $target = NV_ROOTDIR . '/' . NV_FILES_DIR . '/' . $module_upload . '/' . $image;
    if (!is_dir(dirname($target))) {
        @mkdir(dirname($target), 0755, true);
    }
    foreach (['t' => 480, 'l' => 1200] as $size => $width) {
        $w = min($width, $info[0]);
        $h = max(1, (int) round($info[1] * $w / $info[0]));
        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);
        @imagewebp($dst, $target . '.' . $size . '.webp', 80);
    }
}

/**
 * Ghi các lượt xem đang chờ vào CSDL
 */
function nv_news_flush_hits($module_data)
{
    global $db;

    $file = NV_ROOTDIR . '/' . NV_DATADIR . '/news_hits_' . NV_LANG_DATA . '_' . $module_data . '.log';
    $tmp = $file . '.' . getmypid();
    if (!is_file($file) or !@rename($file, $tmp)) {
        return;
    }
    $counts = array_count_values(file($tmp, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []);
    $sth = $db->prepare('UPDATE ' . nv_news_table($module_data, 'rows') . ' SET hitstotal = hitstotal + :n WHERE id = :id');
    foreach ($counts as $id => $n) {
        $sth->bindValue(':n', $n, PDO::PARAM_INT);
        $sth->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $sth->execute();
    }
    @unlink($tmp);
}

/**
 * Cộng một lượt xem: ghi tạm ra file, 5 phút mới ghi CSDL một lần
 */
function nv_news_hit($module_data, $id)
{
    $base = NV_ROOTDIR . '/' . NV_DATADIR . '/news_hits_' . NV_LANG_DATA . '_' . $module_data;
    @file_put_contents($base . '.log', ((int) $id) . "\n", FILE_APPEND | LOCK_EX);
    if (!is_file($base . '.time')) {
        @touch($base . '.time');
    } elseif (NV_CURRENTTIME - filemtime($base . '.time') >= 300) {
        @touch($base . '.time');
        nv_news_flush_hits($module_data);
    }
}

/**
 * Tách ô từ khoá thành thẻ: [alias => tên]
 */
function nv_news_tags($keywords)
{
    $tags = [];
    foreach (explode(',', (string) $keywords) as $title) {
        $title = trim($title);
        $alias = $title === '' ? '' : nv_substr(change_alias($title), 0, 120);
        if ($alias !== '' and !preg_match('/^page\-[0-9]+$/i', $alias)) {
            $tags[$alias] = nv_substr($title, 0, 120);
        }
    }

    return $tags;
}

/**
 * Ghi lại thẻ của một bài viết
 */
function nv_news_save_tags($module_data, $id, $keywords, $lang = NV_LANG_SOURCE)
{
    global $db;

    $table = nv_news_table($module_data, 'tag_rows', $lang);
    $db->query('DELETE FROM ' . $table . ' WHERE id = ' . (int) $id);
    $sth = $db->prepare('REPLACE INTO ' . $table . ' (alias, id, title) VALUES (:alias, :id, :title)');
    foreach (nv_news_tags($keywords) as $alias => $title) {
        $sth->execute([':alias' => $alias, ':id' => (int) $id, ':title' => $title]);
    }
}

/**
 * Tuỳ chọn hiển thị đã kiểm tra hợp lệ
 */
function nv_news_display(array $config)
{
    $color = $config['color'] ?? '';
    $ratio = $config['ratio'] ?? '';
    $display = [
        'color' => in_array($color, NV_NEWS_COLORS, true) ? $color : 'green',
        'ratio' => in_array($ratio, NV_NEWS_RATIOS, true) ? $ratio : '16x9',
        'columns' => max(2, min(4, (int) ($config['columns'] ?? 3)))
    ];
    foreach (NV_NEWS_SHOWS as $key => $default) {
        $display[$key] = (int) ($config['show_' . $key] ?? $default);
    }

    return $display;
}

/**
 * Chuyên mục gốc theo thứ tự ở trang chủ
 */
function nv_news_home_order(array $cats)
{
    $roots = array_filter($cats, fn($cat) => $cat['parentid'] == 0);
    uasort($roots, fn($a, $b) => [$a['home_weight'] ?? 0, $a['weight']] <=> [$b['home_weight'] ?? 0, $b['weight']]);

    return $roots;
}

/**
 * Nạp CSS và JS của module (dùng được cả ở trang không thuộc module)
 */
function nv_news_assets()
{
    global $global_config, $my_head, $my_footer;

    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    foreach (['css', 'js'] as $type) {
        $theme = theme_file_exists($global_config['module_theme'] . '/' . $type . '/vnews.' . $type) ? $global_config['module_theme'] : NV_DEFAULT_SITE_THEME;
        $url = NV_STATIC_URL . 'themes/' . $theme . '/' . $type . '/vnews.' . $type . '?t=' . $global_config['timestamp'];
        if ($type == 'css') {
            $my_head .= '<link rel="stylesheet" href="' . $url . '">' . PHP_EOL;
        } else {
            $my_footer .= '<script src="' . $url . '"></script>' . PHP_EOL;
        }
    }
}

/**
 * Dựng HTML một block của module, kèm CSS, JS
 */
function nv_news_block_fetch($module, $file, array $data)
{
    global $site_mods, $module_config, $nv_Lang;

    nv_news_assets();
    $nv_Lang->loadModule($site_mods[$module]['module_file'], false, true);

    [, $dir] = get_block_tpl_dir($file, true, $module);
    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir($dir);
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('D', nv_news_display($module_config[$module] ?? []));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }
    $html = $tpl->fetch($file);
    $nv_Lang->changeLang();

    return $html;
}

/**
 * Trang cấu hình một block
 */
function nv_news_block_config($module, $file, array $data)
{
    global $nv_Lang;

    [, $dir] = get_block_tpl_dir($file, true, $module);
    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir($dir);
    $tpl->assign('LANG', $nv_Lang);
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Địa chỉ một bài viết (chưa rewrite)
 */
function nv_news_link($module_name, $catalias, $alias, $id)
{
    global $global_config;

    return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $catalias . '/' . $alias . '-' . $id . $global_config['rewrite_exturl'];
}

/**
 * Bài đã đăng thuộc các chuyên mục đang bật, dùng cho block, RSS và API
 *
 * @param array $opt catid, gid, tag, q, days, hits (sắp theo lượt xem), offset, limit, count (chỉ đếm)
 * @return array|int
 */
function nv_news_query($module_data, $module_name, $module_upload, array $opt = [])
{
    global $db;

    $cats = [];
    foreach (nv_news_categories($module_data, $module_name) as $catid => $cat) {
        $cat['status'] == 1 and $cats[$catid] = $cat;
    }
    $ids = array_keys($cats);
    if (!empty($opt['catid'])) {
        $ids = isset($cats[$opt['catid']]) ? array_merge([(int) $opt['catid']], array_keys(nv_news_cat_tree($cats, (int) $opt['catid']))) : [];
    }
    if (empty($ids)) {
        return empty($opt['count']) ? [] : 0;
    }

    $from = ' FROM ' . nv_news_table($module_data, 'rows') . ' r';
    $where = ' WHERE r.status = 1 AND r.publtime <= ' . NV_CURRENTTIME . ' AND r.catid IN (' . implode(',', array_map('intval', $ids)) . ')';
    $params = [];
    if (!empty($opt['gid'])) {
        $from .= ' INNER JOIN ' . nv_news_table($module_data, 'group_rows') . ' g ON g.id = r.id AND g.gid = ' . (int) $opt['gid'];
    }
    if (!empty($opt['tag'])) {
        $from .= ' INNER JOIN ' . nv_news_table($module_data, 'tag_rows') . ' t ON t.id = r.id AND t.alias = :tag';
        $params[':tag'] = $opt['tag'];
    }
    if (!empty($opt['q'])) {
        $where .= ' AND r.title LIKE :q';
        $params[':q'] = '%' . addcslashes($opt['q'], '_%\\') . '%';
    }
    if (!empty($opt['days'])) {
        $where .= ' AND r.publtime >= ' . (NV_CURRENTTIME - (int) $opt['days'] * 86400);
    }

    if (!empty($opt['count'])) {
        $sth = $db->prepare('SELECT COUNT(*)' . $from . $where);
        $sth->execute($params);

        return (int) $sth->fetchColumn();
    }

    $order = empty($opt['hits']) ? 'r.publtime DESC, r.id DESC' : 'r.hitstotal DESC, r.publtime DESC';
    $sth = $db->prepare('SELECT r.id, r.catid, r.title, r.alias, r.hometext, r.image, r.imagealt, r.publtime, r.hitstotal' . $from . $where . ' ORDER BY ' . $order . ' LIMIT ' . max(0, (int) ($opt['offset'] ?? 0)) . ', ' . max(1, min(50, (int) ($opt['limit'] ?? 10))));
    $sth->execute($params);
    $items = [];
    while ($row = $sth->fetch()) {
        $row['link'] = nv_news_link($module_name, $cats[$row['catid']]['alias'], $row['alias'], $row['id']);
        $row['cat_title'] = $cats[$row['catid']]['title'];
        $row['image'] = nv_news_image($module_upload, $row['image'], 't');
        $row['imagealt'] = $row['imagealt'] ?: $row['title'];
        $row['date'] = nv_date_format(1, $row['publtime']);
        $row['views'] = number_format((int) $row['hitstotal'], 0, ',', '.');
        $row['cat_link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $cats[$row['catid']]['alias'];
        // Mốc giờ cho dòng thời gian: trong ngày chỉ hiện giờ
        $row['time'] = date(date('Ymd', $row['publtime']) == date('Ymd', NV_CURRENTTIME) ? 'H:i' : 'd/m H:i', $row['publtime']);
        $items[] = $row;
    }

    return $items;
}

