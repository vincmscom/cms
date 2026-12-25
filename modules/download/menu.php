<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$result = $db->query('SELECT catid, parentid, title, alias, groups_view FROM ' . NV_PREFIXLANG . '_' . $mod_data . '_cat WHERE status = 1 ORDER BY weight ASC');
while ($row = $result->fetch()) {
    $array_item[$row['catid']] = [
        'parentid' => $row['parentid'],
        'groups_view' => $row['groups_view'],
        'key' => $row['catid'],
        'title' => $row['title'],
        'alias' => $row['alias']
    ];
}
