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

if (!nv_function_exists('nv_album_block_cat_albums')) {
    /**
     * Form cấu hình block album theo chuyên mục
     */
    function nv_block_config_album_cat_albums(string $module, array $data_block): string
    {
        global $nv_Lang;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir('block_cat_albums.config.tpl', false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);
        $tpl->assign('CATS', Albums::cats($module));

        return $tpl->fetch('block_cat_albums.config.tpl');
    }

    /**
     * Lưu cấu hình block album theo chuyên mục
     */
    function nv_block_config_album_cat_albums_submit(string $module): array
    {
        global $nv_Request;

        return [
            'error' => [],
            'config' => [
                'catid' => $nv_Request->get_absint('config_catid', 'post', 0),
                'numrow' => min(50, max(1, $nv_Request->get_int('config_numrow', 'post', 4))),
                'style' => $nv_Request->get_title('config_style', 'post', '') == 'grid' ? 'grid' : 'list',
                'cols' => min(6, max(1, $nv_Request->get_int('config_cols', 'post', 1)))
            ]
        ];
    }

    /**
     * Hiển thị block
     */
    function nv_album_block_cat_albums(array $block_config, string $template): string
    {
        return Widgets::block($block_config, $template, function ($module, $config) {
            $cats = Albums::cats($module);
            $catid = (int) $config['catid'];

            return Widgets::albums($module, $config, ['catids' => Albums::childIds($cats, $catid)], $cats[$catid]['link'] ?? Albums::link($module));
        });
    }
}

if (defined('NV_SYSTEM')) {
    // $_row là thông tin block do nv_blocks_content() đang duyệt
    $content = nv_album_block_cat_albums($block_config, (string) ($_row['template'] ?? ''));
}
