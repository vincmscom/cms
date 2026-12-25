<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_weblinks_cats')) {
    function nv_block_config_weblinks_cats($module, $data_block)
    {
        global $nv_Lang;

        [, $dir] = get_block_tpl_dir('block.cats.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block.cats.config.tpl');
    }

    function nv_block_config_weblinks_cats_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'showcount' => (int) $nv_Request->get_bool('config_showcount', 'post', false),
            'showsub' => (int) $nv_Request->get_bool('config_showsub', 'post', false)
        ]];
    }

    function nv_block_weblinks_cats($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        $data = $site_mods[$module]['module_data'];
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        nv_weblinks_upgrade($data, $module);

        $cats = nv_weblinks_visible_cats($data, $module);
        $counts = nv_weblinks_counts($data, $module, $cats);
        $list = [];
        foreach (nv_weblinks_tree($cats) as $catid => $cat) {
            if (!empty($block_config['showsub']) or $cat['parentid'] == 0) {
                $list[] = nv_weblinks_cat_style($cat) + ['link' => nv_weblinks_url($module, $cat['alias']), 'num' => $counts[$catid]];
            }
        }
        if (empty($list)) {
            return '';
        }
        nv_weblinks_assets($module);
        [, $dir] = get_block_tpl_dir('block.cats.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('CATS', $list);
        $tpl->assign('BCONFIG', $block_config);

        return $tpl->fetch('block.cats.tpl');
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_weblinks_cats($block_config);
}
