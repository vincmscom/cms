<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

$widget_info = [
    'id' => 'arttotal',
    'name' => $nv_Lang->getModule('siteinfo_totalpost'),
    'note' => '',
    'func' => function () {
        global $module_data, $nv_Lang, $db;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_module_tpl_dir('widget_arttotal.tpl'));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('NUM', nv_number_format($db->query('SELECT COUNT(*) FROM ' . NV_PREFIXLANG . '_' . $module_data . '_rows')->fetchColumn()));

        return $tpl->fetch('widget_arttotal.tpl');
    }
];
