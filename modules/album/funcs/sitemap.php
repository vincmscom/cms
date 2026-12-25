<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_ALBUM')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;

$url = [];
if (!empty($global_array_cat)) {
    $result = $db->query('SELECT id, catid, alias, edit_time FROM ' . NV_PREFIXLANG . '_' . $module_data . '_rows WHERE status = 1 AND catid IN (' . implode(',', array_keys($global_array_cat)) . ') ORDER BY id DESC LIMIT 5000');
    while ($row = $result->fetch()) {
        $url[] = [
            'link' => Albums::albumLink($module_name, $global_array_cat, $row),
            'publtime' => $row['edit_time']
        ];
    }
}

nv_xmlSitemap_generate($url);
exit();
