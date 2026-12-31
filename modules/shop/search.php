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

// Tìm sản phẩm cho module tìm kiếm chung của site
$prefix = NV_PREFIXLANG . '_' . $m_values['module_data'];
$from = ' FROM ' . $prefix . '_products p LEFT JOIN ' . $prefix . '_cats c ON c.id = p.catid WHERE p.status = 1 AND (' . nv_like_logic('p.title', $dbkeywordhtml, $logic) . ' OR ' . nv_like_logic('p.hometext', $dbkeyword, $logic) . ' OR ' . nv_like_logic('p.sku', $dbkeyword, $logic) . ')';

$num_items = $db->query('SELECT COUNT(*)' . $from)->fetchColumn();
if ($num_items) {
    $link = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $m_values['module_name'] . '&amp;' . NV_OP_VARIABLE . '=';
    $result = $db->query('SELECT p.title, p.alias, p.hometext, c.alias AS calias' . $from . ' ORDER BY p.id DESC LIMIT ' . (($page - 1) * $limit) . ', ' . (int) $limit);
    while ($row = $result->fetch()) {
        $result_array[] = [
            'link' => $link . ($row['calias'] ?: 'p') . '/' . $row['alias'],
            'title' => BoldKeywordInStr($row['title'], $key, $logic),
            'content' => BoldKeywordInStr(strip_tags((string) $row['hometext']), $key, $logic)
        ];
    }
}
