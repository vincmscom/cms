<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Nâng cấp dữ liệu module đang chạy mà không đụng tới bài viết
 */
function nv_news_upgrade_2($module_name, $module_data, $lang = NV_LANG_DATA)
{
    global $db, $db_config;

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
}

/**
 * Cấu trúc 3: cấu hình trang chủ theo chuyên mục và tuỳ chọn hiển thị
 */
function nv_news_upgrade_3($module_name, $module_data, $lang)
{
    global $db;

    $table = nv_news_table($module_data, 'cat', $lang);
    $columns = $db->query('SHOW COLUMNS FROM ' . $table)->fetchAll(PDO::FETCH_COLUMN);
    foreach (['home_show' => "tinyint unsigned NOT NULL DEFAULT '1'", 'home_weight' => "smallint unsigned NOT NULL DEFAULT '0'", 'home_style' => "tinyint unsigned NOT NULL DEFAULT '0'", 'home_num' => "tinyint unsigned NOT NULL DEFAULT '0'"] as $column => $type) {
        in_array($column, $columns, true) or $db->query('ALTER TABLE ' . $table . ' ADD ' . $column . ' ' . $type);
    }
    // Chỉ thêm giá trị mặc định còn thiếu
    $sth = $db->prepare('INSERT IGNORE INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (?, ?, ?, ?)');
    foreach (['color' => 'green', 'columns' => '3', 'ratio' => '16x9', 'show_date' => '1', 'show_views' => '0', 'show_summary' => '1', 'show_cat' => '1'] as $name => $value) {
        $sth->execute([$lang, $module_name, $name, $value]);
    }
}

/**
 * Cấu trúc 4: kiểu hiển thị từng chuyên mục, đánh giá sao, tác giả
 */
function nv_news_upgrade_4($module_name, $module_data, $lang)
{
    global $db;

    foreach (['cat' => ['view_type' => "tinyint unsigned NOT NULL DEFAULT '0'"], 'rows' => ['ratesum' => "int unsigned NOT NULL DEFAULT '0'", 'ratenum' => "int unsigned NOT NULL DEFAULT '0'"]] as $suffix => $add) {
        $table = nv_news_table($module_data, $suffix, $lang);
        $columns = $db->query('SHOW COLUMNS FROM ' . $table)->fetchAll(PDO::FETCH_COLUMN);
        foreach ($add as $column => $type) {
            in_array($column, $columns, true) or $db->query('ALTER TABLE ' . $table . ' ADD ' . $column . ' ' . $type);
        }
    }
    $db->query('CREATE TABLE IF NOT EXISTS ' . nv_news_table($module_data, 'ratings', $lang) . " (
     id int unsigned NOT NULL,
     voter char(64) NOT NULL,
     score tinyint unsigned NOT NULL,
     addtime int unsigned NOT NULL DEFAULT '0',
     PRIMARY KEY (id, voter)
    ) ENGINE=InnoDB");
    $sth = $db->prepare('INSERT IGNORE INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES (?, ?, ?, ?)');
    foreach (['rating' => '1', 'show_author' => '1'] as $name => $value) {
        $sth->execute([$lang, $module_name, $name, $value]);
    }
}

/**
 * Cấu trúc 5: ba block danh sách cũ gộp thành block Khối tin, giữ vị trí và cấu hình
 */
function nv_news_upgrade_5($module_name, $lang)
{
    global $db, $db_config;

    $table = $db_config['prefix'] . '_' . $lang . '_blocks_groups';
    $old = ['global.news_latest.php' => 'latest', 'global.news_popular.php' => 'popular', 'global.news_group.php' => 'group'];
    $sth = $db->prepare('SELECT bid, file_name, config FROM ' . $table . ' WHERE module = ?');
    $sth->execute([$module_name]);
    $update = $db->prepare('UPDATE ' . $table . " SET file_name = 'global.news_box.php', config = ? WHERE bid = ?");
    foreach ($sth->fetchAll() as $block) {
        if (!isset($old[$block['file_name']])) {
            continue;
        }
        $config = empty($block['config']) ? [] : (array) unserialize($block['config'], ['allowed_classes' => false]);
        $config += ['numrow' => 5, 'showimage' => 1, 'days' => 30, 'gid' => 0, 'catid' => 0];
        $config['source'] = $old[$block['file_name']];
        $config['style'] = 'list';
        $update->execute([serialize($config), $block['bid']]);
    }
}

/**
 * Chạy lần lượt các bước còn thiếu
 */
function nv_news_upgrade($module_name, $module_data, $schema, $lang = NV_LANG_DATA)
{
    global $db, $nv_Cache;

    $schema < 2 and nv_news_upgrade_2($module_name, $module_data, $lang);
    $schema < 3 and nv_news_upgrade_3($module_name, $module_data, $lang);
    $schema < 4 and nv_news_upgrade_4($module_name, $module_data, $lang);
    $schema < 5 and nv_news_upgrade_5($module_name, $lang);
    $db->query('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES ('" . $lang . "', " . $db->quote($module_name) . ", 'schema', '5')");
    $nv_Cache->delAll();
}
