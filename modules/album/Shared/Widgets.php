<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

namespace NukeViet\Module\album\Shared;

use NukeViet\Template\NVSmarty;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Dựng các khối bên cạnh. Dùng chung cho block của giao diện và cột bên trong trang album
 */
class Widgets
{
    /**
     * Khởi tạo Smarty cho tệp tpl của module
     */
    public static function tpl(string $module, string $file): NVSmarty
    {
        global $nv_Lang;

        $tpl = new NVSmarty();
        $tpl->registerPlugin('modifier', 'dnumber', 'nv_number_format');
        $tpl->setTemplateDir(get_block_tpl_dir($file, false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('MODULE_NAME', $module);

        return $tpl;
    }

    /**
     * Gọi hàm dựng nội dung khi block nằm ở trang của module khác: nạp css, js và ngôn ngữ của module album
     */
    public static function block(array $block_config, string $template, callable $render): string
    {
        global $site_mods, $nv_Lang;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        // Chọn mẫu no_title thì giao diện không vẽ tiêu đề, block tự vẽ khung có biểu tượng và nút xem tất cả
        $block_config['framed'] = $template === 'no_title';
        $nv_Lang->loadModule($site_mods[$module]['module_file'], false, true);
        $content = $render($module, $block_config);
        $nv_Lang->changeLang();
        $content !== '' && Albums::assets($module);

        return $content;
    }

    /**
     * Danh mục album
     */
    public static function category(string $module, array $config, int $active = 0): string
    {
        $cats = Albums::cats($module);
        $stats = Albums::stats($module, $cats);
        $tree = self::tree($cats, $stats, (int) ($config['catid'] ?? 0), $active);
        if (empty($tree)) {
            return '';
        }

        $limit = (int) ($config['numrow'] ?? 0);
        $tpl = self::tpl($module, 'block_category.tpl');
        $tpl->assign('CONFIG', $config);
        $tpl->assign('TREE', $limit > 0 ? array_slice($tree, 0, $limit) : $tree);
        $tpl->assign('SHOW_NUM', !empty($config['show_num']));
        $tpl->assign('TOTAL', count($cats));
        $tpl->assign('MORE', Albums::link($module));

        return $tpl->fetch('block_category.tpl');
    }

    private static function tree(array $cats, array $stats, int $parentid, int $active): array
    {
        $tree = [];
        foreach ($cats as $cat) {
            if ($cat['parentid'] == $parentid) {
                $cat['num'] = $stats[$cat['catid']]['albums'];
                $cat['active'] = $cat['catid'] == $active;
                $cat['sub'] = self::tree($cats, $stats, $cat['catid'], $active);
                $tree[] = $cat;
            }
        }

        return $tree;
    }

    /**
     * Danh sách album theo chuyên mục hoặc nhóm tin
     *
     * @param array $opts Điều kiện lọc của Albums::albums()
     */
    public static function albums(string $module, array $config, array $opts, string $more): string
    {
        $albums = Albums::albums($module, Albums::cats($module), $opts + ['limit' => (int) ($config['numrow'] ?? 4)]);
        if (empty($albums)) {
            return '';
        }

        $tpl = self::tpl($module, 'block_albums.tpl');
        $tpl->assign('CONFIG', $config);
        $tpl->assign('ALBUMS', $albums);
        // Block tạo từ bản 1.0 có số cột nhưng chưa có kiểu hiển thị
        $tpl->assign('STYLE', $config['style'] ?? (($config['cols'] ?? 1) > 1 ? 'grid' : 'list'));
        $tpl->assign('COLS', (int) ($config['cols'] ?? 1));
        $tpl->assign('MORE', $more);

        return $tpl->fetch('block_albums.tpl');
    }

    /**
     * Trình diễn một album
     */
    public static function slideshow(string $module, array $config): string
    {
        $album = Albums::slideAlbum($module, Albums::cats($module), (int) ($config['album_id'] ?? 0));
        $images = empty($album) ? [] : Albums::albumImages($module, (int) $album['id'], (int) ($config['numrow'] ?? 10));
        if (empty($images)) {
            return '';
        }

        $tpl = self::tpl($module, 'block_slideshow.tpl');
        $tpl->assign('CONFIG', $config);
        $tpl->assign('ALBUM', $album);
        $tpl->assign('IMAGES', $images);
        $tpl->assign('SHOW_TITLE', !empty($config['show_title']));
        $tpl->assign('SLIDER', Albums::slider(Albums::config($module), [
            'interval' => (int) ($config['time'] ?? 4) * 1000,
            'effect' => $config['effect'] ?? 'slide',
            'thumbs' => !empty($config['thumbs']),
            'ratio' => str_replace('-', ' / ', $config['ratio'] ?? '4-3')
        ]));

        return $tpl->fetch('block_slideshow.tpl');
    }
}
