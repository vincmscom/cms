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

if (!nv_function_exists('nv_block_shop_cart')) {
    function nv_block_config_shop_cart(string $module, $data_block): string
    {
        // Khối mới thêm chưa có cấu hình: NukeViet truyền vào false
        $data_block = is_array($data_block) ? $data_block : [];
        global $nv_Lang;

        $html = Block::row($nv_Lang->getModule('block_title'), Block::text('title', $data_block['title'] ?? ''));
        $html .= Block::row($nv_Lang->getModule('block_num_lines'), Block::number('num', (int) ($data_block['num'] ?? 5), 1, 20));
        return $html;
    }

    function nv_block_config_shop_cart_submit(string $module): array
    {
        return Block::submit(['title' => 'title', 'num' => 'int']);
    }

    function nv_block_shop_cart(array $block_config): string
    {
        global $nv_Lang;

        $module = $block_config['module'];
        if (!Block::begin($module)) {
            return '';
        }
        $lines = array_values(array_filter(Shop::cartLines($module), fn ($l) => $l['error'] !== 'missing'));
        $totals = Shop::totals($module, $lines);
        $tpl = Block::tpl($module, 'block_cart.tpl', $block_config);
        $tpl->assign('LINES', array_slice($lines, 0, max(1, (int) ($block_config['num'] ?? 5))));
        $tpl->assign('TOTALS', $totals);
        $tpl->assign('CHECKOUT_LINK', Shop::link($module, Shop::op($module, 'checkout')));
        $tpl->assign('CART_LINK', Shop::link($module, Shop::op($module, 'cart')));
        $html = $tpl->fetch('block_cart.tpl');

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_cart($block_config);
}
