<?php

/**
 * VinCMS - Module home: cấu hình đẩy thông báo qua Zalo Bot
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\home\Shared\ZaloNotice;

require_once NV_ROOTDIR . '/modules/' . $module_file . '/Shared/ZaloNotice.php';

$page_title = $nv_Lang->getModule('zalo_title');
$table = NV_PREFIXLANG . '_' . $module_data;
ZaloNotice::install($table);
$base_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=notify';

$config = ZaloNotice::config($table);
$message = '';
$is_error = false;
$found = [];
$action = $nv_Request->get_title('action', 'post', '');

if ($action !== '' and !csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
    $message = $nv_Lang->getGlobal('error_checkss');
    $is_error = true;
    $action = '';
}

if ($action === 'save') {
    $token = trim($nv_Request->get_string('token', 'post', ''));
    if ($token !== '' and !preg_match('/^[0-9]+:[A-Za-z0-9_\-]+$/', $token)) {
        $message = $nv_Lang->getModule('error_token');
        $is_error = true;
    } else {
        $recipients = [];
        foreach (explode("\n", $nv_Request->get_textarea('recipients', '', '')) as $line) {
            $line = trim(str_replace(['<br />', "\r"], '', $line));
            [$id, $name] = array_map('trim', explode('|', $line . '|'));
            if (preg_match('/^[A-Za-z0-9_\-\.]{1,64}$/', $id)) {
                $recipients[$id] = $name !== '' ? $name : $id;
            }
        }
        $all = $nv_Request->get_typed_array('all_modules', 'post', 'title', []);
        $chosen = $nv_Request->get_typed_array('modules', 'post', 'title', []);
        $active = (int) $nv_Request->get_bool('active', 'post', false);

        if ($token !== '') {
            ZaloNotice::save($table, 'token', $token);
        }
        // Bật lại sau khi tắt thì bỏ qua thông báo phát sinh trong lúc tắt
        if ($active and empty($config['active'])) {
            ZaloNotice::save($table, 'last_id', ZaloNotice::maxId());
            ZaloNotice::save($table, 'fail_count', 0);
        }
        ZaloNotice::save($table, 'active', $active);
        ZaloNotice::save($table, 'recipients', json_encode((object) $recipients, JSON_UNESCAPED_UNICODE));
        ZaloNotice::save($table, 'skip_modules', implode(',', array_diff($all, $chosen)));
        ZaloNotice::save($table, 'send_link', (int) $nv_Request->get_bool('send_link', 'post', false));
        if (!ZaloNotice::registerHook($module_name, $module_file)) {
            $message = $nv_Lang->getModule('error_hook');
            $is_error = true;
        } else {
            $message = $nv_Lang->getModule('saved');
        }
        nv_insert_logs(NV_LANG_DATA, $module_name, 'config', '', $admin_info['userid']);
    }
} elseif ($action === 'push') {
    // Cron hỏng không cản việc đẩy bằng tay
    if (array_diff(ZaloNotice::problems($config), ['why_hook'])) {
        $message = $nv_Lang->getModule('push_blocked');
        $is_error = true;
    } else {
        $before = ZaloNotice::pending($config);
        ZaloNotice::runTable($table);
        // Phần soạn tin đổi ngôn ngữ tạm, nạp lại ngôn ngữ của trang
        $nv_Lang->loadModule($module_file, false, true);
        $config = ZaloNotice::config($table);
        $done = $before - ZaloNotice::pending($config);
        $message = $before ? $nv_Lang->getModule('push_done', $done, $before) : $nv_Lang->getModule('push_none');
        $is_error = $before > 0 and $done == 0;
    }
} elseif ($action === 'find' or $action === 'test') {
    if (empty($config['token'])) {
        $message = $nv_Lang->getModule('need_token');
        $is_error = true;
    } elseif ($action === 'find') {
        $result = ZaloNotice::findChats($config['token']);
        $found = $result['chats'];
        if ($result['error'] !== '') {
            $message = $result['error'];
            $is_error = true;
        } elseif (!$found) {
            $message = $nv_Lang->getModule('find_empty');
            $is_error = true;
        } else {
            $recipients = ZaloNotice::recipients($config);
            foreach ($found as $id => $name) {
                $recipients[$id] = $name;
            }
            ZaloNotice::save($table, 'recipients', json_encode((object) $recipients, JSON_UNESCAPED_UNICODE));
            $message = $nv_Lang->getModule('find_ok', implode(', ', $found));
        }
    } else {
        if (!ZaloNotice::recipients($config)) {
            $message = $nv_Lang->getModule('need_recipient');
            $is_error = true;
        } else {
            [$sent, $error] = ZaloNotice::broadcast($config, $nv_Lang->getModule('test_text', $global_config['site_name']));
            $message = $error !== '' ? $error : $nv_Lang->getModule('test_ok', $sent);
            $is_error = $error !== '';
        }
    }
}

$config = ZaloNotice::config($table);
$lines = [];
foreach (ZaloNotice::recipients($config) as $id => $name) {
    $lines[] = $id . ' | ' . $name;
}

// Các module có thể phát sinh thông báo
$modules = [];
$skip = explode(',', $config['skip_modules']);
$result = $db->query('SELECT title, module_file, custom_title FROM ' . NV_MODULES_TABLE . ' WHERE act = 1 ORDER BY weight ASC');
while ($row = $result->fetch()) {
    if ($row['module_file'] != 'thongbao' and is_file(NV_ROOTDIR . '/modules/' . $row['module_file'] . '/notification.php')) {
        $modules[$row['title']] = ['title' => $row['custom_title'], 'on' => !in_array($row['title'], $skip, true)];
    }
}
foreach (['settings', 'modules'] as $name) {
    $modules[$name] = ['title' => $nv_Lang->getModule('system_' . $name), 'on' => !in_array($name, $skip, true)];
}

nv_home_admin_page('notify.tpl', [
    'FORM_ACTION' => nv_htmlspecialchars($base_url),
    'DATA' => $config,
    'HAS_TOKEN' => !empty($config['token']),
    'RECIPIENTS' => implode("\n", $lines),
    'MODULES' => $modules,
    'MESSAGE' => nv_htmlspecialchars($message),
    'IS_ERROR' => $is_error,
    'PROBLEMS' => ZaloNotice::problems($config),
    'PENDING' => ZaloNotice::pending($config),
    'LAST_SENT' => $config['last_sent'] ? nv_date('H:i d/m/Y', $config['last_sent']) : '',
    'LAST_RUN' => $config['last_run'] ? nv_date('H:i d/m/Y', $config['last_run']) : '',
    'LAST_ERROR' => nv_htmlspecialchars($config['last_error'])
]);
