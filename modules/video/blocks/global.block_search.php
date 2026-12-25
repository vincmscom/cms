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

use NukeViet\Module\video\Shared\Widgets;

if (!nv_function_exists('nv_block_video_search')) {
    /**
     * Form cấu hình block tìm kiếm video
     */
    function nv_block_config_video_search(string $module, array $data_block): string
    {
        global $nv_Lang;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir('block_search.config.tpl', false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block_search.config.tpl');
    }

    /**
     * Lưu cấu hình block tìm kiếm video
     */
    function nv_block_config_video_search_submit(string $module): array
    {
        global $nv_Request;

        return [
            'error' => [],
            'config' => [
                'chips' => min(10, $nv_Request->get_absint('config_chips', 'post', 3))
            ]
        ];
    }

    /**
     * Hiển thị block tìm kiếm video
     */
    function nv_block_video_search(array $block_config, string $template): string
    {
        return Widgets::block($block_config, $template, [Widgets::class, 'search']);
    }
}

if (defined('NV_SYSTEM')) {
    // $_row là thông tin block do hệ thống đang duyệt
    $content = nv_block_video_search($block_config, (string) ($_row['template'] ?? ''));
}
