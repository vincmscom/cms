<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

// Truy vấn 1: bài viết và nội dung
$sth = $db->prepare('SELECT r.*, c.bodyhtml FROM ' . nv_news_table($module_data, 'rows') . ' r INNER JOIN ' . nv_news_table($module_data, 'content') . ' c ON c.id = r.id WHERE r.id = :id');
$sth->bindValue(':id', $id, PDO::PARAM_INT);
$sth->execute();
$row = $sth->fetch();

$published = (!empty($row) and $row['status'] == 1 and $row['publtime'] <= NV_CURRENTTIME);
// Bản nháp chỉ quản trị module xem trước được
if (empty($row) or !isset($news_cats[$row['catid']]) or (!$published and !defined('NV_IS_MODADMIN'))) {
    nv_error404();
}

$cat = $news_cats[$row['catid']];
$rating = !empty($module_config[$module_name]['rating']);
$rate_key = $module_name . '_rate_' . $id;

// Khách chấm sao (AJAX): mỗi người một lần cho mỗi bài
if ($rating and $published and $nv_Request->isset_request('rate', 'post')) {
    $score = $nv_Request->get_int('rate', 'post', 0);
    if (!defined('NV_IS_AJAX') or $score < 1 or $score > 5 or !csrf_check($nv_Request->get_string('checkss', 'post'), $rate_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('rate_error')]);
    }
    // Không lưu địa chỉ IP, chỉ lưu mã băm
    $voter = hash_hmac('sha256', defined('NV_IS_USER') ? 'u' . $user_info['userid'] : 'ip' . NV_CLIENT_IP, $global_config['sitekey']);
    $sth = $db->prepare('INSERT IGNORE INTO ' . nv_news_table($module_data, 'ratings') . ' (id, voter, score, addtime) VALUES (?, ?, ?, ?)');
    $sth->execute([$id, $voter, $score, NV_CURRENTTIME]);
    $added = $sth->rowCount() > 0;
    if ($added) {
        $db->query('UPDATE ' . nv_news_table($module_data, 'rows') . ' SET ratesum = ratesum + ' . $score . ', ratenum = ratenum + 1 WHERE id = ' . $id);
    }
    $now = $db->query('SELECT ratesum, ratenum FROM ' . nv_news_table($module_data, 'rows') . ' WHERE id = ' . $id)->fetch();
    nv_jsonOutput(['status' => $added ? 'success' : 'error', 'mess' => $nv_Lang->getModule($added ? 'rate_thanks' : 'rate_done'), 'average' => $now['ratenum'] ? round($now['ratesum'] / $now['ratenum'], 1) : 0, 'total' => (int) $now['ratenum']]);
}
$link = $cat['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'];
// Đổi địa chỉ hoặc chuyên mục thì chuyển hướng về đúng địa chỉ
if ($row['catid'] != $catid or $array_op[1] !== $row['alias'] . '-' . $row['id']) {
    nv_redirect_location(nv_url_rewrite($link, true));
}
$page_url = $link;
$canonicalUrl = getCanonicalUrl($link);

$page_title = $row['title'];
$description = $row['description'] ?: strip_tags($row['hometext']);
$key_words = $row['keywords'];
$chain = [$cat];
for ($_p = $cat['parentid'], $_i = 0; isset($news_cats[$_p]) and $_i < 5; $_p = $news_cats[$_p]['parentid'], ++$_i) {
    array_unshift($chain, $news_cats[$_p]);
}
foreach ($chain as $_c) {
    $array_mod_title[] = ['catid' => $_c['catid'], 'title' => $_c['title'], 'link' => $_c['link']];
}

$image = nv_news_image($module_upload, $row['image'], 'l');
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'NewsArticle',
    'headline' => $row['title'],
    'description' => $description,
    'mainEntityOfPage' => $canonicalUrl,
    'datePublished' => date('c', $row['publtime']),
    'dateModified' => date('c', max($row['edittime'], $row['publtime'])),
    'author' => ['@type' => 'Organization', 'name' => $global_config['site_name'], 'url' => NV_MY_DOMAIN],
    'publisher' => ['@type' => 'Organization', 'name' => $global_config['site_name']]
];
if ($image !== '') {
    $meta_property['og:image'] = nv_is_url($image) ? $image : NV_MY_DOMAIN . $image;
    $meta_property['og:image:alt'] = $row['imagealt'] ?: $row['title'];
    $schema['image'] = $meta_property['og:image'];
}
$meta_property['og:type'] = 'article';
$nv_schemas[] = $schema;

// Ảnh trong bài tải khi cuộn tới
$row['bodyhtml'] = preg_replace('/<img(?![^>]*\sloading=)/i', '<img loading="lazy"', $row['bodyhtml']);
$row['image'] = $image;
$row['imagealt'] = $row['imagealt'] ?: $row['title'];
$row['date'] = nv_datetime_format($row['publtime'], 1, 0);
$row['edit_link'] = defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $row['id'] : '';
$row['draft'] = !$published;
$row['views'] = number_format((int) $row['hitstotal'], 0, ',', '.');
$row['cat_title'] = $cat['title'];
$row['cat_link'] = $cat['link'];

// Tác giả: chỉ dùng họ tên, không lộ tên đăng nhập
$row['author'] = '';
if ($news_display['author'] and $row['admin_id']) {
    $sth = $db->prepare('SELECT first_name, last_name FROM ' . NV_USERS_GLOBALTABLE . ' WHERE userid = ?');
    $sth->execute([$row['admin_id']]);
    $user = $sth->fetch();
    $user and $row['author'] = trim(nv_show_name_user($user['first_name'], $user['last_name']));
}

// Truy vấn 2: nhóm tin của bài
$sth = $db->prepare('SELECT g.title, g.alias FROM ' . nv_news_table($module_data, 'groups') . ' g INNER JOIN ' . nv_news_table($module_data, 'group_rows') . ' x ON x.gid = g.gid WHERE x.id = :id AND g.status = 1 ORDER BY g.weight');
$sth->execute([':id' => $id]);
$groups = [];
while ($g = $sth->fetch()) {
    $groups[] = ['title' => $g['title'], 'link' => $news_base . '&amp;' . NV_OP_VARIABLE . '=groups/' . $g['alias']];
}

$tags = [];
foreach (nv_news_tags($row['keywords']) as $_alias => $_title) {
    $tags[] = ['title' => $_title, 'link' => $news_base . '&amp;' . NV_OP_VARIABLE . '=tag/' . $_alias];
}

// Bài cùng chuyên mục
$sth = $db->prepare('SELECT id, catid, title, alias, hometext, image, imagealt, publtime, hitstotal FROM ' . nv_news_table($module_data, 'rows') . ' WHERE catid = :catid AND status = 1 AND publtime <= ' . NV_CURRENTTIME . ' AND id != :id ORDER BY publtime DESC, id DESC LIMIT 6');
$sth->bindValue(':catid', $row['catid'], PDO::PARAM_INT);
$sth->bindValue(':id', $id, PDO::PARAM_INT);
$sth->execute();
$related = [];
while ($r = $sth->fetch()) {
    $related[] = nv_news_item($r);
}

$comment = '';
if ($published and isset($site_mods['comment']) and !empty($module_config[$module_name]['activecomm'])) {
    define('NV_COMM_ID', $id);
    define('NV_COMM_AREA', $module_info['funcs'][$op]['func_id']);
    require_once NV_ROOTDIR . '/modules/comment/comment.php';
    $comment = nv_comment_module($module_name, NV_COMM_AREA, NV_COMM_ID);
}

if ($published and empty($nv_Request->get_int($module_data . '_view_' . $id, 'session'))) {
    $nv_Request->set_Session($module_data . '_view_' . $id, NV_CURRENTTIME);
    nv_news_hit($module_data, $id);
}

$rate = [];
if ($rating and $published) {
    $total = (int) ($row['ratenum'] ?? 0);
    $rate = ['average' => $total ? round($row['ratesum'] / $total, 1) : 0, 'total' => $total, 'checkss' => csrf_create($rate_key), 'url' => nv_url_rewrite($link, true)];
}

$contents = nv_news_tpl('detail.tpl', ['RATE' => $rate, 'DATA' => $row, 'GROUPS' => $groups, 'TAGS' => $tags, 'RELATED' => $related, 'COMMENT' => $comment]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
