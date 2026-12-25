<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$type = $nv_Request->get_title('type', 'post', '');
$ops = ['album' => 'content', 'cat' => 'cat', 'group' => 'groups'];
if (!isset($ops[$type])) {
    nv_album_json('error', 'Wrong type');
}
nv_album_check_token($admin_info['admin_id'] . '_' . $module_name . '_' . $ops[$type]);

$title = $nv_Request->get_title('title', 'post', '', 250);
nv_album_json('OK', '', [
    'alias' => $title === '' ? '' : nv_album_alias($title, $type, $nv_Request->get_absint('id', 'post', 0))
]);
