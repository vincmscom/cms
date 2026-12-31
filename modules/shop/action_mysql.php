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
foreach (['config', 'cats', 'brands', 'groups', 'products', 'variants', 'addons', 'cart', 'coupons', 'shipping', 'orders', 'items', 'logs', 'reviews', 'searches', 'shipments', 'plugins', 'wishlist', 'areas'] as $_name) {
    $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_tbl . '_' . $_name;
}
// Bảng riêng của các gói mở rộng: {tiền tố}_x{tên addon}_{khóa}
try {
    foreach ($db->query('SHOW TABLES LIKE ' . $db->quote(str_replace('_', '\\_', $_tbl) . '\\_x%'))->fetchAll(PDO::FETCH_COLUMN) as $_t) {
        $sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $_t;
    }
} catch (Throwable $e) {
}

// Module viết riêng cho VinCMS
if (!defined('VINCMS_VERSION')) {
    $sql_create_module = [];

    return;
}

$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_config (
  config_name varchar(50) NOT NULL,
  config_value text,
  PRIMARY KEY (config_name)
) ENGINE=InnoDB";

// Chuyên mục sản phẩm (nhiều cấp)
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_cats (
  id smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  parentid smallint(5) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  icon varchar(100) NOT NULL DEFAULT '' COMMENT 'Lớp biểu tượng Font Awesome',
  image varchar(255) NOT NULL DEFAULT '',
  description text,
  keywords varchar(255) NOT NULL DEFAULT '',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY alias (alias),
  KEY parentid (parentid)
) ENGINE=InnoDB";

// Thương hiệu
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_brands (
  id smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(150) NOT NULL,
  alias varchar(150) NOT NULL,
  logo varchar(255) NOT NULL DEFAULT '',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (id),
  UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

// Nhóm sản phẩm: mới, bán chạy, nổi bật, khuyến mãi... dùng cho block và trang lọc
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_groups (
  id smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(150) NOT NULL,
  alias varchar(150) NOT NULL,
  description varchar(255) NOT NULL DEFAULT '',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (id),
  UNIQUE KEY alias (alias)
) ENGINE=InnoDB";

// Sản phẩm
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_products (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  catid smallint(5) unsigned NOT NULL DEFAULT '0',
  brandid smallint(5) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL,
  alias varchar(250) NOT NULL,
  sku varchar(50) NOT NULL DEFAULT '',
  unit varchar(30) NOT NULL DEFAULT '',
  image varchar(255) NOT NULL DEFAULT '',
  gallery text COMMENT 'JSON danh sách ảnh',
  hometext varchar(500) NOT NULL DEFAULT '' COMMENT 'Dòng thông số ngắn',
  highlights text COMMENT 'Điểm nổi bật, mỗi dòng một ý',
  bodyhtml mediumtext,
  specs text COMMENT 'Thông số: mỗi dòng Tên: giá trị',
  warranty text,
  price bigint(20) unsigned NOT NULL DEFAULT '0',
  price_old bigint(20) unsigned NOT NULL DEFAULT '0' COMMENT 'Giá gạch',
  track_stock tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT 'Quản lý tồn kho',
  stock int(11) NOT NULL DEFAULT '0' COMMENT 'Tồn kho khi không có phiên bản',
  opt1_name varchar(60) NOT NULL DEFAULT '' COMMENT 'Tên trục phiên bản 1, ví dụ Phiên bản cấu hình',
  opt2_name varchar(60) NOT NULL DEFAULT '' COMMENT 'Tên trục phiên bản 2, ví dụ Màu sắc',
  min_qty smallint(5) unsigned NOT NULL DEFAULT '1',
  group_ids varchar(255) NOT NULL DEFAULT '' COMMENT 'Nhóm sản phẩm, dạng ,1,3,',
  no_group_discount tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'Không áp dụng giảm giá nhóm thành viên',
  weight_gram int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Khối lượng, để tính phí vận chuyển sau này',
  views int(11) unsigned NOT NULL DEFAULT '0',
  sold int(11) unsigned NOT NULL DEFAULT '0',
  rating_sum int(11) unsigned NOT NULL DEFAULT '0',
  rating_count int(11) unsigned NOT NULL DEFAULT '0',
  keywords varchar(255) NOT NULL DEFAULT '',
  weight int(11) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY alias (alias),
  KEY catid (catid),
  KEY brandid (brandid),
  KEY status_weight (status, weight),
  KEY price (price),
  FULLTEXT KEY search (title, sku, keywords)
) ENGINE=InnoDB";

// Phiên bản: tổ hợp trục 1 (cấu hình) và trục 2 (màu), mỗi tổ hợp có giá cộng thêm và tồn kho riêng
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_variants (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  product_id int(11) unsigned NOT NULL,
  opt1 varchar(100) NOT NULL DEFAULT '',
  opt2 varchar(100) NOT NULL DEFAULT '',
  sku varchar(50) NOT NULL DEFAULT '',
  price_add bigint(20) NOT NULL DEFAULT '0',
  stock int(11) NOT NULL DEFAULT '0',
  image varchar(255) NOT NULL DEFAULT '',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (id),
  KEY product_id (product_id)
) ENGINE=InnoDB";

// Lựa chọn thêm: gói bảo hành, phụ kiện... cộng giá, không quản lý tồn kho
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_addons (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  product_id int(11) unsigned NOT NULL,
  grp varchar(100) NOT NULL DEFAULT '',
  title varchar(150) NOT NULL DEFAULT '',
  price bigint(20) unsigned NOT NULL DEFAULT '0',
  is_default tinyint(1) unsigned NOT NULL DEFAULT '0',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  KEY product_id (product_id)
) ENGINE=InnoDB";

// Giỏ hàng: thành viên theo u:userid, khách theo s:mã cookie
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_cart (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  owner varchar(40) NOT NULL,
  product_id int(11) unsigned NOT NULL,
  variant_id int(11) unsigned NOT NULL DEFAULT '0',
  addons varchar(100) NOT NULL DEFAULT '',
  qty smallint(5) unsigned NOT NULL DEFAULT '1',
  checked tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY line (owner, product_id, variant_id, addons),
  KEY add_time (add_time)
) ENGINE=InnoDB";

// Mã giảm giá
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_coupons (
  id mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  code varchar(30) NOT NULL,
  title varchar(250) NOT NULL DEFAULT '',
  type varchar(10) NOT NULL DEFAULT 'fixed' COMMENT 'fixed: số tiền, pct: phần trăm',
  value decimal(12,2) unsigned NOT NULL DEFAULT '0',
  min_order bigint(20) unsigned NOT NULL DEFAULT '0',
  max_discount bigint(20) unsigned NOT NULL DEFAULT '0',
  start_time int(11) unsigned NOT NULL DEFAULT '0',
  end_time int(11) unsigned NOT NULL DEFAULT '0',
  max_uses int(11) unsigned NOT NULL DEFAULT '0',
  used int(11) unsigned NOT NULL DEFAULT '0',
  per_user smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY code (code)
) ENGINE=InnoDB";

// Phương thức giao hàng
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_shipping (
  id smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(150) NOT NULL,
  note varchar(255) NOT NULL DEFAULT '' COMMENT 'Thời gian giao dự kiến',
  fee int(11) unsigned NOT NULL DEFAULT '0',
  free_over bigint(20) unsigned NOT NULL DEFAULT '0' COMMENT 'Miễn phí khi tiền hàng từ mức này, 0 là không',
  carrier varchar(20) NOT NULL DEFAULT 'manual',
  weight smallint(5) unsigned NOT NULL DEFAULT '0',
  status tinyint(1) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (id)
) ENGINE=InnoDB";

// Đơn hàng
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_orders (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  code varchar(20) NOT NULL,
  token char(32) NOT NULL COMMENT 'Mã bí mật để khách xem đơn không cần đăng nhập',
  userid mediumint(8) unsigned NOT NULL DEFAULT '0',
  name varchar(100) NOT NULL DEFAULT '',
  phone varchar(30) NOT NULL DEFAULT '',
  email varchar(100) NOT NULL DEFAULT '',
  address varchar(255) NOT NULL DEFAULT '',
  ship_area text NOT NULL COMMENT 'Tỉnh, quận huyện, phường xã theo hãng vận chuyển (JSON)',
  note varchar(500) NOT NULL DEFAULT '',
  ship_id smallint(5) unsigned NOT NULL DEFAULT '0',
  ship_title varchar(150) NOT NULL DEFAULT '',
  ship_note varchar(255) NOT NULL DEFAULT '',
  carrier varchar(20) NOT NULL DEFAULT 'manual',
  tracking_code varchar(50) NOT NULL DEFAULT '',
  ship_fee int(11) unsigned NOT NULL DEFAULT '0',
  vat tinyint(1) unsigned NOT NULL DEFAULT '0',
  company_name varchar(250) NOT NULL DEFAULT '',
  company_tax varchar(30) NOT NULL DEFAULT '',
  company_address varchar(255) NOT NULL DEFAULT '',
  company_email varchar(100) NOT NULL DEFAULT '',
  subtotal bigint(20) unsigned NOT NULL DEFAULT '0',
  group_pct decimal(5,2) unsigned NOT NULL DEFAULT '0',
  group_label varchar(100) NOT NULL DEFAULT '',
  group_discount bigint(20) unsigned NOT NULL DEFAULT '0',
  coupon_code varchar(30) NOT NULL DEFAULT '',
  coupon_discount bigint(20) unsigned NOT NULL DEFAULT '0',
  extra_discount bigint(20) unsigned NOT NULL DEFAULT '0' COMMENT 'Tổng giảm giá do addon thêm',
  extra_discounts varchar(2000) NOT NULL DEFAULT '' COMMENT 'Các mục giảm giá do addon thêm (JSON)',
  total bigint(20) unsigned NOT NULL DEFAULT '0',
  paid bigint(20) unsigned NOT NULL DEFAULT '0',
  pay_method varchar(30) NOT NULL DEFAULT 'cod' COMMENT 'cod, bank hoặc mã của gói thanh toán',
  invoice_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT 'Mã giao dịch bên cổng thanh toán (gói thêm)',
  status varchar(20) NOT NULL DEFAULT 'pending',
  pay_expire int(11) unsigned NOT NULL DEFAULT '0',
  items_count int(11) unsigned NOT NULL DEFAULT '0',
  stock_back tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'Đã trả hàng về kho',
  cancel_reason varchar(255) NOT NULL DEFAULT '',
  admin_note text,
  ip varchar(46) NOT NULL DEFAULT '',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  paid_time int(11) unsigned NOT NULL DEFAULT '0',
  shipped_time int(11) unsigned NOT NULL DEFAULT '0',
  done_time int(11) unsigned NOT NULL DEFAULT '0',
  cancel_time int(11) unsigned NOT NULL DEFAULT '0',
  notify_mail varchar(20) NOT NULL DEFAULT '' COMMENT 'Email trạng thái chờ gửi (addon thanh toán chạy ngoài lõi đánh dấu)',
  PRIMARY KEY (id),
  UNIQUE KEY code (code),
  KEY notify_mail (notify_mail),
  KEY userid (userid),
  KEY status (status),
  KEY invoice_id (invoice_id),
  KEY add_time (add_time)
) ENGINE=InnoDB";

// Sản phẩm trong đơn, lưu lại giá và lựa chọn lúc đặt
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_items (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  order_id int(11) unsigned NOT NULL,
  product_id int(11) unsigned NOT NULL DEFAULT '0',
  variant_id int(11) unsigned NOT NULL DEFAULT '0',
  title varchar(250) NOT NULL DEFAULT '',
  sku varchar(50) NOT NULL DEFAULT '',
  image varchar(255) NOT NULL DEFAULT '',
  options text COMMENT 'JSON: các lựa chọn',
  unit_price bigint(20) unsigned NOT NULL DEFAULT '0',
  qty smallint(5) unsigned NOT NULL DEFAULT '1',
  total bigint(20) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  KEY order_id (order_id),
  KEY product_id (product_id)
) ENGINE=InnoDB";

// Nhật ký đơn: tiến độ và thao tác
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_logs (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  order_id int(11) unsigned NOT NULL,
  status varchar(20) NOT NULL DEFAULT '',
  note varchar(500) NOT NULL DEFAULT '',
  admin_id mediumint(8) unsigned NOT NULL DEFAULT '0',
  userid mediumint(8) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  KEY order_id (order_id)
) ENGINE=InnoDB";

// Đánh giá sản phẩm
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_reviews (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  product_id int(11) unsigned NOT NULL,
  order_id int(11) unsigned NOT NULL DEFAULT '0',
  userid mediumint(8) unsigned NOT NULL DEFAULT '0',
  name varchar(100) NOT NULL DEFAULT '',
  rating tinyint(1) unsigned NOT NULL DEFAULT '5',
  content text,
  reply text,
  status tinyint(1) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY user_product (userid, product_id, order_id),
  KEY product_status (product_id, status)
) ENGINE=InnoDB";

// Gói mở rộng (addon) đã bật cho cửa hàng này. Addon tự tạo bảng riêng {tiền tố}_x{tên addon}_{khóa} khi bật
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_plugins (
  name varchar(30) NOT NULL,
  version varchar(20) NOT NULL DEFAULT '',
  enabled tinyint(1) unsigned NOT NULL DEFAULT '0',
  config mediumtext NOT NULL,
  license varchar(100) NOT NULL DEFAULT '',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (name)
) ENGINE=InnoDB";

// Vận đơn của các hãng vận chuyển (gói thêm): gắn với đơn hàng hoặc admin tạo tay
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_shipments (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  carrier varchar(30) NOT NULL DEFAULT '',
  code varchar(50) NOT NULL DEFAULT '' COMMENT 'Mã vận đơn của hãng',
  order_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT '0 là vận đơn tạo tay không gắn đơn',
  status varchar(40) NOT NULL DEFAULT '',
  phase varchar(20) NOT NULL DEFAULT '' COMMENT 'Giai đoạn chung: pending, shipping, delivered, returned, cancelled',
  to_name varchar(150) NOT NULL DEFAULT '',
  to_phone varchar(20) NOT NULL DEFAULT '',
  to_address varchar(500) NOT NULL DEFAULT '',
  content varchar(2000) NOT NULL DEFAULT '',
  cod_amount int(11) unsigned NOT NULL DEFAULT '0',
  fee int(11) unsigned NOT NULL DEFAULT '0',
  data text NOT NULL COMMENT 'Toàn bộ thông tin gửi hãng (JSON)',
  expected_time int(11) unsigned NOT NULL DEFAULT '0',
  admin_id int(11) unsigned NOT NULL DEFAULT '0',
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  edit_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (id),
  UNIQUE KEY carrier_code (carrier, code),
  KEY order_id (order_id),
  KEY phase (phase),
  KEY add_time (add_time)
) ENGINE=InnoDB";

// Địa chỉ 2 cấp (tỉnh/thành, phường/xã) dùng chung cho mọi hãng vận chuyển: nạp từ API một hãng hoặc tệp JSON
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_areas (
  id int(11) unsigned NOT NULL AUTO_INCREMENT,
  parent_id int(11) unsigned NOT NULL DEFAULT '0' COMMENT '0 là tỉnh/thành',
  name varchar(150) NOT NULL,
  norm varchar(150) NOT NULL DEFAULT '' COMMENT 'Tên bỏ dấu, bỏ chữ Tỉnh, Phường... để đối chiếu với từng hãng',
  PRIMARY KEY (id),
  KEY parent_id (parent_id),
  KEY norm (norm)
) ENGINE=InnoDB";

// Sản phẩm yêu thích của thành viên
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_wishlist (
  userid mediumint(8) unsigned NOT NULL,
  product_id int(11) unsigned NOT NULL,
  add_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (userid, product_id),
  KEY product_id (product_id)
) ENGINE=InnoDB";

// Từ khóa tìm kiếm, để gợi ý xu hướng
$sql_create_module[] = 'CREATE TABLE ' . $_tbl . "_searches (
  keyword varchar(100) NOT NULL,
  hits int(11) unsigned NOT NULL DEFAULT '0',
  last_time int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (keyword),
  KEY hits (hits)
) ENGINE=InnoDB";

// Cấu hình mặc định. Dữ liệu mẫu (chuyên mục, sản phẩm...) nằm trong language/data_vi.php
$_configs = [
    'home_view' => 'grid',
    'per_page' => '12',
    'cat_home_num' => '8',
    'guest_checkout' => '1',
    'pay_cod' => '1',
    'pay_bank' => '0',
    'pay_hours' => '24',
    'vat_note' => 'Đã bao gồm',
    'vat_rate' => '10',
    'low_stock' => '5',
    'reviews_auto' => '0',
    'reviews_buyer_only' => '1',
    'max_qty' => '99',
    'maintain_time' => '0',
    'db_version' => '4'
];
$_values = [];
foreach ($_configs as $_name => $_value) {
    $_values[] = "('" . $_name . "', '" . $_value . "')";
}
$sql_create_module[] = 'INSERT INTO ' . $_tbl . '_config (config_name, config_value) VALUES ' . implode(', ', $_values);

// Hai phương thức giao hàng mặc định, đổi trong Quản trị → Giao hàng
$sql_create_module[] = 'INSERT INTO ' . $_tbl . "_shipping (title, note, fee, free_over, carrier, weight, status) VALUES
('Giao hàng tiêu chuẩn', 'Dự kiến giao: 2-3 ngày làm việc', 30000, 500000, 'manual', 1, 1),
('Giao hàng hỏa tốc trong ngày', 'Nhận hàng trong 4-6 giờ', 50000, 0, 'manual', 2, 1)";
