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

$page_title = $nv_Lang->getModule('reviews');
$table = $vs_table . '_reviews';
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=reviews';

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    $id = $nv_Request->get_absint('id', 'post', 0);
    $row = $id ? $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch() : [];
    if (!vs_admin_check_csrf() or empty($row)) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    if ($action == 'approve') {
        $db->query('UPDATE ' . $table . ' SET status = 1 WHERE id = ' . $id);
    } elseif ($action == 'hide') {
        $db->query('UPDATE ' . $table . ' SET status = 2 WHERE id = ' . $id);
    } elseif ($action == 'delete') {
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
    } elseif ($action == 'reply') {
        $db->prepare('UPDATE ' . $table . ' SET reply = :r WHERE id = ' . $id)->execute([':r' => nv_nl2br(nv_substr($nv_Request->get_textarea('reply', '', ''), 0, 2000))]);
    }
    Shop::updateRating($module_name, (int) $row['product_id']);
    vs_admin_redirect($self . '&status=' . $nv_Request->get_int('back_status', 'post', 0), $nv_Lang->getGlobal('save_success'));
}

$status = $nv_Request->get_int('status', 'get', 0);
$page = max(1, $nv_Request->get_page('page', 'get', 1));
$per_page = 30;
$total = (int) $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE status = ' . $status)->fetchColumn();
$list = $db->query('SELECT r.*, p.title product_title FROM ' . $table . ' r LEFT JOIN ' . $vs_table . '_products p ON p.id = r.product_id WHERE r.status = ' . $status . ' ORDER BY r.id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page)->fetchAll();
foreach ($list as $i => $r) {
    $list[$i]['reply_text'] = nv_br2nl((string) $r['reply']);
}
$counts = $db->query('SELECT status, COUNT(*) FROM ' . $table . ' GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

$tpl = vs_admin_tpl('reviews.tpl');
$tpl->assign('LIST', $list);
$tpl->assign('STATUS', $status);
$tpl->assign('COUNTS', $counts);
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
$tpl->assign('PAGES', nv_generate_page(str_replace('&', '&amp;', $self . '&status=' . $status), $total, $per_page, $page));
vs_admin_output($tpl->fetch('reviews.tpl'));
