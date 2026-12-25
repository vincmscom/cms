<?php

/**
 * VinCMS - Module thongbao: đẩy thông báo quản trị qua Zalo Bot
 */

namespace NukeViet\Module\home\Shared;

use PDO;
use Throwable;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

class ZaloNotice
{
    public const API = 'https://bot-api.zaloplatforms.com/bot';

    // Số thông báo tối đa mỗi lượt, để một lượt cron không chạy quá lâu
    private const BATCH = 10;

    // Lỗi liên tiếp quá số này thì bỏ qua thông báo đó, tránh kẹt cả hàng
    private const MAX_FAIL = 5;

    /**
     * Đăng ký plugin đẩy ngay. Chỉ gọi được trong quản trị
     */
    public static function registerHook(string $module_name, string $module_file): bool
    {
        global $db, $db_config;

        if (!function_exists('nv_save_file_config_global')) {
            return false;
        }
        $table = $db_config['prefix'] . '_plugins';
        $where = " plugin_file = 'zalo_push.php' AND plugin_module_name = " . $db->quote($module_name) . ' AND plugin_lang = ' . $db->quote(NV_LANG_DATA);
        if (!$db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE' . $where)->fetchColumn()) {
            $weight = 1 + (int) $db->query('SELECT MAX(weight) FROM ' . $table . " WHERE plugin_area = 'check_server' AND hook_module = ''")->fetchColumn();
            $db->exec('INSERT INTO ' . $table . ' (plugin_lang, plugin_file, plugin_area, plugin_module_name, plugin_module_file, hook_module, weight)
                VALUES (' . $db->quote(NV_LANG_DATA) . ", 'zalo_push.php', 'check_server', " . $db->quote($module_name) . ', ' . $db->quote($module_file) . ", '', " . $weight . ')');
        }

        return nv_save_file_config_global() !== false;
    }

    /**
     * Tạo bảng cấu hình nếu chưa có. Đang dùng module thongbao thì chép cấu hình sang rồi tắt nó để không gửi trùng
     */
    public static function install(string $table): void
    {
        global $db;

        if ($db->query('SHOW TABLES LIKE ' . $db->quote(str_replace('_', '\\_', $table . '_zalo')))->fetchColumn()) {
            return;
        }
        $db->exec('CREATE TABLE ' . $table . '_zalo (config_name varchar(30) NOT NULL, config_value text NOT NULL, UNIQUE KEY config_name (config_name)) ENGINE=InnoDB');
        $config = ['active' => '0', 'token' => '', 'recipients' => '[]', 'skip_modules' => '', 'send_link' => '0', 'last_id' => '-1', 'fail_count' => '0', 'fail_time' => '0', 'last_error' => '', 'last_run' => '0', 'last_sent' => '0'];
        $old = NV_PREFIXLANG . '_thongbao_config';
        $has_old = $db->query('SHOW TABLES LIKE ' . $db->quote(str_replace('_', '\\_', $old)))->fetchColumn();
        if ($has_old) {
            $config = array_merge($config, array_intersect_key($db->query('SELECT config_name, config_value FROM ' . $old)->fetchAll(PDO::FETCH_KEY_PAIR), $config));
        }
        foreach ($config as $name => $value) {
            self::save($table, $name, $value);
        }
        if ($has_old) {
            $db->exec('UPDATE ' . $old . " SET config_value = '0' WHERE config_name = 'active'");
            $db->exec('DELETE FROM ' . NV_CRONJOBS_GLOBALTABLE . " WHERE run_func = 'cron_thongbao_worker'");
        }
    }

    public static function config(string $table): array
    {
        global $db;

        return $db->query('SELECT config_name, config_value FROM ' . $table . '_zalo')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function save(string $table, string $name, $value): void
    {
        global $db;

        $stmt = $db->prepare('REPLACE INTO ' . $table . '_zalo (config_name, config_value) VALUES (:name, :value)');
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':value', (string) $value, PDO::PARAM_STR);
        $stmt->execute();
    }

    /**
     * Gọi Zalo Bot API
     *
     * @return array ['ok' => bool, 'result' => mixed, 'error' => string]
     */
    public static function api(string $token, string $method, array $data = [], int $timeout = 12): array
    {
        // Hằng này chỉ để thử module với máy chủ giả
        $base = defined('THONGBAO_API') ? THONGBAO_API : self::API;
        $ch = curl_init($base . $token . '/' . $method);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode((object) $data, JSON_UNESCAPED_UNICODE),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => $timeout
        ]);
        $body = curl_exec($ch);
        $error = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $json = is_string($body) ? json_decode($body, true) : null;
        if (!is_array($json)) {
            return ['ok' => false, 'result' => null, 'error' => $error ?: 'HTTP ' . $code];
        }
        if (empty($json['ok'])) {
            return ['ok' => false, 'result' => null, 'error' => trim(($json['error_code'] ?? $code) . ' ' . ($json['description'] ?? ''))];
        }

        return ['ok' => true, 'result' => $json['result'] ?? null, 'error' => ''];
    }

    /**
     * Người hoặc nhóm vừa nhắn cho bot
     */
    public static function findChats(string $token): array
    {
        // Zalo có vẻ không giữ tin cũ, nên phải chờ đủ lâu để người dùng kịp nhắn trong lúc đang nghe
        function_exists('set_time_limit') && @set_time_limit(60);
        $res = self::api($token, 'getUpdates', ['timeout' => '25'], 35);
        if (!$res['ok']) {
            // 408: chưa có tin nhắn mới
            return ['chats' => [], 'error' => preg_match('/^(HTTP )?408/', $res['error']) ? '' : $res['error']];
        }
        $updates = isset($res['result']['message']) ? [$res['result']] : (array) $res['result'];
        $chats = [];
        foreach ($updates as $update) {
            $id = (string) ($update['message']['chat']['id'] ?? '');
            if ($id !== '') {
                $chats[$id] = (string) ($update['message']['from']['display_name'] ?? $id);
            }
        }

        return ['chats' => $chats, 'error' => ''];
    }

    public static function recipients(array $config): array
    {
        $list = json_decode($config['recipients'] ?? '[]', true);

        return is_array($list) ? $list : [];
    }

    /**
     * Gửi một nội dung cho mọi người nhận
     *
     * @return array [số người nhận được, lỗi cuối]
     */
    public static function broadcast(array $config, string $text): array
    {
        $sent = 0;
        $error = '';
        foreach (self::recipients($config) as $chat_id => $name) {
            $res = self::api($config['token'], 'sendMessage', ['chat_id' => (string) $chat_id, 'text' => mb_substr($text, 0, 2000)]);
            if ($res['ok']) {
                ++$sent;
            } else {
                $error = $name . ': ' . $res['error'];
            }
        }

        return [$sent, $error];
    }

    /**
     * Gọi sau khi một yêu cầu đã xử lý xong
     */
    public static function afterRequest(string $table): void
    {
        $config = self::config($table);
        if (empty($config['active']) or !self::pending($config)) {
            return;
        }
        // Vừa gửi lỗi thì giãn cách, không gọi Zalo ở mọi lượt truy cập
        if (time() - (int) ($config['fail_time'] ?? 0) < 60 * (int) $config['fail_count']) {
            return;
        }
        // Trả trang cho khách trước rồi mới gọi Zalo
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        } elseif (function_exists('litespeed_finish_request')) {
            litespeed_finish_request();
        }
        ignore_user_abort(true);
        self::runTable($table);
    }

    /**
     * Những lý do khiến thông báo chưa được đẩy, rỗng là ổn
     *
     * @return array tên khóa ngôn ngữ
     */
    public static function problems(array $config): array
    {
        global $db;

        $problems = [];
        empty($config['active']) && $problems[] = 'why_off';
        empty($config['token']) && $problems[] = 'need_token';
        !self::recipients($config) && $problems[] = 'need_recipient';
        global $db_config;
        $hook = $db->query('SELECT COUNT(*) FROM ' . $db_config['prefix'] . "_plugins WHERE plugin_file = 'zalo_push.php' AND plugin_lang = " . $db->quote(NV_LANG_DATA))->fetchColumn();
        !$hook && $problems[] = 'why_hook';

        return $problems;
    }

    /**
     * Số thông báo đang chờ đẩy
     */
    public static function pending(array $config): int
    {
        global $db;

        $last_id = (int) $config['last_id'];
        if ($last_id < 0) {
            return 0;
        }
        $stmt = $db->prepare('SELECT COUNT(*) FROM ' . NV_NOTIFICATION_GLOBALTABLE . ' WHERE id > :id AND language = :language AND area IN (1, 2)');
        $stmt->bindValue(':id', $last_id, PDO::PARAM_INT);
        $stmt->bindValue(':language', NV_LANG_DATA, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function runTable(string $table): void
    {
        global $db;

        // Khóa để hai yêu cầu cùng lúc không gửi trùng một thông báo
        $lock = $db->quote('thongbao_' . md5($table . __DIR__));
        if (!$db->query('SELECT GET_LOCK(' . $lock . ', 0)')->fetchColumn()) {
            return;
        }
        try {
            self::sendPending($table);
        } finally {
            $db->query('SELECT RELEASE_LOCK(' . $lock . ')');
        }
    }

    private static function sendPending(string $table): void
    {
        global $db;

        $config = self::config($table);
        if (empty($config['active']) or empty($config['token']) or !self::recipients($config)) {
            return;
        }
        $last_id = (int) $config['last_id'];
        if ($last_id < 0) {
            self::save($table, 'last_id', self::maxId());

            return;
        }

        $skip = array_filter(explode(',', $config['skip_modules']));
        $stmt = $db->prepare('SELECT * FROM ' . NV_NOTIFICATION_GLOBALTABLE . ' WHERE id > :id AND language = :language AND area IN (1, 2) ORDER BY id ASC LIMIT ' . self::BATCH);
        $stmt->bindValue(':id', $last_id, PDO::PARAM_INT);
        $stmt->bindValue(':language', NV_LANG_DATA, PDO::PARAM_STR);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        self::save($table, 'last_run', NV_CURRENTTIME);

        $fail = (int) $config['fail_count'];
        foreach ($rows as $row) {
            if (!in_array($row['module'], $skip, true)) {
                [$sent, $error] = self::broadcast($config, self::message($row, !empty($config['send_link'])));
                self::save($table, 'last_error', $error === '' ? '' : nv_date('H:i d/m/Y') . ' - ' . $error);
                if (!$sent) {
                    // Không ai nhận được: giữ lại để lượt sau gửi tiếp
                    if (++$fail < self::MAX_FAIL) {
                        self::save($table, 'fail_count', $fail);
                        self::save($table, 'fail_time', time());
                        break;
                    }
                } else {
                    self::save($table, 'last_sent', NV_CURRENTTIME);
                }
            }
            $fail = 0;
            self::save($table, 'fail_count', 0);
            self::save($table, 'last_id', $row['id']);
        }
    }

    public static function maxId(): int
    {
        global $db;

        return (int) $db->query('SELECT MAX(id) FROM ' . NV_NOTIFICATION_GLOBALTABLE)->fetchColumn();
    }

    /**
     * Soạn nội dung tin nhắn, dùng notification.php của module phát sinh giống trang quản trị
     */
    public static function message(array $row, bool $with_link): string
    {
        global $db, $nv_Lang, $global_config;

        $data = $row;
        $data['content'] = !empty($row['content']) ? unserialize($row['content'], ['allowed_classes' => false]) : [];
        $title = '';
        $link = '';

        $stmt = $db->prepare('SELECT module_file, custom_title FROM ' . NV_MODULES_TABLE . ' WHERE title = :title');
        $stmt->bindValue(':title', $row['module'], PDO::PARAM_STR);
        $stmt->execute();
        $mod = $stmt->fetch();

        if ($mod and is_file(NV_ROOTDIR . '/modules/' . $mod['module_file'] . '/notification.php')) {
            defined('NV_IS_FILE_SITEINFO') or define('NV_IS_FILE_SITEINFO', true);
            try {
                $nv_Lang->loadModule($mod['module_file'], false, true);
                $data = self::render(NV_ROOTDIR . '/modules/' . $mod['module_file'] . '/notification.php', $data);
                $title = (string) ($data['title'] ?? '');
                $link = (string) ($data['link'] ?? '');
            } catch (Throwable $e) {
                trigger_error($e->getMessage());
            }
            $nv_Lang->changeLang();
        }

        if ($title === '') {
            // Thông báo hệ thống hoặc module không tự soạn được nội dung
            $names = [
                'auto_deactive_cronjobs' => 'Một tác vụ định kỳ bị tắt do lỗi',
                'sendmail_failure' => 'Gửi email thất bại',
                'server_config_file_changed' => 'File cấu hình máy chủ bị thay đổi',
                'auto_deactive_module' => 'Một module bị tắt do lỗi'
            ];
            $title = $names[$row['type']] ?? (($mod['custom_title'] ?? $row['module']) . ': ' . $row['type']);
        }

        $sender = '';
        if ($row['send_from'] > 0) {
            $user = $db->query('SELECT username, first_name, last_name FROM ' . NV_USERS_GLOBALTABLE . ' WHERE userid = ' . (int) $row['send_from'])->fetch();
            if ($user) {
                $sender = nv_show_name_user($user['first_name'], $user['last_name'], $user['username']) . ' ';
            }
        }

        $clean = fn ($text) => trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $lines = [
            '🔔 ' . $clean($global_config['site_name']),
            $clean($sender . $title),
            nv_date('H:i d/m/Y', $row['add_time'])
        ];
        if ($with_link and $link !== '' and $link !== '#') {
            $lines[] = NV_MY_DOMAIN . str_replace('&amp;', '&', $link);
        }

        return implode("\n", $lines);
    }

    /**
     * Chạy notification.php trong phạm vi riêng để không đụng biến của cron
     */
    private static function render(string $file, array $data): array
    {
        global $db, $db_config, $nv_Lang, $global_config, $nv_Cache, $site_mods, $module_name;

        include $file;

        return $data;
    }
}
