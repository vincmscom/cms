<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

namespace NukeViet\Module\shop\Shared;

use NukeViet\Template\NVSmarty;
use PDO;
use RuntimeException;
use Throwable;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Lõi module cửa hàng: cấu hình, sản phẩm, giá, giỏ hàng, đơn hàng, thanh toán qua addon (lõi chỉ có COD và chuyển khoản tay)
 */
class Shop
{
    // Trạng thái đơn
    public const PENDING = 'pending';       // Chờ thanh toán
    public const PAID = 'paid';             // Đã thanh toán
    public const PROCESSING = 'processing'; // Đang xử lý tại kho
    public const SHIPPING = 'shipping';     // Đang vận chuyển
    public const COMPLETED = 'completed';   // Giao hàng thành công
    public const CANCELLED = 'cancelled';   // Đã hủy
    public const REFUNDED = 'refunded';     // Đã hoàn tiền

    public const STATUSES = [self::PENDING, self::PAID, self::PROCESSING, self::SHIPPING, self::COMPLETED, self::CANCELLED, self::REFUNDED];

    // Các bước hiện trên tiến độ đơn hàng
    public const TIMELINE = [self::PENDING, self::PAID, self::PROCESSING, self::SHIPPING, self::COMPLETED];

    // Chuyển trạng thái quản trị được làm. Hủy đơn đã thanh toán thì hoàn tiền qua addon thanh toán của đơn
    public const FLOW = [
        self::PENDING => [self::CANCELLED],
        self::PAID => [self::PROCESSING, self::SHIPPING, self::REFUNDED],
        self::PROCESSING => [self::SHIPPING, self::REFUNDED],
        self::SHIPPING => [self::COMPLETED, self::REFUNDED],
        self::COMPLETED => [self::REFUNDED],
        self::CANCELLED => [],
        self::REFUNDED => []
    ];

    public const SORTS = ['popular', 'newest', 'bestseller', 'price_asc', 'price_desc', 'rating'];
    // 2: thêm cột orders.notify_mail và bảng _wishlist
    // 3: bảng _areas (địa chỉ 2 cấp)
    // 4: thêm cột orders.extra_discount, orders.extra_discounts (giảm giá do addon thêm, ví dụ dùng điểm)
    public const DB_VERSION = 4;

    // Đơn tính vào doanh thu. Đơn COD chưa giao xong chưa có paid_time, done_time nên tự bị loại
    public const REVENUE_STATUSES = [self::PAID, self::PROCESSING, self::SHIPPING, self::COMPLETED];
    // Thời điểm ghi nhận doanh thu: lúc thanh toán, đơn COD là lúc giao thành công
    public const REVENUE_TIME = 'IF(paid_time > 0, paid_time, done_time)';

    public const DEFAULT_CONFIG = [
        'shop_name' => 'VinShop',
        'shop_title' => '',
        'shop_desc' => '',
        'home_view' => 'grid',
        'per_page' => '12',
        'cat_home_num' => '8',
        'hotline' => '',
        'email' => '',
        'support_note' => '',
        'price_ranges' => "0-500000|Dưới 500.000 đ\n500000-2000000|500.000 đ - 2.000.000 đ\n2000000-10000000|2.000.000 đ - 10.000.000 đ\n10000000-0|Trên 10.000.000 đ",
        'trending' => '',
        'guest_checkout' => '1',
        'pay_cod' => '1',
        'pay_bank' => '0',
        'bank_name' => '',
        'bank_account' => '',
        'bank_holder' => '',
        'bank_note' => '',
        'pay_hours' => '24',
        'vat_note' => 'Đã bao gồm',
        'vat_rate' => '10',
        'group_discounts' => '',
        'terms' => '',
        'notify_emails' => '',
        'low_stock' => '5',
        'reviews_auto' => '0',
        'reviews_buyer_only' => '1',
        'max_qty' => '99',
        'maintain_time' => '0',
        'db_version' => '1'
    ];

    private static array $config = [];
    private static array $cache = [];
    private static array $wish = [];

    // Số sản phẩm tối đa trong danh sách yêu thích của một thành viên
    public const WISH_MAX = 200;

    // ------------------------------------------------------------------
    // Chung
    // ------------------------------------------------------------------

    /**
     * Tên bảng gốc của module
     */
    public static function table(string $module): string
    {
        global $site_mods;

        return NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'];
    }

    /**
     * Địa chỉ trang của module, chưa rewrite, dùng &amp;
     */
    public static function link(string $module, string $op = '', array $query = []): string
    {
        $url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module;
        $op !== '' && $url .= '&amp;' . NV_OP_VARIABLE . '=' . $op;
        foreach ($query as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $v) {
                    $url .= '&amp;' . $key . '%5B%5D=' . urlencode((string) $v);
                }
            } elseif ($value !== '' and $value !== null) {
                $url .= '&amp;' . $key . '=' . urlencode((string) $value);
            }
        }

        return $url;
    }

    /**
     * Địa chỉ đã rewrite, dùng & (cho chuyển hướng, JSON)
     */
    public static function url(string $module, string $op = '', array $query = []): string
    {
        return str_replace('&amp;', '&', nv_url_rewrite(self::link($module, $op, $query), true));
    }

    /**
     * Địa chỉ tuyệt đối, dùng trong email và cho cổng thanh toán
     */
    public static function absLink(string $module, string $op = '', array $query = []): string
    {
        $url = self::url($module, $op, $query);

        return str_starts_with($url, 'http') ? $url : NV_MY_DOMAIN . $url;
    }

    /**
     * Định dạng thời gian theo múi giờ của site (thay cho date_format dùng strftime đã lỗi thời)
     */
    public static function date($time, string $format = 'H:i d/m/Y'): string
    {
        $time = (int) $time;

        return $time > 0 ? nv_date($format, $time) : '';
    }

    /**
     * Tên chức năng do quản trị đổi tên (alias), mặc định là chính nó
     */
    public static function op(string $module, string $func): string
    {
        global $site_mods;

        return $site_mods[$module]['alias'][$func] ?? $func;
    }

    public static function config(string $module): array
    {
        global $nv_Cache;

        if (isset(self::$config[$module])) {
            return self::$config[$module];
        }
        $rows = $nv_Cache->db('SELECT config_name, config_value FROM ' . self::table($module) . '_config', 'config_name', $module);
        $config = self::DEFAULT_CONFIG;
        foreach ($rows as $name => $row) {
            $config[$name] = (string) $row['config_value'];
        }
        $config['per_page'] = max(4, min(60, (int) $config['per_page']));
        in_array($config['home_view'], ['grid', 'list', 'cat'], true) || $config['home_view'] = 'grid';
        $config['shop_name'] === '' && $config['shop_name'] = $GLOBALS['global_config']['site_name'] ?? 'Shop';

        return self::$config[$module] = $config;
    }

    public static function saveConfig(string $module, array $values): void
    {
        global $db, $nv_Cache;

        $stmt = $db->prepare('REPLACE INTO ' . self::table($module) . '_config (config_name, config_value) VALUES (:name, :value)');
        foreach ($values as $name => $value) {
            if (array_key_exists($name, self::DEFAULT_CONFIG)) {
                $stmt->execute([':name' => $name, ':value' => (string) $value]);
            }
        }
        unset(self::$config[$module]);
        $nv_Cache->delMod($module);
    }

    public static function money(int|float|string|null $amount): string
    {
        return number_format((float) $amount, 0, ',', '.') . ' đ';
    }

    /**
     * Đường dẫn ảnh: ảnh tải lên lưu tương đối so với thư mục uploads của module
     */
    public static function imageUrl(string $module, string $path, bool $thumb = false): string
    {
        global $site_mods;

        if ($path === '') {
            return NV_STATIC_URL . 'themes/default/images/shop/no-image.svg';
        }
        if (preg_match('#^(https?:)?//#', $path) or str_starts_with($path, '/')) {
            return $path;
        }
        $upload = $site_mods[$module]['module_upload'];
        if ($thumb and is_file(NV_ROOTDIR . '/' . NV_ASSETS_DIR . '/' . $upload . '/' . $path)) {
            return NV_BASE_SITEURL . NV_ASSETS_DIR . '/' . $upload . '/' . $path;
        }

        return NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $upload . '/' . $path;
    }

    /**
     * Tách các dòng "a|b|c" thành mảng
     */
    public static function lines(string $text): array
    {
        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            $line = trim($line);
            $line !== '' && $out[] = $line;
        }

        return $out;
    }

    /**
     * Khoảng giá cấu hình: khóa => [min, max, nhãn]
     */
    public static function priceRanges(array $config): array
    {
        $ranges = [];
        foreach (self::lines($config['price_ranges']) as $i => $line) {
            $parts = explode('|', $line, 2);
            if (preg_match('/^([0-9]+)\s*-\s*([0-9]+)$/', trim($parts[0]), $m)) {
                $ranges['p' . ($i + 1)] = [(int) $m[1], (int) $m[2], trim($parts[1] ?? $parts[0])];
            }
        }

        return $ranges;
    }

    public static function tpl(string $module, string $file, bool $admin = false): NVSmarty
    {
        global $nv_Lang;

        $tpl = new NVSmarty();
        $tpl->registerPlugin('modifier', 'money', [self::class, 'money']);
        $tpl->registerPlugin('modifier', 'dnumber', 'nv_number_format');
        $tpl->registerPlugin('modifier', 'vsdate', [self::class, 'date']);
        $tpl->setTemplateDir($admin ? get_module_tpl_dir($file) : get_block_tpl_dir($file, false, $module));
        // Chép tệp tpl mới lên là chạy ngay, không phải dọn bộ đệm
        $tpl->compile_check = \Smarty\Smarty::COMPILECHECK_ON;
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('MODULE_NAME', $module);

        return $tpl;
    }

    // ------------------------------------------------------------------
    // Chuyên mục, thương hiệu, nhóm sản phẩm
    // ------------------------------------------------------------------

    /**
     * Chuyên mục theo thứ tự cây, có số sản phẩm gồm cả chuyên mục con
     */
    public static function cats(string $module): array
    {
        global $db, $nv_Cache;

        if (isset(self::$cache[$module]['cats'])) {
            return self::$cache[$module]['cats'];
        }
        $t = self::table($module);
        $cache_file = NV_LANG_DATA . '_cats_' . NV_CACHE_PREFIX . '.cache';
        if (($cache = $nv_Cache->getItem($module, $cache_file)) != false) {
            $cats = unserialize($cache);
        } else {
            $rows = $db->query('SELECT * FROM ' . $t . '_cats ORDER BY weight ASC, id ASC')->fetchAll();
            $counts = $db->query('SELECT catid, COUNT(*) FROM ' . $t . '_products WHERE status = 1 GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);
            $byParent = [];
            foreach ($rows as $row) {
                $byParent[(int) $row['parentid']][] = $row;
            }
            $cats = [];
            $walk = function (int $parent, int $level) use (&$walk, &$cats, $byParent, $counts) {
                foreach ($byParent[$parent] ?? [] as $row) {
                    $row['id'] = (int) $row['id'];
                    $row['parentid'] = (int) $row['parentid'];
                    $row['level'] = $level;
                    $row['num'] = (int) ($counts[$row['id']] ?? 0);
                    $row['total'] = $row['num'];
                    $row['subs'] = [];
                    $cats[$row['id']] = $row;
                    $walk($row['id'], $level + 1);
                }
            };
            $walk(0, 0);
            foreach ($cats as $cat) {
                for ($p = $cat['parentid']; $p > 0 and isset($cats[$p]); $p = $cats[$p]['parentid']) {
                    $cats[$p]['total'] += $cat['num'];
                }
                $cat['parentid'] and isset($cats[$cat['parentid']]) and $cats[$cat['parentid']]['subs'][] = $cat['id'];
            }
            $nv_Cache->setItem($module, $cache_file, serialize($cats));
        }
        foreach ($cats as $id => $cat) {
            $cats[$id]['link'] = self::link($module, $cat['alias']);
            $cats[$id]['image_url'] = $cat['image'] !== '' ? self::imageUrl($module, $cat['image']) : '';
        }

        return self::$cache[$module]['cats'] = $cats;
    }

    /**
     * ID chuyên mục cùng các chuyên mục con
     */
    public static function catTree(array $cats, int $catid): array
    {
        $ids = [$catid];
        foreach ($cats[$catid]['subs'] ?? [] as $sub) {
            $ids = array_merge($ids, self::catTree($cats, $sub));
        }

        return $ids;
    }

    public static function brands(string $module): array
    {
        global $nv_Cache;

        if (!isset(self::$cache[$module]['brands'])) {
            $rows = $nv_Cache->db('SELECT b.*, (SELECT COUNT(*) FROM ' . self::table($module) . '_products p WHERE p.brandid = b.id AND p.status = 1) num FROM ' . self::table($module) . '_brands b WHERE b.status = 1 ORDER BY b.weight ASC, b.id ASC', 'id', $module);
            self::$cache[$module]['brands'] = $rows;
        }

        return self::$cache[$module]['brands'];
    }

    public static function groups(string $module, bool $all = false): array
    {
        global $nv_Cache;

        $key = $all ? 'groups_all' : 'groups';
        if (!isset(self::$cache[$module][$key])) {
            $rows = $nv_Cache->db('SELECT * FROM ' . self::table($module) . '_groups' . ($all ? '' : ' WHERE status = 1') . ' ORDER BY weight ASC, id ASC', 'id', $module);
            foreach ($rows as $id => $row) {
                $rows[$id]['link'] = self::link($module, '', ['group' => $row['alias']]);
            }
            self::$cache[$module][$key] = $rows;
        }

        return self::$cache[$module][$key];
    }

    // ------------------------------------------------------------------
    // Giảm giá theo nhóm thành viên
    // ------------------------------------------------------------------

    /**
     * Danh sách giảm giá nhóm: group_id => [pct, label]. Cấu hình dạng "13|35|Ưu đãi doanh nghiệp" mỗi dòng
     */
    public static function groupDiscountRules(array $config): array
    {
        $rules = [];
        foreach (self::lines($config['group_discounts']) as $line) {
            $p = array_map('trim', explode('|', $line));
            $gid = (int) ($p[0] ?? 0);
            $pct = (float) ($p[1] ?? 0);
            if ($gid > 0 and $pct > 0 and $pct < 100) {
                $rules[$gid] = [$pct, ($p[2] ?? '') !== '' ? $p[2] : 'Ưu đãi thành viên'];
            }
        }

        return $rules;
    }

    /**
     * Mức giảm của thành viên đang đăng nhập (lấy mức cao nhất trong các nhóm): [pct, label]
     */
    public static function memberDiscount(string $module, ?array $user = null): array
    {
        global $user_info;

        $user ??= defined('NV_IS_USER') ? $user_info : [];
        if (empty($user['userid'])) {
            return [0, ''];
        }
        $groups = array_map('intval', (array) ($user['in_groups'] ?? []));
        $best = [0, ''];
        foreach (self::groupDiscountRules(self::config($module)) as $gid => [$pct, $label]) {
            if (in_array($gid, $groups, true) and $pct > $best[0]) {
                $best = [$pct, $label];
            }
        }

        return $best;
    }

    /**
     * Thêm giá sau giảm của thành viên cho danh sách sản phẩm
     */
    public static function withMemberPrice(string $module, array $list): array
    {
        [$pct] = self::memberDiscount($module);
        foreach ($list as $i => $p) {
            $on = ($pct > 0 and empty($p['no_group_discount']));
            $list[$i]['member_price'] = $on ? (int) round($p['price'] * (100 - $pct) / 100) : (int) $p['price'];
            $list[$i]['member_pct'] = $on ? (int) round($pct) : 0;
        }

        return $list;
    }

    // ------------------------------------------------------------------
    // Sản phẩm
    // ------------------------------------------------------------------

    /**
     * Thêm các trường hiển thị cho một sản phẩm
     */
    public static function prepare(string $module, array $row): array
    {
        $cats = self::cats($module);
        $brands = self::brands($module);
        $row['id'] = (int) $row['id'];
        $row['price'] = (int) $row['price'];
        $row['price_old'] = (int) $row['price_old'];
        $row['stock'] = (int) $row['stock'];
        $row['cat'] = $cats[$row['catid']] ?? [];
        $row['cat_title'] = $row['cat']['title'] ?? '';
        $row['brand_title'] = $brands[$row['brandid']]['title'] ?? '';
        $row['link'] = self::link($module, ($row['cat']['alias'] ?? 'p') . '/' . $row['alias']);
        $row['image_url'] = self::imageUrl($module, (string) $row['image']);
        $row['thumb_url'] = self::imageUrl($module, (string) $row['image'], true);
        $row['pct'] = ($row['price_old'] > $row['price'] and $row['price_old'] > 0) ? (int) round(($row['price_old'] - $row['price']) * 100 / $row['price_old']) : 0;
        $row['rating_count'] = (int) $row['rating_count'];
        $row['rating'] = $row['rating_count'] ? round($row['rating_sum'] / $row['rating_count'], 1) : 0;
        $row['highlight_list'] = array_slice(self::lines((string) ($row['highlights'] ?? '')), 0, 3);
        $row['has_options'] = (!empty($row['opt1_name']) || !empty($row['has_addons']));
        $row['in_stock'] = (!$row['track_stock'] || $row['stock'] > 0);
        $row['wished'] = isset(self::wishIds($module)[$row['id']]);

        return $row;
    }

    // ------------------------------------------------------------------
    // Sản phẩm yêu thích (thành viên)
    // ------------------------------------------------------------------

    /**
     * ID sản phẩm yêu thích của thành viên đang đăng nhập: product_id => thời điểm thêm (đọc một lần mỗi lượt tải trang)
     */
    public static function wishIds(string $module): array
    {
        global $db, $user_info;

        if (!defined('NV_IS_USER') or empty($user_info['userid'])) {
            return [];
        }
        if (!isset(self::$wish[$module])) {
            self::$wish[$module] = [];
            try {
                $stmt = $db->prepare('SELECT product_id, add_time FROM ' . self::table($module) . '_wishlist WHERE userid = :uid ORDER BY add_time DESC LIMIT ' . self::WISH_MAX);
                $stmt->execute([':uid' => (int) $user_info['userid']]);
                self::$wish[$module] = array_map('intval', $stmt->fetchAll(PDO::FETCH_KEY_PAIR));
            } catch (\PDOException $e) {
                // Bản cài cũ chưa có bảng: Shop::upgrade() tạo ở lượt tải trang module kế tiếp
            }
        }

        return self::$wish[$module];
    }

    /**
     * Thêm hoặc bỏ yêu thích. $on = null là đảo trạng thái. Trả về trạng thái mới, ném RuntimeException khi danh sách đã đầy
     */
    public static function wishSet(string $module, int $userid, int $product_id, ?bool $on = null): bool
    {
        global $db, $nv_Lang;

        $t = self::table($module) . '_wishlist';
        $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . ' WHERE userid = :uid AND product_id = :pid');
        $stmt->execute([':uid' => $userid, ':pid' => $product_id]);
        $has = (bool) $stmt->fetchColumn();
        $on ??= !$has;
        if ($on and !$has) {
            $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . ' WHERE userid = :uid');
            $stmt->execute([':uid' => $userid]);
            if ((int) $stmt->fetchColumn() >= self::WISH_MAX) {
                throw new RuntimeException($nv_Lang->getModule('wish_full', self::WISH_MAX));
            }
            $stmt = $db->prepare('INSERT IGNORE INTO ' . $t . ' (userid, product_id, add_time) VALUES (:uid, :pid, :time)');
            $stmt->execute([':uid' => $userid, ':pid' => $product_id, ':time' => NV_CURRENTTIME]);
        } elseif (!$on and $has) {
            $stmt = $db->prepare('DELETE FROM ' . $t . ' WHERE userid = :uid AND product_id = :pid');
            $stmt->execute([':uid' => $userid, ':pid' => $product_id]);
        }
        unset(self::$wish[$module]);

        return $on;
    }

    /**
     * Danh sách sản phẩm đã chuẩn bị
     */
    public static function products(string $module, string $where = '', array $params = [], string $order = 'p.weight ASC, p.id DESC', int $limit = 12, int $offset = 0): array
    {
        global $db;

        $t = self::table($module);
        $sql = 'SELECT p.*, (SELECT COUNT(*) FROM ' . $t . '_addons a WHERE a.product_id = p.id) has_addons FROM ' . $t . '_products p WHERE p.status = 1' . ($where !== '' ? ' AND ' . $where : '') . ' ORDER BY ' . $order . ' LIMIT ' . max(0, $offset) . ', ' . max(1, $limit);
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $list = [];
        while ($row = $stmt->fetch()) {
            $list[] = self::prepare($module, $row);
        }

        return $list;
    }

    /**
     * Sản phẩm thuộc một nhóm
     */
    public static function groupProducts(string $module, int $groupid, int $limit, string $order = 'p.weight ASC, p.id DESC'): array
    {
        return self::products($module, 'p.group_ids LIKE :g', [':g' => '%,' . $groupid . ',%'], $order, $limit);
    }

    /**
     * Một sản phẩm kèm phiên bản và lựa chọn thêm
     */
    public static function product(string $module, int $id = 0, string $alias = '', bool $active = true): array
    {
        global $db;

        $t = self::table($module);
        $stmt = $db->prepare('SELECT p.*, 0 has_addons FROM ' . $t . '_products p WHERE ' . ($id ? 'p.id = :key' : 'p.alias = :key') . ($active ? ' AND p.status = 1' : ''));
        $stmt->execute([':key' => $id ?: $alias]);
        $row = $stmt->fetch();
        if (empty($row)) {
            return [];
        }
        $row['variants'] = self::variants($module, (int) $row['id']);
        $row['addon_groups'] = self::addons($module, (int) $row['id']);
        $row['has_addons'] = !empty($row['addon_groups']);
        $row = self::prepare($module, $row);
        // Còn hàng: sản phẩm có phiên bản thì tính theo tổng tồn của các phiên bản
        if (!empty($row['variants'])) {
            $row['stock'] = array_sum(array_map(fn ($v) => max(0, $v['stock']), $row['variants']));
            $row['in_stock'] = (!$row['track_stock'] || $row['stock'] > 0);
        }
        $row['gallery_list'] = array_values(array_filter((array) json_decode((string) $row['gallery'], true), 'is_string'));
        $row['images'] = array_map(fn ($p) => self::imageUrl($module, $p), array_merge([$row['image']], $row['gallery_list']));
        $row['images'] = array_values(array_unique(array_filter($row['images'])));
        $row['spec_list'] = [];
        foreach (self::lines((string) $row['specs']) as $line) {
            $p = explode(':', $line, 2);
            $row['spec_list'][] = ['name' => trim($p[0]), 'value' => trim($p[1] ?? '')];
        }

        return $row;
    }

    public static function variants(string $module, int $product_id): array
    {
        global $db;

        $list = [];
        $result = $db->query('SELECT * FROM ' . self::table($module) . '_variants WHERE product_id = ' . $product_id . ' AND status = 1 ORDER BY weight ASC, id ASC');
        while ($row = $result->fetch()) {
            $row['id'] = (int) $row['id'];
            $row['price_add'] = (int) $row['price_add'];
            $row['stock'] = (int) $row['stock'];
            $list[$row['id']] = $row;
        }

        return $list;
    }

    /**
     * Lựa chọn thêm (bảo hành, phụ kiện) nhóm theo tên nhóm, mỗi nhóm chọn một
     */
    public static function addons(string $module, int $product_id): array
    {
        global $db;

        $groups = [];
        $result = $db->query('SELECT * FROM ' . self::table($module) . '_addons WHERE product_id = ' . $product_id . ' ORDER BY weight ASC, id ASC');
        while ($row = $result->fetch()) {
            $row['id'] = (int) $row['id'];
            $row['price'] = (int) $row['price'];
            $groups[$row['grp']][] = $row;
        }
        $out = [];
        $i = 0;
        foreach ($groups as $name => $items) {
            $hasDefault = !empty(array_filter($items, fn ($a) => $a['is_default']));
            $hasDefault || $items[0]['is_default'] = 1;
            $out[] = ['key' => 'g' . (++$i), 'name' => $name, 'items' => $items];
        }

        return $out;
    }

    /**
     * Giá một đơn vị theo phiên bản và lựa chọn thêm. Trả về [đơn giá, các dòng lựa chọn, lỗi]
     *
     * @param array $addon_ids ID lựa chọn thêm khách chọn (mỗi nhóm một)
     */
    public static function unitPrice(array $product, int $variant_id, array $addon_ids): array
    {
        global $nv_Lang;

        $price = (int) $product['price'];
        $options = [];
        $variant = [];
        if (!empty($product['variants'])) {
            $variant = $product['variants'][$variant_id] ?? [];
            if (empty($variant)) {
                return [0, [], $nv_Lang->getModule('err_choose_variant'), []];
            }
            $price += $variant['price_add'];
            $variant['opt1'] !== '' && $options[] = ['label' => $product['opt1_name'] ?: $nv_Lang->getModule('variant'), 'value' => $variant['opt1']];
            $variant['opt2'] !== '' && $options[] = ['label' => $product['opt2_name'] ?: $nv_Lang->getModule('color'), 'value' => $variant['opt2']];
        }
        $chosen = [];
        foreach ($product['addon_groups'] as $grp) {
            $pick = null;
            foreach ($grp['items'] as $item) {
                if (in_array($item['id'], $addon_ids, true)) {
                    $pick = $item;
                    break;
                }
            }
            if ($pick === null) {
                foreach ($grp['items'] as $item) {
                    if ($item['is_default']) {
                        $pick = $item;
                        break;
                    }
                }
            }
            $price += $pick['price'];
            $chosen[] = $pick['id'];
            $options[] = ['label' => $grp['name'], 'value' => $pick['title'] . ($pick['price'] > 0 ? ' (+' . self::money($pick['price']) . ')' : '')];
        }
        sort($chosen);

        return [max(0, $price), $options, '', ['variant' => $variant, 'addons' => $chosen]];
    }

    /**
     * Số lượng còn bán được của sản phẩm hoặc phiên bản, -1 là không giới hạn
     */
    public static function stockOf(array $product, int $variant_id): int
    {
        if (empty($product['track_stock'])) {
            return -1;
        }
        if (!empty($product['variants'])) {
            return max(0, (int) ($product['variants'][$variant_id]['stock'] ?? 0));
        }

        return max(0, (int) $product['stock']);
    }

    // ------------------------------------------------------------------
    // Giỏ hàng
    // ------------------------------------------------------------------

    /**
     * Chủ giỏ hàng: thành viên theo userid, khách theo mã lưu trong cookie
     */
    public static function cartOwner(bool $create = true): string
    {
        global $nv_Request, $user_info;

        if (defined('NV_IS_USER') and !empty($user_info['userid'])) {
            return 'u:' . (int) $user_info['userid'];
        }
        // Mã vừa tạo trong lượt này chưa có trong cookie gửi lên: nhớ lại để không tạo mã thứ hai
        static $created = '';
        $sess = $created !== '' ? $created : $nv_Request->get_title('shop_cart', 'cookie', '');
        if (!preg_match('/^[a-f0-9]{32}$/', $sess)) {
            if (!$create) {
                return '';
            }
            $sess = $created = bin2hex(random_bytes(16));
            $nv_Request->set_Cookie('shop_cart', $sess, 86400 * 60);
        }

        return 's:' . $sess;
    }

    /**
     * Khách đăng nhập: gộp giỏ hàng khi còn là khách vào giỏ của tài khoản
     */
    public static function cartMerge(string $module): void
    {
        global $db, $nv_Request, $user_info;

        if (!defined('NV_IS_USER')) {
            return;
        }
        $sess = $nv_Request->get_title('shop_cart', 'cookie', '');
        if (!preg_match('/^[a-f0-9]{32}$/', $sess)) {
            return;
        }
        $t = self::table($module) . '_cart';
        $owner = 'u:' . (int) $user_info['userid'];
        $rows = $db->query('SELECT * FROM ' . $t . " WHERE owner = 's:" . $sess . "'")->fetchAll();
        foreach ($rows as $row) {
            $stmt = $db->prepare('INSERT INTO ' . $t . ' (owner, product_id, variant_id, addons, qty, checked, add_time) VALUES (:owner, :pid, :vid, :addons, :qty, 1, :time) ON DUPLICATE KEY UPDATE qty = LEAST(qty + VALUES(qty), 9999)');
            $stmt->execute([':owner' => $owner, ':pid' => $row['product_id'], ':vid' => $row['variant_id'], ':addons' => $row['addons'], ':qty' => $row['qty'], ':time' => NV_CURRENTTIME]);
        }
        $db->query('DELETE FROM ' . $t . " WHERE owner = 's:" . $sess . "'");
        $nv_Request->unset_request('shop_cart', 'cookie');
    }

    /**
     * Thêm vào giỏ. Trả về '' khi thành công, ngược lại là thông báo lỗi
     */
    public static function cartAdd(string $module, int $product_id, int $variant_id, array $addon_ids, int $qty, bool $replace = false): string
    {
        global $db, $nv_Lang;

        $product = self::product($module, $product_id);
        if (empty($product)) {
            return $nv_Lang->getModule('err_product_missing');
        }
        [, , $error, $picked] = self::unitPrice($product, $variant_id, array_map('intval', $addon_ids));
        if ($error !== '') {
            return $error;
        }
        $config = self::config($module);
        $owner = self::cartOwner();
        $t = self::table($module) . '_cart';
        $addons = implode(',', $picked['addons']);
        $stmt = $db->prepare('SELECT qty FROM ' . $t . ' WHERE owner = :owner AND product_id = :pid AND variant_id = :vid AND addons = :addons');
        $stmt->execute([':owner' => $owner, ':pid' => $product_id, ':vid' => $variant_id, ':addons' => $addons]);
        $have = (int) $stmt->fetchColumn();
        $want = $replace ? $qty : $have + $qty;
        $want = max(max(1, (int) $product['min_qty']), min($want, (int) $config['max_qty']));
        $stock = self::stockOf($product, $variant_id);
        if ($stock === 0) {
            return $nv_Lang->getModule('err_out_of_stock');
        }
        if ($stock > 0 and $want > $stock) {
            return $nv_Lang->getModule('err_stock_left', $stock);
        }
        $stmt = $db->prepare('INSERT INTO ' . $t . ' (owner, product_id, variant_id, addons, qty, checked, add_time) VALUES (:owner, :pid, :vid, :addons, :qty, 1, :time) ON DUPLICATE KEY UPDATE qty = VALUES(qty), checked = 1');
        $stmt->execute([':owner' => $owner, ':pid' => $product_id, ':vid' => $variant_id, ':addons' => $addons, ':qty' => $want, ':time' => NV_CURRENTTIME]);

        return '';
    }

    /**
     * Các dòng trong giỏ, đã tính giá
     */
    public static function cartLines(string $module, bool $checked_only = false): array
    {
        global $db;

        $owner = self::cartOwner(false);
        if ($owner === '') {
            return [];
        }
        $stmt = $db->prepare('SELECT * FROM ' . self::table($module) . '_cart WHERE owner = :owner' . ($checked_only ? ' AND checked = 1' : '') . ' ORDER BY add_time ASC, id ASC');
        $stmt->execute([':owner' => $owner]);
        $lines = [];
        $products = [];
        foreach ($stmt->fetchAll() as $row) {
            $pid = (int) $row['product_id'];
            $products[$pid] ??= self::product($module, $pid);
            $product = $products[$pid];
            $line = ['id' => (int) $row['id'], 'qty' => (int) $row['qty'], 'checked' => (int) $row['checked'], 'product_id' => $pid, 'variant_id' => (int) $row['variant_id'], 'addons' => $row['addons'], 'error' => ''];
            if (empty($product)) {
                $line['error'] = 'missing';
                $line['product'] = ['title' => '', 'link' => '#', 'thumb_url' => self::imageUrl($module, '')];
                $line['unit'] = $line['total'] = 0;
                $line['options'] = [];
                $lines[] = $line;
                continue;
            }
            [$unit, $options, $error, $picked] = self::unitPrice($product, $line['variant_id'], array_map('intval', array_filter(explode(',', $row['addons']))));
            $line['product'] = $product;
            $line['unit'] = $unit;
            $line['options'] = $options;
            $line['sku'] = !empty($picked['variant']['sku']) ? $picked['variant']['sku'] : $product['sku'];
            $line['image'] = !empty($picked['variant']['image']) ? self::imageUrl($module, $picked['variant']['image']) : $product['thumb_url'];
            $line['total'] = $unit * $line['qty'];
            $line['stock'] = self::stockOf($product, $line['variant_id']);
            $line['no_group'] = (int) $product['no_group_discount'];
            if ($error !== '') {
                $line['error'] = 'variant';
            } elseif ($line['stock'] === 0) {
                $line['error'] = 'stock';
            } elseif ($line['stock'] > 0 and $line['qty'] > $line['stock']) {
                $line['error'] = 'stock_left';
            }
            $lines[] = $line;
        }
        // Một phiên bản ở nhiều dòng (khác lựa chọn thêm): tổng số lượng các dòng không được vượt tồn kho
        $sum = [];
        foreach ($lines as $l) {
            ($l['error'] === '' and $l['stock'] > 0) && $sum[$l['product_id'] . ':' . $l['variant_id']] = ($sum[$l['product_id'] . ':' . $l['variant_id']] ?? 0) + $l['qty'];
        }
        foreach ($lines as $i => $l) {
            if ($l['error'] === '' and $l['stock'] > 0 and $sum[$l['product_id'] . ':' . $l['variant_id']] > $l['stock']) {
                $lines[$i]['error'] = 'stock_left';
            }
        }

        return $lines;
    }

    /**
     * Một dòng hàng cùng dạng với dòng giỏ hàng, để gói thêm (ví dụ admin tạo đơn tay) dựng đơn qua createOrder().
     * Trả về [] khi sản phẩm không còn bán, phiên bản sai hoặc không đủ hàng.
     */
    public static function buildLine(string $module, int $product_id, int $variant_id, array $addon_ids, int $qty): array
    {
        $product = self::product($module, $product_id);
        if (empty($product) or $qty < 1) {
            return [];
        }
        [$unit, $options, $error, $picked] = self::unitPrice($product, $variant_id, array_map('intval', $addon_ids));
        $stock = self::stockOf($product, $variant_id);
        if ($error !== '' or $stock === 0 or ($stock > 0 and $qty > $stock)) {
            return [];
        }

        return [
            'id' => 0, 'qty' => $qty, 'checked' => 1, 'product_id' => $product_id, 'variant_id' => $variant_id,
            'addons' => implode(',', $picked['addons']), 'error' => '', 'product' => $product, 'unit' => $unit,
            'options' => $options, 'sku' => !empty($picked['variant']['sku']) ? $picked['variant']['sku'] : $product['sku'],
            'image' => $product['thumb_url'], 'total' => $unit * $qty, 'stock' => $stock, 'no_group' => (int) $product['no_group_discount']
        ];
    }

    public static function cartCount(string $module): int
    {
        global $db;

        $owner = self::cartOwner(false);
        if ($owner === '') {
            return 0;
        }
        $stmt = $db->prepare('SELECT COALESCE(SUM(qty), 0) FROM ' . self::table($module) . '_cart WHERE owner = :owner');
        $stmt->execute([':owner' => $owner]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Đổi số lượng, chọn/bỏ chọn, xóa dòng giỏ hàng của chính khách
     */
    public static function cartUpdate(string $module, int $line_id, string $action, int $value = 0): string
    {
        global $db, $nv_Lang;

        $owner = self::cartOwner(false);
        $t = self::table($module) . '_cart';
        if ($owner === '') {
            return '';
        }
        if ($action == 'remove') {
            $stmt = $db->prepare('DELETE FROM ' . $t . ' WHERE id = :id AND owner = :owner');
            $stmt->execute([':id' => $line_id, ':owner' => $owner]);

            return '';
        }
        if ($action == 'check' or $action == 'check_all') {
            $stmt = $db->prepare('UPDATE ' . $t . ' SET checked = :v WHERE owner = :owner' . ($action == 'check' ? ' AND id = :id' : ''));
            $params = [':v' => $value ? 1 : 0, ':owner' => $owner];
            $action == 'check' && $params[':id'] = $line_id;
            $stmt->execute($params);

            return '';
        }
        if ($action == 'remove_checked') {
            $stmt = $db->prepare('DELETE FROM ' . $t . ' WHERE owner = :owner AND checked = 1');
            $stmt->execute([':owner' => $owner]);

            return '';
        }
        if ($action == 'qty') {
            $stmt = $db->prepare('SELECT * FROM ' . $t . ' WHERE id = :id AND owner = :owner');
            $stmt->execute([':id' => $line_id, ':owner' => $owner]);
            $row = $stmt->fetch();
            if (empty($row)) {
                return '';
            }
            if ($value <= 0) {
                return self::cartUpdate($module, $line_id, 'remove');
            }
            $product = self::product($module, (int) $row['product_id']);
            if (empty($product)) {
                return $nv_Lang->getModule('err_product_missing');
            }
            $config = self::config($module);
            $value = max(max(1, (int) $product['min_qty']), min($value, (int) $config['max_qty']));
            $stock = self::stockOf($product, (int) $row['variant_id']);
            $error = '';
            if ($stock >= 0 and $value > $stock) {
                $value = max(1, $stock);
                $error = $nv_Lang->getModule('err_stock_left', $stock);
            }
            $db->query('UPDATE ' . $t . ' SET qty = ' . $value . ' WHERE id = ' . (int) $row['id']);

            return $error;
        }

        return '';
    }

    /**
     * Mã giảm giá đang dùng (lưu trong phiên)
     */
    public static function sessionCoupon(string $module, ?string $set = null): string
    {
        global $nv_Request;

        $key = 'shop_coupon_' . $module;
        if ($set !== null) {
            $set === '' ? $nv_Request->unset_request($key, 'session') : $nv_Request->set_Session($key, $set);

            return $set;
        }

        return $nv_Request->get_title($key, 'session', '');
    }

    /**
     * Kiểm tra mã giảm giá. Trả về [số tiền giảm, thông báo lỗi, dòng mã]
     */
    public static function coupon(string $module, string $code, int $amount, int $userid = 0): array
    {
        global $db, $nv_Lang;

        $code = strtoupper(trim($code));
        if ($code === '') {
            return [0, '', []];
        }
        $t = self::table($module);
        $stmt = $db->prepare('SELECT * FROM ' . $t . '_coupons WHERE code = :code AND status = 1');
        $stmt->execute([':code' => $code]);
        $c = $stmt->fetch();
        if (empty($c)) {
            return [0, $nv_Lang->getModule('coupon_invalid'), []];
        }
        if (($c['start_time'] and $c['start_time'] > NV_CURRENTTIME) or ($c['end_time'] and $c['end_time'] < NV_CURRENTTIME)) {
            return [0, $nv_Lang->getModule('coupon_expired'), []];
        }
        if ($c['max_uses'] and $c['used'] >= $c['max_uses']) {
            return [0, $nv_Lang->getModule('coupon_used_up'), []];
        }
        if ($c['min_order'] and $amount < $c['min_order']) {
            return [0, $nv_Lang->getModule('coupon_min', self::money($c['min_order'])), []];
        }
        if ($c['per_user'] > 0) {
            if (!$userid) {
                return [0, $nv_Lang->getModule('coupon_login'), []];
            }
            if (self::couponUsedBy($module, $code, $userid) >= $c['per_user']) {
                return [0, $nv_Lang->getModule('coupon_used_up'), []];
            }
        }
        $discount = $c['type'] == 'pct' ? (int) floor($amount * min(100, (float) $c['value']) / 100) : (int) $c['value'];
        $c['max_discount'] > 0 && $discount = min($discount, (int) $c['max_discount']);

        return [max(0, min($amount, $discount)), '', $c];
    }

    /**
     * Số đơn của một thành viên đã dùng mã (không tính đơn đã hủy, đã hoàn tiền vì lượt dùng đã trả lại)
     *
     * @param bool $lock Đọc bản mới nhất và khóa đọc, dùng trong giao dịch tạo đơn
     */
    public static function couponUsedBy(string $module, string $code, int $userid, bool $lock = false): int
    {
        global $db;

        $stmt = $db->prepare('SELECT COUNT(*) FROM ' . self::table($module) . "_orders WHERE userid = :uid AND coupon_code = :code AND status NOT IN ('" . self::CANCELLED . "', '" . self::REFUNDED . "')" . ($lock ? ' LOCK IN SHARE MODE' : ''));
        $stmt->execute([':uid' => $userid, ':code' => $code]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Trả lại một lượt dùng mã khi đơn bị hủy hoặc hoàn tiền. Hủy, hoàn tiền là trạng thái cuối nên mỗi đơn chỉ trả một lần
     */
    public static function couponGiveBack(string $module, string $code): void
    {
        global $db;

        if ($code === '') {
            return;
        }
        $stmt = $db->prepare('UPDATE ' . self::table($module) . '_coupons SET used = used - 1 WHERE code = :code AND used > 0');
        $stmt->execute([':code' => $code]);
    }

    public static function shippingMethods(string $module): array
    {
        global $nv_Cache;

        return $nv_Cache->db('SELECT * FROM ' . self::table($module) . '_shipping WHERE status = 1 ORDER BY weight ASC, id ASC', 'id', $module);
    }

    /**
     * Tính tiền cho các dòng hàng
     *
     * @param array $ship Phương thức giao hàng đã chọn (hoặc rỗng)
     */
    public static function totals(string $module, array $lines, string $coupon_code = '', array $ship = [], array $address = []): array
    {
        global $user_info;

        [$pct, $label] = self::memberDiscount($module);
        $subtotal = 0;
        $eligible = 0;
        $qty = 0;
        foreach ($lines as $line) {
            if ($line['error'] === 'missing') {
                continue;
            }
            $subtotal += $line['total'];
            $qty += $line['qty'];
            empty($line['no_group']) && $eligible += $line['total'];
        }
        $group_discount = $pct > 0 ? (int) round($eligible * $pct / 100) : 0;
        $after = $subtotal - $group_discount;
        [$coupon_discount, $coupon_error, $coupon] = self::coupon($module, $coupon_code, $after, defined('NV_IS_USER') ? (int) $user_info['userid'] : 0);
        $after -= $coupon_discount;
        $ship_fee = 0;
        $ship_quote = [];
        if (!empty($ship)) {
            $ship_quote = Shipping::quote($module, $ship, $lines, $after, $address);
            $ship_fee = $ship_quote['fee'];
        }

        $totals = [
            'qty' => $qty,
            'count' => count($lines),
            'subtotal' => $subtotal,
            'group_pct' => $pct,
            'group_label' => $label,
            'group_discount' => $group_discount,
            'coupon_code' => $coupon ? $coupon['code'] : '',
            'coupon_input' => strtoupper(trim($coupon_code)),
            'coupon_error' => $coupon_error,
            'coupon_discount' => $coupon_discount,
            'ship_fee' => $ship_fee,
            'ship_quote' => $ship_quote,
            // Tiền hàng sau giảm giá nhóm và mã, chưa có phí giao: phần addon được giảm tiếp (dùng điểm...)
            'goods_total' => $after,
            'discounts' => [],
            'extra_discount' => 0,
            'total' => max(0, $after + $ship_fee)
        ];
        $totals = Addon::filter($module, 'totals', $totals, ['lines' => $lines, 'userid' => defined('NV_IS_USER') ? (int) $user_info['userid'] : 0, 'coupon_code' => $totals['coupon_code']]);

        // Giảm giá của addon: lõi tự cộng và giới hạn, addon không làm sai được tổng tiền
        $discounts = [];
        $left = $after;
        foreach ((array) ($totals['discounts'] ?? []) as $d) {
            $amount = min($left, max(0, (int) ($d['amount'] ?? 0)));
            $key = preg_replace('/[^a-z0-9_]/', '', strtolower((string) ($d['key'] ?? '')));
            if ($amount <= 0 or $key === '') {
                continue;
            }
            $discounts[] = ['key' => $key, 'label' => nv_substr(strip_tags((string) ($d['label'] ?? $key)), 0, 100), 'amount' => $amount, 'meta' => (array) ($d['meta'] ?? [])];
            $left -= $amount;
        }
        $totals['goods_total'] = $after;
        $totals['discounts'] = $discounts;
        $totals['extra_discount'] = $after - $left;
        $totals['total'] = max(0, $left + $ship_fee);

        return $totals;
    }

    // ------------------------------------------------------------------
    // Đơn hàng
    // ------------------------------------------------------------------

    public static function newCode(string $module): string
    {
        global $db;

        do {
            $code = 'DH-' . date('y') . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $exists = $db->query('SELECT COUNT(*) FROM ' . self::table($module) . '_orders WHERE code = ' . $db->quote($code))->fetchColumn();
        } while ($exists);

        return $code;
    }

    /**
     * Tạo đơn từ các dòng giỏ hàng: trừ tồn kho trong cùng giao dịch, khóa dòng để hai người không mua quá số còn lại
     *
     * @return array Đơn vừa tạo
     * @throws RuntimeException khi hết hàng hoặc dữ liệu thay đổi
     */
    public static function createOrder(string $module, array $data, array $lines, array $totals): array
    {
        global $db, $nv_Lang;

        $t = self::table($module);
        $config = self::config($module);
        $db->beginTransaction();
        try {
            // Cộng số lượng theo từng sản phẩm/phiên bản trước khi so với tồn kho: một phiên bản có thể nằm ở nhiều dòng
            // (khác lựa chọn thêm như gói bảo hành), so từng dòng riêng sẽ bán quá số còn lại
            $need = [];
            foreach ($lines as $line) {
                if (empty($line['product']['track_stock'])) {
                    continue;
                }
                $key = (int) $line['product_id'] . ':' . (int) $line['variant_id'];
                $need[$key] ??= ['pid' => (int) $line['product_id'], 'vid' => (int) $line['variant_id'], 'qty' => 0, 'title' => $line['product']['title']];
                $need[$key]['qty'] += (int) $line['qty'];
            }
            ksort($need);
            foreach ($need as $n) {
                if ($n['vid']) {
                    $stock = $db->query('SELECT stock FROM ' . $t . '_variants WHERE id = ' . $n['vid'] . ' AND product_id = ' . $n['pid'] . ' FOR UPDATE')->fetchColumn();
                } else {
                    $stock = $db->query('SELECT stock FROM ' . $t . '_products WHERE id = ' . $n['pid'] . ' FOR UPDATE')->fetchColumn();
                }
                if ($stock === false or (int) $stock < $n['qty']) {
                    throw new RuntimeException($nv_Lang->getModule('err_stock_changed', $n['title']));
                }
            }

            // Mã giảm giá: khóa dòng mã rồi kiểm tra lại lượt dùng, để hai người đặt cùng lúc không vượt số lượt tối đa
            if ($totals['coupon_code'] !== '') {
                $stmt = $db->prepare('SELECT * FROM ' . $t . '_coupons WHERE code = :code FOR UPDATE');
                $stmt->execute([':code' => $totals['coupon_code']]);
                $c = $stmt->fetch();
                if (empty($c) or !$c['status']) {
                    throw new RuntimeException($nv_Lang->getModule('coupon_invalid'));
                }
                if (($c['start_time'] and $c['start_time'] > NV_CURRENTTIME) or ($c['end_time'] and $c['end_time'] < NV_CURRENTTIME)) {
                    throw new RuntimeException($nv_Lang->getModule('coupon_expired'));
                }
                if ($c['max_uses'] and (int) $c['used'] >= (int) $c['max_uses']) {
                    throw new RuntimeException($nv_Lang->getModule('coupon_used_up'));
                }
                if ($c['per_user'] > 0 and (!$data['userid'] or self::couponUsedBy($module, $totals['coupon_code'], (int) $data['userid'], true) >= $c['per_user'])) {
                    throw new RuntimeException($nv_Lang->getModule($data['userid'] ? 'coupon_used_up' : 'coupon_login'));
                }
            }

            $code = self::newCode($module);
            $order = [
                'code' => $code,
                'token' => bin2hex(random_bytes(16)),
                'userid' => (int) $data['userid'],
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'],
                'ship_area' => json_encode((array) ($data['ship_area'] ?? []), JSON_UNESCAPED_UNICODE),
                'note' => $data['note'],
                'ship_id' => (int) $data['ship']['id'],
                'ship_title' => $data['ship']['title'],
                'ship_note' => $totals['ship_quote']['note'] ?? $data['ship']['note'],
                'carrier' => $data['ship']['carrier'],
                'ship_fee' => $totals['ship_fee'],
                'vat' => $data['vat'] ? 1 : 0,
                'company_name' => $data['vat'] ? $data['company_name'] : '',
                'company_tax' => $data['vat'] ? $data['company_tax'] : '',
                'company_address' => $data['vat'] ? $data['company_address'] : '',
                'company_email' => $data['vat'] ? $data['company_email'] : '',
                'subtotal' => $totals['subtotal'],
                'group_pct' => $totals['group_pct'],
                'group_label' => $totals['group_label'],
                'group_discount' => $totals['group_discount'],
                'coupon_code' => $totals['coupon_code'],
                'coupon_discount' => $totals['coupon_discount'],
                'extra_discount' => (int) ($totals['extra_discount'] ?? 0),
                'extra_discounts' => empty($totals['discounts']) ? '' : json_encode(array_map(fn ($d) => ['key' => $d['key'], 'label' => $d['label'], 'amount' => $d['amount']], $totals['discounts']), JSON_UNESCAPED_UNICODE),
                'total' => $totals['total'],
                'pay_method' => $data['pay_method'],
                'status' => self::PENDING,
                'pay_expire' => Payment::of($module, (string) $data['pay_method'])->expires() ? NV_CURRENTTIME + max(1, (int) $config['pay_hours']) * 3600 : 0,
                'items_count' => $totals['qty'],
                'ip' => NV_CLIENT_IP,
                'add_time' => NV_CURRENTTIME,
                'edit_time' => NV_CURRENTTIME
            ];
            $cols = array_keys($order);
            $stmt = $db->prepare('INSERT INTO ' . $t . '_orders (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')');
            foreach ($order as $k => $v) {
                $stmt->bindValue(':' . $k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
            }
            $stmt->execute();
            $order_id = (int) $db->lastInsertId();

            $stmt = $db->prepare('INSERT INTO ' . $t . '_items (order_id, product_id, variant_id, title, sku, image, options, unit_price, qty, total) VALUES (:oid, :pid, :vid, :title, :sku, :image, :options, :unit, :qty, :total)');
            foreach ($lines as $line) {
                $stmt->execute([
                    ':oid' => $order_id, ':pid' => $line['product_id'], ':vid' => $line['variant_id'], ':title' => $line['product']['title'],
                    ':sku' => $line['sku'], ':image' => (string) $line['product']['image'], ':options' => json_encode($line['options'], JSON_UNESCAPED_UNICODE),
                    ':unit' => $line['unit'], ':qty' => $line['qty'], ':total' => $line['total']
                ]);
                if (!empty($line['product']['track_stock'])) {
                    if ($line['variant_id']) {
                        $db->query('UPDATE ' . $t . '_variants SET stock = stock - ' . $line['qty'] . ' WHERE id = ' . $line['variant_id']);
                    } else {
                        $db->query('UPDATE ' . $t . '_products SET stock = stock - ' . $line['qty'] . ' WHERE id = ' . $line['product_id']);
                    }
                }
            }
            if ($totals['coupon_code'] !== '') {
                $db->query('UPDATE ' . $t . '_coupons SET used = used + 1 WHERE code = ' . $db->quote($totals['coupon_code']));
            }
            self::log($module, $order_id, self::PENDING, $nv_Lang->getModule('log_created'), 0, (int) $data['userid']);
            // Addon ghi phần của mình trong cùng giao dịch (trừ điểm...). Ném lỗi thì không tạo đơn
            Addon::fire($module, 'order_creating', ['order_id' => $order_id, 'order' => $order + ['id' => $order_id], 'totals' => $totals, 'data' => $data], true);
            // Bỏ các món đã đặt khỏi giỏ
            $ids = array_map(fn ($l) => (int) $l['id'], $lines);
            $ids && $db->query('DELETE FROM ' . $t . '_cart WHERE id IN (' . implode(',', $ids) . ')');
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }

        $order = self::order($module, $order_id);
        self::notify($module, 'new', $order);
        self::mail($module, $order, 'new');
        self::mail($module, $order, 'admin');
        Addon::fire($module, 'order_created', ['order' => $order]);

        return $order;
    }

    public static function order(string $module, int $id = 0, string $code = ''): array
    {
        global $db;

        $stmt = $db->prepare('SELECT * FROM ' . self::table($module) . '_orders WHERE ' . ($id ? 'id = :key' : 'code = :key'));
        $stmt->execute([':key' => $id ?: $code]);
        $row = $stmt->fetch();

        return empty($row) ? [] : self::prepareOrder($module, $row);
    }

    public static function prepareOrder(string $module, array $row): array
    {
        global $nv_Lang;

        foreach (['id', 'userid', 'subtotal', 'group_discount', 'coupon_discount', 'ship_fee', 'total', 'paid', 'invoice_id', 'add_time', 'paid_time', 'pay_expire'] as $k) {
            $row[$k] = (int) $row[$k];
        }
        // Giảm giá do addon thêm (bản cài chưa nâng cấp dữ liệu thì chưa có cột)
        $row['extra_discount'] = (int) ($row['extra_discount'] ?? 0);
        $row['extra_discounts'] = array_values(array_filter((array) json_decode((string) ($row['extra_discounts'] ?? ''), true), 'is_array'));
        // Tỉnh/thành, phường/xã khách chọn ở trang thanh toán (lưu riêng trong ship_area), ghép vào địa chỉ khi hiện
        $row['area_text'] = Area::text((array) json_decode((string) ($row['ship_area'] ?? ''), true));
        $row['status_text'] = $nv_Lang->getModule('st_' . $row['status']);
        $row['status_tone'] = self::statusTone($row['status']);
        $row['pay_text'] = Payment::title($module, (string) $row['pay_method']);
        $row['can_pay'] = ($row['status'] == self::PENDING && ($row['pay_expire'] == 0 || $row['pay_expire'] > NV_CURRENTTIME));
        // Đơn thanh toán khi nhận hàng: khách hủy được khi shop chưa giao
        $row['can_cancel'] = ($row['status'] == self::PENDING || ($row['pay_method'] === 'cod' && $row['status'] == self::PROCESSING));
        $row['is_cod'] = ($row['pay_method'] === 'cod' && $row['paid'] == 0 && in_array($row['status'], [self::PROCESSING, self::SHIPPING], true));
        $row['is_paid'] = !$row['is_cod'] && in_array($row['status'], [self::PAID, self::PROCESSING, self::SHIPPING, self::COMPLETED], true);

        return $row;
    }

    public static function items(string $module, int $order_id): array
    {
        global $db;

        $list = [];
        $result = $db->query('SELECT * FROM ' . self::table($module) . '_items WHERE order_id = ' . $order_id . ' ORDER BY id ASC');
        while ($row = $result->fetch()) {
            $row['options'] = (array) json_decode((string) $row['options'], true);
            $row['image_url'] = self::imageUrl($module, (string) $row['image'], true);
            $list[] = $row;
        }

        return $list;
    }

    public static function logs(string $module, int $order_id): array
    {
        global $db;

        return $db->query('SELECT * FROM ' . self::table($module) . '_logs WHERE order_id = ' . $order_id . ' ORDER BY id ASC')->fetchAll();
    }

    public static function log(string $module, int $order_id, string $status, string $note = '', int $admin_id = 0, int $userid = 0): void
    {
        global $db;

        $stmt = $db->prepare('INSERT INTO ' . self::table($module) . '_logs (order_id, status, note, admin_id, userid, add_time) VALUES (:oid, :status, :note, :admin, :uid, :time)');
        $stmt->execute([':oid' => $order_id, ':status' => $status, ':note' => nv_substr($note, 0, 500), ':admin' => $admin_id, ':uid' => $userid, ':time' => NV_CURRENTTIME]);
    }

    public static function statusTone(string $status): string
    {
        return match ($status) {
            self::PENDING => 'warning',
            self::PAID, self::PROCESSING => 'info',
            self::SHIPPING => 'primary',
            self::COMPLETED => 'success',
            default => 'secondary'
        };
    }

    /**
     * Mốc thời gian từng bước trên tiến độ đơn
     */
    public static function timeline(array $order, array $logs): array
    {
        global $nv_Lang;

        $times = [];
        foreach ($logs as $log) {
            $times[$log['status']] ??= (int) $log['add_time'];
        }
        $reached = array_search($order['status'], self::TIMELINE, true);
        $steps = [];
        foreach (self::TIMELINE as $i => $status) {
            $steps[] = [
                'title' => $nv_Lang->getModule('tl_' . $status),
                'done' => ($reached !== false && $i <= $reached),
                'time' => $times[$status] ?? 0
            ];
        }

        return $steps;
    }

    /**
     * Trang đơn hàng: khách chưa đăng nhập dùng mã bí mật
     */
    public static function orderLink(string $module, array $order, bool $abs = false): string
    {
        $query = ['code' => $order['code']];
        empty($order['userid']) && $query['t'] = $order['token'];

        return $abs ? self::absLink($module, self::op($module, 'order'), $query) : self::link($module, self::op($module, 'order'), $query);
    }

    /**
     * Khách có quyền xem đơn không
     */
    public static function canView(array $order, string $token = ''): bool
    {
        global $user_info;

        if (empty($order)) {
            return false;
        }
        if ($order['userid'] and defined('NV_IS_USER') and (int) $user_info['userid'] === $order['userid']) {
            return true;
        }

        return !$order['userid'] and $token !== '' and hash_equals($order['token'], $token);
    }

    /**
     * Đổi trạng thái, ghi nhật ký, trả hàng về kho khi hủy, báo khách
     */
    public static function setStatus(string $module, array $order, string $status, string $note = '', int $admin_id = 0, array $extra = []): array
    {
        global $db, $nv_Lang;

        $t = self::table($module);
        $set = ['status = :status', 'edit_time = ' . NV_CURRENTTIME];
        $params = [':status' => $status, ':id' => $order['id'], ':old' => $order['status']];
        match ($status) {
            self::PAID => $set[] = 'paid_time = ' . NV_CURRENTTIME,
            self::SHIPPING => $set[] = 'shipped_time = ' . NV_CURRENTTIME,
            // Thanh toán khi nhận hàng: giao xong coi như đã thu đủ tiền
            self::COMPLETED => $set[] = 'done_time = ' . NV_CURRENTTIME . (($order['pay_method'] ?? '') === 'cod' ? ', paid = IF(paid = 0, total, paid)' : ''),
            self::CANCELLED, self::REFUNDED => $set[] = 'cancel_time = ' . NV_CURRENTTIME,
            default => null
        };
        foreach ($extra as $col => $value) {
            if (in_array($col, ['tracking_code', 'cancel_reason', 'paid', 'admin_note'], true)) {
                $set[] = $col . ' = :' . $col;
                $params[':' . $col] = $value;
            }
        }
        $stmt = $db->prepare('UPDATE ' . $t . '_orders SET ' . implode(', ', $set) . ' WHERE id = :id AND status = :old');
        $stmt->execute($params);
        if (!$stmt->rowCount()) {
            return self::order($module, $order['id']);
        }
        self::log($module, $order['id'], $status, $note, $admin_id);
        if (in_array($status, [self::CANCELLED, self::REFUNDED], true)) {
            if ($status == self::REFUNDED and $order['status'] == self::COMPLETED) {
                // Hoàn tiền đơn đã giao: hàng đang ở chỗ khách nên không tự cộng lại kho (quản trị chọn khi hàng đã về), chỉ trừ số đã bán
                self::unsold($module, $order['id']);
            } else {
                self::restock($module, $order['id']);
            }
            // Trả lại lượt dùng mã giảm giá
            self::couponGiveBack($module, (string) ($order['coupon_code'] ?? ''));
        }
        if ($status == self::COMPLETED) {
            // Cộng số đã bán
            foreach (self::items($module, $order['id']) as $item) {
                $db->query('UPDATE ' . $t . '_products SET sold = sold + ' . (int) $item['qty'] . ' WHERE id = ' . (int) $item['product_id']);
            }
            $GLOBALS['nv_Cache']->delMod($module);
        }
        $order = self::order($module, $order['id']);
        in_array($status, [self::PAID, self::SHIPPING, self::COMPLETED, self::CANCELLED, self::REFUNDED], true) && self::mail($module, $order, $status);
        in_array($status, [self::PAID, self::CANCELLED], true) && $admin_id == 0 && self::notify($module, $status, $order);
        Addon::fire($module, 'order_status', ['order' => $order, 'from' => (string) $params[':old'], 'old' => (string) $params[':old'], 'status' => $status, 'note' => $note, 'admin_id' => $admin_id]);

        return $order;
    }

    /**
     * Trả số lượng của đơn về kho (một lần)
     */
    public static function restock(string $module, int $order_id): void
    {
        global $db;

        $t = self::table($module);
        if (!$db->exec('UPDATE ' . $t . '_orders SET stock_back = 1 WHERE id = ' . $order_id . ' AND stock_back = 0')) {
            return;
        }
        foreach (self::items($module, $order_id) as $item) {
            $track = (int) $db->query('SELECT track_stock FROM ' . $t . '_products WHERE id = ' . (int) $item['product_id'])->fetchColumn();
            if (!$track) {
                continue;
            }
            if ($item['variant_id']) {
                $db->query('UPDATE ' . $t . '_variants SET stock = stock + ' . (int) $item['qty'] . ' WHERE id = ' . (int) $item['variant_id']);
            } else {
                $db->query('UPDATE ' . $t . '_products SET stock = stock + ' . (int) $item['qty'] . ' WHERE id = ' . (int) $item['product_id']);
            }
        }
    }

    /**
     * Trừ số "đã bán" khi đơn đã giao bị hoàn tiền (không xuống dưới 0)
     */
    public static function unsold(string $module, int $order_id): void
    {
        global $db, $nv_Cache;

        $t = self::table($module);
        foreach (self::items($module, $order_id) as $item) {
            $q = (int) $item['qty'];
            $db->query('UPDATE ' . $t . '_products SET sold = IF(sold > ' . $q . ', sold - ' . $q . ', 0) WHERE id = ' . (int) $item['product_id']);
        }
        $nv_Cache->delMod($module);
    }

    /**
     * Cập nhật cấu trúc dữ liệu cho bản cài cũ (so db_version trong cấu hình với DB_VERSION). Chạy một lần sau khi chép bản mới lên
     */
    public static function upgrade(string $module): void
    {
        global $db;

        $config = self::config($module);
        $from = (int) $config['db_version'];
        if ($from >= self::DB_VERSION) {
            return;
        }
        $t = self::table($module);
        if ($from < 2) {
            // Email chờ gửi do addon thanh toán đánh dấu khi chạy ngoài lõi (webhook không gửi mail được)
            try {
                $db->query('ALTER TABLE ' . $t . "_orders ADD notify_mail varchar(20) NOT NULL DEFAULT '' COMMENT 'Email trạng thái chờ gửi', ADD KEY notify_mail (notify_mail)");
            } catch (\PDOException $e) {
                // Cột đã có (hai lượt chạy cùng lúc)
            }
            $db->query('CREATE TABLE IF NOT EXISTS ' . $t . "_wishlist (
                userid mediumint(8) unsigned NOT NULL, product_id int(11) unsigned NOT NULL, add_time int(11) unsigned NOT NULL DEFAULT '0',
                PRIMARY KEY (userid, product_id), KEY product_id (product_id)) ENGINE=InnoDB");
        }
        if ($from < 3) {
            // Danh sách địa chỉ 2 cấp dùng chung cho mọi hãng vận chuyển
            $db->query(Area::createSql($t . '_areas'));
        }
        if ($from < 4) {
            // Giảm giá do addon thêm vào đơn (dùng điểm...)
            try {
                $db->query('ALTER TABLE ' . $t . "_orders ADD extra_discount bigint(20) unsigned NOT NULL DEFAULT '0' COMMENT 'Tổng giảm giá do addon thêm' AFTER coupon_discount, ADD extra_discounts varchar(2000) NOT NULL DEFAULT '' COMMENT 'Các mục giảm giá do addon thêm (JSON)' AFTER extra_discount");
            } catch (\PDOException $e) {
                // Cột đã có
            }
        }
        self::saveConfig($module, ['db_version' => (string) self::DB_VERSION]);
    }

    /**
     * Gửi các email trạng thái mà addon thanh toán đã đánh dấu (cột notify_mail = paid | refunded) khi nhận báo ngoài lõi. Mỗi email gửi một lần
     */
    public static function sendPendingMails(string $module): void
    {
        global $db;

        $t = self::table($module);
        $rows = $db->query('SELECT id, notify_mail FROM ' . $t . "_orders WHERE notify_mail != '' LIMIT 20")->fetchAll();
        $stmt = $db->prepare('UPDATE ' . $t . "_orders SET notify_mail = '' WHERE id = :id AND notify_mail = :type");
        foreach ($rows as $row) {
            $stmt->execute([':id' => $row['id'], ':type' => $row['notify_mail']]);
            if (!$stmt->rowCount()) {
                continue;
            }
            $order = self::order($module, (int) $row['id']);
            !empty($order) && in_array($row['notify_mail'], [self::PAID, self::REFUNDED], true) && self::mail($module, $order, $row['notify_mail']);
        }
    }

    /**
     * Hết hạn thanh toán: hủy đơn, hủy yêu cầu thanh toán bên cổng (addon), trả hàng về kho. Chạy tối đa mỗi phút một lần
     */
    public static function maintain(string $module): void
    {
        global $db, $nv_Lang, $nv_Cache;

        // Bản cài cũ: cập nhật cấu trúc dữ liệu trước khi dùng
        self::upgrade($module);
        // Chạy tối đa mỗi phút một lần; mốc thời gian giữ trong bộ nhớ đệm riêng (cấu hình module được cache nên không dùng được)
        if ($nv_Cache->getItem($module, 'maintain_' . NV_LANG_DATA . '.cache', '', 60) !== false) {
            return;
        }
        $nv_Cache->setItem($module, 'maintain_' . NV_LANG_DATA . '.cache', (string) NV_CURRENTTIME);
        try {
            self::sendPendingMails($module);
        } catch (Throwable $e) {
            trigger_error('shop mail queue: ' . $e->getMessage());
        }
        // Việc định kỳ của addon (đối chiếu đơn, điểm hết hạn...)
        Addon::fire($module, 'maintain');
        $t = self::table($module);
        // Dọn rác: giỏ hàng của khách vãng lai quá hạn cookie (60 ngày) và từ khóa tìm một lần đã cũ. Mỗi lượt xóa ít dòng để trang không chậm
        try {
            $db->query('DELETE FROM ' . $t . "_cart WHERE owner LIKE 's:%' AND add_time < " . (NV_CURRENTTIME - 86400 * 60) . ' LIMIT 500');
            $db->query('DELETE FROM ' . $t . '_searches WHERE hits < 2 AND last_time < ' . (NV_CURRENTTIME - 86400 * 90) . ' LIMIT 500');
        } catch (\PDOException $e) {
            trigger_error('shop cleanup: ' . $e->getMessage());
        }
        $result = $db->query('SELECT * FROM ' . $t . "_orders WHERE status = 'pending' AND pay_expire > 0 AND pay_expire < " . NV_CURRENTTIME . ' LIMIT 50');
        while ($row = $result->fetch()) {
            $order = self::syncPayment($module, self::prepareOrder($module, $row));
            if ($order['status'] != self::PENDING) {
                continue;
            }
            // Khách trả đúng lúc hủy thì giữ đơn
            if (!Payment::of($module, $order['pay_method'])->cancel($module, $order)) {
                self::syncPayment($module, $order);
                continue;
            }
            self::setStatus($module, $order, self::CANCELLED, $nv_Lang->getModule('log_expired'), 0, ['cancel_reason' => $nv_Lang->getModule('log_expired')]);
        }
    }

    /**
     * Khách tự hủy đơn chưa thanh toán
     */
    public static function cancelByCustomer(string $module, array $order, string $reason): array
    {
        global $nv_Lang;

        $order = self::syncPayment($module, $order);
        if (!$order['can_cancel']) {
            throw new RuntimeException($nv_Lang->getModule('err_cannot_cancel'));
        }
        if (!Payment::of($module, $order['pay_method'])->cancel($module, $order)) {
            self::syncPayment($module, $order);
            throw new RuntimeException($nv_Lang->getModule('err_cannot_cancel'));
        }
        $reason = $reason !== '' ? $reason : $nv_Lang->getModule('cancel_by_customer');

        return self::setStatus($module, $order, self::CANCELLED, $nv_Lang->getModule('log_customer_cancel') . ': ' . $reason, 0, ['cancel_reason' => $reason]);
    }

    // ------------------------------------------------------------------
    // Thanh toán: chuyển cho lớp của hình thức thanh toán (xem Payment.php)
    // ------------------------------------------------------------------

    /**
     * Bắt đầu thanh toán, trả về địa chỉ chuyển khách tới ('' là ở lại trang đơn hàng)
     */
    public static function payUrl(string $module, array $order): string
    {
        return Payment::of($module, $order['pay_method'])->start($module, $order);
    }

    /**
     * Đọc trạng thái bên cổng thanh toán và cập nhật đơn (phòng khi báo tự động chưa tới)
     */
    public static function syncPayment(string $module, array $order): array
    {
        return Payment::of($module, $order['pay_method'])->sync($module, $order);
    }

    /**
     * Quản trị xác nhận đã nhận tiền (chuyển khoản thủ công)
     */
    public static function markPaid(string $module, array $order, int $admin_id): array
    {
        global $nv_Lang;

        return self::setStatus($module, $order, self::PAID, $nv_Lang->getModule('log_paid_manual'), $admin_id, ['paid' => $order['total']]);
    }

    /**
     * Hoàn tiền khi quản trị hủy đơn đã thanh toán
     */
    public static function refund(string $module, array $order, string $reason, int $admin_id, bool $restock = false): array
    {
        global $nv_Lang;

        $order['paid'] > 0 && Payment::of($module, $order['pay_method'])->refund($module, $order, $reason, $admin_id);
        $done = ($order['status'] == self::COMPLETED);
        $new = self::setStatus($module, $order, self::REFUNDED, $nv_Lang->getModule('log_refunded') . ($reason !== '' ? ': ' . $reason : ''), $admin_id, ['cancel_reason' => $reason]);
        // Đơn đã giao: chỉ cộng lại kho khi quản trị xác nhận khách đã trả hàng về
        if ($done and $restock and $new['status'] == self::REFUNDED) {
            self::restock($module, $order['id']);
            self::log($module, $order['id'], self::REFUNDED, $nv_Lang->getModule('log_restocked'), $admin_id);
        }

        return $new;
    }

    // ------------------------------------------------------------------
    // Thông báo
    // ------------------------------------------------------------------

    public static function notify(string $module, string $type, array $order): void
    {
        try {
            nv_insert_notification($module, $type, ['code' => $order['code'], 'name' => $order['name'], 'amount' => $order['total']], $order['id']);
        } catch (Throwable $e) {
            trigger_error('shop notify: ' . $e->getMessage());
        }
    }

    /**
     * @param string $type new, admin, paid, shipping, completed, cancelled, refunded
     */
    public static function mail(string $module, array $order, string $type): void
    {
        global $global_config, $nv_Lang;

        $config = self::config($module);
        try {
            $tpl = self::tpl($module, 'email.tpl');
            $tpl->assign('TYPE', $type);
            $tpl->assign('ORDER', $order);
            $tpl->assign('ITEMS', self::items($module, $order['id']));
            $tpl->assign('CONFIG', $config);
            $tpl->assign('ORDER_LINK', self::orderLink($module, $order, true));
            $tpl->assign('ADMIN_LINK', NV_MY_DOMAIN . NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module . '&' . NV_OP_VARIABLE . '=order&id=' . $order['id']);
            $message = $tpl->fetch('email.tpl');
            $from = [$config['shop_name'], $config['email'] !== '' ? $config['email'] : $global_config['site_email']];
            if ($type == 'admin') {
                $to = array_filter(array_map('trim', explode(',', $config['notify_emails'])), fn ($e) => nv_check_valid_email($e) === '');
                empty($to) && $to = [$config['email'] !== '' ? $config['email'] : $global_config['site_email']];
                nv_sendmail_async('', $to, $nv_Lang->getModule('mail_subject_admin', $order['code'], $order['name']), $message);
            } elseif ($order['email'] !== '') {
                nv_sendmail_async($from, $order['email'], $nv_Lang->getModule('mail_subject_' . $type, $order['code'], $config['shop_name']), $message);
            }
        } catch (Throwable $e) {
            trigger_error('shop mail: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------------
    // Đánh giá
    // ------------------------------------------------------------------

    public static function updateRating(string $module, int $product_id): void
    {
        global $db, $nv_Cache;

        $t = self::table($module);
        $r = $db->query('SELECT COUNT(*) num, COALESCE(SUM(rating), 0) total FROM ' . $t . '_reviews WHERE product_id = ' . $product_id . ' AND status = 1')->fetch();
        $db->query('UPDATE ' . $t . '_products SET rating_sum = ' . (int) $r['total'] . ', rating_count = ' . (int) $r['num'] . ' WHERE id = ' . $product_id);
        $nv_Cache->delMod($module);
    }
}
