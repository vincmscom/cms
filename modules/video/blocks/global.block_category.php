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

if (!nv_function_exists('nv_block_video_category')) {
    /**
     * Form cấu hình block danh mục video
     */
    function nv_block_config_video_category(string $module, array $data_block): string
    {
        global $nv_Lang;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir('block_category.config.tpl', false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);

        return $tpl->fetch('block_category.config.tpl');
    }

    /**
     * Lưu cấu hình block danh mục video
     */
    function nv_block_config_video_category_submit(string $module): array
    {
        global $nv_Request;

        return [
            'error' => [],
            'config' => [
                'show_num' => $nv_Request->get_absint('config_show_num', 'post', 0) ? 1 : 0
            ]
        ];
    }

    /**
     * Hiển thị block danh mục video
     */
    function nv_block_video_category(array $block_config, string $template): string
    {
        global $module_name, $catid;

        // Block tạo từ bản 1.0 chưa có cấu hình
        $block_config += ['show_num' => 1];
        $active = $block_config['module'] === $module_name ? (int) ($catid ?? 0) : 0;

        return Widgets::block($block_config, $template, fn ($module, $config) => Widgets::category($module, $config, $active));
    }
}

if (defined('NV_SYSTEM')) {
    // $_row là thông tin block do hệ thống đang duyệt
    $content = nv_block_video_category($block_config, (string) ($_row['template'] ?? ''));
}
