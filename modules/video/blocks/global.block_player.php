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

if (!nv_function_exists('nv_block_video_player')) {
    /**
     * Form cấu hình block phát video
     */
    function nv_block_config_video_player(string $module, array $data_block): string
    {
        global $nv_Lang, $site_mods, $nv_Cache;

        $table = NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'];
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir('block_player.config.tpl', false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('CONFIG', $data_block);
        $tpl->assign('TYPES', ['new', 'hot', 'random', 'group']);
        $tpl->assign('GROUPS', $nv_Cache->db('SELECT bid, title FROM ' . $table . '_block_cat ORDER BY weight ASC', '', $module));
        $tpl->assign('CATS', $nv_Cache->db('SELECT catid, lev, title FROM ' . $table . '_cat ORDER BY sort ASC', '', $module));

        return $tpl->fetch('block_player.config.tpl');
    }

    /**
     * Lưu cấu hình block phát video
     */
    function nv_block_config_video_player_submit(string $module): array
    {
        global $nv_Request;

        $type = $nv_Request->get_title('config_type', 'post', 'new');

        return [
            'error' => [],
            'config' => [
                'type' => in_array($type, ['new', 'hot', 'random', 'group'], true) ? $type : 'new',
                'group_id' => $nv_Request->get_absint('config_group_id', 'post', 0),
                'catid' => $nv_Request->get_absint('config_catid', 'post', 0),
                'video_id' => $nv_Request->get_absint('config_video_id', 'post', 0),
                'numrow' => min(30, $nv_Request->get_absint('config_numrow', 'post', 3)),
                'style' => $nv_Request->get_title('config_style', 'post', '') == 'scroll' ? 'scroll' : 'plain'
            ]
        ];
    }

    /**
     * Hiển thị block phát video
     */
    function nv_block_video_player(array $block_config, string $template): string
    {
        return Widgets::block($block_config, $template, [Widgets::class, 'player']);
    }
}

if (defined('NV_SYSTEM')) {
    // $_row là thông tin block do hệ thống đang duyệt
    $content = nv_block_video_player($block_config, (string) ($_row['template'] ?? ''));
}
