<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_weblinks_list')) {
    function nv_block_config_weblinks_list($module, $data_block)
    {
        global $nv_Lang, $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        [, $dir] = get_block_tpl_dir('block.list.config.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);
        $tpl->assign('CATS', nv_weblinks_tree(nv_weblinks_categories($site_mods[$module]['module_data'], $module)));

        return $tpl->fetch('block.list.config.tpl');
    }

    function nv_block_config_weblinks_list_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'sort' => in_array($sort = $nv_Request->get_title('config_sort', 'post', ''), ['featured', 'latest', 'popular'], true) ? $sort : 'featured',
            'catid' => $nv_Request->get_int('config_catid', 'post', 0),
            'numrow' => max(1, min(20, $nv_Request->get_int('config_numrow', 'post', 5))),
            'showimage' => (int) $nv_Request->get_bool('config_showimage', 'post', false)
        ]];
    }

    function nv_block_weblinks_list($block_config)
    {
        global $site_mods, $nv_Lang;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        $file = $site_mods[$module]['module_file'];
        $data = $site_mods[$module]['module_data'];
        require_once NV_ROOTDIR . '/modules/' . $file . '/global.functions.php';
        nv_weblinks_upgrade($data, $module);

        $sort = $block_config['sort'] ?? 'featured';
        $opt = ['catid' => $block_config['catid'] ?? 0, 'limit' => $block_config['numrow'] ?? 3];
        $opt += $sort == 'featured' ? ['featured' => 1, 'hits' => 1] : ['hits' => $sort == 'popular'];
        $items = nv_weblinks_query($data, $module, $site_mods[$module]['module_upload'], $opt);
        // Chưa đánh dấu liên kết nổi bật nào thì lấy link truy cập nhiều
        if (empty($items) and $sort == 'featured') {
            unset($opt['featured']);
            $items = nv_weblinks_query($data, $module, $site_mods[$module]['module_upload'], $opt);
        }
        if (empty($items)) {
            return '';
        }
        nv_weblinks_assets($module);
        [, $dir] = get_block_tpl_dir('block.list.tpl', true, $module);
        $nv_Lang->loadModule($file, loadtmp: true);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('ITEMS', $items);
        $tpl->assign('BCONFIG', $block_config);
        $html = $tpl->fetch('block.list.tpl');
        $nv_Lang->changeLang();

        return $html;
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_weblinks_list($block_config);
}
