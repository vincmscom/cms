<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Block;
use NukeViet\Module\shop\Shared\Shop;

if (!nv_function_exists('nv_block_shop_cat_tabs')) {
    function nv_block_config_shop_cat_tabs(string $module, $data_block): string
    {
        // Khối mới thêm chưa có cấu hình: NukeViet truyền vào false
        $data_block = is_array($data_block) ? $data_block : [];
        global $nv_Lang;

        $html = Block::row($nv_Lang->getModule('block_title'), Block::text('title', $data_block['title'] ?? ''));
        $html .= Block::row($nv_Lang->getModule('block_cats'), Block::checks('cats', Block::catOptions($module), (array) ($data_block['cats'] ?? []), $nv_Lang->getModule('block_cats_hint')));
        $html .= Block::row($nv_Lang->getModule('block_num'), Block::number('num', (int) ($data_block['num'] ?? 4), 1, 24));
        $html .= Block::row($nv_Lang->getModule('block_all_tab'), Block::select('all_tab', [1 => $nv_Lang->getGlobal('yes'), 0 => $nv_Lang->getGlobal('no')], (int) ($data_block['all_tab'] ?? 1)));
        return $html;
    }

    function nv_block_config_shop_cat_tabs_submit(string $module): array
    {
        return Block::submit(['title' => 'title', 'cats' => 'ints', 'num' => 'int', 'all_tab' => 'int']);
    }

    function nv_block_shop_cat_tabs(array $block_config): string
    {
        global $nv_Lang;

        $module = $block_config['module'];
        if (!Block::begin($module)) {
            return '';
        }
        $cats = Shop::cats($module);
        $ids = array_map('intval', (array) ($block_config['cats'] ?? []));
        empty($ids) && $ids = array_keys(array_filter($cats, fn ($c) => !$c['parentid'] and $c['status']));
        $num = max(1, (int) ($block_config['num'] ?? 4));
        $tabs = [];
        if (!empty($block_config['all_tab'])) {
            $tabs[] = ['key' => 'all', 'title' => $nv_Lang->getModule('all'), 'link' => Shop::link($module), 'products' => Shop::withMemberPrice($module, Shop::products($module, '', [], 'p.weight ASC, p.sold DESC, p.id DESC', $num))];
        }
        foreach ($ids as $id) {
            if (isset($cats[$id]) and $cats[$id]['status']) {
                $tabs[] = ['key' => 'c' . $id, 'title' => $cats[$id]['title'], 'link' => $cats[$id]['link'], 'products' => Shop::withMemberPrice($module, Shop::products($module, 'p.catid IN (' . implode(',', Shop::catTree($cats, $id)) . ')', [], 'p.weight ASC, p.sold DESC, p.id DESC', $num))];
            }
        }
        $tpl = Block::tpl($module, 'block_cat_tabs.tpl', $block_config);
        $tpl->assign('TABS', $tabs);
        $tpl->assign('UID', 'vsb' . (int) ($block_config['bid'] ?? random_int(1, 99999)));
        $html = $tpl->fetch('block_cat_tabs.tpl');

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_cat_tabs($block_config);
}
