<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_news_tabs')) {
    function nv_block_config_news_tabs($module, $data_block)
    {
        global $db, $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_news_block_config($module, 'block.tabs.config.tpl', [
            'CONFIG' => $data_block + ['numrow' => 5, 'days' => 30, 'gid' => 0],
            'GROUPS' => $db->query('SELECT gid, title FROM ' . nv_news_table($site_mods[$module]['module_data'], 'groups') . ' ORDER BY weight')->fetchAll()
        ]);
    }

    function nv_block_config_news_tabs_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'numrow' => max(1, min(20, $nv_Request->get_int('config_numrow', 'post', 5))),
            'days' => max(1, min(3650, $nv_Request->get_int('config_days', 'post', 30))),
            'gid' => $nv_Request->get_absint('config_gid', 'post', 0)
        ]];
    }

    function nv_block_news_tabs($block_config)
    {
        global $site_mods, $nv_Lang;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        $limit = $block_config['numrow'] ?? 5;
        $sources = [
            'tab_new' => ['limit' => $limit],
            'tab_read' => ['limit' => $limit, 'hits' => true, 'days' => $block_config['days'] ?? 30]
        ];
        // Tin hot lấy từ nhóm tin do quản trị chọn
        !empty($block_config['gid']) and $sources['tab_hot'] = ['limit' => $limit, 'gid' => $block_config['gid']];

        $tabs = [];
        foreach ($sources as $key => $opt) {
            $items = nv_news_query($site_mods[$module]['module_data'], $module, $site_mods[$module]['module_upload'], $opt);
            empty($items) or $tabs[$key] = $items;
        }
        if (empty($tabs)) {
            return '';
        }

        return nv_news_block_fetch($module, 'block.tabs.tpl', ['TABS' => $tabs, 'UID' => 'vnt' . (int) ($block_config['bid'] ?? 0)]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_news_tabs($block_config);
}
