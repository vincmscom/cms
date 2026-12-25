<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_news_categories')) {
    function nv_block_config_news_categories($module, $data_block)
    {
        global $db, $nv_Lang, $site_mods, $module_config;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        [, $dir] = get_block_tpl_dir('block.category.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block.category.config.tpl');
    }

    function nv_block_config_news_categories_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => ['title_length' => $nv_Request->get_absint('config_title_length', 'post', 0)]];
    }

    function nv_block_news_categories($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];
        $cats = [];
        foreach (nv_news_categories($data, $module) as $catid => $cat) {
            if ($cat['status'] == 1) {
                $cat['link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module . '&amp;' . NV_OP_VARIABLE . '=' . $cat['alias'];
                $block_config['title_length'] and $cat['title'] = nv_clean60($cat['title'], $block_config['title_length']);
                $cats[$catid] = $cat;
            }
        }
        $items = nv_news_cat_tree($cats);
        $file = 'block.category.tpl';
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
    $content = nv_block_news_categories($block_config);
}
