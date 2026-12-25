<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_SEARCH')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;

$album_cats = Albums::cats($m_values['module_name']);

if (!empty($album_cats)) {
    $table = NV_PREFIXLANG . '_' . $m_values['module_data'] . '_rows';
    $sql_where = 'status = 1 AND catid IN (' . implode(',', array_keys($album_cats)) . ') AND (' . nv_like_logic('title', $dbkeyword, $logic) . ' OR ' . nv_like_logic('description', $dbkeyword, $logic) . ')';
    $num_items = $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $sql_where)->fetchColumn();

    if ($num_items) {
        $result = $db->query('SELECT id, catid, title, alias, description FROM ' . $table . ' WHERE ' . $sql_where . ' ORDER BY id DESC LIMIT ' . (int) $limit . ' OFFSET ' . (($page - 1) * $limit));
        while ($row = $result->fetch()) {
            $result_array[] = [
                'link' => Albums::albumLink($m_values['module_name'], $album_cats, $row),
                'title' => BoldKeywordInStr($row['title'], $key, $logic),
                'content' => BoldKeywordInStr((string) $row['description'], $key, $logic)
            ];
        }
        $result->closeCursor();
    }
}
