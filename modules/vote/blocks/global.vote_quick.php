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

if (!nv_function_exists('nv_block_vote_quick')) {
    function nv_block_config_vote_quick($module, $data_block)
    {
        global $site_mods, $db;

        $rows = $db->query('SELECT id, title FROM ' . NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'] . '_poll WHERE act = 1 ORDER BY id DESC LIMIT 200')->fetchAll();
        $html = '<div class="row mb-3"><label class="col-sm-3 col-form-label">Cuộc thăm dò</label><div class="col-sm-9"><select class="form-select" name="config_poll_id"><option value="0">Mới nhất đang diễn ra</option>';
        foreach ($rows as $row) {
            $html .= '<option value="' . $row['id'] . '"' . ((int) ($data_block['poll_id'] ?? 0) === (int) $row['id'] ? ' selected' : '') . '>' . $row['title'] . '</option>';
        }

        return $html . '</select></div></div>';
    }

    function nv_block_config_vote_quick_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => ['poll_id' => $nv_Request->get_absint('config_poll_id', 'post', 0)]];
    }

    function nv_block_vote_quick($block_config)
    {
        global $site_mods, $module_config, $nv_Lang, $user_info;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        $module_file = $site_mods[$module]['module_file'];
        $module_data = $site_mods[$module]['module_data'];
        require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

        $id = (int) ($block_config['poll_id'] ?? 0);
        $where = vote_public_where() . ($id ? ' AND p.id = ' . $id : ' AND (p.end_time = 0 OR p.end_time > ' . NV_CURRENTTIME . ')');
        $poll = vote_polls($module_data, $where, 'p.start_time DESC, p.id DESC', 1)[0] ?? [];
        if (empty($poll)) {
            return '';
        }

        addition_module_assets($module, 'both');
        $nv_Lang->loadModule($module_file, loadtmp: true);
        $userid = defined('NV_IS_USER') ? (int) $user_info['userid'] : 0;
        $poll = vote_prepare($module, $module_data, $poll, (int) $module_config[$module]['show_result'], $userid);
        $content = vote_box($module, $poll, nv_module_captcha($module), true);
        $nv_Lang->changeLang();

        return $content;
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_vote_quick($block_config);
}
