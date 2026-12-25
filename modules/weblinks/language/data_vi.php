<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

$_prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

// Chuyên mục: catid => [tên, liên kết tĩnh, mô tả, từ khoá, biểu tượng, màu]
$_cats = [
    1 => ['Mã nguồn mở', 'Ma-nguon-mo', 'Các dự án mã nguồn mở hữu ích cho người làm web.', 'mã nguồn mở, cms, framework', 'code', '#0757c2'],
    2 => ['Tài liệu & Học tập', 'Tai-lieu-hoc-tap', 'Tài liệu tra cứu và trang học tập dành cho lập trình viên.', 'tài liệu lập trình, học lập trình', 'book-open', '#d9670c'],
    3 => ['Công cụ làm web', 'Cong-cu-lam-web', 'Công cụ đo tốc độ, kiểm tra mã và quản lý website.', 'công cụ web, pagespeed, seo', 'screwdriver-wrench', '#067d45'],
    4 => ['Dịch vụ & Tiện ích', 'Dich-vu-tien-ich', 'Dịch vụ trực tuyến hỗ trợ vận hành website.', 'dịch vụ web, tiện ích trực tuyến', 'cloud', '#0b7d99'],
    5 => ['Cổng thông tin', 'Cong-thong-tin', 'Cổng thông tin chính thức của cơ quan và tổ chức tại Việt Nam.', 'cổng thông tin, dịch vụ công', 'landmark', '#6f42c1']
];

// Liên kết: [catid, tên, liên kết tĩnh, địa chỉ, mô tả ngắn, các điểm chính, lượt truy cập]
$_rows = [
    [1, 'VinCMS', 'VinCMS', 'https://vincms.com', 'Hệ quản trị nội dung phát triển từ NukeViet 5.', ['Quản trị nội dung website', 'Mở rộng bằng module, block và giao diện', 'Chạy được trên hosting thông thường'], 2410],
    [1, 'NukeViet', 'NukeViet', 'https://nukeviet.vn', 'Mã nguồn mở quản trị nội dung của Việt Nam.', ['Phát hành miễn phí', 'Hỗ trợ đa ngôn ngữ', 'Có cộng đồng người dùng tiếng Việt'], 1385],
    [1, 'Bootstrap', 'Bootstrap', 'https://getbootstrap.com', 'Thư viện CSS và JavaScript để dựng giao diện đáp ứng.', ['Lưới bố cục co giãn theo màn hình', 'Nhiều thành phần dựng sẵn', 'Tài liệu có ví dụ đi kèm'], 1120],
    [1, 'Smarty', 'Smarty', 'https://www.smarty.net', 'Bộ máy giao diện (template engine) cho PHP.', ['Tách giao diện khỏi mã xử lý', 'Biên dịch và lưu đệm mẫu', 'Dùng trong giao diện NukeViet 5'], 640],
    [1, 'Composer', 'Composer', 'https://getcomposer.org', 'Công cụ quản lý thư viện phụ thuộc cho PHP.', ['Cài thư viện bằng một lệnh', 'Khoá phiên bản để cài lại giống nhau', 'Kho gói dùng chung là Packagist'], 512],
    [1, 'MariaDB', 'MariaDB', 'https://mariadb.org', 'Hệ quản trị cơ sở dữ liệu mã nguồn mở tương thích MySQL.', ['Phổ biến trên hosting', 'Tương thích phần lớn ứng dụng MySQL', 'Có tài liệu chính thức'], 433],

    [2, 'PHP', 'PHP', 'https://www.php.net', 'Trang chủ và tài liệu chính thức của PHP.', ['Tra cứu hàm và cú pháp', 'Theo dõi phiên bản mới', 'Hướng dẫn chuyển đổi phiên bản'], 1876],
    [2, 'MDN Web Docs', 'MDN-Web-Docs', 'https://developer.mozilla.org', 'Tài liệu HTML, CSS, JavaScript.', ['Giải thích chi tiết từng thuộc tính', 'Có bảng tương thích trình duyệt', 'Nhiều ví dụ chạy thử'], 1654],
    [2, 'W3Schools', 'W3Schools', 'https://www.w3schools.com', 'Bài học lập trình web cơ bản, có ô chạy thử.', ['Phù hợp người mới học', 'Ví dụ ngắn, dễ theo', 'Có phần bài tập'], 942],
    [2, 'freeCodeCamp', 'freeCodeCamp', 'https://www.freecodecamp.org', 'Học lập trình miễn phí qua bài thực hành.', ['Lộ trình theo chủ đề', 'Làm bài ngay trên trình duyệt', 'Có chứng nhận hoàn thành'], 587],
    [2, 'Stack Overflow', 'Stack-Overflow', 'https://stackoverflow.com', 'Trang hỏi đáp dành cho lập trình viên.', ['Tìm lời giải cho lỗi thường gặp', 'Câu trả lời được cộng đồng bình chọn', 'Chủ yếu bằng tiếng Anh'], 871],
    [2, 'GitHub Docs', 'GitHub-Docs', 'https://docs.github.com', 'Tài liệu hướng dẫn sử dụng GitHub.', ['Làm việc với kho mã', 'Quản lý lỗi và yêu cầu gộp mã', 'Tự động hoá bằng Actions'], 326],

    [3, 'PageSpeed Insights', 'PageSpeed-Insights', 'https://pagespeed.web.dev', 'Đo tốc độ và trải nghiệm trang web của Google.', ['Chấm điểm trên điện thoại và máy tính', 'Chỉ ra phần làm trang chậm', 'Gợi ý cách khắc phục'], 1530],
    [3, 'Google Search Console', 'Google-Search-Console', 'https://search.google.com/search-console', 'Theo dõi website trên kết quả tìm kiếm Google.', ['Gửi sơ đồ trang (sitemap)', 'Xem từ khoá mang lại lượt truy cập', 'Phát hiện lỗi lập chỉ mục'], 1248],
    [3, 'W3C Validator', 'W3C-Validator', 'https://validator.w3.org', 'Kiểm tra mã HTML theo chuẩn W3C.', ['Kiểm tra theo địa chỉ hoặc tệp', 'Liệt kê lỗi theo dòng', 'Miễn phí'], 418],
    [3, 'GTmetrix', 'GTmetrix', 'https://gtmetrix.com', 'Phân tích thời gian tải trang.', ['Biểu đồ thứ tự tải tài nguyên', 'Lưu lịch sử đo', 'So sánh trước và sau khi tối ưu'], 505],
    [3, 'TinyPNG', 'TinyPNG', 'https://tinypng.com', 'Nén ảnh PNG, JPEG, WebP trước khi đưa lên web.', ['Kéo thả ảnh để nén', 'Giảm dung lượng, giữ chất lượng nhìn', 'Giúp trang tải nhanh hơn'], 764],
    [3, 'Can I use', 'Can-I-use', 'https://caniuse.com', 'Tra mức hỗ trợ tính năng web trên các trình duyệt.', ['Tra theo tên tính năng', 'Xem theo từng phiên bản trình duyệt', 'Có tỷ lệ người dùng được hỗ trợ'], 297],

    [4, 'Cloudflare', 'Cloudflare', 'https://www.cloudflare.com', 'DNS, CDN và bảo vệ website.', ['Quản lý bản ghi DNS', 'Phân phối nội dung qua nhiều máy chủ', 'Chống tấn công từ chối dịch vụ'], 1092],
    [4, 'Let\'s Encrypt', 'Lets-Encrypt', 'https://letsencrypt.org', 'Chứng chỉ SSL miễn phí cho website.', ['Cấp và gia hạn tự động', 'Nhiều hosting hỗ trợ sẵn', 'Dùng cho HTTPS'], 683],
    [4, 'Google Analytics', 'Google-Analytics', 'https://analytics.google.com', 'Thống kê và phân tích người truy cập website.', ['Theo dõi nguồn truy cập', 'Xem trang được đọc nhiều', 'Đo mục tiêu chuyển đổi'], 958],
    [4, 'Google Fonts', 'Google-Fonts', 'https://fonts.google.com', 'Kho phông chữ miễn phí, nhiều phông hỗ trợ tiếng Việt.', ['Lọc theo ngôn ngữ', 'Xem thử với câu chữ tự nhập', 'Tải về hoặc nhúng vào trang'], 551],
    [4, 'Font Awesome', 'Font-Awesome', 'https://fontawesome.com', 'Bộ biểu tượng cho giao diện web.', ['Tìm biểu tượng theo từ khoá', 'Có bản miễn phí', 'Dùng dạng phông hoặc SVG'], 389],
    [4, 'Google Dịch', 'Google-Dich', 'https://translate.google.com', 'Dịch văn bản, trang web giữa nhiều ngôn ngữ.', ['Dịch đoạn văn và tài liệu', 'Dịch cả trang web', 'Có ứng dụng trên điện thoại'], 472],

    [5, 'Cổng Thông tin điện tử Chính phủ', 'Cong-Thong-tin-dien-tu-Chinh-phu', 'https://chinhphu.vn', 'Thông tin chỉ đạo, điều hành và văn bản của Chính phủ.', ['Tin chỉ đạo, điều hành', 'Tra cứu văn bản', 'Thông cáo báo chí'], 806],
    [5, 'Cổng Dịch vụ công Quốc gia', 'Cong-Dich-vu-cong-Quoc-gia', 'https://dichvucong.gov.vn', 'Nộp hồ sơ và tra cứu thủ tục hành chính trực tuyến.', ['Tra cứu thủ tục hành chính', 'Nộp và theo dõi hồ sơ', 'Thanh toán trực tuyến'], 1317],
    [5, 'Trung tâm Internet Việt Nam (VNNIC)', 'VNNIC', 'https://vnnic.vn', 'Cơ quan quản lý tài nguyên Internet và tên miền .vn.', ['Thông tin về tên miền .vn', 'Quy định đăng ký và sử dụng', 'Tài nguyên địa chỉ IP'], 362],
    [5, 'Thư viện Pháp luật', 'Thu-vien-Phap-luat', 'https://thuvienphapluat.vn', 'Trang tra cứu văn bản pháp luật Việt Nam.', ['Tìm văn bản theo số hiệu', 'Xem tình trạng hiệu lực', 'Một số tiện ích cần tài khoản'], 729]
];

// Chữ được mã hoá như khi quản trị nhập
$sth = $db->prepare('INSERT INTO ' . $_prefix . '_cat (catid, title, alias, description, keywords, icon, color, weight) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
foreach ($_cats as $_catid => $_c) {
    $sth->execute([$_catid, nv_htmlspecialchars($_c[0]), $_c[1], nv_htmlspecialchars($_c[2]), nv_htmlspecialchars($_c[3]), $_c[4], $_c[5], $_catid]);
}

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_rows (catid, admin_id, title, alias, url, hometext, bodyhtml, description, keywords, addtime, edittime, hitstotal, featured) VALUES (?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
foreach ($_rows as $_i => $_r) {
    [$_catid, $_title, $_alias, $_url, $_hometext, $_points, $_hits] = $_r;

    $_body = '<h2>Giới thiệu</h2><p>' . nv_htmlspecialchars($_hometext) . '</p><h2>Điểm chính</h2><ul>';
    foreach ($_points as $_point) {
        $_body .= '<li>' . nv_htmlspecialchars($_point) . '</li>';
    }
    $_body .= '</ul>';

    // Ngày đăng rải ra, mỗi liên kết cách nhau 7 giờ
    $_time = NV_CURRENTTIME - 3600 - $_i * 25200;

    $sth->execute([
        $_catid,
        nv_htmlspecialchars($_title),
        $_alias,
        nv_htmlspecialchars($_url),
        nv_htmlspecialchars($_hometext),
        $_body,
        nv_htmlspecialchars($_hometext),
        nv_htmlspecialchars($_cats[$_catid][3]),
        $_time,
        $_time,
        $_hits,
        (int) in_array($_alias, ['VinCMS', 'MDN-Web-Docs', 'PageSpeed-Insights', 'Cong-Dich-vu-cong-Quoc-gia'], true)
    ]);
}
unset($_cats, $_rows, $_c, $_r, $_i, $_points, $_point, $_body);
