<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

$sth = $db->prepare('SELECT r.*, c.bodyhtml FROM ' . nv_download_table($module_data, 'rows') . ' r INNER JOIN ' . nv_download_table($module_data, 'content') . ' c ON c.id = r.id WHERE r.id = :id');
$sth->bindValue(':id', $id, PDO::PARAM_INT);
$sth->execute();
$row = $sth->fetch();

$published = (!empty($row) and $row['status'] == 1);
// Bản nháp chỉ quản trị module xem trước được
if (empty($row) or !isset($dl_cats[$row['catid']]) or (!$published and !defined('NV_IS_MODADMIN'))) {
    nv_error404();
}

$cat = $dl_cats[$row['catid']];
$link = $cat['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'];
// Đổi địa chỉ hoặc chuyên mục thì chuyển hướng về đúng địa chỉ
if ($row['catid'] != $catid or $array_op[1] !== $row['alias'] . '-' . $row['id']) {
    nv_redirect_location(nv_url_rewrite($link, true));
}
$page_url = $link;
$canonicalUrl = getCanonicalUrl($link);

$page_title = $row['title'] . ($row['version'] !== '' ? ' ' . $row['version'] : '');
$description = $row['description'] ?: strip_tags($row['hometext']);
$key_words = $row['keywords'];
$path = [];
for ($_id = $row['catid']; isset($dl_cats[$_id]) and count($path) < 5; $_id = $dl_cats[$_id]['parentid']) {
    array_unshift($path, ['catid' => $_id, 'title' => $dl_cats[$_id]['title'], 'link' => $dl_cats[$_id]['link']]);
}
foreach ($path as $_p) {
    $array_mod_title[] = $_p;
}

$can_download = nv_user_in_groups($row['groups_download']);

$sth = $db->prepare('SELECT fid, title, is_link, size, hits, ext FROM ' . nv_download_table($module_data, 'files') . ' WHERE id = :id ORDER BY weight ASC, fid ASC');
$sth->execute([':id' => $id]);
$files = [];
$total_size = 0;
while ($file = $sth->fetch()) {
    $total_size += $file['size'];
    $file['size_text'] = nv_download_size($file['size']);
    $file['link'] = $can_download ? $dl_base . 'getfile/' . $file['fid'] : '';
    $file['fmt'] = nv_download_fmt($file['ext']);
    $file['preview'] = ($can_download and !$file['is_link'] and isset(NV_DOWNLOAD_PREVIEW[$file['ext']])) ? $dl_base . 'getfile/' . $file['fid'] . '/preview' : '';
    $files[] = $file;
}

if ($published and empty($nv_Request->get_int($module_data . '_view_' . $id, 'session'))) {
    $nv_Request->set_Session($module_data . '_view_' . $id, NV_CURRENTTIME);
    $db->query('UPDATE ' . nv_download_table($module_data, 'rows') . ' SET hitsview = hitsview + 1 WHERE id = ' . $id);
    ++$row['hitsview'];
}

$image = nv_download_image($module_upload, $row['image'], 'l');
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => nv_unhtmlspecialchars($row['title']),
    'description' => nv_unhtmlspecialchars($description),
    'url' => $canonicalUrl,
    'applicationCategory' => nv_unhtmlspecialchars($cat['title']),
    'datePublished' => date('c', $row['addtime']),
    'dateModified' => date('c', max($row['edittime'], $row['addtime'])),
    'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'VND']
];
$row['version'] !== '' and $schema['softwareVersion'] = nv_unhtmlspecialchars($row['version']);
$row['requirements'] !== '' and $schema['operatingSystem'] = nv_unhtmlspecialchars($row['requirements']);
$row['author'] !== '' and $schema['author'] = ['@type' => 'Organization', 'name' => nv_unhtmlspecialchars($row['author'])];
$total_size and $schema['fileSize'] = nv_download_size($total_size);
if ($image !== '') {
    $meta_property['og:image'] = NV_MY_DOMAIN . $image;
    $meta_property['og:image:alt'] = $row['imagealt'] ?: $row['title'];
    $schema['image'] = $meta_property['og:image'];
}
if ($row['rating_num']) {
    $schema['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => round($row['rating_total'] / $row['rating_num'], 1), 'ratingCount' => (int) $row['rating_num'], 'bestRating' => 5, 'worstRating' => 1];
}
$meta_property['og:type'] = 'article';
$nv_schemas[] = $schema;

$row['bodyhtml'] = preg_replace('/<img(?![^>]*\sloading=)/i', '<img loading="lazy"', $row['bodyhtml']);
$row['image'] = $image;
$row['imagealt'] = $row['imagealt'] ?: $row['title'];
$row['date'] = nv_date_format(1, max($row['addtime'], $row['edittime']));
$row['cat_title'] = $cat['title'];
$row['cat_link'] = $cat['link'];
$row['score'] = $row['rating_num'] ? number_format($row['rating_total'] / $row['rating_num'], 1) : '';
$row['stars'] = $row['rating_num'] ? (int) round($row['rating_total'] / $row['rating_num']) : 0;
$row['size_text'] = nv_download_size($total_size);
$row['ext'] = $files[0]['ext'] ?? '';
$row['fmt'] = nv_download_fmt($row['ext']);
$row['hits_text'] = number_format($row['hitsdown'], 0, ',', '.');
$row['draft'] = !$published;
$row['edit_link'] = defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $row['id'] : '';

$sth = $db->prepare('SELECT g.title, g.alias FROM ' . nv_download_table($module_data, 'groups') . ' g INNER JOIN ' . nv_download_table($module_data, 'group_rows') . ' x ON x.gid = g.gid WHERE x.id = :id AND g.status = 1 ORDER BY g.weight');
$sth->execute([':id' => $id]);
$groups = [];
while ($g = $sth->fetch()) {
    $groups[] = ['title' => $g['title'], 'link' => $dl_base . 'groups/' . $g['alias']];
}

$related = nv_download_query($module_data, $module_name, $module_upload, ['catid' => $row['catid'], 'exclude' => $id, 'limit' => 3]);

$contents = nv_download_tpl('detail.tpl', [
    'DATA' => $row,
    'FILES' => $files,
    'CAN_DOWNLOAD' => $can_download,
    'IS_USER' => defined('NV_IS_USER'),
    'LOGIN_URL' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=users&amp;' . NV_OP_VARIABLE . '=login&amp;nv_redirect=' . nv_redirect_encrypt(nv_url_rewrite($link, true)),
    'GROUPS' => $groups,
    'RELATED' => $related,
    'SIDEBAR' => nv_download_sidebar(['search', 'category', 'popular', 'support'], ['catid' => $row['catid']]),
    'SHARE_URL' => NV_MY_DOMAIN . nv_url_rewrite(str_replace('&amp;', '&', $link), true),
    'REPORT' => [
        'action' => $dl_base . 'report',
        'checkss' => csrf_create($module_name . '_report'),
        'id' => $id,
        'reasons' => NV_DOWNLOAD_REASONS,
        'captcha' => NV_BASE_SITEURL . 'sload.php?scaptcha=captcha&t=' . NV_CURRENTTIME,
        'length' => NV_GFX_NUM
    ]
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
