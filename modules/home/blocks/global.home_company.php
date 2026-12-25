<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_home_company')) {
    function nv_block_config_home_company($module, $data_block)
    {
        global $site_mods;

        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';

        return nv_home_block_config_tpl('block.company.config.tpl', $module, $data_block, [
            'ROWS' => nv_home_info_rows($site_mods[$module]['module_data'], $module)
        ]);
    }

    function nv_block_config_home_company_submit($module)
    {
        global $nv_Request;

        $codes = $nv_Request->get_typed_array('config_codes', 'post', 'title', []);

        return ['error' => [], 'config' => [
            'codes' => array_values(array_filter($codes, fn ($code) => preg_match('/^[a-z0-9_]+$/', $code))),
            'style' => $nv_Request->get_title('config_style', 'post', '') == 'inline' ? 'inline' : 'list',
            'showlabel' => (int) $nv_Request->get_bool('config_showlabel', 'post', false)
        ]];
    }

    function nv_block_home_company($block_config)
    {
        global $site_mods;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/' . $site_mods[$module]['module_file'] . '/global.functions.php';
        $data = $site_mods[$module]['module_data'];

        $rows = nv_home_info_rows($data, $module);
        $items = [];
        foreach ($rows as $code => $row) {
            // Không chọn dòng nào nghĩa là hiện tất cả, kể cả dòng thêm sau này
            if (!$row['status'] or $row['content'] === '' or (!empty($block_config['codes']) and !in_array($code, $block_config['codes'], true))) {
                continue;
            }
            if ($row['datatype'] == 'image') {
                $row['content'] = nv_home_image($row['content']);
            } elseif ($row['datatype'] == 'phone') {
                $row['tel'] = preg_replace('/[^0-9+]/', '', $row['content']);
            }
            $items[$code] = $row;
        }
        if (empty($items)) {
            return '';
        }

        // Dữ liệu có cấu trúc cho máy tìm kiếm, chỉ khai báo một lần trên trang
        static $schema = false;
        if (!$schema and !empty($items['company_name'])) {
            global $nv_schemas;

            $schema = true;
            $ld = ['@context' => 'https://schema.org', '@type' => 'Organization', 'url' => NV_MAIN_DOMAIN . NV_BASE_SITEURL];
            foreach (['company_name' => 'name', 'address' => 'address', 'tax_code' => 'taxID', 'email' => 'email', 'phone' => 'telephone'] as $code => $key) {
                empty($items[$code]) or $ld[$key] = nv_unhtmlspecialchars(strip_tags($items[$code]['content']));
            }
            $nv_schemas[] = $ld;
        }

        return nv_home_block_tpl('block.company.tpl', $module, ['ITEMS' => $items, 'BCONFIG' => $block_config]);
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_home_company($block_config);
}
