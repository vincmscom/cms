<?php

/**
 * VinCMS - Quản trị đa ngôn ngữ kiểu nội dung dùng chung và dịch bằng AI
 * Dựa trên NukeViet 5, giấy phép GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_LANG')) {
    exit('Stop!!!');
}

use NukeViet\I18n\Store;
use NukeViet\I18n\Translator;

$page_title = $nv_Lang->getModule('i18n');
$base_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $op;
$base_url_js = str_replace('&amp;', '&', $base_url);

// Tạo bảng dịch nếu chưa có
Store::install($db, $db_config['prefix']);
Store::$db = $db;
Store::$prefix = $db_config['prefix'];

$source_lang = $global_config['i18n_source'];
$virtual_langs = $global_config['i18n_langs_array'];
$is_shared = !empty($global_config['i18n_shared']);
if (!Store::$enabled) {
    // Chế độ chưa bật: vẫn nạp khai báo để xem trước module nào dịch được
    Store::$source = $source_lang;
    Store::$langs = $virtual_langs;
    Store::buildRegistry($db_config['prefix'] . '_' . $source_lang, nv_sys_mods($source_lang));
}

$cfg = Store::config();
$tab = $nv_Request->get_title('tab', 'get,post', 'content');
in_array($tab, ['settings', 'content', 'items', 'edit', 'ui'], true) or $tab = 'content';

/**
 * Lưu một cấu hình
 */
function nv_i18n_save_config($lang, $module, $name, $value)
{
    global $db;

    $sth = $db->prepare('INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (:lang, :module, :name, :value) ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)');
    $sth->execute([':lang' => $lang, ':module' => $module, ':name' => $name, ':value' => (string) $value]);
}

/**
 * Đọc file ngôn ngữ, trả về [lang_translator, lang_global, lang_module]
 */
function nv_i18n_read_langfile($file)
{
    $lang_translator = $lang_global = $lang_module = [];
    if (is_file($file)) {
        include $file;
    }

    return [$lang_translator, $lang_global, $lang_module];
}

/**
 * Ghi file ngôn ngữ theo định dạng chuẩn của NukeViet
 */
function nv_i18n_write_langfile($file, $translator, $global, $module)
{
    $c = "<?php\n\n/**\n * NukeViet Content Management System\n * @version 5.x\n * @license GNU/GPL version 2 or any later version\n */\n\nif (!defined('NV_MAINFILE')) {\n    exit('Stop!!!');\n}\n\n";
    foreach ($translator as $k => $v) {
        $c .= '$lang_translator[' . var_export((string) $k, true) . '] = ' . var_export($v, true) . ";\n";
    }
    if (!empty($translator)) {
        $c .= "\n";
    }
    foreach ($global as $k => $v) {
        $c .= '$lang_global[' . var_export((string) $k, true) . '] = ' . var_export($v, true) . ";\n";
    }
    foreach ($module as $k => $v) {
        $c .= '$lang_module[' . var_export((string) $k, true) . '] = ' . var_export($v, true) . ";\n";
    }
    $dir = dirname($file);
    if (!is_dir($dir)) {
        nv_mkdir(dirname($dir), basename($dir));
    }

    return file_put_contents($file, $c, LOCK_EX) !== false;
}

/**
 * Danh sách file chữ giao diện ngoài site của ngôn ngữ gốc
 *
 * @return array key => ['src' => đường dẫn file gốc, 'dst' => mẫu đường dẫn đích với {lang}]
 */
function nv_i18n_ui_files($source_lang)
{
    $files = [];
    // functions.php của thư mục ngôn ngữ là code (hàm plural...), không phải file chữ nên không dịch
    $files['core:global'] = ['label' => 'includes/language/' . $source_lang . '/global.php', 'src' => NV_ROOTDIR . '/includes/language/' . $source_lang . '/global.php', 'dst' => NV_ROOTDIR . '/includes/language/{lang}/global.php'];
    foreach (nv_scandir(NV_ROOTDIR . '/themes', '/^[a-zA-Z0-9\_\-]+$/') as $theme) {
        $f = NV_ROOTDIR . '/themes/' . $theme . '/language/' . $source_lang . '.php';
        if (is_file($f)) {
            $files['theme:' . $theme] = ['label' => 'themes/' . $theme . '/language/' . $source_lang . '.php', 'src' => $f, 'dst' => NV_ROOTDIR . '/themes/' . $theme . '/language/{lang}.php'];
        }
    }
    foreach (nv_scandir(NV_ROOTDIR . '/modules', '/^[a-zA-Z0-9\_\-]+$/') as $mod) {
        $f = NV_ROOTDIR . '/modules/' . $mod . '/language/' . $source_lang . '.php';
        if (is_file($f)) {
            $files['module:' . $mod] = ['label' => 'modules/' . $mod . '/language/' . $source_lang . '.php', 'src' => $f, 'dst' => NV_ROOTDIR . '/modules/' . $mod . '/language/{lang}.php'];
        }
    }

    return $files;
}

/**
 * Số khóa chưa có trong file đích
 */
function nv_i18n_ui_missing($file, $lang)
{
    [, $sg, $sm] = nv_i18n_read_langfile($file['src']);
    [, $dg, $dm] = nv_i18n_read_langfile(str_replace('{lang}', $lang, $file['dst']));
    $missing = 0;
    foreach ($sg as $k => $v) {
        is_string($v) && !isset($dg[$k]) && ++$missing;
    }
    foreach ($sm as $k => $v) {
        is_string($v) && !isset($dm[$k]) && ++$missing;
    }

    return [$missing, count($sg) + count($sm), is_file(str_replace('{lang}', $lang, $file['dst']))];
}

$checkss = csrf_create($csrf_key);

// ----------------------------------------------------------------------
// Xử lý thao tác
// ----------------------------------------------------------------------
if ($nv_Request->isset_request('action', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => 'Wrong session']);
    }
    $action = $nv_Request->get_title('action', 'post', '');

    if ($action == 'settings') {
        if (!defined('NV_IS_GODADMIN')) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('admin_no_allow_func')]);
        }
        $shared = $nv_Request->get_int('i18n_shared', 'post', 0) ? 1 : 0;
        $src = $nv_Request->get_title('i18n_source', 'post', $global_config['site_lang']);
        isset($language_array[$src]) && in_array($src, $global_config['setup_langs'], true) or $src = $global_config['site_lang'];
        $langs = $nv_Request->get_typed_array('i18n_langs', 'post', 'title', []);
        $langs = array_values(array_filter(array_unique($langs), function ($l) use ($language_array, $src) {
            return preg_match('/^[a-z]{2}$/', $l) and isset($language_array[$l]) and $l !== $src;
        }));
        if ($shared and empty($global_config['lang_multi'])) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('i18n_need_lang_multi')]);
        }

        nv_i18n_save_config('sys', 'global', 'i18n_shared', $shared);
        nv_i18n_save_config('sys', 'global', 'i18n_source', $src);
        nv_i18n_save_config('sys', 'global', 'i18n_langs', implode(',', $langs));

        $provider = $nv_Request->get_title('provider', 'post', 'anthropic');
        in_array($provider, Translator::PROVIDERS, true) or $provider = 'anthropic';
        nv_i18n_save_config('sys', 'i18n', 'provider', $provider);
        nv_i18n_save_config('sys', 'i18n', 'model', $nv_Request->get_title('model', 'post', ''));
        $api_url = $nv_Request->get_title('api_url', 'post', '');
        // Khóa API đi kèm mỗi lần gọi: chỉ cho http:// khi máy chủ AI chạy trên chính máy này
        if ($api_url !== '' and !preg_match('#^https://#i', $api_url) and !preg_match('#^http://(localhost|127\.0\.0\.1|\[::1\])(:[0-9]+)?(/|$)#i', $api_url)) {
            nv_jsonOutput(['status' => 'error', 'input' => 'api_url', 'mess' => $nv_Lang->getModule('i18n_api_url_error')]);
        }
        nv_i18n_save_config('sys', 'i18n', 'api_url', $api_url);
        $effort = $nv_Request->get_title('effort', 'post', 'low');
        in_array($effort, ['low', 'medium', 'high', 'xhigh', 'max'], true) or $effort = 'low';
        nv_i18n_save_config('sys', 'i18n', 'effort', $effort);
        nv_i18n_save_config('sys', 'i18n', 'glossary', mb_substr($nv_Request->get_textarea('glossary', '', '', false, false), 0, 5000));
        nv_i18n_save_config('sys', 'i18n', 'tone', $nv_Request->get_title('tone', 'post', ''));
        nv_i18n_save_config('sys', 'i18n', 'auto', $nv_Request->get_int('auto', 'post', 0) ? 1 : 0);
        nv_i18n_save_config('sys', 'i18n', 'batch_seconds', max(5, min(60, $nv_Request->get_int('batch_seconds', 'post', 20))));

        // Khóa API: để trống thì giữ khóa cũ; đánh dấu xóa thì xóa. Lưu dạng mã hóa, không hiện lại ra form
        $api_key = trim($nv_Request->get_string('api_key', 'post', ''));
        if ($nv_Request->get_int('api_key_delete', 'post', 0)) {
            nv_i18n_save_config('sys', 'i18n', 'api_key', '');
        } elseif ($api_key !== '') {
            nv_i18n_save_config('sys', 'i18n', 'api_key', $crypt->encrypt($api_key));
        }

        if ($shared) {
            foreach ($langs as $l) {
                Store::prepareVirtualLang($db, $db_config['prefix'], $l, $src);
                Store::langAssets($l);
            }
            // Tác vụ tự động dịch hàng chờ
            $exists = $db->query('SELECT COUNT(*) FROM ' . NV_CRONJOBS_GLOBALTABLE . " WHERE run_file='i18n_queue.php'")->fetchColumn();
            if (!$exists) {
                $cols = [];
                foreach ($db->columns_array(NV_CRONJOBS_GLOBALTABLE) as $col => $row) {
                    preg_match('/^([a-z]{2})_cron_name$/', $col) && $cols[] = $col;
                }
                $sql = 'INSERT INTO ' . NV_CRONJOBS_GLOBALTABLE . ' (start_time, inter_val, inter_val_type, run_file, run_func, params, del, is_sys, act, last_time, last_result' . (empty($cols) ? '' : ', ' . implode(', ', $cols)) . ") VALUES (" . NV_CURRENTTIME . ", 5, 0, 'i18n_queue.php', 'cron_i18n_queue', '', 0, 1, 1, 0, 0" . str_repeat(', ' . $db->quote('VinCMS i18n: AI translation queue'), count($cols)) . ')';
                $db->exec($sql);
            }
        }

        nv_save_file_config_global();
        $nv_Cache->delAll();
        nv_insert_logs(NV_LANG_DATA, $module_name, 'i18n settings', ($shared ? 'on' : 'off') . ' ' . $src . ' > ' . implode(',', $langs), $admin_info['userid']);

        $warn = [];
        foreach ($langs as $l) {
            if (!file_exists(NV_ROOTDIR . '/includes/language/' . $l . '/global.php')) {
                $warn[] = $nv_Lang->getModule('i18n_need_ui', $language_array[$l]['name'] ?? $l);
            }
            if (in_array($l, $global_config['setup_langs'], true)) {
                $warn[] = $nv_Lang->getModule('i18n_lang_is_setup', $language_array[$l]['name'] ?? $l);
            }
        }
        nv_jsonOutput(['status' => 'success', 'mess' => empty($warn) ? $nv_Lang->getModule('nv_setting_save') : implode(' ', $warn), 'warning' => !empty($warn), 'refresh' => 1, 'timeout' => empty($warn) ? 1500 : 6000]);
    }

    if ($action == 'test') {
        try {
            $tr = Store::translator();
            $to = $virtual_langs[0] ?? 'en';
            $out = $tr->translate(['a' => ['text' => $nv_Lang->getModule('i18n_test_text'), 'type' => 'text']], Store::langName($source_lang), Store::langName($to));
            nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('i18n_test_ok') . ' ' . nv_htmlspecialchars($out['a'])]);
        } catch (Throwable $e) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('i18n_test_error') . ' ' . nv_htmlspecialchars($e->getMessage())]);
        }
    }

    if (!$is_shared and in_array($action, ['scan', 'process', 'requeue', 'save_item'], true)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('i18n_not_enabled')]);
    }

    if ($action == 'scan') {
        $n = Store::scan(5000);
        nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('i18n_scan_done', $n), 'refresh' => 1]);
    }

    if ($action == 'process') {
        Store::scan();
        $r = Store::process(25);
        if ($r['message'] !== '') {
            nv_jsonOutput(['status' => 'error', 'mess' => nv_htmlspecialchars($r['message'])]);
        }
        nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('i18n_process_done', $r['done'], $r['errors'], $r['left']), 'warning' => $r['errors'] > 0, 'refresh' => 1, 'timeout' => 3000]);
    }

    if ($action == 'requeue') {
        $m = $nv_Request->get_title('module', 'post', '');
        $t = $nv_Request->get_title('type', 'post', '');
        $force = $nv_Request->get_int('force', 'post', 0) ? true : false;
        if (!Store::getType($m, $t) and $t !== '_str') {
            nv_jsonOutput(['status' => 'error', 'mess' => 'Type?']);
        }
        $n = Store::requeue($m, $t, null, $force);
        nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('i18n_requeue_done', $n), 'refresh' => 1]);
    }

    if ($action == 'save_item') {
        $m = $nv_Request->get_title('module', 'post', '');
        $t = $nv_Request->get_title('type', 'post', '');
        $id = $nv_Request->get_title('id', 'post', '');
        $lang = $nv_Request->get_title('lang', 'post', '');
        $spec = Store::getType($m, $t);
        if (!in_array($lang, $virtual_langs, true) or (!$spec and $t !== '_str')) {
            nv_jsonOutput(['status' => 'error', 'mess' => 'Data?']);
        }
        $src = nv_i18n_source_row($m, $t, $id);
        $fields = $t === '_str' ? ['text' => 'text'] : $spec['fields'];
        $values = $nv_Request->get_array('tr', 'post', []);
        $locks = $nv_Request->get_typed_array('lock', 'post', 'int', []);
        foreach ($fields as $f => $ftype) {
            if (!isset($values[$f])) {
                continue;
            }
            // Giá trị đã qua bộ lọc an toàn của Request; trường văn bản thường bỏ thẻ HTML
            $v = trim((string) $values[$f]);
            if ($ftype !== 'html') {
                $v = htmlspecialchars(strip_tags(nv_unhtmlspecialchars($v)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
            }
            Store::saveManual($m, $t, $id, $lang, $f, $v, !empty($locks[$f]), (string) ($src[$f] ?? ''));
        }
        $nv_Cache->delMod($m === 'global' ? 'modules' : $m, $lang);
        $nv_Cache->delMod('i18n');
        nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('nv_setting_save')]);
    }

    if ($action == 'ui') {
        if (!defined('NV_IS_GODADMIN')) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('admin_no_allow_func')]);
        }
        $key = $nv_Request->get_title('file', 'post', '');
        $lang = $nv_Request->get_title('lang', 'post', '');
        $files = nv_i18n_ui_files($source_lang);
        if (!isset($files[$key]) or !preg_match('/^[a-z]{2}$/', $lang) or !isset($language_array[$lang]) or $lang === $source_lang) {
            nv_jsonOutput(['status' => 'error', 'mess' => 'Data?']);
        }
        $file = $files[$key];
        $dst = str_replace('{lang}', $lang, $file['dst']);
        [$st, $sg, $sm] = nv_i18n_read_langfile($file['src']);
        [$dt, $dg, $dm] = nv_i18n_read_langfile($dst);
        $todo = [];
        foreach ($sg as $k => $v) {
            if (is_string($v) and !isset($dg[$k]) and trim($v) !== '') {
                $todo['g_' . $k] = ['text' => $v, 'type' => str_contains($v, '<') ? 'html' : 'text'];
            }
        }
        foreach ($sm as $k => $v) {
            if (is_string($v) and !isset($dm[$k]) and trim($v) !== '') {
                $todo['m_' . $k] = ['text' => $v, 'type' => str_contains($v, '<') ? 'html' : 'text'];
            }
        }
        if (!empty($todo)) {
            // File lớn cần nhiều lượt gọi AI
            function_exists('set_time_limit') && @set_time_limit(600);
            try {
                $tr = Store::translator();
                $out = $tr->translate($todo, Store::langName($source_lang), Store::langName($lang));
            } catch (Throwable $e) {
                nv_jsonOutput(['status' => 'error', 'mess' => nv_htmlspecialchars($e->getMessage())]);
            }
        } else {
            $out = [];
        }
        // Giữ thứ tự khóa của file gốc, khóa đã có ở file đích giữ nguyên (có thể đã sửa tay)
        $ng = $nm = [];
        foreach ($sg as $k => $v) {
            $ng[$k] = $dg[$k] ?? (isset($out['g_' . $k]) ? Store::sanitize((string) $v, (string) $out['g_' . $k], false) : $v);
        }
        foreach ($sm as $k => $v) {
            $nm[$k] = $dm[$k] ?? (isset($out['m_' . $k]) ? Store::sanitize((string) $v, (string) $out['m_' . $k], false) : $v);
        }
        // Khóa riêng của file đích không có ở file gốc thì giữ lại
        $ng += $dg;
        $nm += $dm;
        // Một số khóa hệ thống của file global phải theo ngôn ngữ đích
        if ($key === 'core:global') {
            $ng['Content_Language'] = $lang;
            $ng['LanguageName'] = strtolower($language_array[$lang]['language'] ?? $lang);
            if (empty($dg['locale'])) {
                $ng['locale'] = $language_array[$lang]['locale'] ?? ($lang . '_' . strtoupper($lang) . '.utf8');
            }
        }
        $nt = $dt ?: $st;
        $nt['info'] = 'AI translated by VinCMS i18n from ' . $source_lang . ' (' . date('Y-m-d', NV_CURRENTTIME) . ')';
        if (!nv_i18n_write_langfile($dst, $nt, $ng, $nm)) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('i18n_ui_write_error', str_replace(NV_ROOTDIR . '/', '', $dst))]);
        }
        // index.html cho thư mục ngôn ngữ mới
        $dir = dirname($dst);
        if (!file_exists($dir . '/index.html')) {
            file_put_contents($dir . '/index.html', '');
        }
        // Ngôn ngữ mới cần includes/language/xx/functions.php (hàm plural...), lấy bản tiếng Anh làm mẫu
        if ($key === 'core:global' and !file_exists($dir . '/functions.php') and file_exists(NV_ROOTDIR . '/includes/language/en/functions.php')) {
            copy(NV_ROOTDIR . '/includes/language/en/functions.php', $dir . '/functions.php');
        }
        if ($key === 'core:global') {
            // File ngôn ngữ của thư viện JS còn thiếu thì tạm dùng bản tiếng Anh
            Store::langAssets($lang);
            // Cập nhật danh sách ngôn ngữ có giao diện trong config_global.php
            nv_save_file_config_global();
            $nv_Cache->delAll();
        }
        nv_jsonOutput(['status' => 'success', 'mess' => $nv_Lang->getModule('i18n_ui_done', count($out), str_replace(NV_ROOTDIR . '/', '', $dst)), 'refresh' => 1]);
    }

    nv_jsonOutput(['status' => 'error', 'mess' => 'Action?']);
}

/**
 * Đọc dòng gốc của một item
 */
function nv_i18n_source_row($m, $t, $id)
{
    global $db, $db_config, $global_config;

    if ($t === '_str') {
        $sth = $db->prepare('SELECT value FROM ' . $db_config['prefix'] . "_i18n_content WHERE module=:m AND item_type='_str' AND item_id=:i AND lang=:l AND field='text'");
        $sth->execute([':m' => $m, ':i' => $id, ':l' => $global_config['i18n_source']]);

        return ['text' => (string) $sth->fetchColumn()];
    }
    $spec = Store::getType($m, $t);
    if (!$spec) {
        return [];
    }
    $cols = array_unique(array_merge($spec['pks'], array_keys($spec['fields'])));
    Store::suspend();
    $row = $db->query('SELECT `' . implode('`, `', $cols) . '` FROM ' . $spec['table'] . ' WHERE ' . Store::whereId($spec, $id, $db))->fetch();
    Store::resume();

    return $row ?: [];
}

// ----------------------------------------------------------------------
// Hiển thị
// ----------------------------------------------------------------------
$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('translate.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('OP', $op);
$tpl->assign('TAB', $tab);
$tpl->assign('BASE_URL', $base_url);
$tpl->assign('CHECKSS', $checkss);
$tpl->assign('GCONFIG', $global_config);
$tpl->assign('IS_SHARED', $is_shared);
$tpl->assign('IS_GODADMIN', defined('NV_IS_GODADMIN'));
$tpl->assign('SOURCE_LANG', $source_lang);
$tpl->assign('VLANGS', $virtual_langs);
$tpl->assign('LANGUAGE_ARRAY', $language_array);
$tpl->assign('CFG', array_merge($cfg, ['api_key' => '', 'has_key' => $cfg['api_key'] !== '']));
$tpl->assign('PROVIDERS', Translator::PROVIDERS);

if ($tab == 'settings') {
    $saved_langs = array_filter(explode(',', (string) ($global_config['i18n_langs'] ?? '')));
    $lang_options = [];
    foreach ($language_array as $k => $v) {
        $lang_options[$k] = [
            'key' => $k,
            'name' => $v['name'] ?? $k,
            'language' => $v['language'] ?? $k,
            'checked' => in_array($k, $saved_langs, true),
            'has_ui' => file_exists(NV_ROOTDIR . '/includes/language/' . $k . '/global.php'),
            'is_setup' => in_array($k, $global_config['setup_langs'], true)
        ];
    }
    uasort($lang_options, function ($a, $b) {
        return ($b['checked'] <=> $a['checked']) ?: ($b['has_ui'] <=> $a['has_ui']) ?: strcmp($a['language'], $b['language']);
    });
    $tpl->assign('LANG_OPTIONS', $lang_options);
    $tpl->assign('SAVED_LANGS', $saved_langs);
} elseif ($tab == 'content') {
    $stats = $is_shared ? Store::stats() : [];
    $rows = [];
    foreach (Store::types() as $spec) {
        $k = $spec['module'] . '|' . $spec['type'];
        $rows[] = ['module' => $spec['module'], 'type' => $spec['type'], 'label' => $spec['label'], 'fields' => implode(', ', array_keys($spec['fields'])), 'stats' => $stats[$k] ?? []];
    }
    $rows[] = ['module' => '*', 'type' => '_str', 'label' => $nv_Lang->getModule('i18n_strings'), 'fields' => 'text', 'stats' => []];
    // Thống kê chuỗi gộp mọi nhóm
    foreach ($stats as $k => $st) {
        if (str_ends_with($k, '|_str')) {
            foreach ($st as $l => $states) {
                foreach ($states as $s => $n) {
                    $rows[count($rows) - 1]['stats'][$l][$s] = ($rows[count($rows) - 1]['stats'][$l][$s] ?? 0) + $n;
                }
            }
        }
    }
    $tpl->assign('ROWS', $rows);
    $usage = [];
    if ($is_shared) {
        $usage = $db->query('SELECT * FROM ' . $db_config['prefix'] . '_i18n_usage ORDER BY day DESC LIMIT 14')->fetchAll();
    }
    $tpl->assign('USAGE', $usage);
    $errors = $is_shared ? $db->query('SELECT module, item_type, item_id, lang, error, updated FROM ' . $db_config['prefix'] . '_i18n_items WHERE state=2 ORDER BY updated DESC LIMIT 10')->fetchAll() : [];
    $tpl->assign('ERRORS', $errors);
} elseif ($tab == 'items') {
    $m = $nv_Request->get_title('module', 'get', '');
    $t = $nv_Request->get_title('type', 'get', '');
    $lang = $nv_Request->get_title('lang', 'get', $virtual_langs[0] ?? '');
    in_array($lang, $virtual_langs, true) or $lang = $virtual_langs[0] ?? '';
    $q = $nv_Request->get_title('q', 'get', '');
    $page = max(1, $nv_Request->get_int('page', 'get', 1));
    $per_page = 30;
    $items = [];
    $total = 0;
    $spec = Store::getType($m, $t);
    if ($is_shared and $lang !== '' and ($spec or $t === '_str')) {
        if ($t === '_str') {
            $where = 'c.item_type=\'_str\' AND c.lang=' . $db->quote($source_lang) . ($m !== '*' ? ' AND c.module=' . $db->quote($m) : '');
            $q !== '' && $where .= ' AND c.value LIKE ' . $db->quote('%' . $db->dblikeescape($q) . '%');
            $total = $db->query('SELECT COUNT(*) FROM ' . $db_config['prefix'] . '_i18n_content c WHERE ' . $where)->fetchColumn();
            $res = $db->query('SELECT c.module, c.item_id, c.value AS source, t.value AS tr, t.status, i.state FROM ' . $db_config['prefix'] . '_i18n_content c
                LEFT JOIN ' . $db_config['prefix'] . '_i18n_content t ON (t.module=c.module AND t.item_type=c.item_type AND t.item_id=c.item_id AND t.lang=' . $db->quote($lang) . " AND t.field='text')
                LEFT JOIN " . $db_config['prefix'] . '_i18n_items i ON (i.module=c.module AND i.item_type=c.item_type AND i.item_id=c.item_id AND i.lang=' . $db->quote($lang) . ')
                WHERE ' . $where . ' ORDER BY c.updated DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
            while ($r = $res->fetch()) {
                $items[] = ['module' => $r['module'], 'id' => $r['item_id'], 'source' => nv_clean60(strip_tags($r['source']), 120), 'tr' => nv_clean60(strip_tags((string) $r['tr']), 120), 'manual' => (int) $r['status'] === 1, 'state' => $r['state']];
            }
        } else {
            $title_field = '';
            foreach ($spec['fields'] as $f => $ft) {
                if ($ft === 'text') {
                    $title_field = $f;
                    break;
                }
            }
            $title_field === '' && $title_field = array_key_first($spec['fields']);
            $where = $spec['where'] !== '' ? $spec['where'] : '1';
            $q !== '' && $where .= ' AND s.`' . $title_field . '` LIKE ' . $db->quote('%' . $db->dblikeescape($q) . '%');
            Store::suspend();
            $total = $db->query('SELECT COUNT(*) FROM ' . $spec['table'] . ' s WHERE ' . $where)->fetchColumn();
            $idExpr = Store::idSql($spec, 's');
            $res = $db->query('SELECT ' . $idExpr . ' AS id, s.`' . $title_field . '` AS source, t.value AS tr, t.status, i.state FROM ' . $spec['table'] . ' s
                LEFT JOIN ' . $db_config['prefix'] . '_i18n_content t ON (t.module=' . $db->quote($spec['module']) . ' AND t.item_type=' . $db->quote($spec['type']) . ' AND t.item_id=' . $idExpr . ' AND t.lang=' . $db->quote($lang) . ' AND t.field=' . $db->quote($title_field) . ')
                LEFT JOIN ' . $db_config['prefix'] . '_i18n_items i ON (i.module=' . $db->quote($spec['module']) . ' AND i.item_type=' . $db->quote($spec['type']) . ' AND i.item_id=' . $idExpr . ' AND i.lang=' . $db->quote($lang) . ')
                WHERE ' . $where . ' ORDER BY s.`' . $spec['pks'][0] . '` DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
            while ($r = $res->fetch()) {
                $items[] = ['module' => $spec['module'], 'id' => $r['id'], 'source' => nv_clean60(strip_tags((string) $r['source']), 120), 'tr' => nv_clean60(strip_tags((string) $r['tr']), 120), 'manual' => (int) $r['status'] === 1, 'state' => $r['state']];
            }
            Store::resume();
        }
    }
    $url = $base_url . '&amp;tab=items&amp;module=' . urlencode($m) . '&amp;type=' . urlencode($t) . '&amp;lang=' . $lang . ($q !== '' ? '&amp;q=' . urlencode($q) : '');
    $tpl->assign('ITEMS', $items);
    $tpl->assign('ITEMS_MODULE', $m);
    $tpl->assign('ITEMS_TYPE', $t);
    $tpl->assign('ITEMS_LANG', $lang);
    $tpl->assign('ITEMS_Q', $q);
    $tpl->assign('ITEMS_LABEL', $t === '_str' ? $nv_Lang->getModule('i18n_strings') : ($spec['label'] ?? $t));
    $tpl->assign('GENERATE_PAGE', nv_generate_page($url, $total, $per_page, $page));
} elseif ($tab == 'edit') {
    $m = $nv_Request->get_title('module', 'get', '');
    $t = $nv_Request->get_title('type', 'get', '');
    $id = $nv_Request->get_title('id', 'get', '');
    $lang = $nv_Request->get_title('lang', 'get', '');
    $spec = Store::getType($m, $t);
    if (!in_array($lang, $virtual_langs, true) or (!$spec and $t !== '_str')) {
        nv_redirect_location(str_replace('&amp;', '&', $base_url));
    }
    $src = nv_i18n_source_row($m, $t, $id);
    $tr = Store::getTranslation($m, $t, $id, $lang);
    $fields = [];
    foreach (($t === '_str' ? ['text' => 'text'] : $spec['fields']) as $f => $ft) {
        $fields[] = [
            'name' => $f,
            'type' => $ft,
            'source' => (string) ($src[$f] ?? ''),
            'value' => (string) ($tr[$f]['value'] ?? ''),
            'locked' => (int) ($tr[$f]['status'] ?? 0) === Store::STATUS_MANUAL
        ];
    }
    $tpl->assign('EDIT', ['module' => $m, 'type' => $t, 'id' => $id, 'lang' => $lang, 'label' => $t === '_str' ? $nv_Lang->getModule('i18n_strings') : $spec['label']]);
    $tpl->assign('FIELDS', $fields);
} elseif ($tab == 'ui') {
    $files = nv_i18n_ui_files($source_lang);
    $ui = [];
    $ui_langs = $virtual_langs ?: array_filter(explode(',', (string) ($global_config['i18n_langs'] ?? '')));
    foreach ($files as $key => $file) {
        $row = ['key' => $key, 'label' => $file['label'], 'langs' => []];
        foreach ($ui_langs as $l) {
            [$missing, $total, $exists] = nv_i18n_ui_missing($file, $l);
            $row['langs'][$l] = ['missing' => $missing, 'total' => $total, 'exists' => $exists];
        }
        $ui[] = $row;
    }
    $tpl->assign('UI', $ui);
    $tpl->assign('UI_LANGS', $ui_langs);
}

$contents = $tpl->fetch('translate.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
