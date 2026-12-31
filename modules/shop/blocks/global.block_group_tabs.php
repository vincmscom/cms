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

if (!nv_function_exists('nv_block_shop_group_tabs')) {
    function nv_block_config_shop_group_tabs(string $module, $data_block): string
    {
        // Khối mới thêm chưa có cấu hình: NukeViet truyền vào false
        $data_block = is_array($data_block) ? $data_block : [];
        global $nv_Lang;

        $html = Block::row($nv_Lang->getModule('block_title'), Block::text('title', $data_block['title'] ?? ''));
        $html .= Block::row($nv_Lang->getModule('block_groups'), Block::checks('groups', Block::groupOptions($module), (array) ($data_block['groups'] ?? []), $nv_Lang->getModule('block_groups_hint')));
        $html .= Block::row($nv_Lang->getModule('block_num'), Block::number('num', (int) ($data_block['num'] ?? 3), 1, 24));
        return $html;
    }

    function nv_block_config_shop_group_tabs_submit(string $module): array
    {
        return Block::submit(['title' => 'title', 'groups' => 'ints', 'num' => 'int']);
    }

    function nv_block_shop_group_tabs(array $block_config): string
    {
        global $nv_Lang;

        $module = $block_config['module'];
        if (!Block::begin($module)) {
            return '';
        }
        $groups = Shop::groups($module);
        $ids = array_map('intval', (array) ($block_config['groups'] ?? []));
        empty($ids) && $ids = array_slice(array_keys($groups), 0, 3);
        $num = max(1, (int) ($block_config['num'] ?? 3));
        $tabs = [];
        foreach ($ids as $id) {
            if (isset($groups[$id])) {
                $tabs[] = ['key' => 'g' . $id, 'title' => $groups[$id]['title'], 'link' => $groups[$id]['link'], 'products' => Shop::withMemberPrice($module, Shop::groupProducts($module, $id, $num))];
            }
        }
        $tpl = Block::tpl($module, 'block_group_tabs.tpl', $block_config);
        $tpl->assign('TABS', $tabs);
        $tpl->assign('UID', 'vsb' . (int) ($block_config['bid'] ?? random_int(1, 99999)));
        $html = $tpl->fetch('block_group_tabs.tpl');

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_group_tabs($block_config);
}
