<?php

/**
 * VinCMS - Tác vụ tự động: quét nội dung mới hoặc đã sửa và dịch bằng AI
 * Dựa trên NukeViet 5, giấy phép GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE') or !defined('NV_IS_CRON')) {
    exit('Stop!!!');
}

/**
 * cron_i18n_queue()
 * Chạy theo chu kỳ (mặc định 5 phút). Mỗi lần dịch tối đa số giây đặt trong cấu hình (mặc định 20 giây)
 * để không làm chậm lượt truy cập kích hoạt tác vụ.
 *
 * @return true
 */
function cron_i18n_queue()
{
    global $global_config;

    if (empty($global_config['i18n_shared']) or !class_exists('\\NukeViet\\I18n\\Store', false) or !\NukeViet\I18n\Store::$enabled) {
        return true;
    }
    $cfg = \NukeViet\I18n\Store::config();
    if (empty($cfg['auto'])) {
        return true;
    }
    try {
        \NukeViet\I18n\Store::scan();
        if ($cfg['api_key'] !== '' or $cfg['api_url'] !== '') {
            \NukeViet\I18n\Store::process(max(5, min(60, (int) $cfg['batch_seconds'])));
        }
    } catch (Throwable $e) {
        trigger_error('i18n cron: ' . $e->getMessage(), E_USER_WARNING);
    }

    return true;
}
