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

if (!nv_function_exists('nv_block_contact_default')) {
    function nv_block_contact_default($block_config)
    {
        global $site_mods, $module_config, $nv_Lang;

        $module = $block_config['module'];
        if (!isset($site_mods[$module])) {
            return '';
        }
        require_once NV_ROOTDIR . '/modules/contact/global.functions.php';
        $config = $module_config[$module];

        $items = [];
        foreach (contact_lines($config['hotline'] ?? '') as $line) {
            $items[] = ['icon' => 'fa-phone', 'text' => $line, 'link' => 'tel:' . preg_replace('/[^0-9+]/', '', $line)];
        }
        foreach (contact_lines($config['emails'] ?? '') as $line) {
            $items[] = ['icon' => 'fa-envelope', 'text' => $line, 'link' => 'mailto:' . $line];
        }
        if (empty($items)) {
            return '';
        }

        [, $dir] = get_block_tpl_dir('block.contact_default.tpl', true, $module);
        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($dir);
        $tpl->assign('ITEMS', array_slice($items, 0, 3));

        return $tpl->fetch('block.contact_default.tpl');
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_contact_default($block_config);
}
