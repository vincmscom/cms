<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

declare(strict_types=1);

namespace NukeViet\Module\video\Shared;

use NukeViet\Template\NVSmarty;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Dựng các khối tìm kiếm, danh mục, trình phát và danh sách video cho block của giao diện
 */
class Widgets
{
    /**
     * Khởi tạo Smarty cho tệp tpl của module
     */
    public static function tpl(string $module, string $file): NVSmarty
    {
        global $nv_Lang, $module_config;

        $tpl = new NVSmarty();
        $tpl->setTemplateDir(get_block_tpl_dir($file, false, $module));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('MODULE_NAME', $module);
        $tpl->assign('CONFIG', $module_config[$module]);

        return $tpl;
    }

    /**
     * Dựng block, nạp css, js và ngôn ngữ của module khi block nằm ở trang của module khác
     *
     * @param string   $template Mẫu giao diện block đang chọn
     * @param callable $render   Nhận ($module, $config), trả về HTML
     */
    public static function block(array $block_config, string $template, callable $render): string
    {
        global $site_mods, $nv_Lang;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        // Chọn mẫu no_title thì giao diện không vẽ tiêu đề, block tự vẽ khung như hình mẫu
        $block_config['framed'] = $template === 'no_title';
        $nv_Lang->loadModule($site_mods[$module]['module_file'], false, true);
        Videos::upgrade($module);
        $content = $render($module, $block_config);
        $nv_Lang->changeLang();
        $content !== '' && Videos::assets($module);

        return $content;
    }

    /**
     * Lấy video cho block
     *
     * @param array $config type, group_id, catid, video_id, numrow. Không đặt tên khóa là bid vì hệ thống ghi đè bằng ID của block
     */
    public static function items(string $module, array $config): array
    {
        global $db, $site_mods;

        $table = NV_PREFIXLANG . '_' . $site_mods[$module]['module_data'];
        $cats = Videos::getCats($module);
        $catid = (int) ($config['catid'] ?? 0);
        if ($catid and !isset($cats[$catid])) {
            return [];
        }

        $type = $config['type'] ?? 'new';
        $order = [
            'hot' => Videos::SORTS['hot'],
            'random' => 'RAND()',
            'group' => 't2.weight ASC'
        ][$type] ?? Videos::SORTS['new'];
        $join = $type == 'group' ? ' INNER JOIN ' . $table . '_block t2 ON t1.id = t2.id AND t2.bid = ' . (int) ($config['group_id'] ?? 0) : '';
        $where = Videos::where($cats, 't1.', $catid ? $cats[$catid]['tree'] : null);
        $id = (int) ($config['video_id'] ?? 0);
        if ($id) {
            // Video được chỉ định luôn đứng đầu
            $order = 't1.id = ' . $id . ' DESC, ' . $order;
        }

        $result = $db->query('SELECT t1.id, t1.catid, t1.title, t1.alias, t1.source, t1.source_id, t1.source_url, t1.filepath, t1.ratio, t1.duration, t1.image, t1.hitstotal, t1.publtime
            FROM ' . $table . '_rows t1' . $join . ' WHERE ' . $where . ' ORDER BY ' . $order . ' LIMIT ' . (int) $config['numrow']);
        $items = [];
        while ($row = $result->fetch()) {
            $items[] = Videos::extend($row, $cats, $module);
        }

        return $items;
    }

    /**
     * Danh sách video: mới, xem nhiều, ngẫu nhiên, theo nhóm tin
     */
    public static function videos(string $module, array $config): string
    {
        $items = self::items($module, $config);
        if (empty($items)) {
            return '';
        }
        $tpl = self::tpl($module, 'block_videos.tpl');
        $tpl->assign('BLOCK', $config);
        $tpl->assign('ITEMS', $items);

        return $tpl->fetch('block_videos.tpl');
    }

    /**
     * Danh mục video kèm số lượng
     */
    public static function category(string $module, array $config, int $active = 0): string
    {
        $nums = Videos::counts($module, $all = Videos::getCats($module));
        $cats = [];
        foreach ($all as $catid => $cat) {
            if ($cat['allowed']) {
                $cat['num'] = nv_number_format((float) $nums[$catid]);
                $cat['active'] = $catid == $active;
                $cats[] = $cat;
            }
        }
        if (empty($cats)) {
            return '';
        }
        $tpl = self::tpl($module, 'block_category.tpl');
        $tpl->assign('BLOCK', $config);
        $tpl->assign('CATS', $cats);

        return $tpl->fetch('block_category.tpl');
    }

    /**
     * Ô tìm kiếm video
     */
    public static function search(string $module, array $config): string
    {
        global $module_name, $video_filter;

        $cats = array_filter(Videos::getCats($module), fn ($cat) => $cat['allowed']);
        $filter = ($module === $module_name and !empty($video_filter)) ? $video_filter : ['q' => '', 'cat' => 0, 'sort' => 'new'];

        $tpl = self::tpl($module, 'block_search.tpl');
        $tpl->assign('BLOCK', $config);
        $tpl->assign('CATS', $cats);
        $tpl->assign('CHIPS', array_slice(array_filter($cats, fn ($cat) => !$cat['parentid']), 0, (int) ($config['chips'] ?? 3), true));
        $tpl->assign('FILTER', $filter);
        $tpl->assign('SORTS', array_keys(Videos::SORTS));
        $tpl->assign('FORM', self::form(Videos::baseUrl($module)));

        return $tpl->fetch('block_search.tpl');
    }

    /**
     * Phát video ngay trong block, bên dưới là danh sách để chọn
     */
    public static function player(string $module, array $config): string
    {
        global $site_mods;

        $items = [];
        foreach (self::items($module, ['numrow' => (int) $config['numrow'] + 1] + $config) as $row) {
            $upload = $site_mods[$module]['module_upload'];
            $row['play_url'] = $row['source'] == 'upload' ? Videos::fileUrl($row, $upload) : nv_htmlspecialchars(Videos::embedUrl($row, true));
            if ($row['play_url'] === '') {
                continue;
            }
            $row['poster'] = Videos::cover($row, $upload, true);
            Videos::allowEmbed($row['source']);
            $items[] = $row;
        }
        if (empty($items)) {
            return '';
        }
        $tpl = self::tpl($module, 'block_player.tpl');
        $tpl->assign('BLOCK', $config);
        $tpl->assign('ITEMS', $items);

        return $tpl->fetch('block_player.tpl');
    }

    /**
     * Địa chỉ gửi form GET. Phải gửi thẳng tới địa chỉ đã rewrite, nếu không hệ thống chuyển hướng
     * và làm mất từ khóa. Site tắt rewrite thì các tham số còn lại được đưa vào ô ẩn
     *
     * @return array [action, hidden]
     */
    public static function form(string $url): array
    {
        $parts = explode('?', str_replace('&amp;', '&', nv_url_rewrite($url, true)), 2);
        parse_str($parts[1] ?? '', $hidden);

        return ['action' => nv_htmlspecialchars($parts[0]), 'hidden' => array_map('nv_htmlspecialchars', array_filter($hidden, 'is_string'))];
    }
}
