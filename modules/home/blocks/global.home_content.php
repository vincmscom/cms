<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_home_content')) {
    function nv_block_config_home_content($module, $data_block)
    {
        global $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_home_block_config_tpl('block.content.config.tpl', $module, $data_block);
    }

    function nv_block_config_home_content_submit($module)
    {
        global $nv_Request;

        $style = $nv_Request->get_title('config_style', 'post', '');
        $bg = $nv_Request->get_title('config_bg', 'post', '');

        return ['error' => [], 'config' => [
            'catid' => $nv_Request->get_absint('config_catid', 'post', 0),
            'numrow' => max(1, min(50, $nv_Request->get_int('config_numrow', 'post', 12))),
            'style' => in_array($style, ['cards', 'media', 'logos'], true) ? $style : 'cards',
            'cols' => max(1, min(6, $nv_Request->get_int('config_cols', 'post', 3))),
            'showcat' => (int) $nv_Request->get_bool('config_showcat', 'post', false),
            'bg' => $bg == 'light' ? 'light' : 'none'
        ]];
    }

    function nv_block_home_content($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];

        $cats = nv_home_cats($data, $module);
        if (empty($cats[$block_config['catid']]['status'])) {
            return '';
        }
        $cat = nv_home_row($cats[$block_config['catid']]);
        $items = array_map('nv_home_row', nv_home_posts($data, $module, $block_config['catid'], $block_config['numrow']));
        if (empty($items) and empty($block_config['showcat'])) {
            return '';
        }

        return nv_home_block_tpl('block.content.tpl', $module, [
            'CAT' => $cat,
            'ITEMS' => $items,
            'BCONFIG' => $block_config
        ]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_home_content($block_config);
}
