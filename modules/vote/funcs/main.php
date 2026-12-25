<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_VOTE')) {
    exit('Stop!!!');
}

$mconfig = $module_config[$module_name];
$mode = (int) $mconfig['show_result'];
$userid = defined('NV_IS_USER') ? (int) $user_info['userid'] : 0;
$table = vote_table($module_data);
$base_url = vote_url($module_name);
$captcha = (string) $module_captcha;

// Bình chọn, xem kết quả
$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    $poll = vote_poll($module_data, $nv_Request->get_absint('id', 'post', 0));
    if (empty($poll)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_closed')]);
    }

    if ($action === 'vote') {
        if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $module_name . '_vote')) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
        }
        $fcaptcha = null;
        if ($captcha == 'recaptcha') {
            $fcaptcha = $nv_Request->get_title('g-recaptcha-response', 'post', '');
        } elseif ($captcha == 'turnstile') {
            $fcaptcha = $nv_Request->get_title('cf-turnstile-response', 'post', '');
        } elseif ($captcha == 'captcha') {
            $fcaptcha = $nv_Request->get_title('fcode', 'post', '');
        }
        if (isset($fcaptcha) and !nv_capcha_txt($fcaptcha, $captcha)) {
            nv_jsonOutput(['status' => 'error', 'mess' => $captcha == 'recaptcha' ? $nv_Lang->getGlobal('securitycodeincorrect1') : ($captcha == 'turnstile' ? $nv_Lang->getGlobal('securitycodeincorrect2') : $nv_Lang->getGlobal('securitycodeincorrect'))]);
        }
        $error = vote_cast($module_data, $poll, $nv_Request->get_typed_array('choice', 'post', 'int', []), $userid);
        if ($error !== '') {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule($error)]);
        }
        $poll = vote_prepare($module_name, $module_data, vote_poll($module_data, (int) $poll['id']), $mode, $userid);
        $poll['voted'] = true;
        $poll['can_see'] = vote_can_see($poll, $mode, true);
        nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('vote_ok'), 'id' => (int) $poll['id'], 'can_see' => $poll['can_see'], 'html' => vote_tpl('result.tpl', $module_name, ['POLL' => $poll, 'BACK' => false])]);
    }

    $poll = vote_prepare($module_name, $module_data, $poll, $mode, $userid);
    if (!$poll['can_see']) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('result_hidden_' . $mode)]);
    }
    nv_jsonOutput(['status' => 'success', 'html' => vote_tpl('result.tpl', $module_name, ['POLL' => $poll, 'BACK' => $poll['open'] and !$poll['voted']])]);
}

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = strip_tags($mconfig['banner_intro']);
// Bố cục không cột bên. Xóa dòng này nếu muốn chỉnh ở Giao diện > Bố cục
$module_info['layout_funcs'][$op_file] = 'content';

$assign = [
    'MCONFIG' => $mconfig,
    'BASE_URL' => $base_url,
    'ADD_URL' => defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content' : '',
    'LOGGED' => (bool) $userid
];

if (!empty($array_op[0])) {
    // Trang chi tiết: /vote/<alias>-<id>
    $poll = preg_match('/^(.*)\-([0-9]+)$/', $array_op[0], $m) ? vote_poll($module_data, (int) $m[2]) : [];
    if (empty($poll) or $poll['alias'] !== $m[1]) {
        nv_redirect_location($base_url);
    }
    $poll = vote_prepare($module_name, $module_data, $poll, $mode, $userid);
    $page_title = $poll['title'];
    $description = $poll['intro'];
    $page_url = $poll['url'];
    $array_mod_title[] = ['catid' => 0, 'title' => $page_title, 'link' => $page_url];
    $assign['POLL'] = $poll;
    $assign['BOX'] = vote_box($module_name, $poll, $captcha, false);
    $contents = vote_tpl('detail.tpl', $module_name, $assign);
} else {
    $tab = $nv_Request->get_title('tab', 'get', '');
    in_array($tab, ['open', 'ended'], true) or $tab = '';
    $sort = $nv_Request->get_title('sort', 'get', '');
    in_array($sort, ['hot', 'ending'], true) or $sort = '';
    $q = $nv_Request->get_title('q', 'get', '', 100);
    $page = max(1, $nv_Request->get_int('page', 'get', 1));
    $per_page = 9;

    $public = vote_public_where();
    $open = '(p.end_time = 0 OR p.end_time > ' . NV_CURRENTTIME . ')';
    $ended = '(p.end_time > 0 AND p.end_time <= ' . NV_CURRENTTIME . ')';
    $count = static function (string $where) use ($db, $table): int {
        return (int) $db->query('SELECT COUNT(*) FROM ' . $table . '_poll p WHERE ' . $where)->fetchColumn();
    };
    $stats = [
        'all' => $count($public),
        'open' => $count($public . ' AND ' . $open),
        'ended' => $count($public . ' AND ' . $ended),
        'votes' => (int) $db->query('SELECT COALESCE(SUM(p.voters), 0) FROM ' . $table . '_poll p WHERE ' . $public)->fetchColumn()
    ];

    $is_home = ($tab === '' and $q === '' and $sort === '' and $page === 1);
    $where = $public . ($tab === 'open' ? ' AND ' . $open : ($tab === 'ended' ? ' AND ' . $ended : ''));
    $params = [];
    if ($q !== '') {
        $where .= ' AND p.title LIKE :q';
        $params[':q'] = '%' . addcslashes($q, '%_\\') . '%';
    }
    $order = $sort === 'hot' ? 'p.voters DESC, p.id DESC' : ($sort === 'ending' ? $ended . ', p.end_time = 0, p.end_time' : 'p.start_time DESC, p.id DESC');

    $featured = [];
    if ($is_home) {
        $featured = vote_polls($module_data, $public . ' AND ' . $open, 'p.featured DESC, p.start_time DESC, p.id DESC', 1)[0] ?? [];
        if ($featured) {
            $featured = vote_prepare($module_name, $module_data, $featured, $mode, $userid);
            $where .= ' AND p.id != ' . (int) $featured['id'];
            $assign['FEATURED_BOX'] = vote_box($module_name, $featured, $captcha, false);
        }
    }

    if ($params) {
        $sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . '_poll p WHERE ' . $where);
        $sth->execute($params);
        $total = (int) $sth->fetchColumn();
    } else {
        $total = $count($where);
    }

    // Trang đầu chỉ hiện 3 cuộc gần đây
    $limit = $is_home ? 3 : $per_page;
    $list = [];
    foreach (vote_polls($module_data, $where, $order, $limit, $is_home ? 0 : ($page - 1) * $per_page, $params) as $row) {
        $list[] = vote_prepare($module_name, $module_data, $row, $mode, $userid);
    }

    $hot = vote_polls($module_data, $public . ' AND ' . $open . ($featured ? ' AND p.id != ' . (int) $featured['id'] : ''), 'p.voters DESC, p.id DESC', 3);
    $max = $hot ? max(1, (int) $hot[0]['voters']) : 1;
    foreach ($hot as &$row) {
        $row['url'] = vote_url($module_name, $row);
        $row['width'] = (int) round($row['voters'] * 100 / $max);
    }
    unset($row);

    $next_end = (int) $db->query('SELECT COALESCE(MIN(p.end_time), 0) FROM ' . $table . '_poll p WHERE ' . $public . ' AND p.end_time > ' . NV_CURRENTTIME)->fetchColumn();

    $page_url = $base_url;
    foreach (['tab' => $tab, 'sort' => $sort, 'q' => $q] as $key => $value) {
        if ($value !== '') {
            $page_url .= '&amp;' . $key . '=' . rawurlencode(html_entity_decode($value, ENT_QUOTES, 'UTF-8'));
        }
    }
    $all_url = $base_url . '&amp;sort=hot';

    $assign += [
        'FEATURED' => $featured,
        'LIST' => $list,
        'HOT' => $hot,
        'STATS' => $stats,
        'SECONDS' => $next_end ? $next_end - NV_CURRENTTIME : 0,
        'TAB' => $tab,
        'SORT' => $sort,
        'Q' => $q,
        'IS_HOME' => $is_home,
        'ALL_URL' => $all_url,
        'PAGINATION' => $is_home ? '' : nv_generate_page($page_url, $total, $per_page, $page)
    ];
    $assign += ['FEATURED_BOX' => ''];
    if ($page > 1) {
        $page_url .= '&amp;page=' . $page;
    }
    $contents = vote_tpl('main.tpl', $module_name, $assign);
}
$canonicalUrl = getCanonicalUrl($page_url);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
