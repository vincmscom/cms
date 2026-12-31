<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Kiểu hiển thị trang chủ: danh sách, lưới, theo chuyên mục
const NV_DOWNLOAD_HOME_VIEWS = ['list', 'grid', 'cat'];

// Địa chỉ chuyên mục không được trùng tên chức năng của module
const NV_DOWNLOAD_RESERVED = ['main', 'viewcat', 'detail', 'groups', 'search', 'getfile', 'report', 'sitemap', 'rss'];

// Lý do báo lỗi: khoá ngôn ngữ là report_reason_N
const NV_DOWNLOAD_REASONS = [1, 2, 3, 4];

// Không bao giờ cho tải lên các đuôi này, kể cả khi cấu hình cho phép
const NV_DOWNLOAD_FORBID_EXT = ['php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'pht', 'phps', 'phar', 'cgi', 'pl', 'py', 'sh', 'asp', 'aspx', 'jsp', 'htaccess', 'shtml', 'htm', 'html', 'js', 'svg'];

// Nhóm định dạng dùng để lọc và chọn màu biểu tượng
const NV_DOWNLOAD_FORMATS = [
    'pdf' => ['pdf'],
    'word' => ['doc', 'docx', 'odt', 'rtf', 'txt'],
    'excel' => ['xls', 'xlsx', 'csv', 'ods'],
    'ppt' => ['ppt', 'pptx', 'odp'],
    'zip' => ['zip', 'rar', '7z', 'gz'],
    'soft' => ['exe', 'msi', 'apk', 'dmg', 'iso', 'pkg'],
    'media' => ['mp3', 'mp4', 'jpg', 'jpeg', 'png', 'gif', 'webp']
];
const NV_DOWNLOAD_PREVIEW = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];
const NV_DOWNLOAD_SORTS = ['new', 'down', 'rate', 'name'];
const NV_DOWNLOAD_ICONS = ['folder-open', 'file-lines', 'file-signature', 'gear', 'book', 'graduation-cap', 'chart-column', 'screwdriver-wrench', 'video', 'music', 'image'];

/**
 * Đuôi file lấy từ tên file hoặc địa chỉ
 */
function nv_download_ext($name)
{
    $ext = strtolower(pathinfo((string) parse_url(nv_unhtmlspecialchars($name), PHP_URL_PATH), PATHINFO_EXTENSION));

    return preg_match('/^[a-z0-9]{1,10}$/', $ext) ? $ext : '';
}

/**
 * Nhóm định dạng của một đuôi file
 */
function nv_download_fmt($ext)
{
    foreach (NV_DOWNLOAD_FORMATS as $key => $list) {
        if (in_array($ext, $list, true)) {
            return $key;
        }
    }

    return 'other';
}

/**
 * Nâng cấp bảng của bản cũ, giữ nguyên dữ liệu
 */
function nv_download_upgrade($module_data, $module_name)
{
    global $db, $module_config, $nv_Cache;

    static $done = [];
    if (isset($done[$module_name]) or ($module_config[$module_name]['schema'] ?? '') == '2') {
        return;
    }
    $done[$module_name] = true;

    $add = [
        'cat' => ['icon' => "varchar(40) NOT NULL DEFAULT ''"],
        'rows' => ['language' => "varchar(50) NOT NULL DEFAULT ''", 'changelog' => 'text NULL', 'rating_total' => "int unsigned NOT NULL DEFAULT '0'", 'rating_num' => "int unsigned NOT NULL DEFAULT '0'"],
        'files' => ['ext' => "varchar(10) NOT NULL DEFAULT ''"]
    ];
    foreach ($add as $suffix => $columns) {
        $table = nv_download_table($module_data, $suffix);
        $have = $db->query('SHOW COLUMNS FROM ' . $table)->fetchAll(PDO::FETCH_COLUMN);
        foreach ($columns as $column => $type) {
            in_array($column, $have) or $db->query('ALTER TABLE ' . $table . ' ADD ' . $column . ' ' . $type);
        }
    }
    $db->query('CREATE TABLE IF NOT EXISTS ' . nv_download_table($module_data, 'rating') . " (id int unsigned NOT NULL, userid mediumint unsigned NOT NULL DEFAULT '0', ip varchar(45) NOT NULL DEFAULT '', score tinyint unsigned NOT NULL, addtime int unsigned NOT NULL DEFAULT '0', PRIMARY KEY (id, userid, ip)) ENGINE=InnoDB");

    $table = nv_download_table($module_data, 'files');
    foreach ($db->query('SELECT fid, title, path, is_link FROM ' . $table . " WHERE ext = ''")->fetchAll() as $file) {
        $ext = nv_download_ext($file['is_link'] ? $file['path'] : $file['title']);
        $ext !== '' and $db->query('UPDATE ' . $table . ' SET ext = ' . $db->quote($ext) . ' WHERE fid = ' . (int) $file['fid']);
    }

    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES (:lang, :module, 'schema', '2')");
    $sth->execute([':lang' => NV_LANG_SOURCE, ':module' => $module_name]);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
}

/**
 * Tên bảng của module
 */
function nv_download_table($module_data, $suffix, $lang = NV_LANG_SOURCE)
{
    global $db_config;

    return $db_config['prefix'] . '_' . $lang . '_' . $module_data . '_' . $suffix;
}

/**
 * Tất cả chuyên mục (có lưu đệm), key là catid
 */
function nv_download_categories($module_data, $module_name)
{
    global $nv_Cache;

    nv_download_upgrade($module_data, $module_name);
    $list = $nv_Cache->db('SELECT * FROM ' . nv_download_table($module_data, 'cat') . ' ORDER BY weight ASC, catid ASC', 'catid', $module_name);

    return $list ?: [];
}

/**
 * Sắp chuyên mục theo cây, thêm khoá lev
 */
function nv_download_cat_tree(array $cats, $parentid = 0, $lev = 0)
{
    $tree = [];
    foreach ($cats as $catid => $cat) {
        if ($cat['parentid'] == $parentid and $lev < 5) {
            $tree[$catid] = $cat + ['lev' => $lev];
            $tree += nv_download_cat_tree($cats, $catid, $lev + 1);
        }
    }

    return $tree;
}

/**
 * Địa chỉ gốc của module (chưa rewrite), kết thúc bằng &op=
 */
function nv_download_base($module_name)
{
    return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=';
}

/**
 * Đường dẫn ảnh đã thu nhỏ (WebP) nếu có, không thì ảnh gốc
 *
 * @param string $size t (danh sách) hoặc l (chi tiết)
 */
function nv_download_image($module_upload, $image, $size = 't')
{
    if (empty($image)) {
        return '';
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
function nv_download_make_thumbs($module_upload, $image)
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
 * Thư mục chứa file tải về, chặn truy cập trực tiếp
 */
function nv_download_file_dir($module_upload)
{
    $dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/files';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    if (!is_file($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Deny from all\n</IfModule>\n");
    }
    if (!is_file($dir . '/web.config')) {
        @file_put_contents($dir . '/web.config', '<?xml version="1.0" encoding="UTF-8"?><configuration><system.webServer><authorization><deny users="*" /></authorization></system.webServer></configuration>');
    }
    is_file($dir . '/index.html') or @file_put_contents($dir . '/index.html', '');

    return $dir;
}

/**
 * Đường dẫn thật của một file đã tải lên, rỗng nếu không hợp lệ
 */
function nv_download_file_path($module_upload, $path)
{
    if (!preg_match('/^[a-f0-9]{32}\.dat$/', $path)) {
        return '';
    }
    $file = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/files/' . $path;

    return is_file($file) ? $file : '';
}

/**
 * Dung lượng dễ đọc
 */
function nv_download_size($size)
{
    $size = (float) $size;
    if ($size <= 0) {
        return '';
    }
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = min(4, (int) floor(log($size, 1024)));

    return round($size / pow(1024, $i), $i ? 1 : 0) . ' ' . $units[$i];
}

/**
 * Chuyên mục đang bật
 */
function nv_download_active_cats($module_data, $module_name)
{
    return array_filter(nv_download_categories($module_data, $module_name), fn($c) => $c['status'] == 1);
}

/**
 * Điều kiện lọc dùng chung cho danh sách và thống kê
 *
 * @param array $opt catid, gid, q, fmt
 * @return array|null [from, where, params], null nếu chắc chắn không có gì
 */
function nv_download_where($module_data, $module_name, array $opt)
{
    $cats = nv_download_active_cats($module_data, $module_name);
    $ids = array_keys($cats);
    if (!empty($opt['catid'])) {
        $ids = isset($cats[$opt['catid']]) ? array_merge([(int) $opt['catid']], array_keys(nv_download_cat_tree($cats, (int) $opt['catid']))) : [];
    }
    if (empty($ids)) {
        return null;
    }

    $from = ' FROM ' . nv_download_table($module_data, 'rows') . ' r';
    $where = ' WHERE r.status = 1 AND r.catid IN (' . implode(',', array_map('intval', $ids)) . ')';
    $params = [];
    if (!empty($opt['gid'])) {
        $from .= ' INNER JOIN ' . nv_download_table($module_data, 'group_rows') . ' g ON g.id = r.id AND g.gid = ' . (int) $opt['gid'];
    }
    if (isset($opt['q']) and $opt['q'] !== '') {
        $where .= ' AND (r.title LIKE :q1 OR r.hometext LIKE :q2 OR r.keywords LIKE :q3)';
        $params[':q1'] = $params[':q2'] = $params[':q3'] = '%' . addcslashes($opt['q'], '_%\\') . '%';
    }
    if (!empty($opt['fmt']) and isset(NV_DOWNLOAD_FORMATS[$opt['fmt']])) {
        $where .= ' AND EXISTS (SELECT 1 FROM ' . nv_download_table($module_data, 'files') . " f WHERE f.id = r.id AND f.ext IN ('" . implode("','", NV_DOWNLOAD_FORMATS[$opt['fmt']]) . "'))";
    }

    return [$from, $where, $params];
}

/**
 * Ngày dạng thân thiện: Hôm nay, Hôm qua hoặc ngày tháng
 */
function nv_download_ago($time)
{
    global $nv_Lang;

    $today = mktime(0, 0, 0, date('n', NV_CURRENTTIME), date('j', NV_CURRENTTIME), date('Y', NV_CURRENTTIME));
    if ($time >= $today) {
        return $nv_Lang->getModule('today');
    }

    return $time >= $today - 86400 ? $nv_Lang->getModule('yesterday') : date('d/m/Y', $time);
}

/**
 * Tài nguyên đã đăng thuộc các chuyên mục đang bật
 *
 * @param array $opt catid, gid, q, fmt, sort, offset, limit, exclude, count (chỉ đếm)
 * @return array|int
 */
function nv_download_query($module_data, $module_name, $module_upload, array $opt = [])
{
    global $db, $global_config;

    $filter = nv_download_where($module_data, $module_name, $opt);
    if ($filter === null) {
        return empty($opt['count']) ? [] : 0;
    }
    [$from, $where, $params] = $filter;
    !empty($opt['exclude']) and $where .= ' AND r.id != ' . (int) $opt['exclude'];

    if (!empty($opt['count'])) {
        $sth = $db->prepare('SELECT COUNT(*)' . $from . $where);
        $sth->execute($params);

        return (int) $sth->fetchColumn();
    }

    $orders = [
        'new' => 'r.addtime DESC, r.id DESC',
        'down' => 'r.hitsdown DESC, r.id DESC',
        'rate' => 'r.rating_total / GREATEST(r.rating_num, 1) DESC, r.rating_num DESC, r.id DESC',
        'name' => 'r.title ASC, r.id DESC'
    ];
    $order = $orders[$opt['sort'] ?? 'new'] ?? $orders['new'];
    $sth = $db->prepare('SELECT r.id, r.catid, r.title, r.alias, r.hometext, r.image, r.imagealt, r.version, r.keywords, r.groups_download, r.addtime, r.edittime, r.hitsview, r.hitsdown, r.rating_total, r.rating_num' . $from . $where . ' ORDER BY ' . $order . ' LIMIT ' . max(0, (int) ($opt['offset'] ?? 0)) . ', ' . max(1, min(100, (int) ($opt['limit'] ?? 10))));
    $sth->execute($params);
    $rows = $sth->fetchAll();
    if (empty($rows)) {
        return [];
    }

    $files = [];
    foreach ($db->query('SELECT fid, id, ext, size FROM ' . nv_download_table($module_data, 'files') . ' WHERE id IN (' . implode(',', array_column($rows, 'id')) . ') ORDER BY weight ASC, fid ASC')->fetchAll() as $file) {
        $files[$file['id']][] = $file;
    }

    $cats = nv_download_categories($module_data, $module_name);
    $base = nv_download_base($module_name);
    $items = [];
    foreach ($rows as $row) {
        $list = $files[$row['id']] ?? [];
        $row['cat_title'] = $cats[$row['catid']]['title'];
        $row['link'] = $base . $cats[$row['catid']]['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'];
        $row['image'] = nv_download_image($module_upload, $row['image'], 't');
        $row['imagealt'] = $row['imagealt'] ?: $row['title'];
        $row['date'] = date('d/m/Y', max($row['addtime'], $row['edittime']));
        $row['ago'] = nv_download_ago($row['addtime']);
        $row['is_new'] = $row['addtime'] > NV_CURRENTTIME - 7 * 86400;
        $row['ext'] = $list[0]['ext'] ?? '';
        $row['fmt'] = nv_download_fmt($row['ext']);
        $row['size_text'] = nv_download_size(array_sum(array_column($list, 'size')));
        $row['hits_text'] = number_format($row['hitsdown'], 0, ',', '.');
        $row['score'] = $row['rating_num'] ? number_format($row['rating_total'] / $row['rating_num'], 1) : '';
        $row['tags'] = array_slice(array_values(array_filter(array_map('trim', explode(',', $row['keywords'])))), 0, 3);
        // Chỉ tải thẳng khi có đúng một file và người xem đủ quyền
        $row['direct'] = (count($list) == 1 and nv_user_in_groups($row['groups_download'])) ? $base . 'getfile/' . $list[0]['fid'] : '';
        $items[] = $row;
    }

    return $items;
}

/**
 * Số liệu cho banner đầu trang
 */
function nv_download_stats($module_data, $module_name, $catid = 0)
{
    global $db;

    $stats = ['total' => 0, 'hits' => 0, 'size' => '', 'updated' => ''];
    $filter = nv_download_where($module_data, $module_name, ['catid' => $catid]);
    if ($filter === null) {
        return $stats;
    }
    [$from, $where] = $filter;
    $row = $db->query('SELECT COUNT(*) total, SUM(r.hitsdown) hits, MAX(GREATEST(r.addtime, r.edittime)) updated' . $from . $where)->fetch();
    if ($row['total']) {
        $size = $db->query('SELECT SUM(f.size) FROM ' . nv_download_table($module_data, 'files') . ' f INNER JOIN ' . nv_download_table($module_data, 'rows') . ' r ON r.id = f.id' . $where)->fetchColumn();
        $stats = [
            'total' => number_format($row['total'], 0, ',', '.'),
            'hits' => number_format($row['hits'], 0, ',', '.'),
            'size' => nv_download_size($size),
            'updated' => nv_download_ago($row['updated'])
        ];
    }

    return $stats;
}

/**
 * Số tài nguyên đã đăng của mỗi chuyên mục, gồm cả chuyên mục con
 */
function nv_download_cat_counts($module_data, $module_name)
{
    global $db;

    $cats = nv_download_active_cats($module_data, $module_name);
    $own = $db->query('SELECT catid, COUNT(*) FROM ' . nv_download_table($module_data, 'rows') . ' WHERE status = 1 GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);
    $counts = [];
    foreach ($cats as $catid => $cat) {
        $counts[$catid] = 0;
        foreach (array_merge([$catid], array_keys(nv_download_cat_tree($cats, $catid))) as $id) {
            $counts[$catid] += (int) ($own[$id] ?? 0);
        }
    }

    return $counts;
}

/**
 * Số tài nguyên theo nhóm định dạng, bỏ nhóm không có
 */
function nv_download_fmt_counts($module_data, $module_name, $catid = 0)
{
    $list = [];
    foreach (array_keys(NV_DOWNLOAD_FORMATS) as $fmt) {
        $num = nv_download_query($module_data, $module_name, '', ['catid' => $catid, 'fmt' => $fmt, 'count' => true]);
        $num and $list[$fmt] = $num;
    }

    return $list;
}

/**
 * Các ô ở cột bên, dùng chung cho block và trang của module
 *
 * @param string $type search, category, latest, popular
 * @param array $cfg title_length, numrow, showimage, catid, q, fmt, sort, boxed (kèm tiêu đề)
 */
function nv_download_widget($type, $module, array $mod, array $cfg = [])
{
    global $nv_Lang, $module_name;

    $data = $mod['module_data'];
    $base = nv_download_base($module);
    $main = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module;
    $cats = nv_download_active_cats($data, $module);
    if (empty($cats)) {
        return '';
    }
    $nv_Lang->loadModule($mod['module_file'], false, true);
    $vars = ['MAIN_URL' => $main, 'BOXED' => !empty($cfg['boxed']), 'CFG' => $cfg];

    if ($type == 'search') {
        $file = 'block.search.tpl';
        $vars += [
            'ACTION' => NV_BASE_SITEURL . 'index.php',
            'HIDDEN' => [NV_LANG_VARIABLE => NV_LANG_DATA, NV_NAME_VARIABLE => $module, NV_OP_VARIABLE => 'search'],
            'Q' => $cfg['q'] ?? '',
            'CATID' => $cfg['catid'] ?? 0,
            'FMT' => $cfg['fmt'] ?? '',
            'SORT' => $cfg['sort'] ?? 'new',
            'CATS' => nv_download_cat_tree($cats),
            'FORMATS' => array_keys(nv_download_fmt_counts($data, $module)),
            'SORTS' => NV_DOWNLOAD_SORTS,
            'TOTAL' => nv_download_query($data, $module, '', ['count' => true]),
            'UID' => 'dls' . nv_genpass(5)
        ];
    } elseif ($type == 'category') {
        $file = 'block.category.tpl';
        $counts = nv_download_cat_counts($data, $module);
        foreach ($cats as $catid => &$cat) {
            $cat['link'] = $base . $cat['alias'];
            $cat['num'] = $counts[$catid];
            $cat['current'] = $catid == ($cfg['catid'] ?? 0);
            !empty($cfg['title_length']) and $cat['title'] = nv_clean60($cat['title'], $cfg['title_length']);
        }
        unset($cat);
        $vars += ['DATA' => nv_download_cat_tree($cats), 'NUM_CATS' => count($cats)];
    } else {
        $file = 'block.list.tpl';
        $items = nv_download_query($data, $module, $mod['module_upload'], ['sort' => $type == 'popular' ? 'down' : 'new', 'limit' => $cfg['numrow'] ?? 5]);
        if (empty($items)) {
            $nv_Lang->changeLang();

            return '';
        }
        $vars += ['DATA' => $items, 'STYLE' => $type, 'TOTAL' => nv_download_query($data, $module, '', ['count' => true])];
    }

    // Block đặt ngoài module thì phải tự nạp CSS của module
    $vars['CSS'] = '';
    if ($module_name != $module) {
        $theme = get_tpl_dir([$GLOBALS['global_config']['module_theme'], $GLOBALS['global_config']['site_theme']], 'default', '/css/' . $mod['module_file'] . '.css');
        $vars['CSS'] = NV_STATIC_URL . 'themes/' . $theme . '/css/' . $mod['module_file'] . '.css';
    }

    [, $dir] = get_block_tpl_dir($file, true, $module);
    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir($dir);
    $tpl->assign('LANG', $nv_Lang);
    foreach ($vars as $key => $value) {
        $tpl->assign($key, $value);
    }
    $html = $tpl->fetch($file);
    $nv_Lang->changeLang();

    return $html;
}
