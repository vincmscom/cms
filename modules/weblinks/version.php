<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$module_version = [
    'name' => 'Weblinks',
    'modfuncs' => 'main,viewcat,detail,go,report,check,sitemap',
    'change_alias' => '',
    'submenu' => '',
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '5.1.00',
    'date' => 'Friday, December 25, 2026 0:00:00 AM GMT+07:00',
    'author' => 'VinCMS <support@vincms.com>',
    'note' => '',
    'uploads_dir' => [$module_upload],
    'icon' => 'fa-solid fa-link'
];
