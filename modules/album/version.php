<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$module_version = [
    'name' => 'Album ảnh',
    'modfuncs' => 'main,viewcat,groups,detail',
    'change_alias' => 'groups',
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '1.1.00',
    'date' => 'Friday, December 25, 2026 12:00:00 PM GMT+07:00',
    'author' => 'TMS Holdings <contact@tms.vn>',
    'note' => 'Album ảnh: chuyên mục, nhóm tin, tải nhiều ảnh, trình diễn ảnh tự động',
    'layoutdefault' => 'content:main,viewcat,groups,detail',
    'uploads_dir' => [
        $module_upload
    ],
    'files_dir' => [
        $module_upload
    ],
    'icon' => 'fa-solid fa-images'
];
