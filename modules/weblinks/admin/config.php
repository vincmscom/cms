<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$cats = nv_weblinks_tree(nv_weblinks_categories($module_data, $module_name));

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_weblinks_check_post();
    $captcha = $nv_Request->get_title('captcha_type', 'post', '');
    $save = [
        'home_view' => $nv_Request->get_title('home_view', 'post', '') == 'cat' ? 'cat' : 'all',
        'home_layout' => $nv_Request->get_title('home_layout', 'post', '') == 'grid' ? 'grid' : 'list',
        'home_cats' => implode(',', array_intersect(array_map('intval', $nv_Request->get_typed_array('home_cats', 'post', 'int', [])), array_keys($cats))),
        'home_cat_num' => (string) max(1, min(30, $nv_Request->get_int('home_cat_num', 'post', 6))),
        'per_page' => (string) max(1, min(100, $nv_Request->get_int('per_page', 'post', 12))),
        'report_on' => (string) (int) $nv_Request->get_bool('report_on', 'post', false),
        'captcha_type' => in_array($captcha, ['', 'captcha', 'recaptcha', 'turnstile'], true) ? $captcha : 'captcha',
        'report_limit' => (string) max(1, min(100, $nv_Request->get_int('report_limit', 'post', 10))),
        'report_warn' => (string) max(1, min(100, $nv_Request->get_int('report_warn', 'post', 3))),
        'check_auto' => (string) (int) $nv_Request->get_bool('check_auto', 'post', false),
        'check_days' => (string) max(1, min(90, $nv_Request->get_int('check_days', 'post', 7)))
    ];
    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (:lang, :module, :name, :value)');
    foreach ($save as $name => $value) {
        $sth->execute([':lang' => NV_LANG_DATA, ':module' => $module_name, ':name' => $name, ':value' => $value]);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Config', '', $admin_info['userid']);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
    nv_weblinks_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $wl_admin_url . '&' . NV_OP_VARIABLE . '=config']);
}

$config = $module_config[$module_name];
$config['home_cats'] = array_map('intval', array_filter(explode(',', $config['home_cats'] ?? '')));

$page_title = $nv_Lang->getModule('config');
nv_weblinks_admin_page('config.tpl', [
    'DATA' => $config,
    'CATS' => $cats,
    'CURL' => function_exists('curl_init'),
    'CRON_URL' => NV_MY_DOMAIN . nv_url_rewrite(nv_weblinks_url($module_name, 'check') . '&amp;key=' . $config['cron_key'], true)
]);
