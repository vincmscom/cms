<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_download_category')) {
    function nv_block_config_download_category($module, $data_block)
    {
        global $nv_Lang;

        [, $dir] = get_block_tpl_dir('block.category.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block.category.config.tpl');
    }

    function nv_block_config_download_category_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => ['title_length' => $nv_Request->get_absint('config_title_length', 'post', 0)]];
    }

    function nv_block_download_category($block_config)
    {
        global $site_mods, $nv_Request, $module_name;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_download_widget('category', $module, $site_mods[$module], $block_config);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_download_category($block_config);
}
