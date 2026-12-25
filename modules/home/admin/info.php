<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_home_table($module_data, 'info');
$rows = nv_home_info_rows($module_data, $module_name);

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_home_check_post();

    $ids = array_column($rows, 'id', 'id');
    // Lấy dữ liệu thô vì từng kiểu dữ liệu đều được kiểm tra và mã hoá riêng ở dưới
    $post = $nv_Request->get_array('rows', 'post', [], true, false);
    $deleted = array_map('intval', $nv_Request->get_typed_array('deleted', 'post', 'int', []));
    $save = $codes = [];
    $weight = 0;
    foreach ($post as $key => $item) {
        if (!is_array($item)) {
            continue;
        }
        $fail = fn ($mess, $field) => nv_home_reply('error', $nv_Lang->getModule($mess, nv_htmlspecialchars(trim((string) ($item['title'] ?? '')))), ['input' => 'rows[' . (int) $key . '][' . $field . ']']);
        $id = (int) ($item['id'] ?? 0);
        if ($id and !isset($ids[$id])) {
            continue;
        }
        $title = nv_substr(trim(strip_tags(nv_unhtmlspecialchars((string) ($item['title'] ?? '')))), 0, 250);
        $type = (string) ($item['datatype'] ?? '');
        in_array($type, NV_HOME_TYPES, true) or $type = 'text';
        $field = $type == 'textarea' ? 'content_area' : 'content';
        $value = trim(nv_unhtmlspecialchars((string) ($item[$field] ?? '')));
        $title === '' and $fail('error_info_title', 'title');

        if ($type == 'image') {
            $value = nv_home_check_image($value);
            $value === false and $fail('error_info_image', 'content');
        } elseif ($type == 'link') {
            $value = nv_home_check_link($value);
            $value === false and $fail('error_info_link', 'content');
        } elseif ($type == 'email') {
            if ($value !== '' and !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $fail('error_info_email', 'content');
            }
            $value = (string) nv_htmlspecialchars($value);
        } elseif ($type == 'phone') {
            if ($value !== '' and !preg_match('/^[0-9+().\-\s]{3,30}$/', $value)) {
                $fail('error_info_phone', 'content');
            }
        } else {
            $value = nv_substr($value, 0, $type == 'textarea' ? 5000 : 500);
            $value = (string) nv_htmlspecialchars($value);
            $value = $type == 'textarea' ? nv_nl2br($value) : preg_replace('/\s+/u', ' ', $value);
        }

        // Mã dùng để gọi dòng này ở chỗ khác, bỏ trống thì tạo từ tên hiển thị
        $code = trim((string) ($item['code'] ?? '')) ?: change_alias($title);
        $code = trim(substr(preg_replace('/[^a-z0-9]+/', '_', strtolower(change_alias($code))), 0, 45), '_') ?: 'info';
        $try = $code;
        for ($i = 2; isset($codes[$try]); ++$i) {
            $try = $code . '_' . $i;
        }
        $codes[$try] = true;

        $save[] = [$id, [
            'code' => $try,
            'title' => (string) nv_htmlspecialchars($title),
            'datatype' => $type,
            'content' => $value,
            'weight' => ++$weight,
            'status' => empty($item['status']) ? 0 : 1
        ]];
    }

    $db->beginTransaction();
    try {
        foreach (array_intersect($deleted, $ids) as $id) {
            $db->query('DELETE FROM ' . $table . ' WHERE id = ' . (int) $id);
        }
        // Đổi mã tạm trước để hai dòng hoán đổi mã cho nhau không bị báo trùng
        $db->query('UPDATE ' . $table . " SET code = CONCAT('#', id)");
        foreach ($save as [$id, $data]) {
            nv_home_save($table, $id, $data);
        }
        // Dòng do quản trị khác vừa thêm trong lúc này vẫn giữ lại, chỉ cần có mã hợp lệ
        $db->query('UPDATE ' . $table . " SET code = CONCAT('info_', id, '_', " . NV_CURRENTTIME . ") WHERE code LIKE '#%'");
        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        trigger_error($e->getMessage());
        nv_home_reply('error', $nv_Lang->getModule('error_save'));
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Site config', '', $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_home_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $home_admin_url . '&' . NV_OP_VARIABLE . '=info']);
}

$items = [];
foreach ($rows as $row) {
    if ($row['datatype'] == 'image') {
        $row['content'] = nv_home_image($row['content']);
    } elseif ($row['datatype'] == 'textarea') {
        $row['content'] = nv_br2nl($row['content']);
    }
    $items[] = $row;
}

$page_title = $nv_Lang->getModule('site_config');
nv_home_admin_page('info.tpl', [
    'ITEMS' => $items,
    'NEW_ROW' => ['id' => 0, 'code' => '', 'title' => '', 'datatype' => 'text', 'content' => '', 'status' => 1],
    'TYPES' => NV_HOME_TYPES,
    'UPLOADS' => NV_UPLOADS_DIR . '/' . $module_upload
]);
