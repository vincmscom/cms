<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


/**
 * Nạp dữ liệu mẫu, dùng chung cho mọi ngôn ngữ. File data_xx.php khai báo trước:
 * $sample_config, $sample_cats, $sample_brands, $sample_groups, $sample_products, $sample_coupons
 */
if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$sample_table = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

// Chép ảnh mẫu vào thư mục uploads/<module>/products
$sample_dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload;
is_dir($sample_dir) || nv_mkdir(NV_UPLOADS_REAL_DIR, $module_upload);
is_dir($sample_dir . '/products') || nv_mkdir($sample_dir, 'products');
foreach (glob(__DIR__ . '/*.jpg') as $sample_file) {
    @copy($sample_file, $sample_dir . '/products/' . basename($sample_file));
}
try {
    $db->prepare('INSERT INTO ' . NV_UPLOAD_GLOBALTABLE . '_dir (dirname, time) VALUES (:dirname, 0)')->execute([':dirname' => NV_UPLOADS_DIR . '/' . $module_upload . '/products']);
} catch (Throwable $e) {
    // Thư mục đã được khai báo
}

$stmt = $db->prepare('REPLACE INTO ' . $sample_table . '_config (config_name, config_value) VALUES (:name, :value)');
foreach ($sample_config as $name => $value) {
    $stmt->execute([':name' => $name, ':value' => $value]);
}

$sample_ids = ['cat' => [], 'brand' => [], 'group' => []];
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_cats (parentid, title, alias, icon, image, description, keywords, weight, status, add_time) VALUES (0, :title, :alias, :icon, \'\', :descr, \'\', :w, 1, ' . NV_CURRENTTIME . ')');
foreach ($sample_cats as $i => [$key, $title, $icon, $descr]) {
    $stmt->execute([':title' => $title, ':alias' => strtolower(change_alias($title)), ':icon' => $icon, ':descr' => $descr, ':w' => $i + 1]);
    $sample_ids['cat'][$key] = (int) $db->lastInsertId();
}
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_brands (title, alias, logo, weight, status) VALUES (:title, :alias, \'\', :w, 1)');
foreach ($sample_brands as $i => [$key, $title]) {
    $stmt->execute([':title' => $title, ':alias' => strtolower(change_alias($title)), ':w' => $i + 1]);
    $sample_ids['brand'][$key] = (int) $db->lastInsertId();
}
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_groups (title, alias, description, weight, status) VALUES (:title, :alias, :descr, :w, 1)');
foreach ($sample_groups as $i => [$key, $title, $descr]) {
    $stmt->execute([':title' => $title, ':alias' => strtolower(change_alias($title)), ':descr' => $descr, ':w' => $i + 1]);
    $sample_ids['group'][$key] = (int) $db->lastInsertId();
}

$stmt_p = $db->prepare('INSERT INTO ' . $sample_table . '_products (catid, brandid, title, alias, sku, unit, image, gallery, hometext, highlights, bodyhtml, specs, warranty, price, price_old, track_stock, stock, opt1_name, opt2_name, min_qty, group_ids, weight, status, add_time, edit_time)
    VALUES (:catid, :brandid, :title, :alias, :sku, :unit, :image, :gallery, :hometext, :highlights, :bodyhtml, :specs, :warranty, :price, :price_old, 1, :stock, :opt1, :opt2, :min_qty, :groups, :w, 1, :t1, :t2)');
$stmt_v = $db->prepare('INSERT INTO ' . $sample_table . '_variants (product_id, opt1, opt2, sku, price_add, stock, image, weight, status) VALUES (:pid, :o1, :o2, :sku, :add, :stock, \'\', :w, 1)');
$stmt_a = $db->prepare('INSERT INTO ' . $sample_table . '_addons (product_id, grp, title, price, is_default, weight) VALUES (:pid, :grp, :title, :price, :def, :w)');
foreach ($sample_products as $i => $p) {
    $groups = array_map(fn ($k) => $sample_ids['group'][$k], $p['groups'] ?? []);
    $stmt_p->execute([
        ':catid' => $sample_ids['cat'][$p['cat']], ':brandid' => $sample_ids['brand'][$p['brand']] ?? 0, ':title' => $p['title'], ':alias' => strtolower(change_alias($p['title'])),
        ':sku' => $p['sku'], ':unit' => $p['unit'] ?? '', ':image' => 'products/' . $p['image'], ':gallery' => json_encode(array_map(fn ($f) => 'products/' . $f, $p['gallery'] ?? [])),
        ':hometext' => $p['hometext'] ?? '', ':highlights' => $p['highlights'] ?? '', ':bodyhtml' => $p['body'] ?? '<p>' . ($p['hometext'] ?? '') . '</p><p>Đây là mô tả mẫu, hãy sửa trong trang quản trị.</p>',
        ':specs' => $p['specs'] ?? '', ':warranty' => $_warranty, ':price' => $p['price'], ':price_old' => $p['price_old'] ?? 0, ':stock' => $p['stock'] ?? 0,
        ':opt1' => $p['opt1'] ?? '', ':opt2' => $p['opt2'] ?? '', ':min_qty' => $p['min_qty'] ?? 1, ':groups' => $groups ? ',' . implode(',', $groups) . ',' : '', ':w' => $i + 1,
        ':t1' => NV_CURRENTTIME - (count($sample_products) - $i) * 3600, ':t2' => NV_CURRENTTIME - (count($sample_products) - $i) * 3600
    ]);
    $pid = (int) $db->lastInsertId();
    foreach ($p['variants'] ?? [] as $w => [$o1, $o2, $add, $stock, $sku]) {
        $stmt_v->execute([':pid' => $pid, ':o1' => $o1, ':o2' => $o2, ':sku' => $sku, ':add' => $add, ':stock' => $stock, ':w' => $w + 1]);
    }
    foreach ($p['addons'] ?? [] as $w => [$grp, $title, $price, $def]) {
        $stmt_a->execute([':pid' => $pid, ':grp' => $grp, ':title' => $title, ':price' => $price, ':def' => $def, ':w' => $w + 1]);
    }
}

$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_coupons (code, title, type, value, min_order, max_discount, start_time, end_time, max_uses, used, per_user, status, add_time) VALUES (:code, :title, :type, :value, :min, 0, 0, 0, 0, 0, 0, 1, ' . NV_CURRENTTIME . ')');
foreach ($sample_coupons as [$code, $title, $type, $value, $min]) {
    $stmt->execute([':code' => $code, ':title' => $title, ':type' => $type, ':value' => $value, ':min' => $min]);
}
