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

if (!nv_function_exists('nv_block_shop_search')) {
    function nv_block_config_shop_search(string $module, $data_block): string
    {
        // Khối mới thêm chưa có cấu hình: NukeViet truyền vào false
        $data_block = is_array($data_block) ? $data_block : [];
        global $nv_Lang;

        $html = Block::row($nv_Lang->getModule('block_title'), Block::text('title', $data_block['title'] ?? ''));
        return $html;
    }

    function nv_block_config_shop_search_submit(string $module): array
    {
        return Block::submit(['title' => 'title']);
    }

    function nv_block_shop_search(array $block_config): string
    {
        global $nv_Lang;

        $module = $block_config['module'];
        if (!Block::begin($module)) {
            return '';
        }
        $cats = Shop::cats($module);
        $brands = Shop::brands($module);
        $action = explode('?', str_replace('&amp;', '&', nv_url_rewrite(Shop::link($module), true)), 2);
        parse_str($action[1] ?? '', $hidden);
        $tpl = Block::tpl($module, 'block_search.tpl', $block_config);
        $tpl->assign('ACTION', $action[0]);
        $tpl->assign('HIDDEN', $hidden);
        $tpl->assign('CATS', array_filter($cats, fn ($c) => $c['status']));
        $tpl->assign('BRANDS', $brands);
        $tpl->assign('RANGES', Shop::priceRanges(Shop::config($module)));
        $tpl->assign('SEARCH_URL', Shop::url($module, 'search'));
        $html = $tpl->fetch('block_search.tpl');

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_search($block_config);
}
