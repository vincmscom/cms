<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Shop;

$page_title = $nv_Lang->getModule('products');
$t = $vs_table;
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=products';
$cats = Shop::cats($module_name);
$brands = $db->query('SELECT id, title FROM ' . $t . '_brands ORDER BY weight ASC')->fetchAll(PDO::FETCH_KEY_PAIR);
$groups = Shop::groups($module_name, true);

// Thao tác nhanh trên danh sách
$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '' and $action !== 'save') {
    $pid = $nv_Request->get_absint('id', 'post', 0);
    if (!vs_admin_check_csrf() or !$pid) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    if ($action == 'delete') {
        $db->query('DELETE FROM ' . $t . '_products WHERE id = ' . $pid);
        $db->query('DELETE FROM ' . $t . '_variants WHERE product_id = ' . $pid);
        $db->query('DELETE FROM ' . $t . '_addons WHERE product_id = ' . $pid);
        $db->query('DELETE FROM ' . $t . '_cart WHERE product_id = ' . $pid);
        $db->query('DELETE FROM ' . $t . '_reviews WHERE product_id = ' . $pid);
        $db->query('DELETE FROM ' . $t . '_wishlist WHERE product_id = ' . $pid);
    } elseif ($action == 'status') {
        $db->query('UPDATE ' . $t . '_products SET status = 1 - status WHERE id = ' . $pid);
    } elseif ($action == 'copy') {
        $row = $db->query('SELECT * FROM ' . $t . '_products WHERE id = ' . $pid)->fetch();
        if ($row) {
            unset($row['id']);
            $row['title'] .= ' (bản sao)';
            $row['alias'] = vs_admin_alias($t . '_products', $row['title']);
            $row['status'] = 0;
            $row['sold'] = $row['views'] = $row['rating_sum'] = $row['rating_count'] = 0;
            $row['add_time'] = $row['edit_time'] = NV_CURRENTTIME;
            $cols = array_keys($row);
            $stmt = $db->prepare('INSERT INTO ' . $t . '_products (' . implode(',', $cols) . ') VALUES (:' . implode(',:', $cols) . ')');
            $stmt->execute(array_combine(array_map(fn ($c) => ':' . $c, $cols), array_values($row)));
            $new = (int) $db->lastInsertId();
            $db->query('INSERT INTO ' . $t . '_variants (product_id, opt1, opt2, sku, price_add, stock, image, weight, status) SELECT ' . $new . ', opt1, opt2, sku, price_add, stock, image, weight, status FROM ' . $t . '_variants WHERE product_id = ' . $pid);
            $db->query('INSERT INTO ' . $t . '_addons (product_id, grp, title, price, is_default, weight) SELECT ' . $new . ', grp, title, price, is_default, weight FROM ' . $t . '_addons WHERE product_id = ' . $pid);
            $nv_Cache->delMod($module_name);
            vs_admin_redirect($self . '&id=' . $new, $nv_Lang->getModule('copied'));
        }
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_product_' . $action, 'ID: ' . $pid, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    vs_admin_redirect($self, $nv_Lang->getGlobal('save_success'));
}

$id = $nv_Request->get_absint('id', 'get,post', 0);
$is_form = ($id || $nv_Request->isset_request('add', 'get') || $action == 'save');

if ($is_form) {
    $item = $id ? $db->query('SELECT * FROM ' . $t . '_products WHERE id = ' . $id)->fetch() : [];
    if ($id and empty($item)) {
        nv_redirect_location($self);
    }
    empty($item) && $item = [
        'id' => 0, 'catid' => (int) array_key_first($cats), 'brandid' => 0, 'title' => '', 'alias' => '', 'sku' => '', 'unit' => '', 'image' => '', 'gallery' => '[]',
        'hometext' => '', 'highlights' => '', 'bodyhtml' => '', 'specs' => '', 'warranty' => '', 'price' => 0, 'price_old' => 0, 'track_stock' => 1, 'stock' => 0,
        'opt1_name' => '', 'opt2_name' => '', 'min_qty' => 1, 'group_ids' => '', 'no_group_discount' => 0, 'weight_gram' => 0, 'keywords' => '', 'status' => 1
    ];
    $variants = $id ? $db->query('SELECT * FROM ' . $t . '_variants WHERE product_id = ' . $id . ' ORDER BY weight ASC, id ASC')->fetchAll() : [];
    $addons = $id ? $db->query('SELECT * FROM ' . $t . '_addons WHERE product_id = ' . $id . ' ORDER BY weight ASC, id ASC')->fetchAll() : [];
    $error = '';

    if ($action == 'save') {
        $item['title'] = nv_substr($nv_Request->get_title('title', 'post', ''), 0, 250);
        $item['alias'] = $nv_Request->get_title('alias', 'post', '');
        $item['catid'] = $nv_Request->get_absint('catid', 'post', 0);
        $item['brandid'] = $nv_Request->get_absint('brandid', 'post', 0);
        $item['sku'] = nv_substr($nv_Request->get_title('sku', 'post', ''), 0, 50);
        $item['unit'] = nv_substr($nv_Request->get_title('unit', 'post', ''), 0, 30);
        $item['image'] = vs_admin_upload_path($nv_Request->get_title('image', 'post', ''));
        $gallery = array_values(array_filter(array_map('vs_admin_upload_path', $nv_Request->get_typed_array('gallery', 'post', 'title', []))));
        $item['gallery'] = json_encode(array_slice($gallery, 0, 12));
        $item['hometext'] = nv_substr($nv_Request->get_title('hometext', 'post', ''), 0, 500);
        $item['highlights'] = nv_substr($nv_Request->get_textarea('highlights', '', ''), 0, 2000);
        $item['specs'] = nv_substr($nv_Request->get_textarea('specs', '', ''), 0, 5000);
        $item['bodyhtml'] = $nv_Request->get_editor('bodyhtml', '', NV_ALLOWED_HTML_TAGS);
        $item['warranty'] = $nv_Request->get_editor('warranty', '', NV_ALLOWED_HTML_TAGS);
        $item['price'] = vs_admin_money('price');
        $item['price_old'] = vs_admin_money('price_old');
        $item['track_stock'] = $nv_Request->get_int('track_stock', 'post', 0) ? 1 : 0;
        $item['stock'] = max(0, $nv_Request->get_int('stock', 'post', 0));
        $item['opt1_name'] = nv_substr($nv_Request->get_title('opt1_name', 'post', ''), 0, 60);
        $item['opt2_name'] = nv_substr($nv_Request->get_title('opt2_name', 'post', ''), 0, 60);
        $item['min_qty'] = max(1, min(9999, $nv_Request->get_int('min_qty', 'post', 1)));
        $gids = array_values(array_filter(array_map('intval', $nv_Request->get_typed_array('group_ids', 'post', 'int', [])), fn ($g) => isset($groups[$g])));
        $item['group_ids'] = $gids ? ',' . implode(',', $gids) . ',' : '';
        $item['no_group_discount'] = $nv_Request->get_int('no_group_discount', 'post', 0) ? 1 : 0;
        $item['weight_gram'] = max(0, $nv_Request->get_int('weight_gram', 'post', 0));
        $item['keywords'] = nv_substr($nv_Request->get_title('keywords', 'post', ''), 0, 255);
        $item['status'] = $nv_Request->get_int('status', 'post', 0) ? 1 : 0;

        // Phiên bản
        $v_ids = $nv_Request->get_typed_array('v_id', 'post', 'int', []);
        $v_o1 = $nv_Request->get_typed_array('v_opt1', 'post', 'title', []);
        $v_o2 = $nv_Request->get_typed_array('v_opt2', 'post', 'title', []);
        $v_sku = $nv_Request->get_typed_array('v_sku', 'post', 'title', []);
        $v_add = $nv_Request->get_typed_array('v_add', 'post', 'title', []);
        $v_stock = $nv_Request->get_typed_array('v_stock', 'post', 'int', []);
        $v_img = $nv_Request->get_typed_array('v_image', 'post', 'title', []);
        $new_variants = [];
        $seen = [];
        foreach ($v_o1 as $i => $o1) {
            $o1 = nv_substr(trim($o1), 0, 100);
            $o2 = nv_substr(trim($v_o2[$i] ?? ''), 0, 100);
            if ($o1 === '' and $o2 === '') {
                continue;
            }
            $key = $o1 . '|' . $o2;
            if (isset($seen[$key])) {
                $error = $nv_Lang->getModule('err_variant_dup', $o1 . ($o2 !== '' ? ' / ' . $o2 : ''));
            }
            $seen[$key] = true;
            $add = trim($v_add[$i] ?? '0');
            $new_variants[] = [
                'id' => (int) ($v_ids[$i] ?? 0), 'opt1' => $o1, 'opt2' => $o2, 'sku' => nv_substr($v_sku[$i] ?? '', 0, 50),
                'price_add' => (str_starts_with($add, '-') ? -1 : 1) * (int) preg_replace('/[^0-9]/', '', $add), 'stock' => max(0, (int) ($v_stock[$i] ?? 0)),
                'image' => vs_admin_upload_path($v_img[$i] ?? '')
            ];
        }
        if ($new_variants) {
            $has1 = count(array_filter($new_variants, fn ($v) => $v['opt1'] !== ''));
            $has2 = count(array_filter($new_variants, fn ($v) => $v['opt2'] !== ''));
            $has1 && $item['opt1_name'] === '' && $item['opt1_name'] = 'Phiên bản';
            $has2 && $item['opt2_name'] === '' && $item['opt2_name'] = 'Màu sắc';
            !$has1 && $item['opt1_name'] = '';
            !$has2 && $item['opt2_name'] = '';
            foreach ($new_variants as $v) {
                $v['price_add'] + $item['price'] < 0 && $error = $nv_Lang->getModule('err_variant_price');
            }
        } else {
            $item['opt1_name'] = $item['opt2_name'] = '';
        }
        // Lựa chọn thêm
        $a_ids = $nv_Request->get_typed_array('a_id', 'post', 'int', []);
        $a_grp = $nv_Request->get_typed_array('a_grp', 'post', 'title', []);
        $a_title = $nv_Request->get_typed_array('a_title', 'post', 'title', []);
        $a_price = $nv_Request->get_typed_array('a_price', 'post', 'title', []);
        $a_def = array_map('intval', $nv_Request->get_typed_array('a_default', 'post', 'int', []));
        $new_addons = [];
        foreach ($a_title as $i => $title) {
            $title = nv_substr(trim($title), 0, 150);
            $grp = nv_substr(trim($a_grp[$i] ?? ''), 0, 100);
            if ($title === '' or $grp === '') {
                continue;
            }
            $new_addons[] = ['id' => (int) ($a_ids[$i] ?? 0), 'grp' => $grp, 'title' => $title, 'price' => (int) preg_replace('/[^0-9]/', '', $a_price[$i] ?? '0'), 'is_default' => in_array((int) $i, $a_def, true) ? 1 : 0];
        }

        if ($item['title'] === '') {
            $error = $nv_Lang->getModule('err_title');
        } elseif (!isset($cats[$item['catid']])) {
            $error = $nv_Lang->getModule('err_cat');
        } elseif ($item['price'] <= 0 and empty($new_variants)) {
            $error = $nv_Lang->getModule('err_price');
        }
        if ($error === '') {
            $item['alias'] = vs_admin_alias($t . '_products', $item['title'], $id, $item['alias']);
            $item['edit_time'] = NV_CURRENTTIME;
            $cols = ['catid', 'brandid', 'title', 'alias', 'sku', 'unit', 'image', 'gallery', 'hometext', 'highlights', 'bodyhtml', 'specs', 'warranty', 'price', 'price_old', 'track_stock', 'stock', 'opt1_name', 'opt2_name', 'min_qty', 'group_ids', 'no_group_discount', 'weight_gram', 'keywords', 'status', 'edit_time'];
            $vals = [];
            foreach ($cols as $c) {
                $vals[':' . $c] = $item[$c];
            }
            if ($id) {
                $stmt = $db->prepare('UPDATE ' . $t . '_products SET ' . implode(', ', array_map(fn ($c) => $c . ' = :' . $c, $cols)) . ' WHERE id = ' . $id);
                $stmt->execute($vals);
            } else {
                $cols[] = 'add_time';
                $vals[':add_time'] = NV_CURRENTTIME;
                $cols[] = 'weight';
                $vals[':weight'] = (int) $db->query('SELECT COALESCE(MAX(weight), 0) + 1 FROM ' . $t . '_products')->fetchColumn();
                $stmt = $db->prepare('INSERT INTO ' . $t . '_products (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')');
                $stmt->execute($vals);
                $id = (int) $db->lastInsertId();
            }
            // Lưu phiên bản: sửa dòng cũ, thêm dòng mới, xóa dòng bỏ đi
            $keep = [];
            foreach ($new_variants as $w => $v) {
                $params = [':o1' => $v['opt1'], ':o2' => $v['opt2'], ':sku' => $v['sku'], ':add' => $v['price_add'], ':stock' => $v['stock'], ':img' => $v['image'], ':w' => $w + 1];
                if ($v['id'] and $db->query('SELECT COUNT(*) FROM ' . $t . '_variants WHERE id = ' . $v['id'] . ' AND product_id = ' . $id)->fetchColumn()) {
                    $db->prepare('UPDATE ' . $t . '_variants SET opt1 = :o1, opt2 = :o2, sku = :sku, price_add = :add, stock = :stock, image = :img, weight = :w, status = 1 WHERE id = ' . $v['id'])->execute($params);
                    $keep[] = $v['id'];
                } else {
                    $db->prepare('INSERT INTO ' . $t . '_variants (product_id, opt1, opt2, sku, price_add, stock, image, weight, status) VALUES (' . $id . ', :o1, :o2, :sku, :add, :stock, :img, :w, 1)')->execute($params);
                    $keep[] = (int) $db->lastInsertId();
                }
            }
            $db->query('DELETE FROM ' . $t . '_variants WHERE product_id = ' . $id . ($keep ? ' AND id NOT IN (' . implode(',', $keep) . ')' : ''));
            $keep = [];
            foreach ($new_addons as $w => $a) {
                $params = [':grp' => $a['grp'], ':title' => $a['title'], ':price' => $a['price'], ':def' => $a['is_default'], ':w' => $w + 1];
                if ($a['id'] and $db->query('SELECT COUNT(*) FROM ' . $t . '_addons WHERE id = ' . $a['id'] . ' AND product_id = ' . $id)->fetchColumn()) {
                    $db->prepare('UPDATE ' . $t . '_addons SET grp = :grp, title = :title, price = :price, is_default = :def, weight = :w WHERE id = ' . $a['id'])->execute($params);
                    $keep[] = $a['id'];
                } else {
                    $db->prepare('INSERT INTO ' . $t . '_addons (product_id, grp, title, price, is_default, weight) VALUES (' . $id . ', :grp, :title, :price, :def, :w)')->execute($params);
                    $keep[] = (int) $db->lastInsertId();
                }
            }
            $db->query('DELETE FROM ' . $t . '_addons WHERE product_id = ' . $id . ($keep ? ' AND id NOT IN (' . implode(',', $keep) . ')' : ''));
            nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_product_save', $item['title'], $admin_info['userid']);
            $nv_Cache->delMod($module_name);
            vs_admin_redirect($self . ($nv_Request->get_int('stay', 'post', 0) ? '&id=' . $id : ''), $nv_Lang->getGlobal('save_success'));
        }
        // Giữ lại phiên bản, lựa chọn vừa nhập khi có lỗi
        $variants = $new_variants;
        $addons = $new_addons;
    }

    $item['gallery_list'] = array_map(fn ($p) => Shop::imageUrl($module_name, $p), array_values(array_filter((array) json_decode((string) $item['gallery'], true), 'is_string')));
    $item['image_url'] = $item['image'] !== '' ? Shop::imageUrl($module_name, $item['image']) : '';
    foreach ($variants as $i => $v) {
        $variants[$i]['image_url'] = $v['image'] !== '' ? Shop::imageUrl($module_name, $v['image']) : '';
    }
    $editor = function (string $name, string $value, string $height) use ($vs_upload) {
        if (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) {
            return nv_aleditor($name, '100%', $height, $value, '', $vs_upload . '/products', $vs_upload . '/products');
        }

        return '<textarea class="form-control" name="' . $name . '" rows="8">' . nv_htmlspecialchars(nv_editor_br2nl($value)) . '</textarea>';
    };
    if (defined('NV_EDITOR')) {
        require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
    }

    $page_title = $item['id'] ? $nv_Lang->getModule('product_edit') : $nv_Lang->getModule('product_add');
    $tpl = vs_admin_tpl('product.tpl');
    $tpl->assign('ITEM', $item);
    $tpl->assign('VARIANTS', $variants);
    $tpl->assign('ADDONS', $addons);
    $tpl->assign('CATS', $cats);
    $tpl->assign('BRANDS', $brands);
    $tpl->assign('GROUPS', $groups);
    $tpl->assign('ITEM_GROUPS', array_map('intval', array_filter(explode(',', (string) $item['group_ids']))));
    $tpl->assign('ERROR', $error);
    $tpl->assign('BODY_EDITOR', $editor('bodyhtml', (string) $item['bodyhtml'], '360px'));
    $tpl->assign('WARRANTY_EDITOR', $editor('warranty', (string) $item['warranty'], '200px'));
    $tpl->assign('ACTION', str_replace('&', '&amp;', $self) . ($item['id'] ? '&amp;id=' . $item['id'] : ''));
    $tpl->assign('BACK', str_replace('&', '&amp;', $self));
    vs_admin_output($tpl->fetch('product.tpl'));
}

// Danh sách
$filter = ['q' => nv_substr(trim($nv_Request->get_title('q', 'get', '')), 0, 100), 'cat' => $nv_Request->get_absint('cat', 'get', 0), 'stock' => $nv_Request->get_title('stock', 'get', '')];
$page = max(1, $nv_Request->get_page('page', 'get', 1));
$per_page = 30;
$where = ['1'];
$params = [];
if ($filter['q'] !== '') {
    $where[] = '(p.title LIKE :q1 OR p.sku LIKE :q2)';
    foreach ([':q1', ':q2'] as $_k) {
        $params[$_k] = '%' . addcslashes($filter['q'], '%_\\') . '%';
    }
}
$filter['cat'] && isset($cats[$filter['cat']]) && $where[] = 'p.catid IN (' . implode(',', Shop::catTree($cats, $filter['cat'])) . ')';
$stock_sql = '(CASE WHEN EXISTS (SELECT 1 FROM ' . $t . '_variants v WHERE v.product_id = p.id) THEN (SELECT COALESCE(SUM(v.stock), 0) FROM ' . $t . '_variants v WHERE v.product_id = p.id AND v.status = 1) ELSE p.stock END)';
$filter['stock'] == 'low' && $where[] = 'p.track_stock = 1 AND ' . $stock_sql . ' <= ' . (int) $vs_config['low_stock'];
$where_sql = implode(' AND ', $where);
$stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . '_products p WHERE ' . $where_sql);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$stmt = $db->prepare('SELECT p.*, ' . $stock_sql . ' total_stock, (SELECT COUNT(*) FROM ' . $t . '_variants v WHERE v.product_id = p.id) num_variants FROM ' . $t . '_products p WHERE ' . $where_sql . ' ORDER BY p.weight ASC, p.id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$stmt->execute($params);
$list = [];
while ($row = $stmt->fetch()) {
    $row['thumb_url'] = Shop::imageUrl($module_name, (string) $row['image'], true);
    $row['cat_title'] = $cats[$row['catid']]['title'] ?? '';
    $row['link'] = nv_url_rewrite(Shop::link($module_name, ($cats[$row['catid']]['alias'] ?? 'p') . '/' . $row['alias']), true);
    $list[] = $row;
}
$base = $self;
foreach ($filter as $k => $v) {
    $v !== '' && $v !== 0 && $base .= '&' . $k . '=' . urlencode((string) $v);
}

$tpl = vs_admin_tpl('products.tpl');
$tpl->assign('LIST', $list);
$tpl->assign('CATS', $cats);
$tpl->assign('FILTER', $filter);
$tpl->assign('TOTAL', $total);
$tpl->assign('PAGES', nv_generate_page(str_replace('&', '&amp;', $base), $total, $per_page, $page));
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
vs_admin_output($tpl->fetch('products.tpl'));
