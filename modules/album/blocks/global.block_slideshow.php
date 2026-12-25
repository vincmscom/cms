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

use NukeViet\Module\album\Shared\Albums;
use NukeViet\Module\album\Shared\Widgets;

if (!nv_function_exists('nv_album_block_slideshow')) {
    /**
     * Form cấu hình block trình diễn ảnh
     */
    function nv_block_config_album_slideshow(string $module, array $data_block): string
    {
        global $nv_Lang, $db;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir('block_slideshow.config.tpl', false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);
        $tpl->assign('ALBUMS', $db->query('SELECT id, title, num_images FROM ' . Albums::table($module) . '_rows WHERE status = 1 ORDER BY add_time DESC, id DESC LIMIT 1000')->fetchAll());

        return $tpl->fetch('block_slideshow.config.tpl');
    }

    /**
     * Lưu cấu hình block trình diễn ảnh
     */
    function nv_block_config_album_slideshow_submit(string $module): array
    {
        global $nv_Request;

        $effect = $nv_Request->get_title('config_effect', 'post', '');
        $ratio = $nv_Request->get_title('config_ratio', 'post', '');

        return [
            'error' => [],
            'config' => [
                'album_id' => $nv_Request->get_absint('config_album_id', 'post', 0),
                'numrow' => min(100, max(1, $nv_Request->get_int('config_numrow', 'post', 10))),
                'time' => min(60, max(1, $nv_Request->get_int('config_time', 'post', 4))),
                'effect' => in_array($effect, Albums::EFFECTS, true) ? $effect : 'slide',
                'ratio' => in_array($ratio, ['16-9', '4-3', '1-1', '21-9'], true) ? $ratio : '4-3',
                'show_title' => $nv_Request->get_absint('config_show_title', 'post', 0) ? 1 : 0,
                'thumbs' => $nv_Request->get_absint('config_thumbs', 'post', 0) ? 1 : 0
            ]
        ];
    }

    /**
     * Hiển thị block
     */
    function nv_album_block_slideshow(array $block_config, string $template): string
    {
        return Widgets::block($block_config, $template, fn ($module, $config) => Widgets::slideshow($module, $config));
    }
}

if (defined('NV_SYSTEM')) {
    // $_row là thông tin block do nv_blocks_content() đang duyệt
    $content = nv_album_block_slideshow($block_config, (string) ($_row['template'] ?? ''));
}
