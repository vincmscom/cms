<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Nâng cấp dữ liệu module đang chạy lên cấu trúc 2 (thẻ, RSS) mà không đụng tới bài viết
 */
function nv_news_upgrade($module_name, $module_data, $lang = NV_LANG_DATA)
{
    global $db, $db_config, $nv_Cache;

    $db->query('CREATE TABLE IF NOT EXISTS ' . nv_news_table($module_data, 'tag_rows', $lang) . ' (
     alias varchar(120) NOT NULL,
     id int unsigned NOT NULL,
     title varchar(120) NOT NULL,
     PRIMARY KEY (alias, id),
     KEY id (id)
    ) ENGINE=InnoDB');

    $result = $db->query('SELECT id, keywords FROM ' . nv_news_table($module_data, 'rows', $lang) . " WHERE keywords != ''");
    foreach ($result->fetchAll() as $row) {
        nv_news_save_tags($module_data, $row['id'], $row['keywords'], $lang);
    }

    // Đăng ký hai chức năng mới, bố cục và block lấy theo trang nhóm tin
    $prefix = $db_config['prefix'] . '_' . $lang;
    $mod = $db->quote($module_name);
    $funcs = $db->query('SELECT func_name, func_id FROM ' . $prefix . '_modfuncs WHERE in_module = ' . $mod)->fetchAll(PDO::FETCH_KEY_PAIR);
    foreach (['tag' => ['Tag', 1], 'rss' => ['Rss', 0]] as $func => [$title, $show]) {
        if (isset($funcs[$func])) {
            continue;
        }
        $db->query('INSERT INTO ' . $prefix . "_modfuncs (func_name, alias, func_custom_name, in_module, show_func, in_submenu, subweight, setting) VALUES ('" . $func . "', '" . $func . "', '" . $title . "', " . $mod . ', ' . $show . ", 0, 0, '')");
        $func_id = (int) $db->lastInsertId();
        if ($show and !empty($funcs['groups'])) {
            $db->query('INSERT INTO ' . $prefix . '_modthemes (func_id, layout, theme) SELECT ' . $func_id . ', layout, theme FROM ' . $prefix . '_modthemes WHERE func_id = ' . (int) $funcs['groups']);
            $db->query('INSERT INTO ' . $prefix . '_blocks_weight (bid, func_id, weight) SELECT bid, ' . $func_id . ', weight FROM ' . $prefix . '_blocks_weight WHERE func_id = ' . (int) $funcs['groups']);
        }
    }
    $db->query('UPDATE ' . $prefix . '_modules SET rss = 1 WHERE title = ' . $mod);
    $db->query('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', " . $mod . ", 'schema', '2')");
    $nv_Cache->delAll();
}
