<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$module_version = [
    'name' => 'Trang chủ',
    'modfuncs' => 'main',
    'change_alias' => '',
    'submenu' => '',
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '1.2.00',
    'date' => 'Thursday, December 24, 2026 0:00:00 AM GMT+07:00',
    'author' => 'VinCMS <support@vincms.com>',
    'note' => '',
    'layoutdefault' => 'home:main',
    'uploads_dir' => [$module_upload ?? 'home'],
    'icon' => 'fa-solid fa-house'
];
