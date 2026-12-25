<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$module_version = [
    'name' => 'Download',
    'modfuncs' => 'main,viewcat,detail,groups,search,getfile,report,sitemap,rss',
    'change_alias' => '',
    'submenu' => '',
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '5.0.00',
    'date' => 'Friday, December 25, 2026 0:00:00 AM GMT+07:00',
    'author' => 'VinCMS <support@vincms.com>',
    'note' => '',
    'uploads_dir' => [$module_upload, $module_upload . '/files'],
    'icon' => 'fa-solid fa-download'
];
