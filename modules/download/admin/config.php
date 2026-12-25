<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_download_check_post();

    $sample = json_decode($module_config[$module_name]['sample'] ?? '', true);
    $action = $nv_Request->get_title('action', 'post', '');
    if ($action == 'sample_add') {
        if (!empty($sample)) {
            nv_download_reply('error', $nv_Lang->getModule('sample_exists'));
        }
        require_once NV_ROOTDIR . '/modules/' . $module_file . '/sample.php';
        nv_download_add_sample(NV_LANG_DATA, $module_name, $module_data, $module_upload, (int) $admin_info['admin_id']);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Add sample data', '', $admin_info['userid']);
        nv_download_reply('success');
    }
    if ($action == 'sample_del' and !empty($sample)) {
        // Chỉ xoá đúng những gì đã thêm; chuyên mục, nhóm còn dữ liệu khác thì giữ lại
        foreach (array_map('intval', $sample['rows'] ?? []) as $id) {
            nv_download_delete_files('id = ' . $id);
            foreach (['rows', 'content', 'group_rows', 'rating'] as $_t) {
                $db->query('DELETE FROM ' . nv_download_table($module_data, $_t) . ' WHERE id = ' . $id);
            }
        }
        foreach (array_reverse(array_map('intval', $sample['cats'] ?? [])) as $id) {
            $used = $db->query('SELECT COUNT(*) FROM ' . nv_download_table($module_data, 'rows') . ' WHERE catid = ' . $id)->fetchColumn()
                + $db->query('SELECT COUNT(*) FROM ' . nv_download_table($module_data, 'cat') . ' WHERE parentid = ' . $id)->fetchColumn();
            $used or $db->query('DELETE FROM ' . nv_download_table($module_data, 'cat') . ' WHERE catid = ' . $id);
        }
        foreach (array_map('intval', $sample['groups'] ?? []) as $id) {
            $db->query('SELECT COUNT(*) FROM ' . nv_download_table($module_data, 'group_rows') . ' WHERE gid = ' . $id)->fetchColumn()
                or $db->query('DELETE FROM ' . nv_download_table($module_data, 'groups') . ' WHERE gid = ' . $id);
        }
        require_once NV_ROOTDIR . '/modules/' . $module_file . '/sample.php';
        nv_download_sample_save(NV_LANG_DATA, $module_name, []);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete sample data', '', $admin_info['userid']);
        nv_download_reply('success');
    }

    $view = $nv_Request->get_title('home_view', 'post', 'list');
    $exts = [];
    foreach (preg_split('/[\s,;\.]+/', strtolower($nv_Request->get_title('file_ext', 'post', '')), -1, PREG_SPLIT_NO_EMPTY) as $ext) {
        preg_match('/^[a-z0-9]{1,10}$/', $ext) and !in_array($ext, NV_DOWNLOAD_FORBID_EXT, true) and $exts[$ext] = $ext;
    }
    if (empty($exts)) {
        nv_download_reply('error', $nv_Lang->getModule('error_ext'), ['input' => 'file_ext']);
    }
    $save = [
        'home_view' => in_array($view, NV_DOWNLOAD_HOME_VIEWS, true) ? $view : 'list',
        'home_cat_num' => (string) max(1, min(12, $nv_Request->get_int('home_cat_num', 'post', 5))),
        'per_page' => (string) max(1, min(100, $nv_Request->get_int('per_page', 'post', 12))),
        'max_size' => (string) max(1, min(10240, $nv_Request->get_int('max_size', 'post', 512))),
        'file_ext' => implode(',', $exts),
        'side_show' => (string) (int) $nv_Request->get_bool('side_show', 'post', false),
        'hotline' => $nv_Request->get_title('hotline', 'post', '', 50),
        'support_email' => $nv_Request->get_title('support_email', 'post', '', 100)
    ];
    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (:lang, :module, :name, :value)');
    foreach ($save as $name => $value) {
        $sth->execute([':lang' => NV_LANG_DATA, ':module' => $module_name, ':name' => $name, ':value' => $value]);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Config', '', $admin_info['userid']);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
    nv_download_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $dl_admin_url . '&' . NV_OP_VARIABLE . '=config']);
}

$page_title = $nv_Lang->getModule('config');
nv_download_admin_page('config.tpl', [
    'HAS_SAMPLE' => !empty(json_decode($module_config[$module_name]['sample'] ?? '', true)),
    'DATA' => [
        'home_view' => $module_config[$module_name]['home_view'] ?? 'list',
        'home_cat_num' => $module_config[$module_name]['home_cat_num'] ?? 5,
        'per_page' => $module_config[$module_name]['per_page'] ?? 12,
        'max_size' => $module_config[$module_name]['max_size'] ?? 512,
        'file_ext' => str_replace(',', ', ', $module_config[$module_name]['file_ext'] ?? ''),
        'side_show' => $module_config[$module_name]['side_show'] ?? 1,
        'hotline' => $module_config[$module_name]['hotline'] ?? '',
        'support_email' => $module_config[$module_name]['support_email'] ?? ''
    ]
]);
