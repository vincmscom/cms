<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_MODULES')) {
    exit('Stop!!!');
}

$prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
$sql_drop_module = [];
foreach (['cat', 'rows', 'report', 'stats'] as $_t) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $_t;
}

$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_cat (
 catid smallint unsigned NOT NULL AUTO_INCREMENT,
 parentid smallint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 description varchar(500) NOT NULL DEFAULT '',
 keywords varchar(250) NOT NULL DEFAULT '',
 image varchar(255) NOT NULL DEFAULT '',
 icon varchar(30) NOT NULL DEFAULT '',
 color varchar(7) NOT NULL DEFAULT '',
 weight smallint unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '1',
 PRIMARY KEY (catid),
 UNIQUE KEY alias (alias(190))
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_rows (
 id int unsigned NOT NULL AUTO_INCREMENT,
 catid smallint unsigned NOT NULL DEFAULT '0',
 admin_id mediumint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 url varchar(750) NOT NULL,
 image varchar(255) NOT NULL DEFAULT '',
 hometext text NOT NULL,
 bodyhtml mediumtext NOT NULL,
 description varchar(300) NOT NULL DEFAULT '',
 keywords varchar(250) NOT NULL DEFAULT '',
 rel varchar(10) NOT NULL DEFAULT 'nofollow',
 status tinyint unsigned NOT NULL DEFAULT '1',
 featured tinyint unsigned NOT NULL DEFAULT '0',
 addtime int unsigned NOT NULL DEFAULT '0',
 edittime int unsigned NOT NULL DEFAULT '0',
 hitstotal int unsigned NOT NULL DEFAULT '0',
 reports smallint unsigned NOT NULL DEFAULT '0',
 check_time int unsigned NOT NULL DEFAULT '0',
 check_code smallint unsigned NOT NULL DEFAULT '0',
 check_fail tinyint unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 UNIQUE KEY alias (alias(190)),
 KEY status_time (status, addtime),
 KEY cat_time (catid, status, addtime),
 KEY check_time (status, check_time)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_report (
 rid int unsigned NOT NULL AUTO_INCREMENT,
 id int unsigned NOT NULL,
 reason tinyint unsigned NOT NULL DEFAULT '1',
 note varchar(500) NOT NULL DEFAULT '',
 ip varchar(45) NOT NULL DEFAULT '',
 addtime int unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (rid),
 KEY id (id, status),
 KEY ip (ip, addtime)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_stats (
 id int unsigned NOT NULL,
 day int unsigned NOT NULL,
 hits int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id, day),
 KEY day (day)
) ENGINE=InnoDB";

$_config = [
    'home_view' => 'cat', 'home_layout' => 'grid', 'home_cats' => '', 'home_cat_num' => '4', 'db_ver' => '2', 'per_page' => '12',
    'report_on' => '1', 'captcha_type' => 'captcha', 'report_limit' => '10', 'report_warn' => '3',
    'check_auto' => '1', 'check_days' => '7', 'cron_key' => bin2hex(random_bytes(16))
];
$sql_create_module[] = 'DELETE FROM ' . NV_CONFIG_GLOBALTABLE . " WHERE lang = '" . $lang . "' AND module = '" . $module_name . "'";
$_values = [];
foreach ($_config as $_name => $_value) {
    $_values[] = "('" . $lang . "', '" . $module_name . "', '" . $_name . "', '" . $_value . "')";
}
$sql_create_module[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $_values);
