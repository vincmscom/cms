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

if (!function_exists('vin_api_vote_item')) {
    function vin_api_vote_item(array $poll, int $userid): array
    {
        global $module_data, $module_config, $module_name;

        $voted = vote_has_voted($module_data, (int) $poll['id'], $userid);
        $can_see = vote_can_see($poll, (int) $module_config[$module_name]['show_result'], $voted);
        $options = [];
        foreach (vote_options($module_data, (int) $poll['id']) as $row) {
            $options[] = ['id' => (int) $row['id'], 'title' => vin_api_text($row['title'])] + ($can_see ? ['votes' => (int) $row['votes'], 'percent' => $row['percent']] : []);
        }

        return [
            'id' => (int) $poll['id'],
            'title' => vin_api_text($poll['title']),
            'intro' => vin_api_text($poll['intro']),
            'category' => vin_api_text((string) $poll['cat_title']),
            'start_time' => (int) $poll['start_time'],
            'end_time' => (int) $poll['end_time'],
            'is_open' => vote_is_open($poll),
            'member_only' => !empty($poll['member_only']),
            'max_choice' => (int) $poll['max_choice'],
            'voters' => (int) $poll['voters'],
            'voted' => $voted,
            'options' => $options
        ];
    }
}

return [
    'list' => ['method' => 'GET', 'auth' => 'optional', 'handler' => function (array $u) {
        global $db, $nv_Request, $module_data;

        $page = max(1, min(1000, $nv_Request->get_int('page', 'get', 1)));
        $total = (int) $db->query('SELECT COUNT(*) FROM ' . vote_table($module_data) . '_poll p WHERE ' . vote_public_where())->fetchColumn();
        $items = [];
        foreach (vote_polls($module_data, vote_public_where(), 'p.start_time DESC, p.id DESC', 10, ($page - 1) * 10) as $poll) {
            $items[] = vin_api_vote_item($poll, (int) ($u['userid'] ?? 0));
        }

        return ['total' => $total, 'page' => $page, 'per_page' => 10, 'items' => $items];
    }],
    'detail' => ['method' => 'GET', 'auth' => 'optional', 'handler' => function (array $u) {
        global $nv_Request, $module_data;

        $poll = vote_poll($module_data, (int) $nv_Request->get_absint('id', 'get', 0));
        $poll or vin_api_fail('not_found', 'Không tìm thấy cuộc thăm dò.', 404);

        return vin_api_vote_item($poll, (int) ($u['userid'] ?? 0));
    }],
    // Chỉ thành viên đăng nhập trên app được gửi phiếu, tránh gửi tự động
    'vote' => ['method' => 'POST', 'handler' => function (array $u) {
        global $nv_Request, $nv_Lang, $module_data;

        vin_api_throttle('vote|' . NV_CLIENT_IP, 60, 3600);
        $id = (int) vin_api_input('id');
        $choices = array_filter(array_map('intval', explode(',', vin_api_input('choices', '', 500))));
        $error = vote_cast($module_data, vote_poll($module_data, $id), $choices, (int) $u['userid']);
        $error === '' or vin_api_fail($error, $nv_Lang->getModule($error), 400);

        return vin_api_vote_item(vote_poll($module_data, $id), (int) $u['userid']);
    }]
];
