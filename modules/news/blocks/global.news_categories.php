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
        $tpl->assign('CONFIG', $data_block + ['title_length' => 0, 'showcount' => 1]);

        return $tpl->fetch('block.category.config.tpl');
    }

    function nv_block_config_news_categories_submit($module)
    {
        global $nv_Request;

        return ['error' => [], 'config' => [
            'title_length' => $nv_Request->get_absint('config_title_length', 'post', 0),
            'showcount' => (int) $nv_Request->get_bool('config_showcount', 'post', false)
        ]];
    }

    function nv_block_news_categories($block_config)
    {
        global $db, $site_mods, $module_name, $catid;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];
        $cats = [];
        foreach (nv_news_categories($data, $module) as $_id => $cat) {
            if ($cat['status'] == 1) {
                $cat['link'] = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module . '&amp;' . NV_OP_VARIABLE . '=' . $cat['alias'];
                !empty($block_config['title_length']) and $cat['title'] = nv_clean60($cat['title'], $block_config['title_length']);
                $cats[$_id] = $cat;
            }
        }
        if (empty($cats)) {
            return '';
        }
        $counts = $db->query('SELECT catid, COUNT(*) FROM ' . nv_news_table($data, 'rows') . ' WHERE status = 1 AND publtime <= ' . NV_CURRENTTIME . ' GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);
        $current = ($module_name == $module and !empty($catid)) ? (int) $catid : 0;

        // Dựng cây: số bài gồm cả chuyên mục con, mở sẵn nhánh đang xem
        $build = function ($parentid, $lev) use (&$build, $cats, $counts, $current) {
            $nodes = [];
            foreach ($cats as $_id => $cat) {
                if ($cat['parentid'] == $parentid and $lev < 5) {
                    $children = $build($_id, $lev + 1);
                    $nodes[] = [
                        'title' => $cat['title'],
                        'link' => $cat['link'],
                        'active' => $_id == $current,
                        'open' => $_id == $current or !empty(array_filter($children, fn($n) => $n['open'])),
                        'num' => (int) ($counts[$_id] ?? 0) + array_sum(array_column($children, 'num')),
                        'children' => $children
                    ];
                }
            }

            return $nodes;
        };

        return nv_news_block_fetch($module, 'block.category.tpl', ['ITEMS' => $build(0, 0), 'SHOWCOUNT' => (int) ($block_config['showcount'] ?? 1)]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_news_categories($block_config);
}
