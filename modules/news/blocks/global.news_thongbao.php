<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_news_thongbao')) {
    function nv_block_config_news_thongbao($module, $data_block)
    {
        global $db, $nv_Lang, $site_mods, $module_config;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        [, $dir] = get_block_tpl_dir('block.news_thongbao.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
       
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);
        $tpl->assign('GROUPS', $db->query('SELECT gid, title FROM ' . nv_news_table($site_mods[$module]['module_data'], 'groups') . ' ORDER BY weight')->fetchAll());

        return $tpl->fetch('block.news_thongbao.config.tpl');
    }

    function nv_block_config_news_thongbao_submit($module)
    {
        global $nv_Request;

        $config = [
            'numrow' => max(1, min(20, $nv_Request->get_int('config_numrow', 'post', 5))),
            'showimage' => (int) $nv_Request->get_bool('config_showimage', 'post', false)
        ];
        $config['gid'] = $nv_Request->get_absint('config_gid', 'post', 0);

        return ['error' => [], 'config' => $config];
    }

    function nv_block_news_thongbao($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];
        if (empty($block_config['gid'])) {
            return '';
        }
        $items = nv_news_query($data, $module, $site_mods[$module]['module_upload'], ['limit' => $block_config['numrow'], 'gid' => $block_config['gid']]);
        $file = 'block.news_thongbao.tpl';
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
    $content = nv_block_news_thongbao($block_config);
}
