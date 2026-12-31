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

use RuntimeException;
use ZipArchive;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Gói mở rộng (addon) của shop: ví QR, chat AI, hãng vận chuyển, tạo đơn tay...
 *
 * Mỗi addon là một thư mục modules/shop/addons/{tên}, tên chỉ gồm a-z, 0-9. Tệp addon.php trả về:
 *
 *   return [
 *       'title' => 'Giao hàng GHN',
 *       'type' => 'shipping',              // chat | shipping | payment | tool | other
 *       'version' => '1.0.00',
 *       'description' => 'Một dòng mô tả',
 *       'paid' => true,                     // addon tính phí: cần mã bản quyền để bật
 *       'requires' => ['type:shipping'],    // cần addon khác (theo tên hoặc theo loại) đang bật
 *       'config' => ['token' => ''],        // cấu hình mặc định, lưu trong bảng _plugins
 *       'tables' => ['usage' => "CREATE TABLE IF NOT EXISTS {table} (...)"], // {table} = Addon::table($module, tên, khóa), dạng {tiền tố}_x{tên}_{khóa}
 *       'payments' => ['qr' => ['title' => '...', 'class' => '\...\PaymentInterface']],
 *       'carriers' => ['ghn' => ['title' => '...', 'class' => '\...\CarrierInterface']],
 *       'admin' => true,                    // có admin.php: trang cấu hình trong Quản trị → Gói mở rộng
 *       'menu' => ['title' => 'GHN', 'weight' => 10], // mục riêng trên menu quản trị của module khi addon đang bật (xem Addon::menu)
 *       'front' => true,                    // có front.php: chạy ở index.php?nv={module}&addon={tên}
 *       'block' => true,                    // có block.php: hiện qua block "Gói mở rộng" của shop
 *   ];
 *
 * Lớp PHP của addon đặt trong thư mục addon, namespace NukeViet\Module\shop\addons\{tên} (tự nạp theo PSR-4).
 * Tệp giao diện để trong tpl/, js và css trong assets/.
 */
class Addon
{
    public const TYPES = ['payment' => 'Thanh toán', 'shipping' => 'Vận chuyển', 'chat' => 'Chat, tư vấn', 'tool' => 'Công cụ quản trị', 'other' => 'Khác'];
    public const ALLOWED_EXT = ['php', 'tpl', 'js', 'css', 'json', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'md', 'txt', 'html', 'woff', 'woff2'];

    private static ?array $found = null;
    private static array $state = [];
    private static array $hooks = [];

    public static function dir(string $name = ''): string
    {
        return dirname(__DIR__) . '/addons' . ($name !== '' ? '/' . $name : '');
    }

    public static function url(string $name, string $file): string
    {
        return NV_BASE_SITEURL . 'modules/' . basename(dirname(__DIR__)) . '/addons/' . $name . '/' . ltrim($file, '/');
    }

    public static function tplDir(string $name): string
    {
        return self::dir($name) . '/tpl/';
    }

    public static function validName(string $name): bool
    {
        return (bool) preg_match('/^[a-z][a-z0-9]{1,29}$/', $name);
    }

    /**
     * Mọi addon có trong thư mục addons (đã chép lên, bật hay chưa)
     */
    public static function found(): array
    {
        if (self::$found !== null) {
            return self::$found;
        }
        self::$found = [];
        foreach (glob(self::dir() . '/*/addon.php') ?: [] as $file) {
            $name = basename(dirname($file));
            if (!self::validName($name)) {
                continue;
            }
            $info = include $file;
            if (!is_array($info)) {
                continue;
            }
            $info['name'] = $name;
            $info['type'] = isset(self::TYPES[$info['type'] ?? '']) ? $info['type'] : 'other';
            $info['title'] = (string) ($info['title'] ?? $name);
            $info['version'] = (string) ($info['version'] ?? '');
            $info['config'] = (array) ($info['config'] ?? []);
            self::$found[$name] = $info;
        }
        ksort(self::$found);

        return self::$found;
    }

    public static function stateTable(string $module): string
    {
        return Shop::table($module) . '_plugins';
    }

    public static function table(string $module, string $name, string $key): string
    {
        return Shop::table($module) . '_x' . $name . '_' . $key;
    }

    /**
     * Tình trạng các addon của một module shop (bật, cấu hình, mã bản quyền)
     */
    public static function state(string $module): array
    {
        global $db;

        if (!isset(self::$state[$module])) {
            self::$state[$module] = [];
            try {
                foreach ($db->query('SELECT * FROM ' . self::stateTable($module)) as $row) {
                    $row['config'] = (array) json_decode((string) $row['config'], true);
                    self::$state[$module][$row['name']] = $row;
                }
            } catch (\PDOException $e) {
                // Bản shop cũ chưa có bảng _plugins: tạo ở trang Gói mở rộng
            }
        }

        return self::$state[$module];
    }

    public static function ensureTable(string $module): void
    {
        global $db;

        $db->query('CREATE TABLE IF NOT EXISTS ' . self::stateTable($module) . " (
            name varchar(30) NOT NULL, version varchar(20) NOT NULL DEFAULT '', enabled tinyint(1) unsigned NOT NULL DEFAULT '0',
            config mediumtext NOT NULL, license varchar(100) NOT NULL DEFAULT '', add_time int(11) unsigned NOT NULL DEFAULT '0',
            edit_time int(11) unsigned NOT NULL DEFAULT '0', PRIMARY KEY (name)) ENGINE=InnoDB");
    }

    /**
     * Addon đang bật của module: tên => thông tin
     */
    public static function all(string $module): array
    {
        $out = [];
        $state = self::state($module);
        foreach (self::found() as $name => $info) {
            if (!empty($state[$name]['enabled'])) {
                $out[$name] = $info;
            }
        }

        return $out;
    }

    public static function enabled(string $module, string $name): bool
    {
        return isset(self::all($module)[$name]);
    }

    public static function config(string $module, string $name): array
    {
        $info = self::found()[$name] ?? [];

        return array_merge((array) ($info['config'] ?? []), (array) (self::state($module)[$name]['config'] ?? []));
    }

    public static function saveConfig(string $module, string $name, array $values): void
    {
        global $db;

        $config = array_merge(self::config($module, $name), $values);
        $stmt = $db->prepare('UPDATE ' . self::stateTable($module) . ' SET config = :c, edit_time = ' . NV_CURRENTTIME . ' WHERE name = :n');
        $stmt->execute([':c' => json_encode($config, JSON_UNESCAPED_UNICODE), ':n' => $name]);
        isset(self::$state[$module][$name]) && self::$state[$module][$name]['config'] = $config;
    }

    /**
     * Khóa của mục menu quản trị mở trang riêng của addon. Menu admin của VinCMS ghép khóa vào sau &amp;op=
     */
    public static function menuKey(string $name): string
    {
        return 'addons&amp;a=' . $name;
    }

    /**
     * Mục menu quản trị của các addon đang bật, hiện ngang hàng các chức năng của module.
     *
     * Addon khai báo trong addon.php:
     *   'menu' => true                                  hiện với tên addon (mặc định khi addon có trang quản trị)
     *   'menu' => 'Tên ngắn'                            hiện với tên này
     *   'menu' => ['title' => 'Tên ngắn', 'weight' => 10] thêm thứ tự, số nhỏ đứng trước (mặc định 50)
     *   'menu' => false                                 không hiện, chỉ mở từ trang Gói mở rộng
     * Addon không có trang quản trị (admin.php) thì không có mục menu. Mục chỉ hiện với người được vào trang của addon (admin_access).
     *
     * @return array [['name' => tên addon, 'title' => tên mục (đã thoát HTML), 'key' => khóa submenu], ...]
     */
    public static function menu(string $module): array
    {
        global $nv_Cache;

        $cache_file = NV_LANG_DATA . '_addonmenu_' . NV_CACHE_PREFIX . '.cache';
        $items = null;
        if (isset($nv_Cache) and ($cache = $nv_Cache->getItem($module, $cache_file)) != false) {
            $items = json_decode((string) $cache, true);
        }
        if (!is_array($items)) {
            $items = [];
            foreach (self::all($module) as $name => $info) {
                $menu = $info['menu'] ?? true;
                if (empty($info['admin']) or $menu === false or !is_file(self::dir($name) . '/admin.php')) {
                    continue;
                }
                $menu = is_array($menu) ? $menu : (is_string($menu) ? ['title' => $menu] : []);
                $title = trim(strip_tags((string) ($menu['title'] ?? '')));
                $title === '' && $title = $info['title'];
                $items[] = [
                    'name' => $name,
                    'title' => htmlspecialchars(nv_substr($title, 0, 50), ENT_QUOTES, 'UTF-8'),
                    'weight' => (int) ($menu['weight'] ?? 50),
                    'access' => ($info['admin_access'] ?? 'spadmin') === 'all' ? 'all' : 'spadmin'
                ];
            }
            usort($items, fn ($a, $b) => [$a['weight'], $a['title']] <=> [$b['weight'], $b['title']]);
            isset($nv_Cache) && $nv_Cache->setItem($module, $cache_file, json_encode($items, JSON_UNESCAPED_UNICODE));
        }

        $out = [];
        foreach ($items as $item) {
            if ($item['access'] === 'all' or defined('NV_IS_SPADMIN')) {
                $out[] = ['name' => $item['name'], 'title' => $item['title'], 'key' => self::menuKey($item['name'])];
            }
        }

        return $out;
    }

    public static function ofType(string $module, string $type): array
    {
        return array_filter(self::all($module), fn ($a) => $a['type'] === $type);
    }

    /**
     * Đơn vị vận chuyển, cổng thanh toán do addon khai báo: mã => [title, class, addon]
     */
    public static function provided(string $module, string $key): array
    {
        $out = [];
        foreach (self::all($module) as $name => $info) {
            foreach ((array) ($info[$key] ?? []) as $code => $c) {
                $code = preg_replace('/[^a-z0-9_]/', '', strtolower((string) $code));
                if ($code !== '' and !empty($c['class']) and is_string($c['class'])) {
                    $out[$code] = ['title' => (string) ($c['title'] ?? $code), 'class' => $c['class'], 'addon' => $name];
                }
            }
        }

        return $out;
    }

    public static function carriers(string $module): array
    {
        return self::provided($module, 'carriers');
    }

    // ------------------------------------------------------------------
    // Cài, bật, tắt, gỡ
    // ------------------------------------------------------------------

    /**
     * Addon cần addon khác: trả về danh sách thiếu
     */
    public static function missing(string $module, array $info): array
    {
        $miss = [];
        $on = self::all($module);
        foreach ((array) ($info['requires'] ?? []) as $req) {
            if (str_starts_with($req, 'type:')) {
                $t = substr($req, 5);
                empty(array_filter($on, fn ($a) => $a['type'] === $t)) && $miss[] = 'một addon ' . mb_strtolower(self::TYPES[$t] ?? $t);
            } elseif (!isset($on[$req])) {
                $miss[] = 'addon ' . $req;
            }
        }

        return $miss;
    }

    public static function enable(string $module, string $name, string $license = ''): void
    {
        global $db;

        $info = self::found()[$name] ?? [];
        if (empty($info)) {
            throw new RuntimeException('Không tìm thấy addon ' . $name . '.');
        }
        if ($miss = self::missing($module, $info)) {
            throw new RuntimeException('Addon này cần bật trước: ' . implode(', ', $miss) . '.');
        }
        self::ensureTable($module);
        $state = self::state($module)[$name] ?? [];
        $license = $license !== '' ? $license : (string) ($state['license'] ?? '');
        if (!empty($info['paid'])) {
            $check = License::verify($name, $license);
            if (!$check['ok']) {
                throw new RuntimeException($check['message']);
            }
        }
        foreach ((array) ($info['tables'] ?? []) as $key => $sql) {
            $db->query(str_replace('{table}', self::table($module, $name, preg_replace('/[^a-z0-9_]/', '', (string) $key)), (string) $sql));
        }
        $stmt = $db->prepare('INSERT INTO ' . self::stateTable($module) . ' (name, version, enabled, config, license, add_time, edit_time)
            VALUES (:n, :v, 1, :c, :l, ' . NV_CURRENTTIME . ', ' . NV_CURRENTTIME . ')
            ON DUPLICATE KEY UPDATE version = VALUES(version), enabled = 1, license = VALUES(license), edit_time = VALUES(edit_time)');
        $stmt->execute([':n' => $name, ':v' => $info['version'], ':c' => json_encode($info['config'], JSON_UNESCAPED_UNICODE), ':l' => $license]);
        self::reset($module);
        self::hook($module, $name, 'enable');
    }

    public static function disable(string $module, string $name): void
    {
        global $db;

        // Addon khác đang cần addon này thì không cho tắt
        $others = self::all($module);
        unset($others[$name]);
        $me = self::found()[$name] ?? ['type' => ''];
        foreach ($others as $o) {
            foreach ((array) ($o['requires'] ?? []) as $req) {
                $same_type = array_filter(array_diff_key(self::all($module), [$name => 1]), fn ($a) => 'type:' . $a['type'] === $req);
                if ($req === $name or ($req === 'type:' . $me['type'] and empty($same_type))) {
                    throw new RuntimeException('Tắt addon "' . $o['title'] . '" trước, addon đó đang cần addon này.');
                }
            }
        }
        $db->prepare('UPDATE ' . self::stateTable($module) . ' SET enabled = 0, edit_time = ' . NV_CURRENTTIME . ' WHERE name = :n')->execute([':n' => $name]);
        self::reset($module);
    }

    /**
     * Gỡ hẳn: xóa bảng dữ liệu và cấu hình của addon ở module này. $delete_files xóa luôn thư mục addon
     */
    public static function uninstall(string $module, string $name, bool $delete_files = false): void
    {
        global $db, $site_mods;

        self::enabled($module, $name) && self::disable($module, $name);
        $info = self::found()[$name] ?? [];
        foreach (array_keys((array) ($info['tables'] ?? [])) as $key) {
            $db->query('DROP TABLE IF EXISTS ' . self::table($module, $name, preg_replace('/[^a-z0-9_]/', '', (string) $key)));
        }
        $db->prepare('DELETE FROM ' . self::stateTable($module) . ' WHERE name = :n')->execute([':n' => $name]);
        self::reset($module);
        if ($delete_files and self::validName($name)) {
            // Thư mục addon dùng chung cho các module shop khác: chỉ xóa khi không module nào còn dùng
            foreach ($site_mods as $m => $mod) {
                if ($m !== $module and ($mod['module_file'] ?? '') === basename(dirname(__DIR__)) and isset(self::state($m)[$name])) {
                    throw new RuntimeException('Đã gỡ khỏi module này. Thư mục addon chưa xóa vì module ' . $m . ' còn dùng.');
                }
            }
            nv_deletefile(self::dir($name), true);
            self::$found = null;
        }
    }

    /**
     * Tải lên addon (cài mới hoặc cập nhật). Tệp zip chứa một thư mục {tên}/ có addon.php
     */
    public static function installZip(string $module, string $zip_file): string
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Máy chủ chưa bật PHP zip, chép thư mục addon lên bằng FTP vào modules/shop/addons.');
        }
        $zip = new ZipArchive();
        if ($zip->open($zip_file) !== true) {
            throw new RuntimeException('Không mở được tệp zip.');
        }
        $name = '';
        $entries = [];
        for ($i = 0; $i < $zip->numFiles; ++$i) {
            $path = str_replace('\\', '/', (string) $zip->getNameIndex($i));
            if ($path === '' or str_starts_with($path, '__MACOSX/') or basename($path) === '.DS_Store') {
                continue;
            }
            if (str_contains($path, '..') or str_starts_with($path, '/') or preg_match('/[^A-Za-z0-9_\-\.\/]/', $path)) {
                $zip->close();
                throw new RuntimeException('Tệp zip có đường dẫn không hợp lệ: ' . htmlspecialchars($path));
            }
            $top = explode('/', $path)[0];
            $name === '' && $name = $top;
            if ($top !== $name) {
                $zip->close();
                throw new RuntimeException('Tệp zip chỉ được chứa một thư mục addon.');
            }
            if (!str_ends_with($path, '/')) {
                if (!in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::ALLOWED_EXT, true)) {
                    $zip->close();
                    throw new RuntimeException('Tệp không được phép trong addon: ' . htmlspecialchars($path));
                }
                $entries[$i] = substr($path, strlen($name) + 1);
            }
        }
        if (!self::validName($name) or !in_array('addon.php', $entries, true)) {
            $zip->close();
            throw new RuntimeException('Tệp zip không phải addon của shop (cần thư mục tên chữ thường, có addon.php).');
        }
        $tmp = self::dir() . '/.tmp_' . $name . '_' . NV_CURRENTTIME;
        foreach ($entries as $i => $rel) {
            $target = $tmp . '/' . $rel;
            is_dir(dirname($target)) || mkdir(dirname($target), 0755, true);
            file_put_contents($target, (string) $zip->getFromIndex($i));
        }
        $zip->close();
        $info = include $tmp . '/addon.php';
        if (!is_array($info)) {
            nv_deletefile($tmp, true);
            throw new RuntimeException('Tệp addon.php không hợp lệ.');
        }
        // Bản cũ đổi tên làm bản dự phòng, chép xong bản mới mới xóa
        $old = self::dir($name) . '_old_' . NV_CURRENTTIME;
        is_dir(self::dir($name)) && rename(self::dir($name), $old);
        rename($tmp, self::dir($name));
        is_dir($old) && nv_deletefile($old, true);
        self::$found = null;
        // Đang bật thì chạy lại bảng (thêm bảng mới của bản cập nhật) và ghi phiên bản
        if (self::enabled($module, $name)) {
            self::enable($module, $name);
        }
        function_exists('opcache_reset') && @opcache_reset();

        return $name;
    }

    /**
     * Gọi tệp hooks.php của addon (nếu có) với một sự kiện
     */
    public static function hook(string $module, string $name, string $event, array $data = []): void
    {
        $file = self::dir($name) . '/hooks.php';
        if (is_file($file)) {
            $fn = include $file;
            is_array($fn) && isset($fn[$event]) && is_callable($fn[$event]) && $fn[$event]($module, $data);
        }
    }

    // ------------------------------------------------------------------
    // Móc nối (hook) cho mọi addon đang bật: sự kiện, bộ lọc, chỗ chèn giao diện
    // ------------------------------------------------------------------

    /**
     * Hàm trong hooks.php của các addon đang bật có khai báo $event: tên addon => hàm
     */
    private static function listeners(string $module, string $event): array
    {
        $out = [];
        foreach (array_keys(self::all($module)) as $name) {
            if (!array_key_exists($name, self::$hooks)) {
                $file = self::dir($name) . '/hooks.php';
                $fn = is_file($file) ? include $file : [];
                self::$hooks[$name] = is_array($fn) ? $fn : [];
            }
            if (isset(self::$hooks[$name][$event]) and is_callable(self::$hooks[$name][$event])) {
                $out[$name] = self::$hooks[$name][$event];
            }
        }

        return $out;
    }

    /**
     * Báo một sự kiện cho các addon đang bật: hooks.php trả về [sự kiện => function (string $module, array $data)].
     *
     * Sự kiện của lõi:
     *   order_creating  trong giao dịch tạo đơn, sau khi ghi đơn: order_id, order, totals, data (gọi với $strict, ném RuntimeException để hủy đơn)
     *   order_created   sau khi tạo đơn xong: order
     *   order_status    sau khi đổi trạng thái thành công: order (bản mới), from, old (trạng thái cũ), status, note, admin_id
     *   maintain        việc định kỳ, tối đa mỗi phút một lần (Shop::maintain)
     *
     * @param bool $strict Lỗi của addon dừng luồng chính (ném tiếp). Mặc định chỉ ghi nhật ký để addon lỗi không làm hỏng việc của lõi
     */
    public static function fire(string $module, string $event, array $data = [], bool $strict = false): void
    {
        foreach (self::listeners($module, $event) as $name => $fn) {
            if ($strict) {
                $fn($module, $data);
                continue;
            }
            try {
                $fn($module, $data);
            } catch (\Throwable $e) {
                trigger_error('shop addon ' . $name . ' ' . $event . ': ' . $e->getMessage(), E_USER_WARNING);
            }
        }
    }

    /**
     * Bộ lọc: mỗi addon nhận giá trị và trả về giá trị mới, function (string $module, mixed $value, array $data): mixed
     *
     * Bộ lọc của lõi:
     *   totals  tiền của giỏ hàng (Shop::totals). Addon thêm vào $value['discounts'] mục ['key', 'label', 'amount', 'meta'];
     *           lõi cộng các mục, giới hạn không quá tiền hàng sau giảm giá, rồi tính lại tổng. Dữ liệu: lines, userid, coupon_code
     * Addon lỗi thì bỏ qua addon đó, giữ giá trị trước nó.
     */
    public static function filter(string $module, string $event, mixed $value, array $data = []): mixed
    {
        foreach (self::listeners($module, 'filter_' . $event) as $name => $fn) {
            try {
                $value = $fn($module, $value, $data);
            } catch (\Throwable $e) {
                trigger_error('shop addon ' . $name . ' filter ' . $event . ': ' . $e->getMessage(), E_USER_WARNING);
            }
        }

        return $value;
    }

    /**
     * HTML các addon chèn vào một chỗ trên giao diện, function (string $module, array $data): string. HTML do addon tự thoát
     *
     * Chỗ chèn của lõi: cart_summary (giỏ hàng), checkout_summary (trang thanh toán), order_summary (trang đơn của khách),
     * myorders_top (đầu trang Đơn hàng của tôi), admin_order (trang đơn trong quản trị)
     */
    public static function html(string $module, string $slot, array $data = []): string
    {
        $html = '';
        foreach (self::listeners($module, 'html_' . $slot) as $name => $fn) {
            try {
                $html .= (string) $fn($module, $data);
            } catch (\Throwable $e) {
                trigger_error('shop addon ' . $name . ' html ' . $slot . ': ' . $e->getMessage(), E_USER_WARNING);
            }
        }

        return $html;
    }

    /**
     * Thao tác của addon gửi từ form giỏ hàng (action=addon, addon={tên}): function (string $module, array $data): array
     * trả về ['status' => 'success'|'error', 'mess' => ...]. Dữ liệu: act (tên thao tác của addon)
     */
    public static function cartAction(string $module, string $name, string $act): array
    {
        $fn = self::listeners($module, 'cart_action')[$name] ?? null;
        if ($fn === null) {
            return ['status' => 'error', 'mess' => 'Unknown action'];
        }
        $res = (array) $fn($module, ['act' => $act]);

        return ['status' => ($res['status'] ?? '') === 'success' ? 'success' : 'error', 'mess' => (string) ($res['mess'] ?? '')];
    }

    private static function reset(string $module): void
    {
        global $nv_Cache;

        self::$hooks = [];
        unset(self::$state[$module]);
        $nv_Cache->delMod($module);
    }
}

/**
 * Kiểm tra mã bản quyền addon tính phí. Hiện là chỗ cắm: nhận mọi mã có dạng hợp lệ.
 * Sau này thay verify() bằng gọi máy chủ bản quyền với tên addon, tên miền và mã.
 */
class License
{
    public static function domain(): string
    {
        return strtolower((string) preg_replace('/^www\./i', '', (string) parse_url(NV_MY_DOMAIN, PHP_URL_HOST)));
    }

    public static function verify(string $name, string $key): array
    {
        $key = trim($key);
        if ($key === '') {
            return ['ok' => false, 'message' => 'Addon này tính phí, nhập mã bản quyền cho tên miền ' . self::domain() . ' rồi bật lại.'];
        }
        if (!preg_match('/^[A-Za-z0-9\-]{8,100}$/', $key)) {
            return ['ok' => false, 'message' => 'Mã bản quyền không đúng dạng.'];
        }

        return ['ok' => true, 'message' => ''];
    }
}
