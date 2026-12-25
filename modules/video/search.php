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

use NukeViet\Module\video\Shared\Videos;

$_cats = Videos::getCats($m_values['module_name']);
$sql_where = Videos::where($_cats) . ' AND (' . nv_like_logic('title', $dbkeywordhtml, $logic) . ' OR ' . nv_like_logic('hometext', $dbkeywordhtml, $logic) . ' OR ' . nv_like_logic('bodyhtml', $dbkeyword, $logic) . ')';
$sql_from = ' FROM ' . NV_PREFIXLANG . '_' . $m_values['module_data'] . '_rows WHERE ' . $sql_where;
$num_items = $db->query('SELECT COUNT(*)' . $sql_from)->fetchColumn();

if ($num_items) {
    $result = $db->query('SELECT id, catid, title, alias, hometext, bodyhtml' . $sql_from . ' ORDER BY publtime DESC LIMIT ' . (int) $limit . ' OFFSET ' . (($page - 1) * $limit));
    while ($row = $result->fetch()) {
        $result_array[] = [
            'link' => $_cats[$row['catid']]['link'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'],
            'title' => BoldKeywordInStr($row['title'], $key, $logic),
            'content' => BoldKeywordInStr($row['hometext'] . ' ' . $row['bodyhtml'], $key, $logic)
        ];
    }
}
