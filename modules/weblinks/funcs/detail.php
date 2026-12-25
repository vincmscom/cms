<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

$sth = $db->prepare('SELECT * FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE id = :id');
$sth->bindValue(':id', $id, PDO::PARAM_INT);
$sth->execute();
$row = $sth->fetch();

// Liên kết đang ẩn chỉ quản trị module xem trước được
if (empty($row) or !isset($wl_cats[$row['catid']]) or ($row['status'] != 1 and !defined('NV_IS_MODADMIN'))) {
    nv_error404();
}

$cat = $wl_cats[$row['catid']];
$data = nv_weblinks_item($row, $wl_cats, $module_name, $module_upload);
// Đổi địa chỉ hoặc chuyên mục thì chuyển hướng về đúng địa chỉ
if ($row['catid'] != $catid or $array_op[1] !== $row['alias'] . '-' . $row['id']) {
    nv_redirect_location(nv_url_rewrite($data['link'], true));
}
$page_url = $data['link'];
$canonicalUrl = getCanonicalUrl($page_url);

$page_title = $row['title'];
$description = $row['description'] ?: nv_clean60(strip_tags($row['hometext']), 160);
$key_words = $row['keywords'];
$array_mod_title[] = ['catid' => $cat['catid'], 'title' => $cat['title'], 'link' => $cat['link']];

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => nv_unhtmlspecialchars($row['title']),
    'description' => nv_unhtmlspecialchars($description),
    'url' => $canonicalUrl,
    'datePublished' => date('c', $row['addtime']),
    'dateModified' => date('c', max($row['addtime'], $row['edittime'])),
    'about' => ['@type' => 'WebSite', 'name' => nv_unhtmlspecialchars($row['title']), 'url' => nv_unhtmlspecialchars($row['url'])]
];
if ($data['image'] !== '') {
    $meta_property['og:image'] = nv_is_url($data['image']) ? $data['image'] : NV_MY_DOMAIN . $data['image'];
    $meta_property['og:image:alt'] = $row['title'];
    $schema['primaryImageOfPage'] = $meta_property['og:image'];
}
$meta_property['og:type'] = 'article';
$nv_schemas[] = $schema;

$data['bodyhtml'] = preg_replace('/<img(?![^>]*\sloading=)/i', '<img loading="lazy"', $row['bodyhtml']);
$data['date'] = nv_date_format(1, max($row['addtime'], $row['edittime']));
$data['hitsfull'] = number_format($row['hitstotal'], 0, ',', '.');

// Lượt truy cập theo ngày
$stats = $db->query('SELECT COALESCE(SUM(IF(day = ' . (int) date('Ymd', NV_CURRENTTIME) . ', hits, 0)), 0) AS today,
    COALESCE(SUM(IF(day >= ' . (int) date('Ymd', NV_CURRENTTIME - 6 * 86400) . ', hits, 0)), 0) AS week,
    COALESCE(SUM(hits), 0) AS month
    FROM ' . nv_weblinks_table($module_data, 'stats') . ' WHERE id = ' . (int) $row['id'] . ' AND day >= ' . (int) date('Ymd', NV_CURRENTTIME - 29 * 86400))->fetch();
$data['hidden'] = $row['status'] != 1;
$data['edit_link'] = defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $row['id'] : '';

$related = [];
foreach (nv_weblinks_query($module_data, $module_name, $module_upload, ['catid' => $row['catid'], 'limit' => 6]) as $_item) {
    $_item['id'] != $id and count($related) < 5 and $related[] = $_item;
}

$report = [];
if (!empty($module_config[$module_name]['report_on']) and !$data['hidden']) {
    $captcha = nv_module_captcha($module_name);
    $report = [
        'action' => nv_weblinks_url($module_name, 'report'),
        'checkss' => csrf_create($module_name . '_report'),
        'reasons' => NV_WEBLINKS_REASONS,
        'attrs' => nv_captcha_form_attrs('fcode', $captcha)
    ];
}

$contents = nv_weblinks_tpl('detail.tpl', [
    'DATA' => $data, 'RELATED' => $related, 'REPORT' => $report, 'STATS' => array_map('intval', $stats),
    'CAT' => $cat, 'HOME' => $wl_base
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
