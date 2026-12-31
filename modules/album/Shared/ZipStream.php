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

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Gửi nhiều tệp thành một gói ZIP trực tiếp cho người tải.
 * Ảnh đã nén sẵn nên chỉ ghép tệp, không nén lại: không tạo tệp tạm, không tốn bộ nhớ và biết trước dung lượng
 */
class ZipStream
{
    // Giới hạn của định dạng ZIP thường
    public const MAX_SIZE = 4000000000;

    /**
     * @param array $files [tên trong gói => đường dẫn tuyệt đối]
     */
    public static function send(string $name, array $files): void
    {
        $total = 22;
        foreach ($files as $entry => $path) {
            $total += 30 + 46 + 2 * strlen($entry) + filesize($path);
        }

        // Trả kết nối CSDL và khóa phiên sớm để khách vẫn xem được trang khác trong lúc tải
        session_status() === PHP_SESSION_ACTIVE && session_write_close();
        // Host tắt set_time_limit() thì gọi trực tiếp sẽ lỗi nghiêm trọng
        !empty($GLOBALS['sys_info']['allowed_set_time_limit']) && set_time_limit(0);
        while (ob_get_level()) {
            ob_end_clean();
        }
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $name . '.zip"');
        header('Content-Length: ' . $total);
        header('Cache-Control: private, no-store');
        header('X-Robots-Tag: noindex');
        header('X-Accel-Buffering: no');

        $offset = 0;
        $central = '';
        foreach ($files as $entry => $path) {
            $size = filesize($path);
            $time = getdate(filemtime($path));
            $dos = (($time['year'] - 1980) << 25) | ($time['mon'] << 21) | ($time['mday'] << 16) | ($time['hours'] << 11) | ($time['minutes'] << 5) | ($time['seconds'] >> 1);
            // Cờ 0x0800: tên tệp là UTF-8
            $meta = pack('vvvVVVVvv', 20, 0x0800, 0, $dos, hexdec(hash_file('crc32b', $path)), $size, $size, strlen($entry), 0);
            echo "PK\x03\x04" . $meta . $entry;
            readfile($path);
            flush();
            if (connection_aborted()) {
                exit();
            }
            $central .= "PK\x01\x02" . pack('v', 20) . $meta . pack('vvvVV', 0, 0, 0, 0, $offset) . $entry;
            $offset += 30 + strlen($entry) + $size;
        }
        echo $central . "PK\x05\x06" . pack('vvvvVVv', 0, 0, count($files), count($files), strlen($central), $offset, 0);
        exit();
    }
}
