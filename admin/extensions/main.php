<?php

/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

if (!defined('NV_IS_FILE_EXTENSIONS')) {
    exit('Stop!!!');
}

$page_title = $nv_Lang->getGlobal('mod_extensions');

$request = [];
$request['page'] = $nv_Request->get_page('page', 'get', 1);
$request['mode'] = $nv_Request->get_title('mode', 'get', '');
$request['q'] = $nv_Request->get_title('q', 'get', '', 64);
$request['per_page'] = 10;
$request['tid'] = $nv_Request->get_absint('tid', 'get', 0);
$request['catid'] = $nv_Request->get_absint('catid', 'get', 0);
$request['price'] = $nv_Request->get_title('price', 'get', '', 10);
$request['sort'] = $nv_Request->get_title('sort', 'get', '', 10);
$request['lang'] = NV_LANG_INTERFACE;
$request['basever'] = $global_config['version'];

// Đánh dấu ứng dụng ngay trên danh sách
if ($nv_Request->isset_request('mark', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $NV_Http = new NukeViet\Http\Http($global_config, NV_TEMP_DIR);
    $response = $NV_Http->post(NUKEVIET_STORE_APIURL, [
        'headers' => [
            'Referer' => NUKEVIET_STORE_APIURL
        ],
        'cookies' => nv_get_cookies(),
        'body' => [
            'mode' => 'mark',
            'id' => $nv_Request->get_absint('mark', 'post', 0),
            'lang' => NV_LANG_INTERFACE,
            'basever' => $global_config['version']
        ]
    ]);
    $response = (is_array($response) and !empty($response['body']) and is_serialized_string($response['body'])) ? unserialize($response['body'], NV_UNSERIALIZE_SAFE) : [];
    if (($response['status'] ?? '') == 'notlogin') {
        nv_jsonOutput(['status' => 'notlogin', 'redirect' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=login']);
    }
    if (($response['status'] ?? '') != 'success' or !isset($response['data']['marked'])) {
        nv_jsonOutput(['status' => 'error', 'mess' => $response['error']['message'] ?? $nv_Lang->getGlobal('error_valid_response')]);
    }
    nv_jsonOutput(['status' => 'success', 'marked' => (int) $response['data']['marked']]);
}

// Mặc định chuyển về phần quản lí ứng dụng
if (!in_array($request['mode'], ['search', 'newest', 'popular', 'featured', 'downloaded', 'favorites'], true)) {
    nv_redirect_location(NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=manage');
}
$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;mode=' . $request['mode'];

$filters = '';
foreach (['q', 'tid', 'catid', 'price', 'sort'] as $key) {
    if (!empty($request[$key])) {
        $filters .= '&amp;' . $key . '=' . urlencode($request[$key]);
    }
}
$page_url .= $filters;
if ($request['page'] > 1) {
    $page_url .= '&amp;page=' . $request['page'];
}
if ($request['mode'] != 'search') {
    $set_active_op = $request['mode'];
}

$NV_Http = new NukeViet\Http\Http($global_config, NV_TEMP_DIR);
$stored_cookies = nv_get_cookies();
$args = [
    'headers' => [
        'Referer' => NUKEVIET_STORE_APIURL,
    ],
    'cookies' => $stored_cookies,
    'body' => $request
];
$cookies = [];
$array = $NV_Http->post(NUKEVIET_STORE_APIURL, $args);

if (is_array($array)) {
    $cookies = $array['cookies'];
    $array = !empty($array['body']) ? (is_serialized_string($array['body']) ? unserialize($array['body'], NV_UNSERIALIZE_SAFE) : []) : [];
}

$error = '';
if (!empty(NukeViet\Http\Http::$error)) {
    $error = nv_http_get_lang(NukeViet\Http\Http::$error);
} elseif (empty($array['status']) or !isset($array['error']) or !isset($array['data']) or !isset($array['pagination']) or !is_array($array['error']) or !is_array($array['data']) or !is_array($array['pagination']) or (!empty($array['error']) and (!isset($array['error']['level']) or empty($array['error']['message'])))) {
    $error = $nv_Lang->getGlobal('error_valid_response');
} elseif (!empty($array['error']['message'])) {
    $error = $array['error']['message'];
}
$contents = '';
if (!empty($error)) {
    $contents = nv_theme_alert($nv_Lang->getGlobal('danger_level'), $error, 'danger');
} elseif ($array['status'] == 'notlogin') {
    $message = $nv_Lang->getModule('login_require', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=login&amp;redirect=' . nv_redirect_encrypt(str_replace('&amp;', '&', $page_url)));
    $contents = nv_theme_alert($nv_Lang->getGlobal('info_level'), $message, 'info');
}
if (!empty($contents)) {
    include NV_ROOTDIR . '/includes/header.php';
    echo nv_admin_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}

// Lưu cookie giao tiếp với kho Store lại
nv_store_cookies(nv_object2array($cookies), $stored_cookies);

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->registerPlugin('modifier', 'ceil', 'ceil');
$tpl->setTemplateDir(get_module_tpl_dir('main.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('OP', $op);
$tpl->assign('GCONFIG', $global_config);

$tpl->assign('REQUEST', $request);
$tpl->assign('ARRAY', $array['data']);
$tpl->assign('CATS', (isset($array['cats']) and is_array($array['cats'])) ? $array['cats'] : []);
$tpl->assign('CHECKSS', csrf_create($csrf_key));

// Phân trang
$generate_page = '';
if (!empty($array['pagination']['all_page'])) {
    $base_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;mode=' . $request['mode'] . $filters;
    $generate_page = nv_generate_page($base_url, (int) ($array['pagination']['all_page']), $request['per_page'], $request['page']);
}
$tpl->assign('PAGINATION', $generate_page);

$contents = $tpl->fetch('main.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
