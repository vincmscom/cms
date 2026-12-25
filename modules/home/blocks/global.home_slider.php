<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_home_slider')) {
    function nv_block_config_home_slider($module, $data_block)
    {
        global $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_home_block_config_tpl('block.slider.config.tpl', $module, $data_block);
    }

    function nv_block_config_home_slider_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'catid' => $nv_Request->get_absint('config_catid', 'post', 0),
            'numrow' => max(1, min(30, $nv_Request->get_int('config_numrow', 'post', 10))),
            'interval' => max(0, min(60, $nv_Request->get_int('config_interval', 'post', 5))),
            'imgmode' => $nv_Request->get_title('config_imgmode', 'post', '') == 'full' ? 'full' : 'cover'
        ]];
    }

    function nv_block_home_slider($block_config)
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
        $items = array_values(array_map('nv_home_row', nv_home_posts($data, $module, $block_config['catid'], $block_config['numrow'])));
        if (empty($items)) {
            return '';
        }

        return nv_home_block_tpl('block.slider.tpl', $module, [
            'ITEMS' => $items,
            'BCONFIG' => $block_config,
            'SLIDER_ID' => 'home-slider-' . $block_config['bid']
        ]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_home_slider($block_config);
}
