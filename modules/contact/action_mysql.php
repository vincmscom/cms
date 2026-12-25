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
// department, supporter là bảng của module liên hệ cũ
foreach (['topic', 'branch', 'send', 'reply', 'department', 'supporter'] as $table) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $table;
}

$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_topic (
 id smallint unsigned NOT NULL AUTO_INCREMENT,
 title varchar(190) NOT NULL,
 alias varchar(190) NOT NULL,
 email varchar(190) NOT NULL DEFAULT '',
 weight smallint unsigned NOT NULL DEFAULT '0',
 act tinyint unsigned NOT NULL DEFAULT '1',
 PRIMARY KEY (id),
 UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_branch (
 id smallint unsigned NOT NULL AUTO_INCREMENT,
 title varchar(190) NOT NULL,
 address varchar(250) NOT NULL DEFAULT '',
 map_url text NOT NULL,
 weight smallint unsigned NOT NULL DEFAULT '0',
 act tinyint unsigned NOT NULL DEFAULT '1',
 PRIMARY KEY (id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_send (
 id int unsigned NOT NULL AUTO_INCREMENT,
 topic_id smallint unsigned NOT NULL DEFAULT '0',
 topic varchar(190) NOT NULL DEFAULT '',
 sender_id int unsigned NOT NULL DEFAULT '0',
 sender_name varchar(100) NOT NULL,
 sender_phone varchar(30) NOT NULL DEFAULT '',
 sender_email varchar(100) NOT NULL,
 content text NOT NULL,
 send_time int unsigned NOT NULL DEFAULT '0',
 sender_ip varchar(45) NOT NULL DEFAULT '',
 status tinyint unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (id),
 KEY sender_id (sender_id),
 KEY ip_time (sender_ip, send_time),
 KEY status (status)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_reply (
 rid int unsigned NOT NULL AUTO_INCREMENT,
 id int unsigned NOT NULL DEFAULT '0',
 reply_content text NOT NULL,
 reply_time int unsigned NOT NULL DEFAULT '0',
 reply_aid int unsigned NOT NULL DEFAULT '0',
 PRIMARY KEY (rid),
 KEY id (id)
) ENGINE=InnoDB";

$configs = ['form_title', 'form_intro', 'hotline', 'emails', 'office', 'worktime', 'support_title', 'support_intro', 'emergency', 'facebook', 'linkedin', 'youtube', 'zalo', 'consent'];
$values = [];
foreach ($configs as $name) {
    $values[] = "('" . $lang . "', '" . $module_name . "', '" . $name . "', '')";
}
$values[] = "('" . $lang . "', '" . $module_name . "', 'notify_mail', '1')";
$values[] = "('" . $lang . "', '" . $module_name . "', 'captcha_type', 'captcha')";
$sql_create_module[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $values);
