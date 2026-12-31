<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

/*
 * Dữ liệu mẫu: 4 chuyên mục, 3 thương hiệu, 5 nhóm sản phẩm, 16 sản phẩm, 1 mã giảm giá.
 * Ảnh mẫu cắt từ bộ hình thiết kế, quản trị thay bằng ảnh thật. Không có đánh giá mẫu.
 */
$sample_config = [
    'shop_name' => 'VinShop',
    'shop_title' => 'Hệ thống mua sắm doanh nghiệp — VinShop',
    'shop_desc' => 'Cung cấp thiết bị, văn phòng phẩm, đồng phục và quà tặng doanh nghiệp trên nền tảng VinCMS',
    'hotline' => '1900 0000',
    'trending' => "VinBook Pro\nLaptop doanh nghiệp\nVinDisplay\nBalo VinPack\nSổ tay VinNotebook",
    'terms' => '<p>Khi đặt hàng, bạn đồng ý với giá và thông tin sản phẩm đã hiển thị. Đơn được xử lý sau khi cửa hàng nhận đủ thanh toán. Đây là điều khoản mẫu, hãy sửa trong Cấu hình.</p>'
];

// [khóa, tên, biểu tượng Font Awesome, mô tả]
$sample_cats = [
    ['tech', 'Thiết bị & Công nghệ', 'fa-solid fa-laptop', 'Máy tính, màn hình, thiết bị mạng và phụ kiện công nghệ cho văn phòng.'],
    ['office', 'Văn phòng phẩm & Phụ kiện', 'fa-solid fa-pen-nib', 'Sổ tay, kệ tài liệu, đèn bàn và phụ kiện làm việc.'],
    ['gift', 'Đồng phục & Quà tặng', 'fa-solid fa-shirt', 'Đồng phục, balo, bình giữ nhiệt in logo doanh nghiệp.'],
    ['home', 'Gia dụng & Đời sống', 'fa-solid fa-blender', 'Đồ gia dụng cho văn phòng và gia đình.']
];
// [khóa, tên]
$sample_brands = [['vinbrand', 'VinBrand'], ['vinoffice', 'VinOffice'], ['vinhome', 'VinHome']];
// [khóa, tên, mô tả]
$sample_groups = [
    ['new', 'Sản phẩm mới', 'Hàng mới về'],
    ['best', 'Nhóm hàng bán chạy', 'Được mua nhiều nhất'],
    ['featured', 'Sản phẩm nổi bật', 'Cửa hàng giới thiệu'],
    ['promo', 'Khuyến mãi đặc biệt', 'Đang giảm giá'],
    ['business', 'Sản phẩm doanh nghiệp', 'Phù hợp mua số lượng cho công ty']
];

$_warranty = '<ul><li>Bảo hành chính hãng theo thời hạn ghi trên phiếu.</li><li>Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.</li><li>Hỗ trợ kỹ thuật qua hotline trong giờ hành chính.</li></ul><p>Đây là chính sách mẫu, hãy sửa cho đúng quy định của cửa hàng.</p>';

/*
 * Sản phẩm. Phiên bản: [giá trị cột 1, giá trị cột 2, giá cộng thêm, tồn kho, SKU riêng]
 * Lựa chọn thêm: [tên nhóm, lựa chọn, giá cộng thêm, mặc định]
 */
$sample_products = [
    [
        'title' => 'Laptop Doanh nghiệp VinBook Pro 14 inch', 'cat' => 'tech', 'brand' => 'vinbrand', 'sku' => 'VIN-LAP-14PRO', 'unit' => 'chiếc',
        'image' => 'laptop-1.jpg', 'gallery' => ['laptop-2.jpg', 'laptop-3.jpg', 'laptop-4.jpg', 'laptop.jpg'],
        'hometext' => 'Intel Core i5 • 16GB RAM • 512GB SSD • Màn hình FHD • Trọng lượng 1.4kg',
        'highlights' => "Hỗ trợ cài đặt VinCMS\nTặng kèm balo & chuột không dây",
        'specs' => "CPU: Intel Core i5 thế hệ 13\nRAM: 16GB DDR5 (nâng cấp được)\nỔ cứng: 512GB NVMe SSD\nMàn hình: 14 inch FHD IPS chống lóa\nPin: đến 10 giờ, sạc nhanh Type-C\nTrọng lượng: 1.4kg",
        'body' => '<ul><li>Dòng máy tính xách tay tối ưu cho nhân sự doanh nghiệp, xử lý mượt mà tác vụ văn phòng, quản trị VinCMS, lập trình và xử lý dữ liệu.</li><li>Thiết kế vỏ hợp kim nguyên khối siêu bền, mỏng nhẹ 1.4kg.</li><li>Màn hình 14 inch FHD IPS chống lóa, bảo vệ mắt khi làm việc liên tục.</li><li>Bảo mật vân tay một chạm, camera che bảo mật riêng tư.</li><li>Thời lượng pin lên đến 10 giờ làm việc liên tục, hỗ trợ sạc nhanh Type-C.</li></ul>',
        'price' => 16500000, 'price_old' => 18900000, 'stock' => 0, 'groups' => ['new', 'best', 'promo', 'business'],
        'opt1' => 'Phiên bản cấu hình', 'opt2' => 'Màu sắc',
        'variants' => [
            ['16GB RAM / 512GB SSD', 'Xanh VinCMS', 0, 12, 'VIN-LAP-14PRO-16X'], ['16GB RAM / 512GB SSD', 'Bạc', 0, 8, 'VIN-LAP-14PRO-16B'], ['16GB RAM / 512GB SSD', 'Đen', 0, 0, 'VIN-LAP-14PRO-16D'],
            ['32GB RAM / 1TB SSD', 'Xanh VinCMS', 4200000, 5, 'VIN-LAP-14PRO-32X'], ['32GB RAM / 1TB SSD', 'Bạc', 4200000, 3, 'VIN-LAP-14PRO-32B'], ['32GB RAM / 1TB SSD', 'Đen', 4200000, 2, 'VIN-LAP-14PRO-32D']
        ],
        'addons' => [['Gói bảo hành', '12 tháng', 0, 1], ['Gói bảo hành', '24 tháng', 1500000, 0], ['Phụ kiện đi kèm', 'Chuột & Balo (Miễn phí)', 0, 1], ['Phụ kiện đi kèm', 'Đế tản nhiệt', 250000, 0]]
    ],
    [
        'title' => 'Màn hình văn phòng VinDisplay 27 inch IPS', 'cat' => 'tech', 'brand' => 'vinbrand', 'sku' => 'VIN-MON-27', 'unit' => 'chiếc', 'image' => 'monitor.jpg',
        'hometext' => '27 inch • Tấm nền IPS • 75Hz • FHD • Chống lóa Flicker-Free', 'highlights' => "Kết nối HDMI, DisplayPort\nTiết kiệm điện năng",
        'specs' => "Kích thước: 27 inch\nTấm nền: IPS\nĐộ phân giải: 1920x1080\nTần số quét: 75Hz\nCổng: HDMI, DisplayPort",
        'price' => 3450000, 'price_old' => 4310000, 'stock' => 0, 'groups' => ['best', 'promo'], 'opt1' => 'Độ phân giải', 'opt2' => 'Màu sắc',
        'variants' => [['FHD', 'Đen', 0, 20, 'VIN-MON-27-FHD'], ['2K QHD', 'Đen', 1200000, 6, 'VIN-MON-27-2K']],
        'addons' => [['Gói bảo hành', '12 tháng', 0, 1], ['Gói bảo hành', '24 tháng', 450000, 0]]
    ],
    [
        'title' => 'Bộ bàn phím chuột không dây VinOffice Wireless', 'cat' => 'tech', 'brand' => 'vinoffice', 'sku' => 'VIN-KB-WL', 'unit' => 'bộ', 'image' => 'keyboard.jpg',
        'hometext' => 'Kết nối 2.4GHz & Bluetooth • Công thái học • Pin sạc', 'highlights' => "Tương thích đa hệ điều hành\nBảo hành 12 tháng",
        'specs' => "Kết nối: 2.4GHz, Bluetooth 5.0\nPin: sạc USB-C\nPhím: chống ồn Silent",
        'price' => 850000, 'price_old' => 1000000, 'stock' => 60, 'groups' => ['featured', 'promo']
    ],
    [
        'title' => 'Tai nghe chụp tai chống ồn VinAudio Pro', 'cat' => 'tech', 'brand' => 'vinbrand', 'sku' => 'VIN-HP-PRO', 'unit' => 'chiếc', 'image' => 'headphones.jpg',
        'hometext' => 'Chống ồn ANC • Bluetooth 5.2 • Pin 40h', 'specs' => "Chống ồn: ANC chủ động\nBluetooth: 5.2\nPin: 40 giờ",
        'price' => 1450000, 'price_old' => 1770000, 'stock' => 25, 'groups' => ['new']
    ],
    [
        'title' => 'Máy tính để bàn Mini PC VinDesktop', 'cat' => 'tech', 'brand' => 'vinbrand', 'sku' => 'VIN-PC-MINI', 'unit' => 'chiếc', 'image' => 'minipc.jpg',
        'hometext' => 'Intel Core i5 • 8GB RAM • 256GB SSD', 'specs' => "CPU: Intel Core i5\nRAM: 8GB\nỔ cứng: 256GB SSD",
        'price' => 8200000, 'price_old' => 9300000, 'stock' => 0, 'groups' => ['business'], 'opt1' => 'Cấu hình', 'opt2' => '',
        'variants' => [['8GB / 256GB', '', 0, 10, 'VIN-PC-MINI-8'], ['16GB / 512GB', '', 2300000, 4, 'VIN-PC-MINI-16']]
    ],
    [
        'title' => 'Bộ phát Wi-Fi 6 Doanh nghiệp VinRouter', 'cat' => 'tech', 'brand' => 'vinbrand', 'sku' => 'VIN-RT-AX3000', 'unit' => 'chiếc', 'image' => 'router.jpg',
        'hometext' => 'Tốc độ AX3000 • Dual-Band • Phủ sóng rộng', 'price' => 1250000, 'price_old' => 1390000, 'stock' => 30, 'groups' => ['business']
    ],
    [
        'title' => 'Ổ cứng di động SSD VinDrive 1TB', 'cat' => 'tech', 'brand' => 'vinbrand', 'sku' => 'VIN-SSD-1TB', 'unit' => 'chiếc', 'image' => 'ssd.jpg',
        'hometext' => 'Dung lượng 1TB • Tốc độ 1050MB/s • USB-C', 'price' => 1850000, 'price_old' => 2180000, 'stock' => 40, 'groups' => ['new']
    ],
    [
        'title' => 'Webcam hội nghị trực tuyến VinCam HD 1080p', 'cat' => 'tech', 'brand' => 'vinoffice', 'sku' => 'VIN-CAM-HD', 'unit' => 'chiếc', 'image' => 'webcam.jpg',
        'hometext' => 'Độ phân giải 1080p • Mic chống ồn kép', 'price' => 650000, 'price_old' => 870000, 'stock' => 4, 'groups' => ['promo']
    ],
    [
        'title' => 'Sổ tay bìa da cao cấp VinNotebook kèm bút ký', 'cat' => 'office', 'brand' => 'vinoffice', 'sku' => 'VIN-NB-A5', 'unit' => 'cuốn', 'image' => 'notebook.jpg',
        'hometext' => 'Bìa da PU khổ A5 • Bút ký kim loại • Hộp quà', 'highlights' => "In logo doanh nghiệp theo yêu cầu\nHộp quà sang trọng",
        'price' => 250000, 'price_old' => 280000, 'stock' => 200, 'groups' => ['featured', 'business'], 'opt1' => '', 'opt2' => 'Màu bìa',
        'variants' => [['', 'Đen', 0, 120, 'VIN-NB-A5-D'], ['', 'Nâu', 0, 80, 'VIN-NB-A5-N']],
        'addons' => [['Quà tặng', 'Không kèm hộp', 0, 0], ['Quà tặng', 'Hộp quà doanh nghiệp', 30000, 1]]
    ],
    [
        'title' => 'Kệ khay tài liệu lưới sắt văn phòng 3 tầng', 'cat' => 'office', 'brand' => 'vinoffice', 'sku' => 'VIN-TRAY-3', 'unit' => 'chiếc', 'image' => 'tray.jpg',
        'hometext' => 'Thép lưới sơn tĩnh điện • 3 tầng tài liệu', 'price' => 185000, 'price_old' => 218000, 'stock' => 70, 'groups' => []
    ],
    [
        'title' => 'Đệm lót ghế ngồi công thái học VinComfort', 'cat' => 'office', 'brand' => 'vinhome', 'sku' => 'VIN-CUSH', 'unit' => 'chiếc', 'image' => 'cushion.jpg',
        'hometext' => 'Cao su non hoạt tính • Vỏ bọc thoáng khí', 'price' => 320000, 'price_old' => 400000, 'stock' => 50, 'groups' => ['new']
    ],
    [
        'title' => 'Đèn bàn làm việc LED chống cận VinLight', 'cat' => 'office', 'brand' => 'vinhome', 'sku' => 'VIN-LAMP', 'unit' => 'chiếc', 'image' => 'lamp.jpg',
        'hometext' => '3 chế độ sáng • Cảm ứng • Cổng sạc USB', 'price' => 450000, 'price_old' => 530000, 'stock' => 35, 'groups' => ['featured']
    ],
    [
        'title' => 'Áo thun đồng phục doanh nghiệp VinPolo Premium', 'cat' => 'gift', 'brand' => 'vinbrand', 'sku' => 'VIN-POLO', 'unit' => 'áo', 'image' => 'polo.jpg', 'min_qty' => 10,
        'hometext' => 'Chất liệu Cotton cá sấu co giãn 4 chiều • Thấm hút mồ hôi • Đủ size S - XXL', 'highlights' => "Thêu hoặc in logo công ty\nĐặt từ 10 áo",
        'price' => 195000, 'price_old' => 260000, 'stock' => 0, 'groups' => ['best', 'promo', 'business'], 'opt1' => 'Kích cỡ', 'opt2' => 'Màu sắc',
        'variants' => [['S', 'Xanh VinCMS', 0, 100, ''], ['M', 'Xanh VinCMS', 0, 150, ''], ['L', 'Xanh VinCMS', 0, 150, ''], ['XL', 'Xanh VinCMS', 0, 80, ''], ['XXL', 'Xanh VinCMS', 15000, 40, ''], ['M', 'Trắng', 0, 60, ''], ['L', 'Trắng', 0, 60, '']],
        'addons' => [['Logo', 'Không in logo', 0, 1], ['Logo', 'Thêu logo ngực trái', 25000, 0]]
    ],
    [
        'title' => 'Balo laptop doanh nghiệp chống nước VinPack', 'cat' => 'gift', 'brand' => 'vinbrand', 'sku' => 'VIN-BAG', 'unit' => 'chiếc', 'image' => 'backpack.jpg',
        'hometext' => 'Vải Oxford chống nước • Ngăn laptop 15.6 inch', 'price' => 450000, 'price_old' => 560000, 'stock' => 90, 'groups' => ['featured', 'business']
    ],
    [
        'title' => 'Bình giữ nhiệt thông minh VinFlask 500ml', 'cat' => 'gift', 'brand' => 'vinhome', 'sku' => 'VIN-FLASK', 'unit' => 'chiếc', 'image' => 'flask.jpg',
        'hometext' => 'Inox 316 • Hiển thị nhiệt độ LED • Giữ nhiệt 12h', 'price' => 290000, 'price_old' => 340000, 'stock' => 120, 'groups' => ['featured', 'new']
    ],
    [
        'title' => 'Máy phun sương tạo ẩm văn phòng VinMist', 'cat' => 'home', 'brand' => 'vinhome', 'sku' => 'VIN-MIST', 'unit' => 'chiếc', 'image' => 'mist.jpg',
        'hometext' => 'Dung tích 2.5L • Siêu âm • Hẹn giờ • Đèn LED', 'price' => 350000, 'price_old' => 410000, 'stock' => 45, 'groups' => ['new']
    ]
];

// [mã, mô tả, kiểu, mức, đơn tối thiểu]
$sample_coupons = [['VINSHOP500', 'Giảm 500.000 đ cho đơn từ 5.000.000 đ (mã mẫu)', 'fixed', 500000, 5000000]];

require NV_ROOTDIR . '/modules/' . $module_file . '/sample/install.php';
