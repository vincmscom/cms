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
$row = $db->query('SELECT * FROM ' . $table . '_rows WHERE id = ' . $video_id)->fetch();
if (empty($row) or !isset($global_array_cat[$row['catid']])) {
    nv_error404();
}

$row['is_public'] = (!empty($row['status']) and $row['publtime'] <= NV_CURRENTTIME);
if (!$row['is_public'] and !defined('NV_IS_MODADMIN')) {
    nv_error404();
}

$row = nv_video_admin_tools(Videos::extend($row, $global_array_cat, $module_name));

// Đổi tên, đổi chuyên mục thì chuyển vĩnh viễn về liên kết mới
$page_url = $row['link'];
if ($array_op[0] !== $global_array_cat[$row['catid']]['alias'] or $array_op[1] !== $row['alias'] . '-' . $row['id']) {
    header('Location: ' . nv_url_rewrite(str_replace('&amp;', '&', $page_url), true), true, 301);
    exit();
}
$canonicalUrl = getCanonicalUrl($page_url);

$catid = (int) $row['catid'];
$page_title = $row['title'];
$description = strip_tags((string) $row['hometext']);
$key_words = $row['keywords'];
nv_video_breadcrumb($catid);
$array_mod_title[] = [
    'title' => $row['title'],
    'link' => $page_url
];

if (!$global_array_cat[$catid]['allowed'] and !defined('NV_IS_MODADMIN')) {
    $nv_BotManager->setPrivate();
    $contents = nv_theme_alert($nv_Lang->getModule('no_permission_title'), $nv_Lang->getModule('no_permission'), 'warning');

    include NV_ROOTDIR . '/includes/header.php';
    echo nv_site_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}

// Trình phát
$autoplay = !empty($video_config['autoplay']);
$row['poster'] = Videos::cover($row, $module_upload, true);
$poster_url = str_starts_with($row['poster'], 'https://') ? $row['poster'] : NV_MY_DOMAIN . $row['poster'];
$row['ratio_percent'] = Videos::RATIOS[$row['ratio']] ?? 56.25;
$row['embed_url'] = $row['file_mime'] = '';
$row['file_url'] = Videos::fileUrl($row, $module_upload);
if ($row['file_url'] !== '') {
    $row['file_mime'] = Videos::FILE_TYPES[strtolower(pathinfo($row['filepath'], PATHINFO_EXTENSION))] ?? 'video/mp4';
} elseif ($row['source'] != 'upload') {
    $row['embed_url'] = nv_htmlspecialchars(Videos::embedUrl($row, $autoplay));
    // Người xem bấm nút trên ảnh bìa thì mới tải khung phát, trang mở nhanh hơn. Đã bấm nên không cần tắt tiếng
    $row['play_url'] = nv_htmlspecialchars(str_replace(['&mute=1', '&mute=true'], '', Videos::embedUrl($row, true)));
    Videos::allowEmbed($row['source']);
}
$row['likes_text'] = Videos::shortNumber((int) $row['likes']);

// Dữ liệu có cấu trúc
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'VideoObject',
    'name' => nv_unhtmlspecialchars($row['title']),
    'description' => nv_unhtmlspecialchars($description ?: $row['title']),
    'uploadDate' => date('c', $row['publtime']),
    'url' => $canonicalUrl,
    'interactionStatistic' => [
        '@type' => 'InteractionCounter',
        'interactionType' => ['@type' => 'WatchAction'],
        'userInteractionCount' => (int) $row['hitstotal']
    ]
];
if ($row['poster']) {
    $schema['thumbnailUrl'] = [$poster_url];
    $meta_property['og:image'] = $poster_url;
}
if ($row['duration'] > 0) {
    $schema['duration'] = 'PT' . intdiv((int) $row['duration'], 60) . 'M' . ($row['duration'] % 60) . 'S';
}
if ($row['file_url']) {
    $schema['contentUrl'] = NV_MY_DOMAIN . $row['file_url'];
} elseif ($row['embed_url']) {
    $schema['embedUrl'] = Videos::embedUrl($row);
}
$nv_schemas[] = $schema;
$meta_property['og:type'] = 'video.other';

// Tăng lượt xem, mỗi phiên tính một lần
if ($row['is_public']) {
    $_key = $module_data . '_' . $op . '_' . $row['id'];
    if (!$nv_Request->get_int($_key, 'session', 0)) {
        $nv_Request->set_Session($_key, NV_CURRENTTIME);
        $db->query('UPDATE ' . $table . '_rows SET hitstotal = hitstotal + 1 WHERE id = ' . (int) $row['id']);
    }
}

// Các nhóm tin chứa video
$groups = [];
$result = $db->query('SELECT t1.title, t1.alias FROM ' . $table . '_block_cat t1 INNER JOIN ' . $table . '_block t2 ON t1.bid = t2.bid WHERE t2.id = ' . (int) $row['id'] . ' ORDER BY t1.weight ASC');
while ($_row = $result->fetch()) {
    $_row['link'] = $base_url . '&amp;' . NV_OP_VARIABLE . '=' . $module_info['alias']['groups'] . '/' . $_row['alias'];
    $groups[] = $_row;
}

// Từ khóa bấm vào ra trang tìm kiếm
$tags = [];
foreach (array_filter(array_map('trim', explode(',', (string) $row['keywords']))) as $_tag) {
    $tags[] = [
        'title' => $_tag,
        'link' => $base_url . '&amp;q=' . urlencode(nv_unhtmlspecialchars($_tag))
    ];
}

// Video trước (mới hơn) và tiếp theo (cũ hơn) trong chuyên mục
$cat_where = Videos::where($global_array_cat, 't1.', $global_array_cat[$catid]['tree']);
$_time = (int) $row['publtime'];
$_id = (int) $row['id'];
$near = [
    'prev' => nv_video_list($cat_where . ' AND (t1.publtime > ' . $_time . ' OR (t1.publtime = ' . $_time . ' AND t1.id > ' . $_id . '))', 1, 0, Videos::SORTS['old'])[0] ?? [],
    'next' => nv_video_list($cat_where . ' AND (t1.publtime < ' . $_time . ' OR (t1.publtime = ' . $_time . ' AND t1.id < ' . $_id . '))', 1)[0] ?? []
];

// Video cùng chuyên mục, xem nhiều, và gợi ý từ chuyên mục khác. Không lặp lại video đã hiện
$related = $popular = $suggest = [];
if ($video_config['related_num'] > 0) {
    $related = nv_video_list($cat_where . ' AND t1.id != ' . $_id, (int) $video_config['related_num']);
    $_shown = array_merge([$_id], array_column($related, 'id'));
    $_all = Videos::where($global_array_cat, 't1.');
    $popular = nv_video_list($_all . ' AND t1.hitstotal > 0 AND t1.id NOT IN (' . implode(',', $_shown) . ')', 4, 0, Videos::SORTS['hot']);
    $_shown = array_merge($_shown, array_column($popular, 'id'));
    $suggest = nv_video_list($_all . ' AND t1.id NOT IN (' . implode(',', $_shown) . ')', 4, 0, 't1.catid = ' . $catid . ' ASC, ' . Videos::SORTS['new']);
}

// Bình luận
$content_comment = '';
$comment_num = 0;
if (isset($site_mods['comment']) and isset($module_config[$module_name]['activecomm'])) {
    define('NV_COMM_ID', $row['id']);
    define('NV_COMM_AREA', $module_info['funcs'][$op]['func_id']);
    require_once NV_ROOTDIR . '/modules/comment/comment.php';
    $content_comment = nv_comment_module($module_name, NV_COMM_AREA, NV_COMM_ID);
    if ($content_comment) {
        $stmt = $db->prepare('SELECT COUNT(*) FROM ' . NV_PREFIXLANG . '_comment WHERE module = :module AND area = :area AND id = :id AND status = 1');
        $stmt->execute([':module' => $module_name, ':area' => (string) NV_COMM_AREA, ':id' => (string) $_id]);
        $comment_num = (int) $stmt->fetchColumn();
    }
}

// Trạng thái thích, lưu, đăng ký của người đang xem
$user = [
    'action' => str_replace('&amp;', '&', $base_url),
    'login' => nv_video_login_url($page_url),
    'checkss' => '',
    'like' => false,
    'save' => false,
    'sub' => false
];
if (defined('NV_IS_USER')) {
    $user['login'] = '';
    $user['checkss'] = csrf_create('video_' . $module_name . '_' . $user_info['userid']);
    foreach ($db->query('SELECT type FROM ' . $table . '_user WHERE userid = ' . (int) $user_info['userid'] . ' AND id IN (0, ' . (int) $row['id'] . ')')->fetchAll(PDO::FETCH_COLUMN) as $_type) {
        $user[$_type] = true;
    }
}

// Kênh đăng video
$channel = [];
if (!empty($video_config['show_channel'])) {
    $channel = [
        'name' => $video_config['channel_name'] !== '' ? $video_config['channel_name'] : $global_config['site_name'],
        'image' => Videos::thumb((string) $video_config['channel_image'], $module_upload, true),
        'num' => Videos::shortNumber((int) $db->query('SELECT COUNT(*) FROM ' . $table . "_user WHERE type = 'sub' AND id = 0")->fetchColumn()),
        'videos' => Videos::shortNumber((int) $db->query('SELECT COUNT(*) FROM ' . $table . '_rows t1 WHERE ' . Videos::where($global_array_cat, 't1.'))->fetchColumn())
    ];
}

$row['share_url'] = $canonicalUrl;
$contents = nv_video_theme_detail([
    'DATA' => $row,
    'GROUPS' => $groups,
    'HOME_LINK' => $base_url,
    'TAGS' => $tags,
    'NEAR' => $near,
    'RELATED' => $related,
    'POPULAR' => $popular,
    'SUGGEST' => $suggest,
    'COMMENT' => $content_comment,
    'COMMENT_NUM' => $comment_num,
    'USER' => $user,
    'CHANNEL' => $channel
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
