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

if (!nv_function_exists('nv_album_block_groups')) {
    /**
     * Các nhóm tin của module
     */
    function nv_album_block_groups_list(string $module): array
    {
        global $nv_Cache;

        return $nv_Cache->db('SELECT bid, title, alias FROM ' . Albums::table($module) . '_block_cat ORDER BY weight ASC', 'bid', $module);
    }

    /**
     * Form cấu hình block album theo nhóm tin
     */
    function nv_block_config_album_groups(string $module, array $data_block): string
    {
        global $nv_Lang;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir('block_groups.config.tpl', false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);
        $tpl->assign('GROUPS', nv_album_block_groups_list($module));

        return $tpl->fetch('block_groups.config.tpl');
    }

    /**
     * Lưu cấu hình block album theo nhóm tin
     */
    function nv_block_config_album_groups_submit(string $module): array
    {
        global $nv_Request;

        return [
            'error' => [],
            'config' => [
                'group_id' => $nv_Request->get_absint('config_group_id', 'post', 0),
                'numrow' => min(50, max(1, $nv_Request->get_int('config_numrow', 'post', 4))),
                'style' => $nv_Request->get_title('config_style', 'post', '') == 'grid' ? 'grid' : 'list',
                'cols' => min(6, max(1, $nv_Request->get_int('config_cols', 'post', 1)))
            ]
        ];
    }

    /**
     * Hiển thị block
     */
    function nv_album_block_groups(array $block_config, string $template): string
    {
        return Widgets::block($block_config, $template, function ($module, $config) {
            $group = nv_album_block_groups_list($module)[(int) $config['group_id']] ?? [];

            return empty($group) ? '' : Widgets::albums($module, $config, ['bid' => (int) $group['bid']], Albums::groupLink($module, $group['alias']));
        });
    }
}

if (defined('NV_SYSTEM')) {
    // $_row là thông tin block do nv_blocks_content() đang duyệt
    $content = nv_album_block_groups($block_config, (string) ($_row['template'] ?? ''));
}
