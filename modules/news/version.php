<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$module_version = [
    'name' => 'News',
    'modfuncs' => 'main,viewcat,detail,groups,tag,sitemap',
    'change_alias' => '',
    'submenu' => '',
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '5.0.00',
    'date' => 'Wednesday, December 23, 2026 0:00:00 AM GMT+07:00',
    'author' => 'VinCMS <support@vincms.com>',
    'note' => '',
    'uploads_dir' => [$module_upload],
    'icon' => 'fa-solid fa-newspaper'
];
