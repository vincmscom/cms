<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_MODULES')) {
    exit('Stop!!!');
}

$prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
$sql_drop_module = [];

// Dọn bảng của module news cũ nếu đang có (mỗi chuyên mục một bảng riêng)
try {
    if ($db->query('SHOW COLUMNS FROM ' . $prefix . "_cat LIKE 'subcatid'")->fetch()) {
        foreach ($db->query('SELECT catid FROM ' . $prefix . '_cat')->fetchAll(PDO::FETCH_COLUMN) as $_catid) {
            $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . (int) $_catid;
        }
        foreach (['admins', 'author', 'authorlist', 'block', 'block_cat', 'config_post', 'detail', 'logs', 'report', 'row_histories', 'sources', 'tags', 'tags_id', 'tmp', 'topics', 'voices'] as $_t) {
            $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $_t;
        }
    }
} catch (PDOException $e) {
    // Chưa cài lần nào
}

foreach (['cat', 'rows', 'content', 'groups', 'group_rows', 'tag_rows', 'ratings'] as $_t) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $_t;
}

$sql_create_module = $sql_drop_module;

// Gỡ block và mục menu còn trỏ tới chức năng module này không còn
$_blocks = $db_config['prefix'] . '_' . $lang . '_blocks_';
foreach ($db->query('SELECT bid, file_name FROM ' . $_blocks . 'groups WHERE module = ' . $db->quote($module_name))->fetchAll() as $_block) {
    if (!file_exists(__DIR__ . '/blocks/' . $_block['file_name'])) {
        $sql_create_module[] = 'DELETE FROM ' . $_blocks . 'weight WHERE bid = ' . (int) $_block['bid'];
        $sql_create_module[] = 'DELETE FROM ' . $_blocks . 'groups WHERE bid = ' . (int) $_block['bid'];
    }
}
try {
    $db->query('DELETE FROM ' . $db_config['prefix'] . '_' . $lang . '_menu_rows WHERE module_name = ' . $db->quote($module_name) . " AND op IN ('search', 'rss', 'content')");
} catch (PDOException $e) {
    // Site không dùng module menu
}

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_cat (
 catid smallint unsigned NOT NULL AUTO_INCREMENT,
 parentid smallint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 description varchar(500) NOT NULL DEFAULT '',
 keywords varchar(250) NOT NULL DEFAULT '',
 weight smallint unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '1',
 groups_view varchar(255) NOT NULL DEFAULT '6',
 home_show tinyint unsigned NOT NULL DEFAULT '1',
 home_weight smallint unsigned NOT NULL DEFAULT '0',
 home_style tinyint unsigned NOT NULL DEFAULT '0',
 home_num tinyint unsigned NOT NULL DEFAULT '0',
 view_type tinyint unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (catid),
 UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_rows (
 id int unsigned NOT NULL AUTO_INCREMENT,
 catid smallint unsigned NOT NULL DEFAULT '0',
 admin_id mediumint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 hometext text NOT NULL,
 image varchar(255) NOT NULL DEFAULT '',
 imagealt varchar(255) NOT NULL DEFAULT '',
 description varchar(300) NOT NULL DEFAULT '',
 keywords varchar(250) NOT NULL DEFAULT '',
 status tinyint unsigned NOT NULL DEFAULT '0',
 addtime int unsigned NOT NULL DEFAULT '0',
 edittime int unsigned NOT NULL DEFAULT '0',
 publtime int unsigned NOT NULL DEFAULT '0',
 hitstotal int unsigned NOT NULL DEFAULT '0',
 ratesum int unsigned NOT NULL DEFAULT '0',
 ratenum int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 UNIQUE KEY alias (alias),
 KEY status_time (status, publtime, catid),
 KEY cat_time (catid, status, publtime)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_content (
 id int unsigned NOT NULL,
 bodyhtml mediumtext NOT NULL,
 PRIMARY KEY (id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_groups (
 gid smallint unsigned NOT NULL AUTO_INCREMENT,
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 description varchar(500) NOT NULL DEFAULT '',
 weight smallint unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '1',
 PRIMARY KEY (gid),
 UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_group_rows (
 gid smallint unsigned NOT NULL,
 id int unsigned NOT NULL,
 PRIMARY KEY (gid, id),
 KEY id (id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_tag_rows (
 alias varchar(120) NOT NULL,
 id int unsigned NOT NULL,
 title varchar(120) NOT NULL,
 PRIMARY KEY (alias, id),
 KEY id (id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_ratings (
 id int unsigned NOT NULL,
 voter char(64) NOT NULL,
 score tinyint unsigned NOT NULL,
 addtime int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id, voter)
) ENGINE=InnoDB";

$_config = [
    'schema' => '5', 'rating' => '1', 'show_author' => '1', 'color' => 'green', 'columns' => '3', 'ratio' => '16x9', 'show_date' => '1', 'show_views' => '0', 'show_summary' => '1', 'show_cat' => '1', 'per_page' => '12', 'home_view' => 'list', 'home_cat_num' => '5', 'ai_key' => '', 'ai_model' => 'gemini-3.8-flash',
    'auto_postcomm' => '1', 'allowed_comm' => '6', 'view_comm' => '6', 'setcomm' => '4', 'activecomm' => '1', 'emailcomm' => '0',
    'adminscomm' => '', 'sortcomm' => '0', 'captcha_area_comm' => '1', 'perpagecomm' => '5', 'timeoutcomm' => '360',
    'allowattachcomm' => '0', 'alloweditorcomm' => '0'
];
$_values = [];
foreach ($_config as $_name => $_value) {
    $_values[] = "('" . $lang . "', '" . $module_name . "', '" . $_name . "', '" . $_value . "')";
}
$sql_create_module[] = 'DELETE FROM ' . NV_CONFIG_GLOBALTABLE . " WHERE lang = '" . $lang . "' AND module = '" . $module_name . "'";
$sql_create_module[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $_values);
