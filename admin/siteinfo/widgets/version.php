<?php

/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

if (!defined('NV_IS_GODADMIN')) {
    return;
}

$widget_info = [
    'id' => 'version',
    'name' => $nv_Lang->getModule('version'),
    'note' => '',
    'func' => function () {
        global $nv_Lang, $global_config;

        $field = [];
        $field[] = ['key' => $nv_Lang->getModule('version_user'), 'value' => VINCMS_VERSION . ' (NukeViet ' . $global_config['version'] . ')'];
        // Chưa có kênh cập nhật VinCMS, không đọc thông tin phiên bản NukeViet
        $info = '';

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_module_tpl_dir('widget_version.tpl'));
        $tpl->assign('LANG', $nv_Lang);
        $tpl->assign('FIELDS', $field);
        $tpl->assign('INFO', $info);

        return $tpl->fetch('widget_version.tpl');
    }
];
