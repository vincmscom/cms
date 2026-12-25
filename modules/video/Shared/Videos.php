<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

declare(strict_types=1);

namespace NukeViet\Module\video\Shared;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Các xử lý dùng chung giữa ngoài site, quản trị và block
 */
class Videos
{
    /** Nguồn video được hỗ trợ */
    public const SOURCES = [
        'upload' => 'Hosting',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'facebook' => 'Facebook'
    ];

    /** Tỉ lệ khung hình => phần trăm chiều cao so với chiều rộng */
    public const RATIOS = [
        '16x9' => 56.25,
        '9x16' => 177.78,
        '4x3' => 75,
        '1x1' => 100
    ];

    /** Phần mở rộng video trình duyệt phát được => mime */
    public const FILE_TYPES = [
        'mp4' => 'video/mp4',
        'm4v' => 'video/mp4',
        'webm' => 'video/webm',
        'ogv' => 'video/ogg'
    ];

    /** Kiểu sắp xếp => câu ORDER BY */
    public const SORTS = [
        'new' => 't1.publtime DESC, t1.id DESC',
        'hot' => 't1.hitstotal DESC, t1.id DESC',
        'old' => 't1.publtime ASC, t1.id ASC',
        'title' => 't1.title ASC, t1.id ASC'
    ];

    /** Lọc theo thời lượng => điều kiện SQL. Video chưa có thời lượng không nằm trong các mức này */
    public const TIMES = [
        'all' => '',
        'short' => 't1.duration BETWEEN 1 AND 299',
        'medium' => 't1.duration BETWEEN 300 AND 1200',
        'long' => 't1.duration > 1200'
    ];

    public const DB_VERSION = 2;

    /** Tên miền khung nhúng */
    public const EMBED_HOSTS = [
        'youtube' => 'https://www.youtube.com',
        'tiktok' => 'https://www.tiktok.com',
        'facebook' => 'https://www.facebook.com'
    ];

    /**
     * Phân tích liên kết (hoặc mã nhúng iframe) thành thông tin video.
     * Liên kết rút gọn (vt.tiktok.com, fb.watch...) trả về source và short = true, id rỗng
     *
     * @param string $input
     * @return array|null
     */
    public static function parseUrl(string $input, int $depth = 0): ?array
    {
        $input = trim($input);
        if ($input === '' or $depth > 3) {
            return null;
        }
        // Người dùng dán cả mã nhúng
        if (preg_match('/<iframe[^>]+src\s*=\s*["\']([^"\']+)["\']/i', $input, $m)) {
            $input = $m[1];
        } elseif (preg_match('/<blockquote[^>]+cite\s*=\s*["\']([^"\']+)["\']/i', $input, $m)) {
            $input = $m[1];
        }
        $input = html_entity_decode($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (str_starts_with($input, '//')) {
            $input = 'https:' . $input;
        } elseif (!preg_match('#^https?://#i', $input)) {
            $input = 'https://' . $input;
        }

        $parts = parse_url($input);
        if (empty($parts['host'])) {
            return null;
        }
        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '/';
        $query = [];
        parse_str($parts['query'] ?? '', $query);
        $query = array_filter($query, 'is_string');

        // YouTube
        if (preg_match('/^((www|m|music)\.)?youtube(-nocookie)?\.com$/', $host) or $host === 'youtu.be') {
            $id = '';
            $ratio = '16x9';
            if ($host === 'youtu.be') {
                $id = explode('/', trim($path, '/'))[0];
            } elseif (preg_match('#^/(shorts|embed|live|v)/([^/]+)#', $path, $m)) {
                $id = $m[2];
                $m[1] === 'shorts' && $ratio = '9x16';
            } elseif (rtrim($path, '/') === '/watch') {
                $id = $query['v'] ?? '';
            }
            if (!preg_match('/^[a-zA-Z0-9_\-]{11}$/', $id)) {
                return null;
            }

            return self::info('youtube', $id, $ratio === '9x16' ? 'https://www.youtube.com/shorts/' . $id : 'https://www.youtube.com/watch?v=' . $id, $ratio);
        }

        // TikTok
        if (preg_match('/^([a-z]+\.)?tiktok\.com$/', $host)) {
            if (preg_match('#/(?:video|embed(?:/v\d)?|player/v1)/(\d{8,25})#', $path, $m)) {
                $url = preg_match('#^/(@[\w.\-]+)/video/#', $path, $u) ? 'https://www.tiktok.com/' . $u[1] . '/video/' . $m[1] : 'https://www.tiktok.com/player/v1/' . $m[1];

                return self::info('tiktok', $m[1], $url, '9x16');
            }
            if ((in_array($host, ['vm.tiktok.com', 'vt.tiktok.com'], true) and preg_match('#^/[\w\-]+/?$#', $path)) or preg_match('#^/t/[\w\-]+/?$#', $path)) {
                return self::info('tiktok', '', 'https://' . $host . $path, '9x16', true);
            }

            return null;
        }

        // Facebook
        if (preg_match('/^([a-z\-]+\.)?facebook\.com$/', $host)) {
            // Mã nhúng của Facebook và trang đăng nhập đều chứa liên kết gốc
            if (rtrim($path, '/') === '/plugins/video.php') {
                return self::parseUrl($query['href'] ?? '', $depth + 1);
            }
            if (preg_match('#^/login#', $path)) {
                return self::parseUrl($query['next'] ?? '', $depth + 1);
            }
            if (preg_match('#^/reel/(\d{5,25})#', $path, $m)) {
                return self::info('facebook', $m[1], 'https://www.facebook.com/reel/' . $m[1], '9x16');
            }
            if (preg_match('#^/([\w.\-]+)/videos/(?:[^/]+/)?(\d{5,25})/?$#u', rawurldecode($path), $m)) {
                return self::info('facebook', $m[2], 'https://www.facebook.com/' . $m[1] . '/videos/' . $m[2] . '/', '16x9');
            }
            if (preg_match('#^/(watch(/live)?|video\.php)/?$#', $path) and preg_match('/^\d{5,25}$/', $query['v'] ?? '')) {
                return self::info('facebook', $query['v'], 'https://www.facebook.com/watch/?v=' . $query['v'], '16x9');
            }
            if (preg_match('#^/share/(v|r)/[\w\-]+/?$#', $path, $m)) {
                return self::info('facebook', '', 'https://www.facebook.com' . $path, $m[1] === 'r' ? '9x16' : '16x9', true);
            }

            return null;
        }
        if ($host === 'fb.watch' and preg_match('#^/[\w\-]+/?$#', $path)) {
            return self::info('facebook', '', 'https://fb.watch' . $path, '16x9', true);
        }

        return null;
    }

    private static function info(string $source, string $id, string $url, string $ratio, bool $short = false): array
    {
        return [
            'source' => $source,
            'id' => $id,
            'url' => $url,
            'ratio' => $ratio,
            'short' => $short
        ];
    }

    /**
     * Địa chỉ khung nhúng (chưa escape HTML)
     *
     * @param array $row
     * @param bool  $autoplay
     * @return string
     */
    public static function embedUrl(array $row, bool $autoplay = false): string
    {
        switch ($row['source']) {
            case 'youtube':
                return self::EMBED_HOSTS['youtube'] . '/embed/' . rawurlencode($row['source_id']) . '?rel=0&playsinline=1' . ($autoplay ? '&autoplay=1&mute=1' : '');
            case 'tiktok':
                return self::EMBED_HOSTS['tiktok'] . '/player/v1/' . rawurlencode($row['source_id']) . '?rel=0&description=0' . ($autoplay ? '&autoplay=1' : '');
            case 'facebook':
                return self::EMBED_HOSTS['facebook'] . '/plugins/video.php?href=' . rawurlencode($row['source_url']) . '&show_text=false' . ($autoplay ? '&autoplay=true&mute=true' : '');
        }

        return '';
    }

    /**
     * Danh sách chuyên mục đang hoạt động theo thứ tự cây. Chuyên mục con của chuyên mục đang tắt cũng bị ẩn.
     * allowed: người xem hiện tại có quyền xem hay không, chuyên mục con chịu thêm quyền của chuyên mục cha
     *
     * @param string $module Tên module (key của $site_mods)
     * @return array
     */
    public static function getCats(string $module): array
    {
        global $nv_Cache, $site_mods;

        $list = $nv_Cache->db('SELECT * FROM ' . NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'] . '_cat ORDER BY sort ASC', 'catid', $module);
        $cats = [];
        foreach ($list as $row) {
            $catid = (int) $row['catid'];
            $parentid = (int) $row['parentid'];
            if (empty($row['status']) or ($parentid and !isset($cats[$parentid]))) {
                continue;
            }
            $row['catid'] = $catid;
            $row['parentid'] = $parentid;
            $row['allowed'] = (nv_user_in_groups($row['groups_view']) and (!$parentid or $cats[$parentid]['allowed']));
            $row['link'] = self::baseUrl($module) . '&amp;' . NV_OP_VARIABLE . '=' . $row['alias'];
            // Gồm chính nó và mọi chuyên mục con cháu được phép xem
            $row['tree'] = [$catid];
            $cats[$catid] = $row;
            if ($row['allowed']) {
                while ($parentid) {
                    $cats[$parentid]['tree'][] = $catid;
                    $parentid = $cats[$parentid]['parentid'];
                }
            }
        }

        return $cats;
    }

    public static function baseUrl(string $module): string
    {
        return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module;
    }

    /**
     * Điều kiện SQL chỉ lấy video đang hiển thị thuộc các chuyên mục được xem
     *
     * @param array  $cats   Kết quả của getCats
     * @param string $alias  Bí danh bảng, ví dụ "t1."
     * @param array|null $catids Giới hạn trong các chuyên mục này
     * @return string
     */
    public static function where(array $cats, string $alias = '', ?array $catids = null): string
    {
        $allowed = array_keys(array_filter($cats, fn ($cat) => $cat['allowed']));
        $catids !== null && $allowed = array_intersect($allowed, $catids);

        return $alias . 'status = 1 AND ' . $alias . 'publtime <= ' . NV_CURRENTTIME . ' AND ' . $alias . 'catid IN (' . (empty($allowed) ? '0' : implode(',', array_map('intval', $allowed))) . ')';
    }

    /**
     * Bổ sung dữ liệu hiển thị cho danh sách video
     *
     * @param array  $row
     * @param array  $cats
     * @param string $module
     * @return array
     */
    public static function extend(array $row, array $cats, string $module): array
    {
        global $global_config, $site_mods;

        $row['cat_title'] = $cats[$row['catid']]['title'];
        $row['cat_link'] = $cats[$row['catid']]['link'];
        $row['link'] = $row['cat_link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'];
        $row['thumb'] = self::cover($row, $site_mods[$module]['module_upload']);
        $row['duration_text'] = self::duration((int) $row['duration']);
        $row['source_name'] = self::SOURCES[$row['source']] ?? '';
        $row['date'] = nv_date_format(1, (int) $row['publtime']);
        $row['views'] = nv_number_format((float) $row['hitstotal']);
        $row['views_short'] = self::shortNumber((int) $row['hitstotal']);

        return $row;
    }

    /**
     * Ảnh đại diện: ưu tiên ảnh nhỏ trong assets, không có thì ảnh gốc trong uploads
     *
     * @param string $image
     * @param string $upload
     * @param bool   $large
     * @return string
     */
    public static function thumb(string $image, string $upload, bool $large = false): string
    {
        if ($image === '') {
            return '';
        }
        if (!$large and is_file(NV_ROOTDIR . '/' . NV_FILES_DIR . '/' . $upload . '/' . $image)) {
            return NV_BASE_SITEURL . NV_FILES_DIR . '/' . $upload . '/' . $image;
        }
        if (is_file(NV_UPLOADS_REAL_DIR . '/' . $upload . '/' . $image)) {
            return NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $upload . '/' . $image;
        }

        return '';
    }

    /**
     * Ảnh đại diện của video. Video YouTube chưa có ảnh trên hosting thì lấy thẳng ảnh của YouTube
     *
     * @param array  $row
     * @param string $upload
     * @param bool   $large
     * @return string
     */
    public static function cover(array $row, string $upload, bool $large = false): string
    {
        $image = self::thumb((string) $row['image'], $upload, $large);
        if ($image === '' and $row['source'] == 'youtube' and !empty($row['source_id'])) {
            self::allowHost('img-src', 'https://i.ytimg.com');
            $image = 'https://i.ytimg.com/vi/' . rawurlencode($row['source_id']) . '/hqdefault.jpg';
        }

        return $image;
    }

    /**
     * Rút gọn số lớn: 2400 => 2,4k
     *
     * @param int $number
     * @return string
     */
    public static function shortNumber(int $number): string
    {
        foreach ([1000000 => 'M', 1000 => 'k'] as $unit => $suffix) {
            if ($number >= $unit) {
                $value = floor($number / $unit * 10) / 10;

                return nv_number_format($value, $value >= 100 || $value == floor($value) ? 0 : 1) . $suffix;
            }
        }

        return nv_number_format((float) $number);
    }

    public static function duration(int $seconds): string
    {
        if ($seconds <= 0) {
            return '';
        }

        return $seconds >= 3600 ? sprintf('%d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds, 60) % 60, $seconds % 60) : sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
    }

    /**
     * Nạp css, js của module khi block nằm ở trang của module khác, nhiều block chỉ nạp một lần
     *
     * @param string $module
     */
    public static function assets(string $module): void
    {
        static $loaded = [];

        if (!isset($loaded[$module])) {
            $loaded[$module] = true;
            addition_module_assets($module, 'both');
        }
    }

    /**
     * Số video đang hiển thị của từng chuyên mục, tính cả chuyên mục con. Khóa 0 là tổng số
     *
     * @param string $module
     * @param array  $cats
     * @return array
     */
    public static function counts(string $module, array $cats): array
    {
        global $db, $site_mods;

        static $cache = [];

        if (!isset($cache[$module])) {
            $nums = $db->query('SELECT catid, COUNT(*) FROM ' . NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'] . '_rows WHERE ' . self::where($cats) . ' GROUP BY catid')->fetchAll(\PDO::FETCH_KEY_PAIR);
            $cache[$module] = [0 => array_sum($nums)];
            foreach ($cats as $catid => $cat) {
                $cache[$module][$catid] = array_sum(array_intersect_key($nums, array_flip($cat['tree'])));
            }
        }

        return $cache[$module];
    }

    /**
     * Địa chỉ tệp video trên hosting, tệp không còn thì trả về rỗng
     *
     * @param array  $row
     * @param string $upload
     * @return string
     */
    public static function fileUrl(array $row, string $upload): string
    {
        if ($row['source'] != 'upload' or !is_file(NV_UPLOADS_REAL_DIR . '/' . $upload . '/' . $row['filepath'])) {
            return '';
        }

        return NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $upload . '/' . implode('/', array_map('rawurlencode', explode('/', $row['filepath'])));
    }

    /**
     * Trình duyệt chỉ hiện khung nhúng khi tên miền có trong Content-Security-Policy.
     * Cấu hình mặc định của hệ thống chưa có TikTok nên bổ sung đúng nguồn cần dùng
     * cho riêng trang này, không động tới cấu hình bảo mật chung của site
     *
     * @param string $source
     */
    public static function allowEmbed(string $source): void
    {
        global $global_config, $headers;

        static $done = [];

        $host = self::EMBED_HOSTS[$source] ?? '';
        if ($host === '' or isset($done[$host])) {
            return;
        }
        $done[$host] = true;

        self::allowHost('frame-src', $host);

        if (!empty($global_config['nv_pp_act']) and !empty($global_config['nv_pp'])) {
            // Cho phép xem toàn màn hình, tự phát và thu nhỏ trong khung nhúng
            $headers['Permissions-Policy'] = preg_replace_callback(
                '/\b(autoplay|fullscreen|encrypted-media|picture-in-picture)=\(([^)]*)\)/',
                fn ($m) => str_contains($m[2], '"' . $host . '"') ? $m[0] : $m[1] . '=(' . trim($m[2] . ' "' . $host . '"') . ')',
                $headers['Permissions-Policy'] ?? $global_config['nv_pp']
            );
        }
    }

    /**
     * Bổ sung một nguồn vào Content-Security-Policy của trang hiện tại
     *
     * @param string $name Tên chỉ thị: frame-src, img-src
     * @param string $host
     */
    private static function allowHost(string $name, string $host): void
    {
        global $global_config, $headers;

        static $done = [];

        if (isset($done[$name . $host]) or empty($global_config['nv_csp_act']) or empty($global_config['nv_csp'])) {
            return;
        }
        $done[$name . $host] = true;

        $current = $headers['Content-Security-Policy'] ?? parse_csp($global_config['nv_csp']);
        $directives = array_filter(array_map('trim', explode(';', $current)));
        $found = $has_default = false;
        foreach ($directives as $key => $directive) {
            $tokens = preg_split('/\s+/', $directive);
            if ($tokens[0] === 'default-src') {
                $has_default = true;
            } elseif ($tokens[0] === $name) {
                $found = true;
                if (!in_array('*', $tokens, true)) {
                    $tokens = array_diff($tokens, ["'none'"]);
                    $tokens[] = $host;
                    $directives[$key] = implode(' ', $tokens);
                }
            }
        }
        if (!$found and $has_default) {
            $directives[] = $name . " 'self' " . $host;
        }
        $headers['Content-Security-Policy'] = implode('; ', $directives);
    }

    /**
     * Báo cho người đăng ký kênh khi có video mới lên sóng, kể cả video hẹn giờ
     *
     * @param string $module
     */
    public static function notify(string $module): void
    {
        global $db, $site_mods, $module_config, $nv_Lang;

        $table = NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'];
        $rows = $db->query('SELECT id, catid, title, alias FROM ' . $table . '_rows WHERE notified = 0 AND status = 1 AND publtime <= ' . NV_CURRENTTIME . ' ORDER BY publtime ASC LIMIT 5')->fetchAll();
        if (empty($rows)) {
            return;
        }
        $cats = self::getCats($module);
        foreach ($rows as $row) {
            // Đánh dấu trước, lượt truy cập khác cùng lúc sẽ không gửi trùng
            if (!$db->exec('UPDATE ' . $table . '_rows SET notified = 1 WHERE notified = 0 AND id = ' . (int) $row['id'])) {
                continue;
            }
            // Video trong chuyên mục giới hạn người xem thì không gửi đại trà
            $cat = $cats[$row['catid']] ?? [];
            if (empty($cat) or empty($module_config[$module]['show_channel']) or !in_array('6', explode(',', $cat['groups_view']), true)) {
                continue;
            }
            $userids = array_map('intval', $db->query('SELECT userid FROM ' . $table . "_user WHERE type = 'sub' AND id = 0")->fetchAll(\PDO::FETCH_COLUMN));
            // Cột receiver_ids dài tối đa 1000 ký tự
            foreach (array_chunk($userids, 100) as $chunk) {
                add_notification([
                    'receiver_ids' => $chunk,
                    'isdef' => NV_LANG_DATA,
                    'message' => [NV_LANG_DATA => $nv_Lang->getModule('notify_new', $row['title'])],
                    'link' => str_replace('&amp;', '&', $cat['link'] . '/' . $row['alias'] . '-' . $row['id'] . $GLOBALS['global_config']['rewrite_exturl'])
                ]);
            }
        }
    }

    /**
     * Nâng cấp CSDL từ bản 1.0, chạy một lần
     *
     * @param string $module
     */
    public static function upgrade(string $module): void
    {
        global $db, $site_mods, $module_config, $nv_Cache;

        if ((int) ($module_config[$module]['db_version'] ?? 1) >= self::DB_VERSION) {
            return;
        }
        $table = NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'];
        $columns = $db->query('SHOW COLUMNS FROM ' . $table . '_rows')->fetchAll(\PDO::FETCH_COLUMN);
        if (!in_array('likes', $columns, true)) {
            $db->query('ALTER TABLE ' . $table . "_rows ADD likes int(11) unsigned NOT NULL DEFAULT '0' AFTER hitstotal");
        }
        if (!in_array('notified', $columns, true)) {
            $db->query('ALTER TABLE ' . $table . "_rows ADD notified tinyint(1) unsigned NOT NULL DEFAULT '1' AFTER likes, ADD KEY notified (notified)");
        }
        $db->query('CREATE TABLE IF NOT EXISTS ' . $table . "_user (
            userid mediumint(8) unsigned NOT NULL,
            type varchar(10) NOT NULL,
            id int(11) unsigned NOT NULL DEFAULT '0',
            add_time int(11) unsigned NOT NULL DEFAULT '0',
            PRIMARY KEY (type, userid, id),
            KEY id (id)
        ) ENGINE=InnoDB");

        $stmt = $db->prepare('INSERT IGNORE INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (:lang, :module, :name, :value)');
        foreach ([
            'default_view' => 'grid', 'show_interact' => '1', 'allow_download' => '1', 'show_channel' => '1',
            'channel_name' => '', 'channel_image' => '', 'db_version' => (string) self::DB_VERSION
        ] as $name => $value) {
            $stmt->execute([':lang' => NV_LANG_DATA, ':module' => $module, ':name' => $name, ':value' => $value]);
            $module_config[$module][$name] = $value;
        }
        $nv_Cache->delMod('settings');
        $nv_Cache->delMod($module);
    }
}
