<?php

/**
 * VinCMS API v1: liên hệ
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE') or !defined('VIN_API_TOKENS')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/functions.php';
require_once NV_ROOTDIR . '/modules/' . $module_file . '/theme.php';

if (!function_exists('vin_api_contact_departments')) {
    function vin_api_contact_departments(): array
    {
        global $global_config, $module_config, $module_name;

        [$departments] = get_department_list();
        $list = [];
        foreach ($departments as $d) {
            $cats = [];
            foreach ($d['cats'] as $id => $title) {
                $cats[] = ['id' => $id, 'title' => vin_api_text($title)];
            }
            $list[] = [
                'id' => (int) $d['id'],
                'name' => vin_api_text($d['full_name']),
                'note' => vin_api_text($d['note']),
                'phone' => !empty($d['phone']) ? array_values(array_column($d['phone'], 0)) : [],
                'email' => array_values($d['email']),
                'address' => vin_api_text($d['address']),
                'is_default' => !empty($d['is_default']),
                'categories' => $cats
            ];
        }

        return [
            'departments' => $list,
            'phone_required' => (int) $module_config[$module_name]['feedback_phone'] === 1,
            'address_required' => (int) $module_config[$module_name]['feedback_address'] === 1,
            'data_permission_required' => !empty($global_config['data_warning']),
            'antispam_confirm_required' => !empty($global_config['antispam_warning'])
        ];
    }

    function vin_api_contact_send(array $user): array
    {
        global $db, $nv_Lang, $nv_Request, $global_config, $module_config, $module_name, $module_data, $client_info, $user_info;

        vin_api_throttle('contact-try|' . NV_CLIENT_IP, 30, 3600);
        [$departments] = get_department_list();
        if (empty($departments)) {
            vin_api_fail('not_available', 'Chưa có bộ phận tiếp nhận liên hệ.', 404);
        }

        $f = ['title' => vin_api_input('title', '', 255)];
        $f['title'] !== '' or vin_api_fail('invalid_input', $nv_Lang->getModule('error_title'), 400, 'title');
        $f['sender_name'] = !empty($user) ? $user_info['full_name'] : vin_api_input('name', '', 100);
        $f['sender_email'] = !empty($user) ? $user['email'] : vin_api_input('email', '', 100);
        if ($f['sender_name'] === '' or !preg_match('/^([\p{L}\p{Mn}\p{Pd}\'][\p{L}\p{Mn}\p{Pd}\',\s]*)*$/u', str_replace('&#039;', "'", $f['sender_name']))) {
            vin_api_fail('invalid_input', $nv_Lang->getModule('error_fullname'), 400, 'name');
        }
        $check = nv_check_valid_email($f['sender_email'], true);
        $check[0] == '' or vin_api_fail('invalid_input', $check[0], 400, 'email');
        $f['sender_email'] = $check[1];
        $f['sender_phone'] = vin_api_input('phone', '', 100);
        if ($f['sender_phone'] === '' and !empty($user_info['userid'])) {
            $f['sender_phone'] = vin_get_user_phone($user_info['userid']);
        }
        if ((int) $module_config[$module_name]['feedback_phone'] === 1 and $f['sender_phone'] === '') {
            vin_api_fail('invalid_input', $nv_Lang->getModule('phone_error'), 400, 'phone');
        }
        $f['sender_address'] = vin_api_input('address', '', 250);
        if ((int) $module_config[$module_name]['feedback_address'] === 1 and $f['sender_address'] === '') {
            vin_api_fail('invalid_input', $nv_Lang->getModule('address_error'), 400, 'address');
        }
        // Nội dung từ app là văn bản thuần
        $content = vin_api_input('content', '', 5000);
        trim($content) !== '' or vin_api_fail('invalid_input', $nv_Lang->getModule('error_content'), 400, 'content');
        if (!empty($global_config['data_warning']) and vin_api_input('data_permission_confirm') !== '1') {
            vin_api_fail('invalid_input', $nv_Lang->getGlobal('data_warning_error'), 400, 'data_permission_confirm');
        }
        if (!empty($global_config['antispam_warning']) and vin_api_input('antispam_confirm') !== '1') {
            vin_api_fail('invalid_input', $nv_Lang->getGlobal('antispam_warning_error'), 400, 'antispam_confirm');
        }

        // Giới hạn số thư thực sự được gửi, tính sau khi dữ liệu đã hợp lệ
        vin_api_throttle('contact|' . NV_CLIENT_IP, 5, 3600);
        vin_api_throttle('contact-site', 200, 3600);

        $default = 0;
        foreach ($departments as $d) {
            !empty($d['is_default']) && $default = (int) $d['id'];
        }
        $f['department'] = $default ?: (int) array_key_first($departments);
        $f['category'] = '';
        $wanted = (int) vin_api_input('department_id');
        if ($wanted > 0) {
            isset($departments[$wanted]) or vin_api_fail('invalid_input', 'Bộ phận không tồn tại.', 400, 'department_id');
            $f['department'] = $wanted;
        }
        $cat = vin_api_input('category_id', '', 20);
        if (isset($departments[$f['department']]['cats'][$cat])) {
            $f['category'] = $departments[$f['department']]['cats'][$cat];
        }
        $f['content'] = nv_nl2br($content);
        $f['sender_id'] = (int) ($user['userid'] ?? 0);

        $sth = $db->prepare('INSERT INTO ' . NV_PREFIXLANG . '_' . $module_data . '_send (cid, cat, title, content, send_time, sender_id, sender_name, sender_email, sender_phone, sender_address, sender_ip, is_read, is_reply)
            VALUES (:cid, :cat, :title, :content, :t, :sid, :name, :email, :phone, :address, :ip, 0, 0)');
        $sth->execute([
            ':cid' => $f['department'], ':cat' => $f['category'], ':title' => $f['title'], ':content' => $f['content'], ':t' => NV_CURRENTTIME,
            ':sid' => $f['sender_id'], ':name' => $f['sender_name'], ':email' => $f['sender_email'], ':phone' => $f['sender_phone'],
            ':address' => $f['sender_address'], ':ip' => $client_info['ip']
        ]);
        $f['id'] = (int) $db->lastInsertId();
        $f['id'] or vin_api_fail('server_error', $nv_Lang->getModule('sendcontactfailed'), 500);

        $f['filter_title'] = nv_autoLinkDisable($f['title']);
        $f['filter_content'] = nv_autoLinkDisable($f['content']);
        $f['filter_sender_phone'] = nv_autoLinkDisable($f['sender_phone']);
        if (empty($module_config[$module_name]['silent_mode'])) {
            $dep = $departments[$f['department']];
            $emails = $forward = [];
            if (!empty($dep['email'])) {
                $emails[] = $forward[] = $dep['email'][0];
            }
            if (!empty($dep['admins']['obt_level'])) {
                $ids = implode(',', array_map('intval', $dep['admins']['obt_level']));
                $result = $db->query('SELECT t1.admin_id, t2.email FROM ' . NV_AUTHORS_GLOBALTABLE . ' t1 INNER JOIN ' . NV_USERS_GLOBALTABLE . ' t2 ON t1.admin_id = t2.userid WHERE t1.lev != 0 AND t1.is_suspend = 0 AND t2.active = 1 AND t1.admin_id IN (' . $ids . ')');
                while ($row = $result->fetch()) {
                    if (nv_check_valid_email($row['email']) == '') {
                        $emails[] = $row['email'];
                        $forward[] = $row['admin_id'];
                    }
                }
            }
            if (!empty($emails)) {
                $mail = contact_sendcontact($f, $departments);
                foreach (array_unique($emails) as $to) {
                    nv_sendmail_async([$f['sender_name'], $f['sender_email']], $to, $f['title'], $mail, '', false, false, [], [], true, ['References' => md5('contact' . $f['id'] . $global_config['sitekey'])]);
                }
                $sth = $db->prepare('UPDATE ' . NV_MOD_TABLE . '_send SET auto_forward = :a WHERE id = ' . $f['id']);
                $sth->execute([':a' => implode(',', array_unique($forward))]);
            }
        }
        nv_insert_notification($module_name, 'contact_new', ['title' => $f['title']], $f['id'], 0, $f['sender_id'], 1);

        return ['id' => $f['id'], 'message' => strip_tags($nv_Lang->getModule('sendcontactok'))];
    }

    function vin_api_contact_history(array $user): array
    {
        global $db, $nv_Request, $module_data;

        $page = max(1, min(1000, $nv_Request->get_int('page', 'get', 1)));
        $table = NV_PREFIXLANG . '_' . $module_data;
        $uid = (int) $user['userid'];
        $total = (int) $db->query('SELECT COUNT(*) FROM ' . $table . '_send WHERE sender_id = ' . $uid)->fetchColumn();
        $items = [];
        $result = $db->query('SELECT id, title, content, send_time, is_reply FROM ' . $table . '_send WHERE sender_id = ' . $uid . ' ORDER BY id DESC LIMIT 20 OFFSET ' . (($page - 1) * 20));
        while ($row = $result->fetch()) {
            $replies = [];
            $sub = $db->query('SELECT reply_content, reply_time FROM ' . $table . '_reply WHERE id = ' . (int) $row['id'] . ' ORDER BY rid ASC');
            while ($r = $sub->fetch()) {
                $replies[] = ['content' => vin_api_text($r['reply_content']), 'time' => (int) $r['reply_time']];
            }
            $items[] = ['id' => (int) $row['id'], 'title' => vin_api_text($row['title']), 'content' => vin_api_text($row['content']), 'time' => (int) $row['send_time'], 'replies' => $replies];
        }

        return ['total' => $total, 'page' => $page, 'per_page' => 20, 'items' => $items];
    }
}

return [
    'departments' => ['method' => 'GET', 'auth' => 'optional', 'handler' => fn () => vin_api_contact_departments()],
    'send' => ['method' => 'POST', 'auth' => 'optional', 'handler' => fn (array $u) => vin_api_contact_send($u)],
    'history' => ['method' => 'GET', 'handler' => fn (array $u) => vin_api_contact_history($u)]
];
