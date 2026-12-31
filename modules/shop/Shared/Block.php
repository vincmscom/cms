<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

namespace NukeViet\Module\shop\Shared;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Phần dùng chung của 7 block: form cấu hình, nạp ngôn ngữ, CSS/JS khi block đặt ở module khác
 */
class Block
{
    /**
     * Một dòng trong form cấu hình block
     */
    public static function row(string $label, string $field): string
    {
        return '<div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end">' . $label . '</label><div class="col-sm-9">' . $field . '</div></div>';
    }

    public static function text(string $name, string $value, string $hint = ''): string
    {
        return '<input type="text" class="form-control" name="config_' . $name . '" value="' . nv_htmlspecialchars($value) . '" maxlength="150">' . ($hint !== '' ? '<div class="form-text">' . $hint . '</div>' : '');
    }

    public static function number(string $name, int $value, int $min = 1, int $max = 24): string
    {
        return '<input type="number" class="form-control w-auto" name="config_' . $name . '" value="' . $value . '" min="' . $min . '" max="' . $max . '">';
    }

    /**
     * Ô chọn một
     *
     * @param array $options value => label
     */
    public static function select(string $name, array $options, $value): string
    {
        $html = '<select class="form-select w-auto" name="config_' . $name . '">';
        foreach ($options as $k => $label) {
            $html .= '<option value="' . nv_htmlspecialchars((string) $k) . '"' . ((string) $k === (string) $value ? ' selected' : '') . '>' . $label . '</option>';
        }

        return $html . '</select>';
    }

    /**
     * Danh sách ô đánh dấu nhiều lựa chọn
     */
    public static function checks(string $name, array $options, array $values, string $hint = ''): string
    {
        $html = '<div class="border rounded p-2" style="max-height:220px;overflow:auto">';
        foreach ($options as $k => $label) {
            $id = 'vsb_' . $name . '_' . $k;
            $html .= '<div class="form-check"><input class="form-check-input" type="checkbox" name="config_' . $name . '[]" value="' . (int) $k . '" id="' . $id . '"' . (in_array((int) $k, array_map('intval', $values), true) ? ' checked' : '') . '><label class="form-check-label" for="' . $id . '">' . $label . '</label></div>';
        }

        return $html . '</div>' . ($hint !== '' ? '<div class="form-text">' . $hint . '</div>' : '');
    }

    /**
     * Chuyên mục, nhóm sản phẩm để chọn trong form cấu hình (đọc thẳng CSDL vì đang ở trang quản trị block)
     */
    public static function catOptions(string $module): array
    {
        $out = [];
        foreach (Shop::cats($module) as $c) {
            $out[$c['id']] = str_repeat('— ', $c['level']) . $c['title'];
        }

        return $out;
    }

    public static function groupOptions(string $module): array
    {
        return array_map(fn ($g) => $g['title'], Shop::groups($module, true));
    }

    /**
     * Đọc giá trị form cấu hình
     *
     * @param array $fields tên => kiểu (title, int, ints)
     */
    public static function submit(array $fields): array
    {
        global $nv_Request;

        $config = [];
        foreach ($fields as $name => $type) {
            $config[$name] = match ($type) {
                'int' => $nv_Request->get_int('config_' . $name, 'post', 0),
                'ints' => array_values(array_unique(array_filter(array_map('intval', $nv_Request->get_typed_array('config_' . $name, 'post', 'int', []))))),
                default => $nv_Request->get_title('config_' . $name, 'post', '', 150)
            };
        }

        return ['error' => [], 'config' => $config];
    }

    /**
     * Bắt đầu dựng block: nạp ngôn ngữ module. Trả về false nếu module không dùng được
     */
    public static function begin(string $module): bool
    {
        global $site_mods, $nv_Lang;

        if (!isset($site_mods[$module]) or !defined('VINCMS_VERSION') or $site_mods[$module]['module_file'] !== 'shop') {
            return false;
        }
        $nv_Lang->loadModule($site_mods[$module]['module_file'], false, true);

        return true;
    }

    /**
     * Kết thúc: trả lại ngôn ngữ, nạp CSS/JS của module khi block nằm ở module khác
     */
    public static function end(string $module, string $html): string
    {
        global $nv_Lang, $module_name;

        $nv_Lang->changeLang();
        $module_name != $module && addition_module_assets($module, 'both');

        return $html;
    }

    /**
     * Smarty cho tpl của block kèm các biến chung
     */
    public static function tpl(string $module, string $file, array $block_config): \NukeViet\Template\NVSmarty
    {
        $tpl = Shop::tpl($module, $file);
        // Khối mới chưa lưu cấu hình: các khóa chưa có coi như rỗng
        $tpl->assign('BLOCK', $block_config + array_fill_keys(['title', 'tag', 'num', 'group', 'groups', 'cats', 'all_tab', 'extra_title', 'extra_icon', 'extra_link', 'extra_note'], ''));
        $tpl->assign('CONFIG', Shop::config($module));
        $tpl->assign('CART_URL', Shop::url($module, Shop::op($module, 'cart')));
        $tpl->assign('CHECKSS', csrf_create($module . '_shop'));
        $tpl->assign('HOME_LINK', Shop::link($module));

        return $tpl;
    }
}
