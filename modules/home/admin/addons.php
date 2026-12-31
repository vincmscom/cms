<?php

/**
 * VinCMS - Module home: quản lý gói mở rộng (addon)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$base_url = $home_admin_url . '&' . NV_OP_VARIABLE . '=addons';
$addons_dir = NV_ROOTDIR . '/modules/' . $module_file . '/addons';

/*
 * Tải addon lên là đưa mã PHP vào site nên dùng đúng các khoá của mục Mở rộng:
 * chỉ quản trị tối cao, IP nằm trong extension_setup_ips, không áp dụng cho web khách mua ứng dụng từ trang chính.
 */
$upload_block = '';
if (!defined('NV_IS_GODADMIN')) {
    $upload_block = $nv_Lang->getModule('addon_need_god');
} elseif (is_file(NV_ROOTDIR . '/data/config/wbconnect.php')) {
    $upload_block = $nv_Lang->getModule('addon_from_store');
} elseif (!in_array((int) ($global_config['extension_setup'] ?? 0), [1, 3], true)) {
    $upload_block = $nv_Lang->getModule('addon_upload_off');
} elseif (!in_array(NV_CLIENT_IP, (array) ($global_config['extension_setup_ips'] ?? []), true)) {
    $upload_block = $nv_Lang->getModule('addon_need_ip', NV_CLIENT_IP);
} elseif (!is_writable($addons_dir)) {
    $upload_block = $nv_Lang->getModule('addon_not_writable');
}

/**
 * Chạy install.php của addon. $reason: enable khi bật, update khi tải bản mới lên
 */
function nv_home_addon_install(array $addon, $reason)
{
    global $module_name, $module_file, $module_data;

    if (is_file($addon['dir'] . '/install.php')) {
        $addon += ['module_name' => $module_name, 'module_file' => $module_file, 'module_data' => $module_data];
        require $addon['dir'] . '/install.php';
    }
}

/**
 * Lưu danh sách addon đang bật
 */
function nv_home_addons_save(array $codes)
{
    global $db, $nv_Cache, $module_name, $module_config;

    $value = implode(',', array_unique($codes));
    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES (:lang, :module, 'addons', :value)");
    $sth->execute([':lang' => NV_LANG_DATA, ':module' => $module_name, ':value' => $value]);
    $module_config[$module_name]['addons'] = $value;
    $nv_Cache->delMod('settings');
}

/**
 * Đọc gói zip và đưa addon vào module. Trả về [addon, tên khoá ngôn ngữ của lỗi]
 */
function nv_home_addon_unpack($zip_file, $addons_dir)
{
    $zip = new PclZip($zip_file);
    $list = $zip->listContent();
    if (empty($list)) {
        return [[], 'addon_error_zip'];
    }

    // Kiểm tra danh sách file trước khi giải nén
    $code = '';
    $size = 0;
    $files = $indexes = [];
    foreach ($list as $item) {
        $size += (int) $item['size'];
        if (!empty($item['folder']) or $item['stored_filename'] == 'config.ini') {
            continue;
        }
        if (!preg_match('#^modules/home/addons/([a-z][a-z0-9]{1,29})/((?:[a-zA-Z0-9_\-]+/)*[a-zA-Z0-9_\-]+(?:\.[a-zA-Z0-9_\-]+)*\.(?:php|tpl|json|js|css|html|txt|md|png|jpe?g|gif|webp|svg))$#', $item['stored_filename'], $m) or ($code !== '' and $code !== $m[1])) {
            return [[], 'addon_error_package'];
        }
        $code = $m[1];
        // PclZip báo lỗi khi giải nén file rỗng ra chuỗi nên chỉ giải nén file có nội dung
        if ($item['size'] > 0) {
            $indexes[] = $item['index'];
        } else {
            $files[$m[2]] = '';
        }
    }
    if ($code === '' or empty($indexes)) {
        return [[], 'addon_error_package'];
    }
    if ($size > 10485760) {
        return [[], 'addon_error_size'];
    }

    $prefix = 'modules/home/addons/' . $code . '/';
    foreach ($zip->extract(PCLZIP_OPT_BY_INDEX, implode(',', $indexes), PCLZIP_OPT_EXTRACT_AS_STRING) ?: [] as $item) {
        if ($item['status'] != 'ok') {
            return [[], 'addon_error_zip'];
        }
        // Cùng các hàm bị cấm khi cài gói ở mục Mở rộng
        if (str_ends_with($item['stored_filename'], '.php') and preg_match('/(?<!->)\b(system|exec|passthru|shell_exec|proc_open|popen|eval|create_function)\s*\(|\$_(GET|POST|REQUEST|COOKIE)\s*\[/i', $item['content'])) {
            return [[], 'addon_error_code'];
        }
        $files[substr($item['stored_filename'], strlen($prefix))] = $item['content'];
    }
    $addon = nv_home_addon_parse($files['addon.json'] ?? '', $code);
    if (empty($addon)) {
        return [[], 'addon_error_package'];
    }
    if ($addon['api'] != NV_HOME_ADDON_API) {
        return [[], 'addon_error_api'];
    }

    // Ghi ra thư mục tạm cạnh addon rồi mới đổi tên, lỗi giữa chừng thì bản đang dùng vẫn nguyên
    $new = $addons_dir . '/_new_' . $code;
    $old = $addons_dir . '/_old_' . $code;
    foreach ([$new, $old] as $dir) {
        is_dir($dir) and nv_deletefile($dir, true);
    }
    foreach ($files as $name => $content) {
        $path = $new . '/' . $name;
        if ((!is_dir(dirname($path)) and !@mkdir(dirname($path), 0755, true)) or @file_put_contents($path, $content) !== strlen($content)) {
            is_dir($new) and nv_deletefile($new, true);

            return [[], 'addon_not_writable'];
        }
    }
    $dir = $addons_dir . '/' . $code;
    $had = is_dir($dir);
    if (($had and !@rename($dir, $old)) or !@rename($new, $dir)) {
        $had and !is_dir($dir) and @rename($old, $dir);
        is_dir($new) and nv_deletefile($new, true);

        return [[], 'addon_not_writable'];
    }
    $had and nv_deletefile($old, true);
    function_exists('opcache_reset') and @opcache_reset();

    return [$addon + ['dir' => $dir], ''];
}

$message = '';
$is_error = false;
$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    $error = '';
    $done = '';
    $on = nv_home_addons_on($module_name);
    $addons = nv_home_addons($module_file);
    $code = $nv_Request->get_title('name', 'post', '');
    $addon = $addons[$code] ?? [];

    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        $error = $nv_Lang->getGlobal('error_checkss');
    } elseif ($action === 'upload') {
        $file = $_FILES['addon'] ?? [];
        if ($upload_block !== '') {
            $error = $upload_block;
        } elseif (!empty($file['error']) or empty($file['tmp_name']) or !is_uploaded_file($file['tmp_name'])) {
            $error = $nv_Lang->getModule('addon_error_file');
        } else {
            [$addon, $key] = nv_home_addon_unpack($file['tmp_name'], $addons_dir);
            if ($key !== '') {
                $error = $nv_Lang->getModule($key);
            } else {
                $code = $addon['code'];
                $done = in_array($code, $on, true) ? 'addon_updated' : 'addon_uploaded';
                if ($done == 'addon_updated') {
                    try {
                        nv_home_addon_install($addon, 'update');
                    } catch (Throwable $e) {
                        trigger_error($e->getMessage());
                        $error = $nv_Lang->getModule('addon_error_install');
                    }
                }
            }
        }
    } elseif (empty($addon)) {
        $error = $nv_Lang->getModule('error_not_found');
    } elseif ($action === 'on') {
        if ($addon['api'] != NV_HOME_ADDON_API) {
            $error = $nv_Lang->getModule('addon_error_api');
        } else {
            try {
                nv_home_addon_install($addon, 'enable');
                if (nv_home_addon_loader()) {
                    nv_home_addons_save(array_merge($on, [$code]));
                    $done = 'addon_enabled';
                } else {
                    $error = $nv_Lang->getModule('addon_error_loader');
                }
            } catch (Throwable $e) {
                trigger_error($e->getMessage());
                $error = $nv_Lang->getModule('addon_error_install');
            }
        }
    } elseif ($action === 'off') {
        nv_home_addons_save(array_diff($on, [$code]));
        $done = 'addon_disabled';
    } elseif ($action === 'delete') {
        if (!defined('NV_IS_GODADMIN')) {
            $error = $nv_Lang->getModule('addon_need_god');
        } elseif (in_array($code, $on, true)) {
            $error = $nv_Lang->getModule('addon_error_on');
        } else {
            nv_deletefile($addon['dir'], true);
            clearstatcache();
            if (is_dir($addon['dir'])) {
                $error = $nv_Lang->getModule('addon_not_writable');
            } else {
                $done = 'addon_deleted';
            }
        }
    } else {
        $error = 'Invalid action';
    }

    if ($error === '') {
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Addon ' . $action, $code . ' ' . $addon['version'], $admin_info['userid']);
        // Chuyển trang để menu hiện đúng ngay và tải lại trang không gửi lại yêu cầu
        nv_redirect_location($base_url . '&done=' . $done . '&name=' . $code);
    }
    $message = $error;
    $is_error = true;
}

$on = nv_home_addons_on($module_name);
$items = [];
foreach (nv_home_addons($module_file) as $code => $addon) {
    $items[$code] = [
        'name' => nv_home_addon_text($addon['name']),
        'description' => nv_home_addon_text($addon['description']),
        'version' => $addon['version'],
        'paid' => $addon['paid'],
        'on' => in_array($code, $on, true),
        'fit' => $addon['api'] == NV_HOME_ADDON_API,
        'link' => ($addon['menu'] and nv_home_addon_allowed($addon)) ? str_replace('&', '&amp;', $home_admin_url) . '&amp;' . NV_OP_VARIABLE . '=' . nv_home_addon_op($code) : ''
    ];
}

if ($message === '') {
    $done = $nv_Request->get_title('done', 'get', '');
    if (in_array($done, ['addon_uploaded', 'addon_updated', 'addon_enabled', 'addon_disabled', 'addon_deleted'], true)) {
        $code = $nv_Request->get_title('name', 'get', '');
        $message = $nv_Lang->getModule($done, $items[$code]['name'] ?? nv_htmlspecialchars($code));
    }
}

$page_title = $nv_Lang->getModule('addons');
nv_home_admin_page('addons.tpl', [
    'ITEMS' => $items,
    'MESSAGE' => $message,
    'IS_ERROR' => $is_error,
    'UPLOAD_BLOCK' => $upload_block,
    'CAN_DELETE' => defined('NV_IS_GODADMIN')
]);
