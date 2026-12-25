<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_SEARCH')) {
    exit('Stop!!!');
}

$prefix = NV_PREFIXLANG . '_' . $m_values['module_data'];
$from = ' FROM ' . $prefix . '_rows r INNER JOIN ' . $prefix . '_cat c ON c.catid = r.catid WHERE r.status = 1 AND c.status = 1 AND (' . nv_like_logic('r.title', $dbkeywordhtml, $logic) . ' OR ' . nv_like_logic('r.hometext', $dbkeyword, $logic) . ' OR ' . nv_like_logic('r.url', $dbkeywordhtml, $logic) . ')';

$num_items = $db->query('SELECT COUNT(*)' . $from)->fetchColumn();
if ($num_items) {
    $link = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $m_values['module_name'] . '&amp;' . NV_OP_VARIABLE . '=';
    $result = $db->query('SELECT r.id, r.title, r.alias, r.hometext, c.alias AS calias' . $from . ' ORDER BY r.addtime DESC LIMIT ' . (($page - 1) * $limit) . ', ' . (int) $limit);
    while ($row = $result->fetch()) {
        $result_array[] = [
            'link' => $link . $row['calias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'],
            'title' => BoldKeywordInStr($row['title'], $key, $logic),
            'content' => BoldKeywordInStr(strip_tags($row['hometext']), $key, $logic)
        ];
    }
}
