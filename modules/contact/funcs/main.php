<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_CONTACT')) {
    exit('Stop!!!');
}

$topics = contact_topics($module_name, $module_data);
$mconfig = $module_config[$module_name];
$base_url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name;

$user = [
    'name' => '',
    'email' => '',
    'phone' => ''
];
if (defined('NV_IS_USER')) {
    $user['name'] = !empty($user_info['full_name']) ? $user_info['full_name'] : $user_info['username'];
    $user['email'] = $user_info['email'];
    $user['phone'] = !empty($user_info['phone']) ? $user_info['phone'] : vin_get_user_phone($user_info['userid']);
}

if ($nv_Request->isset_request('checkss', 'post')) {
    $error = static function (string $mess, string $input = ''): never {
        nv_jsonOutput(['status' => 'error', 'input' => $input, 'mess' => $mess]);
    };

    $checkss = $nv_Request->get_string('checkss', 'post', '');
    // Form rút gọn ở trang chủ, block: chỉ có họ tên và email
    $is_quick = csrf_check($checkss, $module_name . '_request_form');
    if (!$is_quick and !csrf_check($checkss, $csrf_key)) {
        $error($nv_Lang->getGlobal('error_checkss'));
    }

    // Bẫy robot: người dùng không nhìn thấy ô này
    if ($nv_Request->get_title('website', 'post', '') !== '') {
        $error($nv_Lang->getModule('send_failed'));
    }

    $fcaptcha = null;
    if ($module_captcha == 'recaptcha') {
        $fcaptcha = $nv_Request->get_title('g-recaptcha-response', 'post', '');
    } elseif ($module_captcha == 'turnstile') {
        $fcaptcha = $nv_Request->get_title('cf-turnstile-response', 'post', '');
    } elseif ($module_captcha == 'captcha') {
        $fcaptcha = $nv_Request->get_title('fcode', 'post', '');
    }
    if (isset($fcaptcha) and !nv_capcha_txt($fcaptcha, $module_captcha)) {
        $error($module_captcha == 'recaptcha' ? $nv_Lang->getGlobal('securitycodeincorrect1') : ($module_captcha == 'turnstile' ? $nv_Lang->getGlobal('securitycodeincorrect2') : $nv_Lang->getGlobal('securitycodeincorrect')));
    }

    $data = [
        'sender_id' => defined('NV_IS_USER') ? (int) $user_info['userid'] : 0,
        'topic_id' => $nv_Request->get_absint('fcat', 'post', 0),
        'name' => defined('NV_IS_USER') ? $user['name'] : $nv_Request->get_title('fname', 'post', '', 100),
        'email' => defined('NV_IS_USER') ? $user['email'] : $nv_Request->get_title('femail', 'post', '', 100),
        'phone' => $nv_Request->get_title('fphone', 'post', '', 30),
        'content' => $nv_Request->get_textarea('fcon', '', '', true)
    ];

    if ($data['name'] === '' or !contact_valid_name($data['name'])) {
        $error($nv_Lang->getModule('error_name'), 'fname');
    }
    $check = nv_check_valid_email($data['email'], true);
    if ($check[0] != '') {
        $error($check[0], 'femail');
    }
    $data['email'] = $check[1];

    if ($is_quick) {
        // Form ở trang chủ portal có thể gửi thêm tiêu đề, nội dung, số điện thoại
        $title = $nv_Request->get_title('ftitle', 'post', '', 190);
        $data['content'] = implode('<br />', array_filter([$title, $data['content']])) ?: $nv_Lang->getModule('quick_content');
        if (nv_strlen($data['content']) > 5000) {
            $error($nv_Lang->getModule('error_content_long'), 'fcon');
        }
    } else {
        if (!contact_valid_phone($data['phone'])) {
            $error($nv_Lang->getModule('error_phone'), 'fphone');
        }
        if (trim(strip_tags($data['content'])) === '') {
            $error($nv_Lang->getModule('error_content'), 'fcon');
        }
        if (nv_strlen($data['content']) > 5000) {
            $error($nv_Lang->getModule('error_content_long'), 'fcon');
        }
        if (!$nv_Request->get_bool('agree', 'post', false)) {
            $error($nv_Lang->getModule('error_agree'), 'agree');
        }
    }

    if (contact_is_flood($module_data)) {
        $error($nv_Lang->getModule('error_flood'));
    }
    if (!contact_save($data, $module_name, $module_data)) {
        $error($nv_Lang->getModule('send_failed'));
    }

    nv_jsonOutput([
        'status' => 'success',
        'input' => '',
        'refresh' => $is_quick,
        'mess' => $nv_Lang->getModule('send_ok')
    ]);
}

// /contact/<alias chủ đề>/ chọn sẵn chủ đề
$selected = 0;
foreach ($topics as $topic) {
    if (!empty($array_op[0]) and $topic['alias'] === $array_op[0]) {
        $selected = (int) $topic['id'];
    }
}

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = strip_tags($mconfig['form_intro']);
$page_url = $base_url;
$canonicalUrl = getCanonicalUrl($page_url);

// Trang liên hệ dùng bố cục không cột bên. Xóa dòng này nếu muốn chỉnh ở Giao diện > Bố cục
$module_info['layout_funcs'][$op_file] = 'content';

$contents = contact_main_theme($user, $topics, $selected, contact_branches($module_name, $module_data), $base_url, csrf_create($csrf_key));

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
