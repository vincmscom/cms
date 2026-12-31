<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_MODULES')) {
    exit('Stop!!!');
}

$prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
$sql_drop_module = [];
// Kèm các bảng riêng của addon. zalo có thể còn lại từ bản 1.2.00 dù chưa cài addon
$_tables = ['cat', 'rows', 'info', 'zalo'];
foreach (glob(__DIR__ . '/addons/*/addon.json') ?: [] as $_file) {
    foreach ((array) (json_decode((string) file_get_contents($_file), true)['tables'] ?? []) as $_t) {
        is_string($_t) && preg_match('/^[a-z0-9_]{1,30}$/', $_t) && $_tables[] = $_t;
    }
}
foreach (array_unique($_tables) as $_t) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $prefix . '_' . $_t;
}
$sql_drop_module[] = 'DELETE FROM ' . $db_config['prefix'] . '_' . $lang . "_modblocks WHERE module_name = '" . $module_name . "'";

$sql_create_module = $sql_drop_module;

// Tiêu đề, đường dẫn lưu ở dạng đã mã hoá ký tự HTML nên cột rộng hơn giới hạn nhập
$_fields = " title1 varchar(1500) NOT NULL,
 title2 varchar(1500) NOT NULL DEFAULT '',
 title3 varchar(1500) NOT NULL DEFAULT '',
 title4 varchar(1500) NOT NULL DEFAULT '',
 image1 varchar(255) NOT NULL DEFAULT '',
 image2 varchar(255) NOT NULL DEFAULT '',
 bodyhtml mediumtext NOT NULL,
 link varchar(1500) NOT NULL DEFAULT '',
 link_text varchar(1500) NOT NULL DEFAULT '',
 newtab tinyint unsigned NOT NULL DEFAULT '0',
 weight int unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '1',
 addtime int unsigned NOT NULL DEFAULT '0',
 edittime int unsigned NOT NULL DEFAULT '0',
";

$sql_create_module[] = 'CREATE TABLE ' . $prefix . '_cat (
 id int unsigned NOT NULL AUTO_INCREMENT,
' . $_fields . ' PRIMARY KEY (id),
 KEY weight (weight)
) ENGINE=InnoDB';

$sql_create_module[] = 'CREATE TABLE ' . $prefix . '_rows (
 id int unsigned NOT NULL AUTO_INCREMENT,
 catid int unsigned NOT NULL,
' . $_fields . ' PRIMARY KEY (id),
 KEY catid (catid, status, weight)
) ENGINE=InnoDB';

$sql_create_module[] = 'CREATE TABLE ' . $prefix . "_info (
 id int unsigned NOT NULL AUTO_INCREMENT,
 code varchar(50) NOT NULL,
 title varchar(1500) NOT NULL,
 datatype varchar(20) NOT NULL DEFAULT 'text',
 content text NOT NULL,
 weight int unsigned NOT NULL DEFAULT '0',
 status tinyint unsigned NOT NULL DEFAULT '1',
 PRIMARY KEY (id),
 UNIQUE KEY code (code)
) ENGINE=InnoDB";

// Các dòng thông tin công ty tạo sẵn, giá trị để trống cho quản trị nhập
$_vi = $lang == 'vi';
$_values = [];
foreach ([
    ['logo', 'Logo', 'image'],
    ['hometext', $_vi ? 'Giới thiệu' : 'Giới thiệu', 'textarea'],
    ['company_name', $_vi ? 'Tên công ty' : 'Company name', 'text'],
    ['address', $_vi ? 'Địa chỉ' : 'Address', 'text'],
    ['tax_code', $_vi ? 'Mã số thuế' : 'Tax code', 'text'],
    ['email', 'Email', 'email'],
    ['phone', $_vi ? 'Điện thoại' : 'Phone', 'phone'],
    ['hotline', 'Hotline', 'phone'],
    ['map', $_vi ? 'Bản đồ' : 'Map', 'link'],
    ['coppyright', $_vi ? 'Bản quyền' : 'Coppyright', 'text'],
    ['facebook', 'Facebook', 'link'],
    ['zalo', 'Zalo', 'link']
] as $_i => $_row) {
    $_values[] = "('" . $_row[0] . "', '" . $_row[1] . "', '" . $_row[2] . "', '', " . ($_i + 1) . ', 1)';
}
$sql_create_module[] = 'INSERT INTO ' . $prefix . '_info (code, title, datatype, content, weight, status) VALUES ' . implode(', ', $_values);

// Ba vị trí đặt block của layout.home.tpl, hiện trong phần quản lý block
$_values = [];
foreach ([
    'TOP' => $_vi ? 'TRANG CHỦ: PHÍA TRÊN (TRÀN NGANG)' : 'HOME: TOP (FULL WIDTH)',
    'CONTENT' => $_vi ? 'TRANG CHỦ: Ở GIỮA (TRONG KHUNG)' : 'HOME: MIDDLE (BOXED)',
    'BOTTOM' => $_vi ? 'TRANG CHỦ: PHÍA DƯỚI (TRÀN NGANG)' : 'HOME: BOTTOM (FULL WIDTH)'
] as $_tag => $_name) {
    $_values[] = "('" . $module_name . "', '" . $_tag . "', '[" . strtoupper('CUSTOM_' . $module_data . '_' . $_tag) . "]', '" . $_name . "')";
}
$sql_create_module[] = 'INSERT INTO ' . $db_config['prefix'] . '_' . $lang . '_modblocks (module_name, tag, ini_tag, title) VALUES ' . implode(', ', $_values);
