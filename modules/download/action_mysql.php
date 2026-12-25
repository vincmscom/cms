<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_MODULES')) {
    exit('Stop!!!');
}

$prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
$sql_drop_module = [];
foreach (['cat', 'rows', 'content', 'groups', 'group_rows', 'files', 'report', 'rating'] as $_t) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $_t;
}

$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_cat (
 catid smallint unsigned NOT NULL AUTO_INCREMENT,
 parentid smallint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 seo_title varchar(250) NOT NULL DEFAULT '',
 description varchar(500) NOT NULL DEFAULT '',
 keywords varchar(250) NOT NULL DEFAULT '',
 image varchar(255) NOT NULL DEFAULT '',
 weight smallint unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '1',
 groups_view varchar(255) NOT NULL DEFAULT '6',
 icon varchar(40) NOT NULL DEFAULT '',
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
 version varchar(50) NOT NULL DEFAULT '',
 author varchar(150) NOT NULL DEFAULT '',
 requirements varchar(250) NOT NULL DEFAULT '',
 description varchar(300) NOT NULL DEFAULT '',
 keywords varchar(250) NOT NULL DEFAULT '',
 groups_download varchar(255) NOT NULL DEFAULT '6',
 status tinyint unsigned NOT NULL DEFAULT '0',
 addtime int unsigned NOT NULL DEFAULT '0',
 edittime int unsigned NOT NULL DEFAULT '0',
 hitsview int unsigned NOT NULL DEFAULT '0',
 hitsdown int unsigned NOT NULL DEFAULT '0',
 language varchar(50) NOT NULL DEFAULT '',
 changelog text NULL,
 rating_total int unsigned NOT NULL DEFAULT '0',
 rating_num int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 UNIQUE KEY alias (alias),
 KEY status_time (status, addtime),
 KEY cat_time (catid, status, addtime),
 KEY status_down (status, hitsdown)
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

// id = 0: file vừa tải lên, chưa gắn vào tài nguyên nào
$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_files (
 fid int unsigned NOT NULL AUTO_INCREMENT,
 id int unsigned NOT NULL DEFAULT '0',
 admin_id mediumint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 path varchar(500) NOT NULL,
 is_link tinyint unsigned NOT NULL DEFAULT '0',
 size bigint unsigned NOT NULL DEFAULT '0',
 weight smallint unsigned NOT NULL DEFAULT '0',
 hits int unsigned NOT NULL DEFAULT '0',
 ext varchar(10) NOT NULL DEFAULT '',
 addtime int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (fid),
 KEY id (id, weight)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_report (
 rid int unsigned NOT NULL AUTO_INCREMENT,
 id int unsigned NOT NULL,
 fid int unsigned NOT NULL,
 userid mediumint unsigned NOT NULL DEFAULT '0',
 ip varchar(45) NOT NULL DEFAULT '',
 reason tinyint unsigned NOT NULL DEFAULT '1',
 note varchar(500) NOT NULL DEFAULT '',
 status tinyint unsigned NOT NULL DEFAULT '0',
 addtime int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (rid),
 KEY status (status, addtime),
 KEY fid (fid, ip),
 KEY ip (ip, addtime)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_rating (
 id int unsigned NOT NULL,
 userid mediumint unsigned NOT NULL DEFAULT '0',
 ip varchar(45) NOT NULL DEFAULT '',
 score tinyint unsigned NOT NULL,
 addtime int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id, userid, ip)
) ENGINE=InnoDB";

$_config = [
    'per_page' => '12', 'home_view' => 'cat', 'side_show' => '1', 'schema' => '2', 'home_cat_num' => '5', 'max_size' => '512',
    'file_ext' => 'zip,rar,7z,gz,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,gif,webp,mp3,mp4,apk,exe,msi,iso,dmg'
];
$_values = [];
foreach ($_config as $_name => $_value) {
    $_values[] = "('" . $lang . "', '" . $module_name . "', '" . $_name . "', '" . $_value . "')";
}
$sql_create_module[] = 'DELETE FROM ' . NV_CONFIG_GLOBALTABLE . " WHERE lang = '" . $lang . "' AND module = '" . $module_name . "'";
$sql_create_module[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $_values);
