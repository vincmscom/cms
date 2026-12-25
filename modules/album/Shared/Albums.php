<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

namespace NukeViet\Module\album\Shared;

use PDO;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Các hàm dùng chung cho trang ngoài site, trang quản trị và block.
 * Tham số $module là tên module trên site (hỗ trợ module ảo)
 */
class Albums
{
    public const HOME_TYPES = ['slideshow', 'images', 'cat'];
    public const DETAIL_TYPES = ['grid', 'slideshow'];
    public const EFFECTS = ['slide', 'fade'];

    public const VIEWS = ['grid', 'list'];

    // Cách sắp xếp danh sách album
    public const SORTS = [
        'new' => 'a.add_time DESC, a.id DESC',
        'view' => 'a.hitstotal DESC, a.id DESC',
        'images' => 'a.num_images DESC, a.id DESC',
        'title' => 'a.title ASC, a.id DESC'
    ];

    // Phiên bản cấu trúc bảng dữ liệu
    public const DB_VERSION = 2;

    // Cấu hình thêm ở bản 1.1, đồng thời là giá trị mặc định khi nâng cấp
    public const NEW_CONFIG = [
        'show_banner' => '1',
        'banner_title' => '',
        'banner_intro' => '',
        'show_sidebar' => '1',
        'home_cats_page' => '5',
        'default_view' => 'grid',
        'images_per_page' => '12',
        'allow_download' => '1',
        'keep_original' => '0',
        'author' => '',
        'audio' => '',
        'db_version' => '2'
    ];

    /**
     * Tiền tố bảng dữ liệu của module
     */
    public static function table(string $module): string
    {
        global $site_mods;

        return NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'];
    }

    /**
     * Liên kết ngoài site, chưa rewrite
     */
    public static function link(string $module, string $op = ''): string
    {
        return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module . ($op !== '' ? '&amp;' . NV_OP_VARIABLE . '=' . $op : '');
    }

    /**
     * Liên kết chi tiết album
     */
    public static function albumLink(string $module, array $cats, array $row): string
    {
        global $global_config;

        return self::link($module, $cats[$row['catid']]['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl']);
    }

    /**
     * Liên kết trang nhóm tin
     */
    public static function groupLink(string $module, string $alias): string
    {
        global $site_mods;

        return self::link($module, ($site_mods[$module]['alias']['groups'] ?? 'groups') . '/' . $alias);
    }

    /**
     * Cấu hình module
     */
    public static function config(string $module): array
    {
        global $nv_Cache;

        $read = fn () => array_column($nv_Cache->db('SELECT config_name, config_value FROM ' . self::table($module) . '_config', '', $module), 'config_value', 'config_name');
        $config = $read();
        if ((int) ($config['db_version'] ?? 1) < self::DB_VERSION) {
            self::upgrade($module);
            $config = $read();
        }

        return $config + self::NEW_CONFIG;
    }

    /**
     * Bổ sung cột cho dữ liệu của bản 1.0. Chạy tự động một lần, chạy lại cũng không ảnh hưởng dữ liệu
     */
    private static function upgrade(string $module): void
    {
        global $db, $nv_Cache;

        $table = self::table($module);
        $columns = [
            '_cat' => [
                'icon' => "varchar(60) NOT NULL DEFAULT ''",
                'layout' => "varchar(10) NOT NULL DEFAULT ''"
            ],
            '_rows' => [
                'author' => "varchar(150) NOT NULL DEFAULT ''",
                'audio' => "varchar(255) NOT NULL DEFAULT ''"
            ],
            '_images' => [
                'section' => "varchar(100) NOT NULL DEFAULT ''",
                'description' => 'text',
                'orig_width' => "smallint(5) unsigned NOT NULL DEFAULT '0'",
                'orig_height' => "smallint(5) unsigned NOT NULL DEFAULT '0'",
                'orig_size' => "int(11) unsigned NOT NULL DEFAULT '0'"
            ]
        ];
        // Hai lượt truy cập cùng lúc có thể cùng nâng cấp: bỏ qua lỗi trùng cột (1060) và trùng chỉ mục (1061)
        $alter = function (string $sql) use ($db) {
            try {
                $db->query($sql);
            } catch (\PDOException $e) {
                if (!in_array((int) ($e->errorInfo[1] ?? 0), [1060, 1061], true)) {
                    throw $e;
                }
            }
        };
        foreach ($columns as $name => $list) {
            $exists = $db->query('SHOW COLUMNS FROM ' . $table . $name)->fetchAll(PDO::FETCH_COLUMN);
            foreach (array_diff_key($list, array_flip($exists)) as $column => $define) {
                $alter('ALTER TABLE ' . $table . $name . ' ADD ' . $column . ' ' . $define);
            }
        }
        $alter('ALTER TABLE ' . $table . '_rows ADD KEY newest (status, add_time)');
        $stmt = $db->prepare('INSERT IGNORE INTO ' . $table . '_config (config_name, config_value) VALUES (?, ?)');
        foreach (self::NEW_CONFIG as $key => $value) {
            $stmt->execute([$key, $value]);
        }
        $db->query('UPDATE ' . $table . "_config SET config_value = '" . self::DB_VERSION . "' WHERE config_name = 'db_version'");
        // Trang album đã có cột bên riêng nên chuyển sang bố cục toàn chiều rộng
        $stmt = $db->prepare('UPDATE ' . NV_PREFIXLANG . "_modthemes SET layout = 'content' WHERE func_id IN (SELECT func_id FROM " . NV_MODFUNCS_TABLE . ' WHERE in_module = ?)');
        $stmt->execute([$module]);

        $nv_Cache->delMod('modules');
        $nv_Cache->delMod('themes');
        $nv_Cache->delMod($module);
    }

    /**
     * Các chuyên mục đang hiển thị, xếp theo cây. Chuyên mục cha bị ẩn thì chuyên mục con cũng ẩn
     */
    public static function cats(string $module): array
    {
        global $nv_Cache;

        $cats = [];
        $list = $nv_Cache->db('SELECT catid, parentid, title, alias, description, keywords, icon, layout, lev, status FROM ' . self::table($module) . '_cat ORDER BY sort ASC', 'catid', $module);
        foreach ($list as $row) {
            if (empty($row['status']) or ($row['parentid'] > 0 and !isset($cats[$row['parentid']]))) {
                continue;
            }
            $row['catid'] = (int) $row['catid'];
            $row['parentid'] = (int) $row['parentid'];
            $row['link'] = self::link($module, $row['alias']);
            $row['icon'] = $row['icon'] ?: 'fa-solid fa-folder-open';
            $cats[$row['catid']] = $row;
        }

        return $cats;
    }

    /**
     * ID chuyên mục và mọi chuyên mục con cháu. $catid = 0 là tất cả
     */
    public static function childIds(array $cats, int $catid): array
    {
        if ($catid == 0) {
            return array_keys($cats);
        }
        if (!isset($cats[$catid])) {
            return [];
        }
        $ids = [$catid => $catid];
        foreach ($cats as $cat) {
            if (isset($ids[$cat['parentid']])) {
                $ids[$cat['catid']] = $cat['catid'];
            }
        }

        return array_values($ids);
    }

    /**
     * Đường dẫn ảnh gốc và ảnh thu nhỏ
     */
    public static function imageUrls(string $module, ?string $file, $has_thumb): array
    {
        global $site_mods;

        if (empty($file)) {
            return ['src' => '', 'thumb' => ''];
        }
        $path = '/' . $site_mods[$module]['module_upload'] . '/' . $file;
        $src = NV_BASE_SITEURL . NV_UPLOADS_DIR . $path;

        return [
            'src' => $src,
            // 2 là ảnh thu nhỏ WebP, 1 là ảnh thu nhỏ cùng định dạng của bản 1.0
            'thumb' => $has_thumb ? NV_BASE_SITEURL . NV_FILES_DIR . $path . ($has_thumb == 2 ? '.webp' : '') : $src
        ];
    }

    /**
     * Đường dẫn ảnh gốc chưa thu nhỏ, tính theo tên ảnh trên site
     */
    public static function originalFile(string $file): string
    {
        return dirname($file) . '/goc/' . basename($file);
    }

    /**
     * Danh sách album
     *
     * @param array $opts catids: các chuyên mục được lấy (mặc định tất cả), limit, offset,
     *                    bid: chỉ lấy album của nhóm tin này và theo thứ tự của nhóm,
     *                    exclude: ID bỏ qua, sort: khóa của SORTS, q: từ khóa tên album
     */
    public static function albums(string $module, array $cats, array $opts = []): array
    {
        $opts += ['limit' => 12, 'offset' => 0, 'bid' => 0, 'sort' => 'new'];
        $where = self::where($cats, $opts);
        if ($where === '' or $opts['limit'] < 1) {
            return [];
        }

        $table = self::table($module);
        $order = ($opts['bid'] and $opts['sort'] == 'new') ? 'b.weight ASC' : (self::SORTS[$opts['sort']] ?? self::SORTS['new']);
        $list = self::select($module, 'SELECT a.id, a.catid, a.title, a.alias, a.description, a.author, a.num_images, a.hitstotal, a.add_time,
            i.file, i.has_thumb, i.width, i.height FROM ' . $table . '_rows a
            LEFT JOIN ' . $table . '_images i ON i.id = a.cover_id' .
            self::joinGroup($table, (int) $opts['bid']) . ' WHERE ' . $where . '
            ORDER BY ' . $order . ' LIMIT ' . max(0, (int) $opts['offset']) . ', ' . (int) $opts['limit'], $opts['q'] ?? '');

        $albums = [];
        foreach ($list as $row) {
            $row += self::imageUrls($module, $row['file'], $row['has_thumb']);
            $row['link'] = self::albumLink($module, $cats, $row);
            $row['cat_title'] = $cats[$row['catid']]['title'];
            $row['color'] = $row['catid'] % 5;
            $row['date'] = nv_date_format(1, $row['add_time']);
            $row['ago'] = self::ago((int) $row['add_time']);
            $row['summary'] = nv_clean60(strip_tags(str_replace('<br', ' <br', (string) $row['description'])), 140);
            $albums[] = $row;
        }

        return $albums;
    }

    /**
     * Đếm album theo cùng điều kiện với albums()
     */
    public static function countAlbums(string $module, array $cats, array $opts = []): int
    {
        $where = self::where($cats, $opts);
        if ($where === '') {
            return 0;
        }
        $table = self::table($module);
        $list = self::select($module, 'SELECT COUNT(*) AS num FROM ' . $table . '_rows a' . self::joinGroup($table, (int) ($opts['bid'] ?? 0)) . ' WHERE ' . $where, $opts['q'] ?? '');

        return (int) ($list[0]['num'] ?? 0);
    }

    private static function joinGroup(string $table, int $bid): string
    {
        return $bid ? ' INNER JOIN ' . $table . '_block b ON b.id = a.id AND b.bid = ' . $bid : '';
    }

    private static function where(array $cats, array $opts): string
    {
        $catids = array_map('intval', array_intersect($opts['catids'] ?? array_keys($cats), array_keys($cats)));
        if (empty($catids)) {
            return '';
        }

        return 'a.status = 1 AND a.catid IN (' . implode(',', $catids) . ')' .
            (!empty($opts['exclude']) ? ' AND a.id != ' . (int) $opts['exclude'] : '') .
            (($opts['q'] ?? '') !== '' ? ' AND a.title LIKE :q' : '');
    }

    /**
     * Truy vấn thường thì lưu cache, tìm theo từ khóa thì không để cache phình to
     */
    private static function select(string $module, string $sql, string $q): array
    {
        global $db, $nv_Cache;

        if ($q === '') {
            return $nv_Cache->db($sql, '', $module);
        }
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':q', '%' . addcslashes($q, '%_\\') . '%', PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Số album, số ảnh, lượt xem và lần cập nhật gần nhất của từng chuyên mục, đã cộng cả chuyên mục con.
     * Khóa 0 là tổng của toàn module. Chỉ dùng một truy vấn cho mọi chuyên mục
     */
    public static function stats(string $module, array $cats): array
    {
        global $nv_Cache;

        $zero = ['albums' => 0, 'images' => 0, 'views' => 0, 'last' => 0];
        $stats = [0 => $zero] + array_map(fn () => $zero, $cats);
        $list = $nv_Cache->db('SELECT catid, COUNT(*) AS albums, SUM(num_images) AS images, SUM(hitstotal) AS views, MAX(add_time) AS last FROM ' . self::table($module) . '_rows WHERE status = 1 GROUP BY catid', '', $module);
        foreach ($list as $row) {
            $catid = (int) $row['catid'];
            if (!isset($cats[$catid])) {
                continue;
            }
            $targets = [0];
            while ($catid > 0) {
                $targets[] = $catid;
                $catid = $cats[$catid]['parentid'];
            }
            foreach ($targets as $id) {
                foreach (['albums', 'images', 'views'] as $key) {
                    $stats[$id][$key] += (int) $row[$key];
                }
                $stats[$id]['last'] = max($stats[$id]['last'], (int) $row['last']);
            }
        }

        return $stats;
    }

    /**
     * Thời gian dạng Hôm nay, Hôm qua, 3 ngày trước. Quá 7 ngày thì hiện ngày tháng
     */
    public static function ago(int $time): string
    {
        global $nv_Lang;

        $days = (int) round((strtotime(date('Y-m-d', NV_CURRENTTIME)) - strtotime(date('Y-m-d', $time))) / 86400);
        if ($time < 1 or $days < 0 or $days > 7) {
            return $time < 1 ? '' : nv_date_format(1, $time);
        }

        return $days < 2 ? $nv_Lang->getModule($days ? 'site_yesterday' : 'site_today') : $nv_Lang->getModule('site_days_ago', $days);
    }

    /**
     * Album dùng để trình diễn. $id = 0 hoặc album không còn hiển thị thì lấy album mới nhất
     */
    public static function slideAlbum(string $module, array $cats, int $id): array
    {
        global $db;

        if ($id > 0) {
            $stmt = $db->prepare('SELECT * FROM ' . self::table($module) . '_rows WHERE id = :id AND status = 1');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch();
            $stmt->closeCursor();
            if (!empty($row) and isset($cats[$row['catid']])) {
                $row['link'] = self::albumLink($module, $cats, $row);

                return $row;
            }
        }

        return self::albums($module, $cats, ['limit' => 1])[0] ?? [];
    }

    /**
     * Ảnh của một album
     */
    public static function albumImages(string $module, int $album_id, int $limit = 0): array
    {
        global $nv_Cache;

        $sql = 'SELECT id, title, section, description, file, has_thumb, width, height, size, orig_width, orig_height, orig_size, add_time FROM ' . self::table($module) . '_images WHERE album_id = ' . $album_id . ' ORDER BY weight ASC, id ASC' . ($limit > 0 ? ' LIMIT ' . $limit : '');

        return self::formatImages($module, $nv_Cache->db($sql, '', $module));
    }

    /**
     * Tất cả hình ảnh của các album đang hiển thị
     */
    public static function allImages(string $module, array $cats, int $limit, int $offset): array
    {
        global $nv_Cache;

        if (empty($cats)) {
            return [];
        }
        $table = self::table($module);
        $sql = 'SELECT i.id, i.title, i.description, i.file, i.has_thumb, i.width, i.height, i.size, i.orig_width, i.orig_height, i.orig_size, i.add_time, a.id AS aid, a.catid, a.alias, a.title AS album_title
            FROM ' . $table . '_images i INNER JOIN ' . $table . '_rows a ON a.id = i.album_id
            WHERE a.status = 1 AND a.catid IN (' . implode(',', array_keys($cats)) . ')
            ORDER BY ' . self::SORTS['new'] . ', i.weight ASC, i.id ASC LIMIT ' . $offset . ', ' . $limit;
        $images = self::formatImages($module, $nv_Cache->db($sql, '', $module));
        foreach ($images as $key => $row) {
            $images[$key]['album_link'] = self::albumLink($module, $cats, ['id' => $row['aid'], 'catid' => $row['catid'], 'alias' => $row['alias']]);
        }

        return $images;
    }

    private static function formatImages(string $module, array $list): array
    {
        $images = [];
        foreach ($list as $row) {
            $row += self::imageUrls($module, $row['file'], $row['has_thumb']);
            // Có giữ ảnh gốc thì nút tải lấy ảnh gốc
            $has_original = $row['orig_size'] > 0;
            $row['download'] = $has_original ? self::imageUrls($module, self::originalFile($row['file']), 0)['src'] : $row['src'];
            $row['filesize'] = nv_convertfromBytes($has_original ? $row['orig_size'] : $row['size']);
            $row['dimension'] = $has_original ? $row['orig_width'] . ' x ' . $row['orig_height'] : $row['width'] . ' x ' . $row['height'];
            $row['text'] = trim(strip_tags(nv_br2nl((string) $row['description'])));
            $row['date'] = nv_datetime_format($row['add_time']);
            $images[] = $row;
        }

        return $images;
    }

    /**
     * Thông số khung trình diễn ảnh dùng cho slideshow.tpl
     */
    public static function slider(array $config, array $override = []): array
    {
        return array_merge([
            'interval' => max(1, (int) $config['slide_time']) * 1000,
            'effect' => $config['slide_effect'],
            'thumbs' => !empty($config['slide_thumbs']),
            'download' => !empty($config['allow_download']),
            'audio' => '',
            'ratio' => '16 / 9'
        ], $override);
    }

    /**
     * Các mức tốc độ cho người xem chọn (giây), luôn có mức đang cấu hình
     */
    public static function speeds(int $interval): array
    {
        $speeds = array_unique(array_filter(array_merge([2, 3, 4, 6, 10], [intdiv($interval, 1000)])));
        sort($speeds);

        return $speeds;
    }

    /**
     * Nạp css, js khi block nằm ở trang của module khác, chỉ nạp một lần
     */
    public static function assets(string $module): void
    {
        static $loaded = [];

        global $module_file, $site_mods;

        $file = $site_mods[$module]['module_file'];
        if (isset($loaded[$file]) or (!defined('NV_ADMIN') and $module_file == $file)) {
            return;
        }
        $loaded[$file] = true;
        addition_module_assets($module, 'both');
    }
}
