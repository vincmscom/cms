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

// Chuyên mục để thêm vào menu
$result = $db->query('SELECT id, parentid, title, alias FROM ' . NV_PREFIXLANG . '_' . $mod_data . '_cats WHERE status = 1 ORDER BY weight ASC');
while ($row = $result->fetch()) {
    $array_item[$row['id']] = [
        'parentid' => $row['parentid'],
        'groups_view' => '6',
        'key' => $row['id'],
        'title' => $row['title'],
        'alias' => $row['alias']
    ];
}
