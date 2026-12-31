<?php

/**
 * VinCMS - Module home: các hàm dùng chung cho gói mở rộng (addon)
 *
 * Mỗi addon là một thư mục modules/home/addons/<mã>/ gồm:
 *  - addon.json          Khai báo addon (bắt buộc)
 *  - admin.php           Trang quản trị, mở từ menu của module khi addon đang bật
 *  - boot.php            Chạy ở cuối mainfile.php trên mọi trang khi addon đang bật
 *  - install.php         Chạy khi bật addon hoặc khi tải bản mới lên
 *  - language/vi.php...  Ngôn ngữ của trang quản trị
 * Xoá thư mục của addon thì site vẫn chạy bình thường.
 *
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Phiên bản giao tiếp giữa module và addon, tăng khi thay đổi khiến addon cũ không chạy được
const NV_HOME_ADDON_API = 1;

/**
 * Đọc và kiểm tra khai báo của addon, sai thì trả về mảng rỗng
 */
function nv_home_addon_parse($json, $code)
{
    $info = json_decode((string) $json, true);
    if (!is_array($info) or !preg_match('/^[a-z][a-z0-9]{1,29}$/', $code) or ($info['code'] ?? '') !== $code or empty($info['name']) or !preg_match('/^[0-9]+(\.[0-9]+){1,3}$/', (string) ($info['version'] ?? ''))) {
        return [];
    }

    return [
        'code' => $code,
        'name' => $info['name'],
        'description' => $info['description'] ?? '',
        'version' => (string) $info['version'],
        'api' => (int) ($info['api'] ?? 1),
        'paid' => !empty($info['paid']),
        // Tên trên menu, bỏ trống nếu addon không có trang quản trị
        'menu' => $info['menu'] ?? '',
        // Quyền thấp nhất được mở trang quản trị: modadmin, spadmin, godadmin
        'level' => in_array($info['level'] ?? '', ['modadmin', 'godadmin'], true) ? $info['level'] : 'spadmin',
        // Đuôi tên các bảng riêng của addon, bị xoá cùng khi xoá module
        'tables' => array_values(array_filter((array) ($info['tables'] ?? []), static fn ($t) => is_string($t) and preg_match('/^[a-z0-9_]{1,30}$/', $t)))
    ];
}

/**
 * Các addon đã có file trên máy chủ, key là mã
 */
function nv_home_addons($module_file)
{
    $addons = [];
    foreach (glob(NV_ROOTDIR . '/modules/' . $module_file . '/addons/*/addon.json') ?: [] as $file) {
        $code = basename(dirname($file));
        if ($info = nv_home_addon_parse(file_get_contents($file), $code)) {
            $addons[$code] = $info + ['dir' => dirname($file)];
        }
    }

    return $addons;
}

/**
 * Mã các addon đã bật của module
 */
function nv_home_addons_on($module_name)
{
    global $module_config;

    return array_values(array_filter(explode(',', $module_config[$module_name]['addons'] ?? '')));
}

/**
 * Các addon đang chạy: đã bật, còn file và hợp với phiên bản của module
 */
function nv_home_addons_active($module_name, $module_file)
{
    $on = nv_home_addons_on($module_name);
    if (empty($on)) {
        return [];
    }

    return array_filter(array_intersect_key(nv_home_addons($module_file), array_flip($on)), static fn ($addon) => $addon['api'] == NV_HOME_ADDON_API);
}

/**
 * Lấy chữ theo ngôn ngữ đang dùng từ khai báo của addon
 */
function nv_home_addon_text($value)
{
    if (is_array($value)) {
        $value = $value[NV_LANG_INTERFACE] ?? $value['en'] ?? reset($value);
    }

    return (string) nv_htmlspecialchars((string) $value);
}

/**
 * Quản trị hiện tại có được mở trang của addon không
 */
function nv_home_addon_allowed(array $addon)
{
    return $addon['level'] == 'modadmin' or ($addon['level'] == 'spadmin' and defined('NV_IS_SPADMIN')) or defined('NV_IS_GODADMIN');
}

/**
 * Tên chức năng của addon trên menu, cũng là phần đuôi địa chỉ trang quản trị
 */
function nv_home_addon_op($code)
{
    return 'addon&amp;name=' . $code;
}
