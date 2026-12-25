<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/gemini.php';

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_news_check_post();

    // Lấy danh sách model dùng được với khoá đã lưu
    if ($nv_Request->get_title('action', 'post', '') == 'models') {
        $result = nv_news_gemini_models($crypt->decrypt($module_config[$module_name]['ai_key'] ?? ''));
        nv_jsonOutput($result);
    }

    $view = $nv_Request->get_title('home_view', 'post', 'list');
    $save = [
        'home_view' => in_array($view, NV_NEWS_HOME_VIEWS, true) ? $view : 'list',
        'home_cat_num' => (string) max(1, min(12, $nv_Request->get_int('home_cat_num', 'post', 5))),
        'per_page' => (string) max(1, min(100, $nv_Request->get_int('per_page', 'post', 12))),
        'ai_model' => preg_replace('/[^a-z0-9\.\-_]/i', '', $nv_Request->get_title('ai_model', 'post', '', 80)) ?: NV_NEWS_AI_MODEL
    ];
    // Để trống nghĩa là giữ khoá đang lưu
    $key = trim($nv_Request->get_string('ai_key', 'post', ''));
    if ($nv_Request->get_int('delete_key', 'post', 0)) {
        $save['ai_key'] = '';
    } elseif ($key !== '') {
        if (!preg_match('/^[A-Za-z0-9_\-\.]{10,200}$/', $key)) {
            nv_news_reply('error', $nv_Lang->getModule('error_key'), ['input' => 'ai_key']);
        }
        $save['ai_key'] = $crypt->encrypt($key);
    }

    $color = $nv_Request->get_title('color', 'post', '');
    $ratio = $nv_Request->get_title('ratio', 'post', '');
    $save['color'] = in_array($color, NV_NEWS_COLORS, true) ? $color : 'green';
    $save['ratio'] = in_array($ratio, NV_NEWS_RATIOS, true) ? $ratio : '16x9';
    $save['columns'] = (string) max(2, min(4, $nv_Request->get_int('columns', 'post', 3)));
    foreach (NV_NEWS_SHOWS as $name => $default) {
        $save['show_' . $name] = (string) (int) ($nv_Request->get_int('show_' . $name, 'post', 0) > 0);
    }

    $save['rating'] = (string) (int) ($nv_Request->get_int('rating', 'post', 0) > 0);

    // Trang chủ theo chuyên mục: thứ tự gửi lên chính là thứ tự hiển thị
    $sth = $db->prepare('UPDATE ' . nv_news_table($module_data, 'cat') . ' SET home_show = ?, home_weight = ?, home_style = ?, home_num = ? WHERE catid = ?');
    $weight = 0;
    foreach ($nv_Request->get_array('home', 'post', []) as $catid => $item) {
        if (is_array($item)) {
            $sth->execute([
                empty($item['show']) ? 0 : 1,
                ++$weight,
                max(0, min(NV_NEWS_STYLES, (int) ($item['style'] ?? 0))),
                max(0, min(12, (int) ($item['num'] ?? 0))),
                (int) $catid
            ]);
        }
    }

    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (:lang, :module, :name, :value)');
    foreach ($save as $name => $value) {
        $sth->execute([':lang' => NV_LANG_DATA, ':module' => $module_name, ':name' => $name, ':value' => $value]);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Config', '', $admin_info['userid']);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
    nv_news_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $news_admin_url . '&' . NV_OP_VARIABLE . '=config']);
}

$page_title = $nv_Lang->getModule('config');
nv_news_admin_page('config.tpl', [
    'DATA' => [
        'home_view' => $module_config[$module_name]['home_view'] ?? 'list',
        'home_cat_num' => $module_config[$module_name]['home_cat_num'] ?? 5,
        'per_page' => $module_config[$module_name]['per_page'] ?? 12,
        'ai_model' => $module_config[$module_name]['ai_model'] ?? NV_NEWS_AI_MODEL,
        'has_key' => !empty($module_config[$module_name]['ai_key'])
    ],
    'CURL' => function_exists('curl_init'),
    'D' => nv_news_display($module_config[$module_name] ?? []),
    'RATING' => !empty($module_config[$module_name]['rating']),
    'RATIOS' => NV_NEWS_RATIOS,
    'STYLES' => range(1, NV_NEWS_STYLES),
    'HOME_CATS' => nv_news_home_order(nv_news_categories($module_data, $module_name))
]);
