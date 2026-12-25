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

$sql_drop_module = [];
$_tb = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

foreach (['cat', 'block_cat', 'block', 'rows', 'images', 'config'] as $_name) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tb . '_' . $_name . ';';
}

$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $_tb . "_cat (
  catid smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  parentid smallint(5) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  description text,
  keywords varchar(255) NOT NULL DEFAULT '',
  icon varchar(60) NOT NULL DEFAULT '',
  layout varchar(10) NOT NULL DEFAULT '' COMMENT 'Rỗng: theo cấu hình chung, grid, list',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  sort smallint(5) unsigned NOT NULL DEFAULT '0',
  lev smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (catid),
  UNIQUE KEY alias (alias),
  KEY parentid (parentid)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $_tb . "_block_cat (
  bid smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  description text,
  keywords varchar(255) NOT NULL DEFAULT '',
  adddefault tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'Tự chọn sẵn khi đăng album',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (bid),
  UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $_tb . "_block (
  bid smallint(5) unsigned NOT NULL,
  id int(11) unsigned NOT NULL,
  weight int(11) unsigned NOT NULL DEFAULT '0',
  UNIQUE KEY bid (bid,id),
  KEY id (id)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $_tb . "_rows (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  catid smallint(5) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  description text,
  keywords varchar(255) NOT NULL DEFAULT '',
  author varchar(150) NOT NULL DEFAULT '',
  audio varchar(255) NOT NULL DEFAULT '' COMMENT 'Nhạc nền khi trình diễn',
  cover_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Ảnh đại diện',
  display varchar(20) NOT NULL DEFAULT '' COMMENT 'Rỗng: theo cấu hình chung, grid, slideshow',
  num_images int(11) unsigned NOT NULL DEFAULT '0',
  hitstotal int(11) unsigned NOT NULL DEFAULT '0',
  admin_id int(11) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  KEY catid (catid,status),
  KEY newest (status,add_time)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $_tb . "_images (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  album_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT '0: ảnh vừa tải lên, chưa lưu album',
  title varchar(250) NOT NULL DEFAULT '',
  section varchar(100) NOT NULL DEFAULT '' COMMENT 'Phân mục trong album',
  description text,
  file varchar(255) NOT NULL,
  has_thumb tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '1: cùng định dạng, 2: WebP',
  width smallint(5) unsigned NOT NULL DEFAULT '0',
  height smallint(5) unsigned NOT NULL DEFAULT '0',
  size int(11) unsigned NOT NULL DEFAULT '0',
  orig_width smallint(5) unsigned NOT NULL DEFAULT '0' COMMENT 'Ảnh gốc, 0 là không giữ',
  orig_height smallint(5) unsigned NOT NULL DEFAULT '0',
  orig_size int(11) unsigned NOT NULL DEFAULT '0',
  weight int(11) unsigned NOT NULL DEFAULT '0',
  admin_id int(11) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  KEY album_id (album_id,weight)
) ENGINE=InnoDB";

$sql_create_module[] = 'CREATE TABLE ' . $_tb . '_config (
  config_name varchar(30) NOT NULL,
  config_value varchar(255) NOT NULL,
  UNIQUE KEY config_name (config_name)
) ENGINE=InnoDB';

$sql_create_module[] = 'INSERT INTO ' . $_tb . "_config VALUES
('home_type', 'cat'),
('home_album', '0'),
('home_per_page', '24'),
('home_cat_num', '3'),
('cat_per_page', '12'),
('detail_type', 'grid'),
('related_num', '4'),
('slide_time', '4'),
('slide_effect', 'slide'),
('slide_thumbs', '1'),
('max_size', '1920'),
('thumb_size', '480'),
('quality', '88'),
('alias_lower', '1'),
('show_banner', '1'),
('banner_title', ''),
('banner_intro', ''),
('show_sidebar', '1'),
('home_cats_page', '5'),
('default_view', 'grid'),
('images_per_page', '12'),
('allow_download', '1'),
('keep_original', '0'),
('author', ''),
('audio', ''),
('db_version', '2')";
