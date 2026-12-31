<?php

/**
 * Báo tên miền và phiên bản VinCMS đang dùng về vincms.com. Không gửi dữ liệu nào khác.
 * Tắt được ở Công cụ web → Kiểm tra phiên bản
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

const VINCMS_REPORT_HEADER = "<?php exit; ?>\n";

function vincms_report_state(): array
{
    $file = NV_ROOTDIR . '/data/config/vincms_report.php';
    $state = is_file($file) ? json_decode((string) substr((string) file_get_contents($file), strlen(VINCMS_REPORT_HEADER)), true) : [];

    return is_array($state) ? $state : [];
}

function vincms_report_save(array $state): bool
{
    return @file_put_contents(NV_ROOTDIR . '/data/config/vincms_report.php', VINCMS_REPORT_HEADER . json_encode($state), LOCK_EX) !== false;
}

/**
 * Địa chỉ web, rỗng nếu là địa chỉ chạy thử trên máy
 */
function vincms_report_url(): string
{
    $url = rtrim(NV_MY_DOMAIN . NV_BASE_SITEURL, '/');
    $host = (string) parse_url($url, PHP_URL_HOST);

    return (str_contains($host, '.') and !filter_var($host, FILTER_VALIDATE_IP) and !str_ends_with($host, '.local')) ? $url : '';
}

/**
 * Mỗi ngày báo một lần, lỗi thì 6 giờ sau thử lại
 */
function vincms_report(): void
{
    global $global_config;

    // Web do hệ thống tạo website cấp đã có danh sách ở web trung tâm
    if (is_file(NV_ROOTDIR . '/data/config/wbconnect.php')) {
        return;
    }
    $state = vincms_report_state();
    $url = vincms_report_url();
    if ($url === '' or !empty($state['off']) or ($state['next'] ?? 0) > NV_CURRENTTIME) {
        return;
    }
    // Mã riêng của từng web: tạo lại khi chưa có hoặc file trạng thái được chép từ web khác (gói cài đặt, bản sao)
    if (empty($state['token']) or ($state['url'] ?? '') !== $url) {
        $state['token'] = bin2hex(random_bytes(24));
        $state['url'] = $url;
    }
    $state['next'] = NV_CURRENTTIME + 21600;
    // Không ghi được thì không gửi, tránh gửi lại ở mỗi lượt truy cập
    if (!vincms_report_save($state)) {
        return;
    }

    // Kho đọc file này để chắc chắn web thật sự ở tên miền đã báo
    @file_put_contents(NV_UPLOADS_REAL_DIR . '/vincms-id.txt', hash('sha256', $state['token']));

    $http = new NukeViet\Http\Http($global_config, NV_TEMP_DIR);
    $response = $http->post(NUKEVIET_STORE_APIURL, [
        'headers' => ['Referer' => NUKEVIET_STORE_APIURL],
        'body' => ['mode' => 'ping', 'url' => $url, 'token' => $state['token']],
        'timeout' => 10
    ]);
    if (is_array($response) and str_contains((string) ($response['body'] ?? ''), '"success"')) {
        $state['next'] = NV_CURRENTTIME + 86400;
        vincms_report_save($state);
    }
}
