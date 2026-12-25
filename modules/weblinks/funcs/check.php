<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

// Dành cho cron của hosting: ...&op=check&key=KHOA
$key = (string) ($module_config[$module_name]['cron_key'] ?? '');
if ($key === '' or !hash_equals($key, $nv_Request->get_title('key', 'get', ''))) {
    nv_error404();
}
$sys_info['allowed_set_time_limit'] and set_time_limit(60);
$done = nv_weblinks_check_batch($module_data, $module_config[$module_name]['check_days'], 20, 25);
$done and $nv_Cache->delMod($module_name);

header('X-Robots-Tag: noindex');
nv_htmlOutput('OK ' . $done);
