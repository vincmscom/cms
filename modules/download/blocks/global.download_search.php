<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_download_search')) {
    function nv_block_download_search($block_config)
    {
        global $site_mods, $nv_Request, $module_name;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        if ($module_name == $module) {
            $block_config['q'] = $nv_Request->get_title('q', 'get', '', 100);
            $block_config['catid'] = $nv_Request->get_int('catid', 'get', 0);
            $block_config['fmt'] = $nv_Request->get_title('fmt', 'get', '', 10);
        }

        return nv_download_widget('search', $module, $site_mods[$module], $block_config);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_download_search($block_config);
}
