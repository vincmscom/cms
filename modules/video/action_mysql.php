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

$_tbl = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

$sql_drop_module = [];
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tbl . '_cat';
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tbl . '_rows';
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tbl . '_block_cat';
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tbl . '_block';
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tbl . '_user';

$sql_create_module = $sql_drop_module;

// Chuyên mục
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_cat (
  catid smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  parentid smallint(5) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  description text,
  keywords varchar(255) NOT NULL DEFAULT '',
  image varchar(255) NOT NULL DEFAULT '',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  sort smallint(5) NOT NULL DEFAULT '0',
  lev smallint(5) NOT NULL DEFAULT '0',
  inhome tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT 'Hiện ở trang chủ khi xem theo chuyên mục',
  numlinks tinyint(3) unsigned NOT NULL DEFAULT '6' COMMENT 'Số video ở trang chủ',
  groups_view varchar(255) NOT NULL DEFAULT '6',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (catid),
  UNIQUE KEY alias (alias),
  KEY parentid (parentid)
) ENGINE=InnoDB";

// Video
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_rows (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  catid smallint(5) unsigned NOT NULL DEFAULT '0',
  admin_id mediumint(8) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  source varchar(20) NOT NULL DEFAULT 'upload' COMMENT 'upload, youtube, tiktok, facebook',
  source_id varchar(100) NOT NULL DEFAULT '' COMMENT 'Mã video trên nền tảng',
  source_url varchar(500) NOT NULL DEFAULT '' COMMENT 'Liên kết gốc',
  filepath varchar(255) NOT NULL DEFAULT '' COMMENT 'Tệp video, tính từ thư mục uploads của module',
  ratio varchar(10) NOT NULL DEFAULT '16x9',
  duration mediumint(8) unsigned NOT NULL DEFAULT '0' COMMENT 'Thời lượng, giây',
  image varchar(255) NOT NULL DEFAULT '',
  hometext text,
  bodyhtml mediumtext,
  keywords varchar(255) NOT NULL DEFAULT '',
  allowed_comm varchar(255) NOT NULL DEFAULT '',
  hitstotal int(11) unsigned NOT NULL DEFAULT '0',
  likes int(11) unsigned NOT NULL DEFAULT '0',
  notified tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '0 là chờ báo cho người đăng ký kênh',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  publtime int(11) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  KEY catid (catid),
  KEY status_publtime (status, publtime),
  KEY hitstotal (hitstotal),
  KEY notified (notified)
) ENGINE=InnoDB";

// Nhóm tin
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_block_cat (
  bid smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  description text,
  keywords varchar(255) NOT NULL DEFAULT '',
  image varchar(255) NOT NULL DEFAULT '',
  adddefault tinyint(1) unsigned NOT NULL DEFAULT '0',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (bid),
  UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

// Video thuộc nhóm tin
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_block (
  bid smallint(5) unsigned NOT NULL,
  id int(11) unsigned NOT NULL,
  weight int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (bid, id),
  KEY id (id)
) ENGINE=InnoDB";

// Thành viên thích, lưu video và đăng ký kênh
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_user (
  userid mediumint(8) unsigned NOT NULL,
  type varchar(10) NOT NULL COMMENT 'like, save, sub',
  id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'ID video, đăng ký kênh thì bằng 0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (type, userid, id),
  KEY id (id)
) ENGINE=InnoDB";

$_configs = [
    // Cấu hình module
    'home_type' => 'cat',
    'home_group' => '0',
    'per_page' => '12',
    'per_line' => '4',
    'related_num' => '6',
    'autoplay' => '0',
    'show_views' => '1',
    'socialbutton' => '1',
    'alias_lower' => '1',
    'default_view' => 'grid',
    'show_interact' => '1',
    'allow_download' => '1',
    'show_channel' => '1',
    'channel_name' => '',
    'channel_image' => '',
    'db_version' => '2',
    // Cấu hình bình luận
    'auto_postcomm' => '1',
    'allowed_comm' => '-1',
    'view_comm' => '6',
    'setcomm' => '4',
    'activecomm' => '1',
    'emailcomm' => '0',
    'adminscomm' => '',
    'sortcomm' => '0',
    'captcha_area_comm' => '1',
    'perpagecomm' => '5',
    'timeoutcomm' => '360',
    'allowattachcomm' => '0',
    'alloweditorcomm' => '0'
];
$_values = [];
foreach ($_configs as $_name => $_value) {
    $_values[] = "('" . $lang . "', '" . $module_name . "', '" . $_name . "', '" . $_value . "')";
}
$sql_create_module[] = 'INSERT INTO ' . NV_CONFIG_GLOBALTABLE . ' (lang, module, config_name, config_value) VALUES ' . implode(', ', $_values);
