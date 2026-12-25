<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_home_right')) {
    function nv_block_config_home_right($module, $data_block)
    {
        global $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_home_block_config_tpl('block.right.config.tpl', $module, $data_block);
    }

    function nv_block_config_home_right_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'catid' => $nv_Request->get_absint('config_catid', 'post', 0),
            'numrow' => max(1, min(50, $nv_Request->get_int('config_numrow', 'post', 6))),
            'cols' => $nv_Request->get_int('config_cols', 'post', 1) == 2 ? 2 : 1,
            'bg' => $nv_Request->get_title('config_bg', 'post', '') == 'light' ? 'light' : 'none'
        ]];
    }

    function nv_block_home_right($block_config)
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

        return nv_home_block_tpl('block.right.tpl', $module, [
            'CAT' => nv_home_row($cats[$block_config['catid']]),
            'ITEMS' => array_map('nv_home_row', nv_home_posts($data, $module, $block_config['catid'], $block_config['numrow'])),
            'BCONFIG' => $block_config
        ]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_home_right($block_config);
}
