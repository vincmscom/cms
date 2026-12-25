<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

$widget_info = [
    'id' => 'cmttotal',
    'name' => $nv_Lang->getModule('siteinfo_all'),
    'note' => '',
    'func' => function () {
        global $module_data, $nv_Lang, $db;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_module_tpl_dir('widget_contacttotal.tpl'));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('NUM', nv_number_format($db->query('SELECT COUNT(*) FROM ' . NV_PREFIXLANG . '_' . $module_data . '_send')->fetchColumn()));

        return $tpl->fetch('widget_contacttotal.tpl');
    }
];
