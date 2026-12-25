<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_MODULES')) {
    exit('Stop!!!');
}

$prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

$sql_drop_module = [];
foreach (['cat', 'poll', 'option', 'log'] as $table) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $table;
}
$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_cat (
 id smallint unsigned NOT NULL AUTO_INCREMENT,
 title varchar(190) NOT NULL,
 weight smallint unsigned NOT NULL DEFAULT '0',
 act tinyint unsigned NOT NULL DEFAULT '1',
 PRIMARY KEY (id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_poll (
 id int unsigned NOT NULL AUTO_INCREMENT,
 cat_id smallint unsigned NOT NULL DEFAULT '0',
 title varchar(250) NOT NULL,
 alias varchar(250) NOT NULL,
 intro varchar(500) NOT NULL DEFAULT '',
 start_time int unsigned NOT NULL DEFAULT '0',
 end_time int unsigned NOT NULL DEFAULT '0',
 max_choice tinyint unsigned NOT NULL DEFAULT '1',
 member_only tinyint unsigned NOT NULL DEFAULT '1',
 featured tinyint unsigned NOT NULL DEFAULT '0',
 act tinyint unsigned NOT NULL DEFAULT '1',
 voters int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 KEY status (act, start_time, end_time)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_option (
 id int unsigned NOT NULL AUTO_INCREMENT,
 poll_id int unsigned NOT NULL,
 title varchar(250) NOT NULL,
 votes int unsigned NOT NULL DEFAULT '0',
 weight tinyint unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 KEY poll_id (poll_id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_log (
 id int unsigned NOT NULL AUTO_INCREMENT,
 poll_id int unsigned NOT NULL,
 voter_key char(64) NOT NULL,
 userid int unsigned NOT NULL DEFAULT '0',
 ip varchar(45) NOT NULL DEFAULT '',
 choices varchar(500) NOT NULL DEFAULT '',
 vote_time int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 UNIQUE KEY voter (poll_id, voter_key)
) ENGINE=InnoDB";

$configs = ['banner_title' => '', 'banner_intro' => '', 'trust_value' => '', 'trust_label' => '', 'show_result' => '0', 'captcha_type' => 'captcha'];
$values = [];
foreach ($configs as $name => $value) {
    $values[] = "('" . $lang . "', '" . $module_name . "', '" . $name . "', '" . $value . "')";
}
$sql_create_module[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $values);
