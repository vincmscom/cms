<?php

/**
 * Cập nhật lõi VinCMS từ bản phát hành đã ký trên vincms.com
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Gói cập nhật không được đụng tới cấu hình và dữ liệu riêng của từng web
 */
const VINCMS_UPDATE_PROTECTED = '#^(config\.php$|includes/vincms_update_key\.php$|data/|uploads/|install/)#i';

function vincms_update_key(): string
{
    $key = is_file(NV_ROOTDIR . '/includes/vincms_update_key.php') ? require NV_ROOTDIR . '/includes/vincms_update_key.php' : '';

    return is_string($key) ? trim($key) : '';
}

/**
 * Hỏi kho bản cập nhật cho phiên bản đang chạy
 *
 * @return array|false Mảng rỗng là đang mới nhất, false là không hỏi được
 */
function vincms_release_info()
{
    global $global_config;

    $http = new NukeViet\Http\Http($global_config, NV_TEMP_DIR);
    $response = $http->post(NUKEVIET_STORE_APIURL, [
        'headers' => ['Referer' => NUKEVIET_STORE_APIURL],
        'body' => ['mode' => 'release', 'lang' => NV_LANG_INTERFACE]
    ]);
    $data = (is_array($response) and !empty($response['body']) and str_starts_with($response['body'], 'a:')) ? @unserialize($response['body'], NV_UNSERIALIZE_SAFE) : [];
    if (($data['status'] ?? '') !== 'success' or !is_array($data['data'] ?? null)) {
        return false;
    }
    $release = $data['data'];
    if (empty($release)) {
        return [];
    }

    return (isset($release['id'], $release['version'], $release['sig']) and preg_match('/^[0-9]+\.[0-9]+\.[0-9]+$/', $release['version'])) ? $release : false;
}

/**
 * Đường dẫn trong gói => đường dẫn trên web, chuỗi rỗng nếu không cho ghi
 */
function vincms_update_target(string $path): string
{
    // Không nhận đoạn rỗng (a//b) hay đoạn kết thúc bằng dấu chấm, khoảng trắng: hệ điều hành gộp chúng lại nên lách được danh sách bảo vệ
    if (!preg_match('#^[A-Za-z0-9_\-\./ @]+$#', $path) or $path[0] === '/' or str_contains($path, '//') or preg_match('#[\. ](/|$)|(^|/) #', $path) or preg_match('#(^|/)\.{1,2}(/|$)#', $path) or preg_match(VINCMS_UPDATE_PROTECTED, $path)) {
        return '';
    }

    // Thư mục quản trị có thể đã được đổi tên
    return preg_match('#^admin(/|$)#', $path) ? NV_ADMINDIR . substr($path, 5) : $path;
}

/**
 * Ghi qua file tạm rồi đổi tên, không để lại file dở dang
 */
function vincms_update_write(string $file, string $content): bool
{
    $dir = dirname($file);
    if (!is_dir($dir) and !@mkdir($dir, 0755, true) and !is_dir($dir)) {
        return false;
    }
    $temp = $file . '.vintmp';
    if (@file_put_contents($temp, $content) !== strlen($content)) {
        @unlink($temp);

        return false;
    }
    is_file($file) and @chmod($temp, fileperms($file) & 0777);
    if (!@rename($temp, $file)) {
        @unlink($temp);

        return false;
    }

    return true;
}

/**
 * Trả các file về như trước khi cập nhật
 *
 * @param array $originals đường dẫn => nội dung cũ, null nếu trước đó chưa có
 */
function vincms_update_restore(array $originals): void
{
    foreach ($originals as $file => $content) {
        if ($content === null) {
            is_file($file) and @unlink($file);
        } else {
            vincms_update_write($file, $content);
        }
    }
}

/**
 * Tải, kiểm tra chữ ký, sao lưu và chép bản cập nhật
 *
 * @return array [error => mã lỗi trong ngôn ngữ, detail, backup]
 */
function vincms_update_apply(array $release): array
{
    global $global_config, $db, $db_config, $nv_Cache;

    $fail = static fn (string $error, string $detail = '', string $backup = ''): array => ['error' => $error, 'detail' => $detail, 'backup' => $backup];

    $key = vincms_update_key();
    if ($key === '') {
        return $fail('vup_err_nokey');
    }
    if (!function_exists('openssl_verify') or !class_exists('ZipArchive')) {
        return $fail('vup_err_ext');
    }

    $temp = NV_ROOTDIR . '/' . NV_TEMP_DIR . '/' . NV_TEMPNAM_PREFIX . 'vinupd_' . bin2hex(random_bytes(8)) . '.zip';
    $http = new NukeViet\Http\Http($global_config, NV_TEMP_DIR);
    $http->post(NUKEVIET_STORE_APIURL, [
        'headers' => ['Referer' => NUKEVIET_STORE_APIURL],
        'body' => ['mode' => 'release_file', 'id' => (int) $release['id']],
        'stream' => true,
        'filename' => $temp,
        'timeout' => 300
    ]);
    if (!is_file($temp) or !filesize($temp)) {
        return $fail('vup_err_download');
    }

    $zip = new ZipArchive();
    $lock = null;
    $opened = false;
    try {
        // Chữ ký phủ toàn bộ gói, sai thì không mở gói
        if (openssl_verify((string) file_get_contents($temp), (string) base64_decode((string) $release['sig'], true), $key, OPENSSL_ALGO_SHA256) !== 1) {
            return $fail('vup_err_signature');
        }
        $opened = ($zip->open($temp) === true);
        if (!$opened) {
            return $fail('vup_err_package');
        }
        $info = json_decode((string) $zip->getFromName('release.json'), true);
        // Chỉ tin số phiên bản nằm trong gói đã ký, và chỉ nâng lên
        if (!is_array($info) or ($info['version'] ?? '') !== $release['version'] or !preg_match('/^[0-9]+\.[0-9]+\.[0-9]+$/', $release['version']) or !version_compare($release['version'], VINCMS_VERSION, '>') or !version_compare(VINCMS_VERSION, (string) ($info['from'] ?? '999'), '>=')) {
            return $fail('vup_err_version');
        }

        $files = [];
        $upgrade = '';
        for ($i = 0; $i < $zip->numFiles; ++$i) {
            $entry = (string) $zip->getNameIndex($i);
            if ($entry === 'release.json' or str_ends_with($entry, '/')) {
                continue;
            }
            if ($entry === 'upgrade.php') {
                $upgrade = (string) $zip->getFromIndex($i);
                continue;
            }
            $target = str_starts_with($entry, 'files/') ? vincms_update_target(substr($entry, 6)) : '';
            if ($target === '') {
                return $fail('vup_err_package', $entry);
            }
            $files[NV_ROOTDIR . '/' . $target] = $i;
        }
        $constants = (string) $zip->getFromName('files/includes/constants.php');
        if (!str_contains($constants, "define('VINCMS_VERSION', '" . $release['version'] . "')")) {
            return $fail('vup_err_package', 'includes/constants.php');
        }

        $lock = fopen(NV_ROOTDIR . '/' . NV_LOGS_DIR . '/vincms-update.lock', 'c');
        if (!$lock or !flock($lock, LOCK_EX | LOCK_NB)) {
            return $fail('vup_err_busy');
        }

        // Kiểm tra quyền ghi của mọi file trước khi đụng vào file đầu tiên
        foreach ($files as $file => $i) {
            $check = is_file($file) ? $file : dirname($file);
            while (!file_exists($check)) {
                $check = dirname($check);
            }
            if (!is_writable($check) or !is_writable(is_dir($check) ? $check : dirname($check))) {
                return $fail('vup_err_permission', str_replace(NV_ROOTDIR . '/', '', $file));
            }
        }

        // Bản sao lưu để khôi phục tay khi cần
        $backup = NV_LOGS_DIR . '/vin-backup-' . VINCMS_VERSION . '-' . bin2hex(random_bytes(12)) . '.zip';
        $save = new ZipArchive();
        if ($save->open(NV_ROOTDIR . '/' . $backup, ZipArchive::CREATE) !== true) {
            return $fail('vup_err_backup');
        }
        $originals = [];
        foreach ($files as $file => $i) {
            $originals[$file] = is_file($file) ? (string) file_get_contents($file) : null;
            if ($originals[$file] !== null) {
                $save->addFromString(substr($file, strlen(NV_ROOTDIR) + 1), $originals[$file]);
            }
        }
        if (!$save->close()) {
            return $fail('vup_err_backup');
        }

        ignore_user_abort(true);
        foreach ($files as $file => $i) {
            $content = $zip->getFromIndex($i);
            if ($content === false or !vincms_update_write($file, $content)) {
                vincms_update_restore($originals);

                return $fail('vup_err_write', str_replace(NV_ROOTDIR . '/', '', $file), $backup);
            }
        }

        // Nâng cấp CSDL nếu gói có kèm
        if ($upgrade !== '') {
            $script = $temp . '.php';
            try {
                if (!vincms_update_write($script, $upgrade)) {
                    throw new RuntimeException('upgrade.php');
                }
                (static function (string $_script) use ($db, $db_config, $global_config) {
                    require $_script;
                })($script);
            } catch (Throwable $e) {
                vincms_update_restore($originals);

                return $fail('vup_err_upgrade', $e->getMessage(), $backup);
            } finally {
                is_file($script) and unlink($script);
            }
        }

        // Dọn bộ nhớ đệm để giao diện mới có hiệu lực
        foreach (glob(NV_ROOTDIR . '/' . NV_CACHEDIR . '/smarty-compile/*') ?: [] as $cached) {
            is_file($cached) and @unlink($cached);
        }
        $nv_Cache->delAll();
        function_exists('opcache_reset') and @opcache_reset();

        return ['error' => '', 'detail' => '', 'backup' => $backup];
    } finally {
        $opened and $zip->close();
        $lock and fclose($lock);
        is_file($temp) and unlink($temp);
    }
}
