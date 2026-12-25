<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$result = $db->query('SELECT catid, parentid, title, alias FROM ' . NV_PREFIXLANG . '_' . $mod_data . '_cat WHERE status = 1 ORDER BY weight ASC');
while ($row = $result->fetch()) {
    $array_item[$row['catid']] = ['parentid' => $row['parentid'], 'groups_view' => '6', 'key' => $row['catid'], 'title' => $row['title'], 'alias' => $row['alias']];
}
