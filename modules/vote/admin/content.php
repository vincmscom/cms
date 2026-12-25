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

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;
$table = vote_table($module_data);
$id = $nv_Request->get_absint('id', 'post,get', 0);

$poll = $id ? $db->query('SELECT * FROM ' . $table . '_poll WHERE id = ' . $id)->fetch() : [];
if ($id and empty($poll)) {
    nv_redirect_location($page_url);
}

if ($nv_Request->isset_request('save', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $error = static function (string $mess): never {
        nv_jsonOutput(['status' => 'error', 'mess' => $mess]);
    };
    // datetime-local: Y-m-d\TH:i
    $time = static function (string $value): int {
        if (!preg_match('/^(\d{4})\-(\d{2})\-(\d{2})T(\d{2}):(\d{2})/', $value, $m)) {
            return 0;
        }

        return (int) mktime((int) $m[4], (int) $m[5], 0, (int) $m[2], (int) $m[3], (int) $m[1]);
    };
    $data = [
        'cat_id' => $nv_Request->get_absint('cat_id', 'post', 0),
        'title' => $nv_Request->get_title('title', 'post', '', 250),
        'intro' => $nv_Request->get_title('intro', 'post', '', 500),
        'start_time' => $time($nv_Request->get_title('start_time', 'post', '')) ?: NV_CURRENTTIME,
        'end_time' => $time($nv_Request->get_title('end_time', 'post', '')),
        'max_choice' => max(1, min(50, $nv_Request->get_absint('max_choice', 'post', 1))),
        'member_only' => (int) $nv_Request->get_bool('member_only', 'post', false),
        'featured' => (int) $nv_Request->get_bool('featured', 'post', false),
        'act' => (int) $nv_Request->get_bool('act', 'post', false)
    ];
    $data['title'] !== '' or $error($nv_Lang->getModule('error_title'));
    (!$data['end_time'] or $data['end_time'] > $data['start_time']) or $error($nv_Lang->getModule('error_time'));
    $data['alias'] = strtolower(change_alias($data['title'])) ?: 'vote';

    $ids = $nv_Request->get_typed_array('option_id', 'post', 'int', []);
    $titles = $nv_Request->get_typed_array('option_title', 'post', 'title', []);
    $options = [];
    foreach ($titles as $key => $title) {
        $title = nv_substr($title, 0, 250);
        $title !== '' and $options[] = [(int) ($ids[$key] ?? 0), $title];
    }
    (count($options) >= 2 and count($options) <= 50) or $error($nv_Lang->getModule('error_options'));

    if ($id) {
        $set = implode(', ', array_map(static fn ($k) => $k . ' = :' . $k, array_keys($data)));
        $db->prepare('UPDATE ' . $table . '_poll SET ' . $set . ' WHERE id = ' . $id)->execute($data);
    } else {
        $db->prepare('INSERT INTO ' . $table . '_poll (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')')->execute($data);
        $id = (int) $db->lastInsertId();
    }

    // Giữ phiếu của đáp án cũ, đáp án bị bỏ thì xóa
    $old = array_map('intval', $db->query('SELECT id FROM ' . $table . '_option WHERE poll_id = ' . $id)->fetchAll(PDO::FETCH_COLUMN));
    $keep = [];
    $update = $db->prepare('UPDATE ' . $table . '_option SET title = ?, weight = ? WHERE id = ? AND poll_id = ' . $id);
    $insert = $db->prepare('INSERT INTO ' . $table . '_option (poll_id, title, weight) VALUES (' . $id . ', ?, ?)');
    foreach ($options as $weight => [$option_id, $title]) {
        if (in_array($option_id, $old, true)) {
            $update->execute([$title, $weight, $option_id]);
            $keep[] = $option_id;
        } else {
            $insert->execute([$title, $weight]);
        }
    }
    if ($remove = array_diff($old, $keep)) {
        $db->query('DELETE FROM ' . $table . '_option WHERE id IN (' . implode(',', $remove) . ')');
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Save poll', $data['title'], $admin_info['userid']);
    nv_jsonOutput(['status' => 'OK', 'mess' => $nv_Lang->getGlobal('save_success'), 'redirect' => nv_url_rewrite($page_url, true)]);
}

$page_title = $nv_Lang->getModule($id ? 'edit_poll' : 'add_poll');
$options = $id ? vote_options($module_data, $id) : [];
while (count($options) < 2) {
    $options[] = ['id' => 0, 'title' => '', 'votes' => 0];
}
$poll = $poll ?: ['id' => 0, 'cat_id' => 0, 'title' => '', 'intro' => '', 'start_time' => NV_CURRENTTIME, 'end_time' => NV_CURRENTTIME + 604800, 'max_choice' => 1, 'member_only' => 1, 'featured' => 0, 'act' => 1];
$poll['start_input'] = date('Y-m-d\TH:i', $poll['start_time']);
$poll['end_input'] = $poll['end_time'] ? date('Y-m-d\TH:i', $poll['end_time']) : '';

$contents = vote_tpl('content.tpl', $module_name, [
    'POLL' => $poll,
    'OPTIONS' => $options,
    'CATS' => $db->query('SELECT id, title FROM ' . $table . '_cat ORDER BY weight, id')->fetchAll(),
    'PAGE_URL' => $page_url . '&op=content',
    'CHECKSS' => csrf_create($csrf_key)
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
