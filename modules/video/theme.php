<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_VIDEO')) {
    exit('Stop!!!');
}

use NukeViet\Module\video\Shared\Videos;
use NukeViet\Module\video\Shared\Widgets;

/**
 * Dựng giao diện từ một tệp tpl của module
 *
 * @param string $file
 * @param array  $data
 * @return string
 */
function nv_video_theme(string $file, array $data): string
{
    global $module_name, $video_view, $video_filter;

    $tpl = Widgets::tpl($module_name, $file);
    $tpl->assign('VIEW', $video_view);
    $tpl->assign('FILTER', $video_filter);
    $tpl->assign('SORTS', array_keys(Videos::SORTS));
    $tpl->assign('TIMES', array_keys(Videos::TIMES));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Trang chủ khi hiện theo chuyên mục hoặc hiện toàn bộ video
 *
 * @param array $data FEATURED, SECTIONS, LIST, SHOW (cat|all), TABS
 * @return string
 */
function nv_video_theme_main(array $data): string
{
    return nv_video_theme('main.tpl', $data);
}

/**
 * Trang danh sách: chuyên mục, nhóm tin, kết quả tìm kiếm, video đã lưu
 *
 * @param array  $info title, description, total, form (địa chỉ trang, để trống thì không hiện bộ lọc)
 * @param array  $subs Các chuyên mục con
 * @param array  $list Kết quả của nv_video_page
 * @return string
 */
function nv_video_theme_list(array $info, array $subs, array $list): string
{
    return nv_video_theme('list.tpl', [
        'INFO' => $info + ['description' => ''],
        'SUBS' => $subs,
        'LIST' => $list,
        'FORM' => empty($info['form']) ? [] : Widgets::form($info['form']),
        'TOTAL' => nv_number_format((float) $list['total'])
    ]);
}

/**
 * Danh sách nhóm tin
 *
 * @param array $groups
 * @return string
 */
function nv_video_theme_groups(array $groups): string
{
    return nv_video_theme('groups.tpl', ['GROUPS' => $groups]);
}

/**
 * Trang xem video
 *
 * @param array $data DATA, GROUPS, RELATED, COMMENT, USER, CHANNEL
 * @return string
 */
function nv_video_theme_detail(array $data): string
{
    return nv_video_theme('detail.tpl', $data);
}
