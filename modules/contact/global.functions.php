<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Block gọi tệp này từ hàm, lúc đó chưa có $module_data
if (isset($module_data)) {
    defined('NV_MOD_TABLE') or define('NV_MOD_TABLE', NV_PREFIXLANG . '_' . $module_data);
}

if (!function_exists('contact_topics')) {
    /**
     * Chủ đề đang bật, khóa là id
     */
    function contact_topics(string $module, string $module_data): array
    {
        global $nv_Cache;

        return $nv_Cache->db('SELECT * FROM ' . NV_PREFIXLANG . '_' . $module_data . '_topic WHERE act = 1 ORDER BY weight, id', 'id', $module) ?: [];
    }

    function contact_branches(string $module, string $module_data): array
    {
        global $nv_Cache;

        return $nv_Cache->db('SELECT * FROM ' . NV_PREFIXLANG . '_' . $module_data . '_branch WHERE act = 1 ORDER BY weight, id', 'id', $module) ?: [];
    }

    /**
     * Tách ô nhiều dòng trong cấu hình thành danh sách
     */
    function contact_lines(?string $value): array
    {
        $lines = preg_split('/<br\s*\/?>|\r\n|\n|\r/', (string) $value);

        return array_values(array_filter(array_map('trim', $lines), 'strlen'));
    }

    function contact_valid_name(string $name): bool
    {
        return preg_match('/^[\p{L}\p{Mn}\p{Pd}\'][\p{L}\p{Mn}\p{Pd}\',.\s]*$/u', str_replace('&#039;', "'", $name)) === 1;
    }

    function contact_valid_phone(string $phone): bool
    {
        return preg_match('/^\+?[0-9][0-9 .()\-]{7,18}$/', $phone) === 1;
    }

    /**
     * Mỗi IP tối đa 5 liên hệ một giờ, toàn site tối đa 200
     */
    function contact_is_flood(string $module_data): bool
    {
        global $db, $client_info;

        $table = NV_PREFIXLANG . '_' . $module_data . '_send';
        $since = NV_CURRENTTIME - 3600;
        $sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE sender_ip = :ip AND send_time > ' . $since);
        $sth->execute([':ip' => $client_info['ip']]);

        return $sth->fetchColumn() >= 5 or $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE send_time > ' . $since)->fetchColumn() >= 200;
    }

    /**
     * Lưu liên hệ, báo quản trị. $data đã được lọc và kiểm tra
     *
     * @return int ID liên hệ
     */
    function contact_save(array $data, string $module, string $module_data): int
    {
        global $db, $client_info, $global_config, $module_config;

        $topics = contact_topics($module, $module_data);
        $topic = $topics[$data['topic_id']] ?? [];

        $sth = $db->prepare('INSERT INTO ' . NV_PREFIXLANG . '_' . $module_data . '_send
            (topic_id, topic, sender_id, sender_name, sender_phone, sender_email, content, send_time, sender_ip)
            VALUES (:topic_id, :topic, :sender_id, :name, :phone, :email, :content, :send_time, :ip)');
        $sth->execute([
            ':topic_id' => (int) ($topic['id'] ?? 0),
            ':topic' => $topic['title'] ?? '',
            ':sender_id' => (int) $data['sender_id'],
            ':name' => $data['name'],
            ':phone' => $data['phone'],
            ':email' => $data['email'],
            ':content' => $data['content'],
            ':send_time' => NV_CURRENTTIME,
            ':ip' => $client_info['ip']
        ]);
        $id = (int) $db->lastInsertId();
        if (!$id) {
            return 0;
        }

        $title = $topic['title'] ?? $data['name'];
        nv_insert_notification($module, 'contact_new', ['title' => $title], $id, 0, (int) $data['sender_id'], 1);

        if (!empty($module_config[$module]['notify_mail'])) {
            $emails = !empty($topic['email']) ? array_map('trim', explode(',', $topic['email'])) : [$global_config['site_email']];
            $body = '';
            foreach ([$data['name'], $data['phone'], $data['email'], $title] as $value) {
                $body .= nv_autoLinkDisable($value) . '<br />';
            }
            $body .= '<hr />' . nv_autoLinkDisable($data['content']);
            foreach (array_filter($emails) as $to) {
                nv_sendmail_async([$data['name'], $data['email']], $to, '[' . $global_config['site_name'] . '] ' . $title, $body);
            }
        }

        return $id;
    }
}
