<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_news_popular')) {
    function nv_block_config_news_popular($module, $data_block)
    {
        global $db, $nv_Lang, $site_mods, $module_config;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        [, $dir] = get_block_tpl_dir('block.tophits.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block.tophits.config.tpl');
    }

    function nv_block_config_news_popular_submit($module)
    {
        global $nv_Request;

        $config = [
            'numrow' => max(1, min(20, $nv_Request->get_int('config_numrow', 'post', 5))),
            'showimage' => (int) $nv_Request->get_bool('config_showimage', 'post', false)
        ];
        $config['days'] = max(1, min(3650, $nv_Request->get_int('config_days', 'post', 30)));

        return ['error' => [], 'config' => $config];
    }

    function nv_block_news_popular($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];
        $items = nv_news_query($data, $module, $site_mods[$module]['module_upload'], ['limit' => $block_config['numrow'], 'days' => $block_config['days'] ?? 30, 'hits' => true]);
        $file = 'block.list.tpl';
        if (empty($items)) {
            return '';
        }
        [, $dir] = get_block_tpl_dir($file, true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('ITEMS', $items);
        $tpl->assign('BCONFIG', $block_config);

        return $tpl->fetch($file);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_news_popular($block_config);
}
