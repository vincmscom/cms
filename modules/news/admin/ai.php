<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN') or !defined('NV_IS_SPADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/gemini.php';

// Trang viết bài gửi yêu cầu sang đây nên dùng khoá CSRF riêng cho AI
$csrf_key = $admin_info['admin_id'] . '_' . $module_name . '_ai';
nv_news_check_post();

$key = empty($module_config[$module_name]['ai_key']) ? '' : $crypt->decrypt($module_config[$module_name]['ai_key']);
if (empty($key)) {
    nv_news_reply('error', $nv_Lang->getModule('ai_no_key'));
}
$input = [
    'topic' => trim($nv_Request->get_title('topic', 'post', '', 500)),
    'keywords' => trim($nv_Request->get_title('keywords', 'post', '', 250)),
    'tone' => trim($nv_Request->get_title('tone', 'post', '', 100)),
    'words' => max(150, min(2000, $nv_Request->get_int('words', 'post', 600))),
    'source' => nv_substr(trim(strip_tags($nv_Request->get_string('source', 'post', ''))), 0, 20000)
];
if ($input['topic'] === '') {
    nv_news_reply('error', $nv_Lang->getModule('ai_no_topic'));
}

// Gọi API có thể mất hàng chục giây: nhả phiên để các trang khác không phải chờ
session_write_close();
function_exists('set_time_limit') and @set_time_limit(130);

nv_insert_logs(NV_LANG_DATA, $module_name, 'AI draft', $input['topic'], $admin_info['userid']);
nv_jsonOutput(nv_news_gemini_article($key, $module_config[$module_name]['ai_model'] ?? NV_NEWS_AI_MODEL, $input));
