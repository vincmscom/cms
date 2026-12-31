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

if (!nv_function_exists('nv_block_shop_promo')) {
    function nv_block_config_shop_promo(string $module, $data_block): string
    {
        // Khối mới thêm chưa có cấu hình: NukeViet truyền vào false
        $data_block = is_array($data_block) ? $data_block : [];
        global $nv_Lang;

        $html = Block::row($nv_Lang->getModule('block_title'), Block::text('title', $data_block['title'] ?? ''));
        $html .= Block::row($nv_Lang->getModule('block_group'), Block::select('group', [0 => $nv_Lang->getModule('block_group_auto_promo')] + Block::groupOptions($module), (int) ($data_block['group'] ?? 0)));
        $html .= Block::row($nv_Lang->getModule('block_num'), Block::number('num', (int) ($data_block['num'] ?? 3), 1, 24));
        $html .= Block::row($nv_Lang->getModule('block_tag'), Block::text('tag', $data_block['tag'] ?? '', $nv_Lang->getModule('block_tag_promo_hint')));
        return $html;
    }

    function nv_block_config_shop_promo_submit(string $module): array
    {
        return Block::submit(['title' => 'title', 'group' => 'int', 'num' => 'int', 'tag' => 'title']);
    }

    function nv_block_shop_promo(array $block_config): string
    {
        global $nv_Lang;

        $module = $block_config['module'];
        if (!Block::begin($module)) {
            return '';
        }
        $num = max(1, (int) ($block_config['num'] ?? 3));
        $gid = (int) ($block_config['group'] ?? 0);
        $list = $gid ? Shop::groupProducts($module, $gid, $num) : Shop::products($module, 'p.price_old > p.price', [], '(p.price_old - p.price) / p.price_old DESC, p.id DESC', $num);
        $list = Shop::withMemberPrice($module, $list);
        $max = 0;
        foreach ($list as $i => $p) {
            // Giá gạch: giá cũ, hoặc giá gốc khi thành viên được giảm
            $old = $p['price_old'] > $p['member_price'] ? $p['price_old'] : ($p['member_price'] < $p['price'] ? $p['price'] : 0);
            $list[$i]['strike'] = $old;
            $list[$i]['off'] = $old ? (int) round(($old - $p['member_price']) * 100 / $old) : 0;
            $max = max($max, $list[$i]['off']);
        }
        $tpl = Block::tpl($module, 'block_promo.tpl', $block_config);
        $tpl->assign('PRODUCTS', $list);
        $tpl->assign('MAX_OFF', $max);
        $tpl->assign('MORE_LINK', $gid ? (Shop::groups($module)[$gid]['link'] ?? Shop::link($module)) : Shop::link($module, '', ['promo' => 1]));
        $html = $tpl->fetch('block_promo.tpl');

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_promo($block_config);
}
