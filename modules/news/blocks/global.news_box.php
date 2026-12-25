<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_news_box')) {
    function nv_block_config_news_box($module, $data_block)
    {
        global $db, $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];

        return nv_news_block_config($module, 'block.box.config.tpl', [
            'CONFIG' => $data_block + ['source' => 'latest', 'style' => 'list', 'catid' => 0, 'gid' => 0, 'days' => 30, 'numrow' => 5, 'showimage' => 1],
            'SOURCES' => NV_NEWS_BOX_SOURCES,
            'STYLES' => NV_NEWS_BOX_STYLES,
            'CATS' => nv_news_cat_tree(nv_news_categories($data, $module)),
            'GROUPS' => $db->query('SELECT gid, title FROM ' . nv_news_table($data, 'groups') . ' ORDER BY weight')->fetchAll()
        ]);
    }

    function nv_block_config_news_box_submit($module)
    {
        global $nv_Request;

        $source = $nv_Request->get_title('config_source', 'post', '');
        $style = $nv_Request->get_title('config_style', 'post', '');

        return ['error' => [], 'config' => [
            'source' => in_array($source, ['latest', 'popular', 'group', 'cat'], true) ? $source : 'latest',
            'style' => in_array($style, ['list', 'split', 'center', 'timeline', 'big'], true) ? $style : 'list',
            'catid' => $nv_Request->get_absint('config_catid', 'post', 0),
            'gid' => $nv_Request->get_absint('config_gid', 'post', 0),
            'days' => max(1, min(3650, $nv_Request->get_int('config_days', 'post', 30))),
            'numrow' => max(1, min(20, $nv_Request->get_int('config_numrow', 'post', 5))),
            'showimage' => (int) $nv_Request->get_bool('config_showimage', 'post', false)
        ]];
    }

    function nv_block_news_box($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        $source = $block_config['source'] ?? 'latest';
        $opt = ['limit' => $block_config['numrow'] ?? 5];
        if ($source == 'popular') {
            $opt += ['days' => $block_config['days'] ?? 30, 'hits' => true];
        } elseif ($source == 'group') {
            if (empty($block_config['gid'])) {
                return '';
            }
            $opt['gid'] = $block_config['gid'];
        } elseif ($source == 'cat') {
            if (empty($block_config['catid'])) {
                return '';
            }
            $opt['catid'] = $block_config['catid'];
        }
        $items = nv_news_query($site_mods[$module]['module_data'], $module, $site_mods[$module]['module_upload'], $opt);
        if (empty($items)) {
            return '';
        }
        $style = $block_config['style'] ?? 'list';
        in_array($style, NV_NEWS_BOX_STYLES, true) or $style = 'list';

        return nv_news_block_fetch($module, 'block.box.tpl', ['ITEMS' => $items, 'STYLE' => $style, 'IMG' => !empty($block_config['showimage'])]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_news_box($block_config);
}
