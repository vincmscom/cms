<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_download_popular')) {
    function nv_block_config_download_popular($module, $data_block)
    {
        global $nv_Lang;

        [, $dir] = get_block_tpl_dir('block.list.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block.list.config.tpl');
    }

    function nv_block_config_download_popular_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'numrow' => max(1, min(20, $nv_Request->get_int('config_numrow', 'post', 5))),
            'showimage' => (int) $nv_Request->get_bool('config_showimage', 'post', false)
        ]];
    }

    function nv_block_download_popular($block_config)
    {
        global $site_mods, $nv_Request, $module_name;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_download_widget('popular', $module, $site_mods[$module], $block_config);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_download_popular($block_config);
}
