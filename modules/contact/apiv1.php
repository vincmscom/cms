<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_MAINFILE') or !defined('VIN_API_TOKENS')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

if (!function_exists('vin_api_contact_departments')) {
    // Giữ khóa "departments" cho app đang dùng, mỗi chủ đề là một mục
    function vin_api_contact_departments(): array
    {
        global $module_name, $module_data;

        $list = [];
        foreach (contact_topics($module_name, $module_data) as $topic) {
            $list[] = [
                'id' => (int) $topic['id'],
                'name' => vin_api_text($topic['title']),
                'note' => '',
                'phone' => [],
                'email' => [],
                'address' => '',
                'is_default' => empty($list),
                'categories' => []
            ];
        }

        return [
            'departments' => $list,
            'phone_required' => true,
            'address_required' => false,
            'data_permission_required' => true,
            'antispam_confirm_required' => false
        ];
    }

    function vin_api_contact_send(array $user): array
    {
        global $nv_Lang, $module_name, $module_data, $user_info;

        vin_api_throttle('contact-try|' . NV_CLIENT_IP, 30, 3600);
        $topics = contact_topics($module_name, $module_data);

        $data = [
            'sender_id' => (int) ($user['userid'] ?? 0),
            'topic_id' => (int) vin_api_input('department_id'),
            'name' => !empty($user) ? $user_info['full_name'] : vin_api_input('name', '', 100),
            'email' => !empty($user) ? $user['email'] : vin_api_input('email', '', 100),
            'phone' => vin_api_input('phone', '', 30),
            'content' => vin_api_input('content', '', 5000)
        ];
        if ($data['phone'] === '' and !empty($user_info['userid'])) {
            $data['phone'] = vin_get_user_phone($user_info['userid']);
        }
        if ($data['topic_id'] and !isset($topics[$data['topic_id']])) {
            vin_api_fail('invalid_input', $nv_Lang->getModule('error_topic'), 400, 'department_id');
        }
        $data['topic_id'] = $data['topic_id'] ?: (int) array_key_first($topics);
        ($data['name'] !== '' and contact_valid_name($data['name'])) or vin_api_fail('invalid_input', $nv_Lang->getModule('error_name'), 400, 'name');
        $check = nv_check_valid_email($data['email'], true);
        $check[0] == '' or vin_api_fail('invalid_input', $check[0], 400, 'email');
        $data['email'] = $check[1];
        contact_valid_phone($data['phone']) or vin_api_fail('invalid_input', $nv_Lang->getModule('error_phone'), 400, 'phone');
        trim($data['content']) !== '' or vin_api_fail('invalid_input', $nv_Lang->getModule('error_content'), 400, 'content');
        vin_api_input('data_permission_confirm') === '1' or vin_api_fail('invalid_input', $nv_Lang->getModule('error_agree'), 400, 'data_permission_confirm');
        $data['content'] = nv_nl2br($data['content']);

        vin_api_throttle('contact|' . NV_CLIENT_IP, 5, 3600);
        vin_api_throttle('contact-site', 200, 3600);
        $id = contact_save($data, $module_name, $module_data);
        $id or vin_api_fail('server_error', $nv_Lang->getModule('send_failed'), 500);

        return ['id' => $id, 'message' => strip_tags($nv_Lang->getModule('send_ok'))];
    }

    function vin_api_contact_history(array $user): array
    {
        global $db, $nv_Request, $module_data;

        $page = max(1, min(1000, $nv_Request->get_int('page', 'get', 1)));
        $table = NV_PREFIXLANG . '_' . $module_data;
        $uid = (int) $user['userid'];
        $total = (int) $db->query('SELECT COUNT(*) FROM ' . $table . '_send WHERE sender_id = ' . $uid)->fetchColumn();
        $items = [];
        $result = $db->query('SELECT id, topic, content, send_time, status FROM ' . $table . '_send WHERE sender_id = ' . $uid . ' ORDER BY id DESC LIMIT 20 OFFSET ' . (($page - 1) * 20));
        while ($row = $result->fetch()) {
            $replies = [];
            $sub = $db->query('SELECT reply_content, reply_time FROM ' . $table . '_reply WHERE id = ' . (int) $row['id'] . ' ORDER BY rid ASC');
            while ($r = $sub->fetch()) {
                $replies[] = ['content' => vin_api_text($r['reply_content']), 'time' => (int) $r['reply_time']];
            }
            $items[] = ['id' => (int) $row['id'], 'title' => vin_api_text($row['topic']), 'content' => vin_api_text($row['content']), 'time' => (int) $row['send_time'], 'replies' => $replies];
        }

        return ['total' => $total, 'page' => $page, 'per_page' => 20, 'items' => $items];
    }
}

return [
    'departments' => ['method' => 'GET', 'auth' => 'optional', 'handler' => fn () => vin_api_contact_departments()],
    'send' => ['method' => 'POST', 'auth' => 'optional', 'handler' => fn (array $u) => vin_api_contact_send($u)],
    'history' => ['method' => 'GET', 'handler' => fn (array $u) => vin_api_contact_history($u)]
];
