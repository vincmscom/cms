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

use NukeViet\Module\shop\Shared\Addon;
use NukeViet\Module\shop\Shared\Block;

/*
 * Block "Gói mở rộng": hiện phần giao diện của một addon đang bật (ví dụ ô chat AI nổi ở mọi trang).
 * Addon khai báo 'block' => true và có tệp block.php trả về HTML; block.php nhận $module, $addon_config, $block_config.
 */
if (!nv_function_exists('nv_block_shop_addon')) {
    function nv_block_config_shop_addon(string $module, $data_block): string
    {
        $data_block = is_array($data_block) ? $data_block : [];
        $options = ['' => '-- Chọn addon --'];
        foreach (Addon::all($module) as $name => $info) {
            !empty($info['block']) && $options[$name] = $info['title'];
        }
        $hint = count($options) > 1 ? '' : 'Chưa có addon nào đang bật có phần hiện ở block. Bật addon trong Quản trị → Cửa hàng → Gói mở rộng.';

        return Block::row('Addon', Block::select('addon', $options, $data_block['addon'] ?? '') . ($hint ? '<div class="form-text">' . $hint . '</div>' : ''));
    }

    function nv_block_config_shop_addon_submit(string $module): array
    {
        return Block::submit(['addon' => 'text']);
    }

    function nv_block_shop_addon(array $block_config): string
    {
        $module = $block_config['module'];
        $name = (string) ($block_config['addon'] ?? '');
        if ($name === '' or !Block::begin($module)) {
            return '';
        }
        $info = Addon::all($module)[$name] ?? [];
        $html = '';
        if (!empty($info['block']) and is_file(Addon::dir($name) . '/block.php')) {
            $addon_config = Addon::config($module, $name);
            $html = (string) (static function () use ($module, $name, $addon_config, $block_config) {
                return include Addon::dir($name) . '/block.php';
            })();
        }

        return Block::end($module, $html);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shop_addon($block_config);
}
