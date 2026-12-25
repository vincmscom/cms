<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_VIDEO')) {
    exit('Stop!!!');
}

use NukeViet\Module\video\Shared\Videos;

$table = NV_PREFIXLANG . '_' . $module_data;

// Thích, lưu video và đăng ký kênh
if ($nv_Request->isset_request('nvv_action', 'post')) {
    $type = $nv_Request->get_title('nvv_action', 'post', '');
    $id = $type == 'sub' ? 0 : $nv_Request->get_absint('id', 'post', 0);
    $allowed = $type == 'sub' ? !empty($video_config['show_channel']) : (in_array($type, ['like', 'save'], true) and !empty($video_config['show_interact']));
    if (!defined('NV_IS_USER') or !$allowed or !csrf_check($nv_Request->get_string('checkss', 'post', ''), 'video_' . $module_name . '_' . $user_info['userid'])) {
        nv_jsonOutput([
            'status' => 'error',
            'mess' => $nv_Lang->getModule('error_session')
        ]);
    }
    if ($id == 0 and $type != 'sub' or $id and !$db->query('SELECT COUNT(*) FROM ' . $table . '_rows t1 WHERE t1.id = ' . $id . ' AND ' . Videos::where($global_array_cat, 't1.'))->fetchColumn()) {
        nv_jsonOutput([
            'status' => 'error',
            'mess' => $nv_Lang->getModule('no_video')
        ]);
    }

    $userid = (int) $user_info['userid'];
    // Đang có thì bỏ, chưa có thì thêm
    $on = !$db->exec('DELETE FROM ' . $table . "_user WHERE type = '" . $type . "' AND userid = " . $userid . ' AND id = ' . $id);
    if ($on) {
        $db->exec('INSERT IGNORE INTO ' . $table . "_user (userid, type, id, add_time) VALUES (" . $userid . ", '" . $type . "', " . $id . ', ' . NV_CURRENTTIME . ')');
    }
    $num = (int) $db->query('SELECT COUNT(*) FROM ' . $table . "_user WHERE type = '" . $type . "' AND id = " . $id)->fetchColumn();
    if ($type == 'like') {
        $db->query('UPDATE ' . $table . '_rows SET likes = ' . $num . ' WHERE id = ' . $id);
    }
    nv_jsonOutput([
        'status' => 'success',
        'on' => $on,
        'num' => Videos::shortNumber($num),
        'mess' => $nv_Lang->getModule($type . ($on ? '_on' : '_off'))
    ]);
}

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = $module_info['description'];

if ($video_page == 'saved') {
    // Video đã lưu của thành viên
    $page_url = $base_url . '&amp;' . NV_OP_VARIABLE . '=saved';
    $canonicalUrl = getCanonicalUrl($page_url);
    $nv_BotManager->setPrivate();
    if (!defined('NV_IS_USER')) {
        nv_redirect_location(str_replace('&amp;', '&', nv_video_login_url($page_url)));
    }
    $page_title = $nv_Lang->getModule('saved');
    $array_mod_title[] = [
        'title' => $page_title,
        'link' => $page_url
    ];
    $join = 'INNER JOIN ' . $table . "_user t2 ON t2.id = t1.id AND t2.type = 'save' AND t2.userid = " . (int) $user_info['userid'];
    $where = Videos::where($global_array_cat, 't1.');
    $total = (int) $db->query('SELECT COUNT(*) FROM ' . $table . '_rows t1 ' . $join . ' WHERE ' . $where)->fetchColumn();
    $contents = nv_video_theme_list(['title' => $page_title, 'empty' => $nv_Lang->getModule('saved_empty')], [], [
        'items' => nv_video_list($where, $per_page, ($page - 1) * $per_page, 't2.add_time DESC, t1.id DESC', $join),
        'total' => $total,
        'pages' => nv_generate_page($page_url, $total, $per_page, $page)
    ]);
} elseif (nv_video_filtering()) {
    // Kết quả tìm kiếm trên toàn module
    $canonicalUrl = getCanonicalUrl($base_url);
    $list = nv_video_page($base_url, '', nv_video_filter_where($video_filter['cat'] ? $global_array_cat[$video_filter['cat']]['tree'] : null));
    $page_title = $video_filter['q'] !== '' ? $nv_Lang->getModule('search_result', $video_filter['q']) : $nv_Lang->getModule('all_videos');
    $contents = nv_video_theme_list([
        'title' => $page_title,
        'form' => $base_url,
        'cats' => array_filter($global_array_cat, fn ($cat) => $cat['allowed'])
    ], [], $list);
} else {
    $show = $video_filter['show'] ?: ($video_config['home_type'] == 'all' ? 'all' : 'cat');
    $is_default = $show == ($video_config['home_type'] == 'all' ? 'all' : 'cat');
    $data = [
        'SHOW' => $show,
        'TABS' => [
            'cat' => $base_url . ($video_config['home_type'] == 'all' ? '&amp;show=cat' : ''),
            'all' => $base_url . ($video_config['home_type'] == 'all' ? '' : '&amp;show=all')
        ],
        'FEATURED' => [],
        'SECTIONS' => [],
        'LIST' => []
    ];

    if ($show == 'all') {
        // Hiện toàn bộ video
        if ($is_default) {
            $data['LIST'] = nv_video_page($base_url, '&amp;' . NV_OP_VARIABLE . '=page-', Videos::where($global_array_cat, 't1.'));
            $canonicalUrl = getCanonicalUrl($data['LIST']['page_url']);
        } else {
            $canonicalUrl = getCanonicalUrl($base_url);
            $data['LIST'] = nv_video_page($base_url . '&amp;show=all', '&amp;page=', Videos::where($global_array_cat, 't1.'));
        }
        if ($page > 1) {
            $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
        }
    } else {
        // Hiện theo chuyên mục, không phân trang
        if ($page > 1) {
            nv_redirect_location($base_url);
        }
        $canonicalUrl = getCanonicalUrl($base_url);

        $shown = [];
        foreach ($global_array_cat as $cat) {
            // Khối của chuyên mục cha đã gồm video của chuyên mục con nên không hiện lặp lại
            if (isset($shown[$cat['parentid']])) {
                $shown[$cat['catid']] = true;
                continue;
            }
            if (empty($cat['inhome']) or !$cat['allowed']) {
                continue;
            }
            $shown[$cat['catid']] = true;
            $cat['items'] = nv_video_list(Videos::where($global_array_cat, 't1.', $cat['tree']), max(1, (int) $cat['numlinks']));
            if (!empty($cat['items'])) {
                $cat['subs'] = array_filter($global_array_cat, fn ($sub) => $sub['parentid'] == $cat['catid'] and $sub['allowed']);
                $data['SECTIONS'][] = $cat;
            }
        }
    }

    // Nhóm tin nổi bật ở đầu trang
    if ($page == 1 and !empty($video_config['home_group'])) {
        $group = $db->query('SELECT bid, title, alias FROM ' . $table . '_block_cat WHERE bid = ' . (int) $video_config['home_group'])->fetch();
        if (!empty($group)) {
            $group['link'] = $base_url . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['groups'] . '/' . $group['alias'];
            $group['items'] = nv_video_list(Videos::where($global_array_cat, 't1.'), 5, 0, 't2.weight ASC', 'INNER JOIN ' . $table . '_block t2 ON t1.id = t2.id AND t2.bid = ' . (int) $group['bid']);
            $group['others'] = array_slice($group['items'], 1);
            !empty($group['items']) && $data['FEATURED'] = $group;
        }
    }

    $contents = nv_video_theme_main($data);
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
