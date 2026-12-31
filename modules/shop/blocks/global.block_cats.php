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

if (!nv_function_exists('nv_block_shop_cats')) {
    function nv_block_config_shop_cats(string $module, $data_block): string
    {
        // Khối mới thêm chưa có cấu hình: NukeViet truyền vào false
        $data_block = is_array($data_block) ? $data_block : [];
        global $nv_Lang;

        $html = Block::row($nv_Lang->getModule('block_title'), Block::text('title', $data_block['title'] ?? ''));
        $html .= Block::row($nv_Lang->getModule('block_cats'), Block::checks('cats', Block::catOptions($module), (array) ($data_block['cats'] ?? []), $nv_Lang->getModule('block_cats_hint')));
        $html .= Block::row($nv_Lang->getModule('block_extra_title'), Block::text('extra_title', $data_block['extra_title'] ?? '', $nv_Lang->getModule('block_extra_hint')));
        $html .= Block::row($nv_Lang->getModule('block_extra_note'), Block::text('extra_note', $data_block['extra_note'] ?? ''));
        $html .= Block::row($nv_Lang->getModule('block_extra_icon'), Block::text('extra_icon', $data_block['extra_icon'] ?? 'fa-solid fa-percent'));
        $html .= Block::row($nv_Lang->getModule('block_extra_link'), Block::text('extra_link', $data_block['extra_link'] ?? ''));
        return $html;
    }

    function nv_block_config_shop_cats_submit(string $module): array
    {
        return Block::submit(['title' => 'title', 'cats' => 'ints', 'extra_title' => 'title', 'extra_note' => 'title', 'extra_icon' => 'title', 'extra_link' => 'title']);
    }

    function nv_block_shop_cats(array $block_config): string
    {
        global $nv_Lang;

        $module = $block_config['module'];
        if (!Block::begin($module)) {
            return '';
        }
        $cats = Shop::cats($module);
        $ids = array_map('intval', (array) ($block_config['cats'] ?? []));
        $list = [];
        foreach ($cats as $c) {
            if ($c['status'] and (empty($ids) ? !$c['parentid'] : in_array($c['id'], $ids, true))) {
                $list[] = $c;
            }
        }
        $extra_link = (string) ($block_config['extra_link'] ?? '');
        $tpl = Block::tpl($module, 'block_cats.tpl', $block_config);
        $tpl->assign('CATS', $list);
        $tpl->assign('EXTRA_LINK', $extra_link !== '' ? $extra_link : Shop::link($module, '', ['promo' => 1]));
        $html = $tpl->fetch('block_cats.tpl');

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_cats($block_config);
}
