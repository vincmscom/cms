/* VinCMS - dữ liệu và tương tác trang chủ portal. Sửa tài nguyên, web mẫu, giá ở đây. */
(() => {
'use strict';
        // 1. DỮ LIỆU KHO TÀI NGUYÊN NUKEVIET (6 MODULES, 3 BLOCKS, 3 THEMES)
        const NUKEVIET_RESOURCES = [
            // --- MODULES (6) ---
            {
                id: 'MOD-NV-01',
                category: 'module',
                catLabel: 'Module Chức Năng',
                title: 'Module Bất Động Sản & Dự Án Nhà Đất Pro',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.1 – 8.3',
                price: 1200000,
                isFree: false,
                summary: 'Đăng tin mua bán/cho thuê nhà đất, lọc theo tỉnh/quận, diện tích, khoảng giá, tích hợp bản đồ & tính lãi suất vay.',
                features: [
                    'Hỗ trợ thành viên đăng tin, quản lý tin VIP, đẩy tin tự động',
                    'Bộ lọc đa tiêu chí: Khu vực, Hướng nhà, Pháp lý, Khoảng giá',
                    'Tích hợp Google Maps / OpenStreetMap tọa độ từng bất động sản',
                    'Chuẩn SEO tự động tạo đường dẫn tĩnh & Schema RealEstateListing'
                ],
                changelog: 'v2.4.0 (11/2026): Tương thích hoàn toàn NukeViet 5.0 & PHP 8.3, tối ưu truy vấn lọc nhanh hơn 3x.'
            },
            {
                id: 'MOD-NV-02',
                category: 'module',
                catLabel: 'Module Chức Năng',
                title: 'Module Cổng Thanh Toán VNPay, MoMo & VietQR',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.0 – 8.3',
                price: 950000,
                isFree: false,
                summary: 'Tích hợp thanh toán trực tuyến tự động xác nhận đơn hàng qua VNPay, Ví MoMo và mã QR ngân hàng VietQR (IPN Webhook).',
                features: [
                    'Kết nối chuẩn API chính thức VNPay, MoMo và SePay/Casso VietQR',
                    'Tự động cập nhật trạng thái thanh toán đơn hàng theo thời gian thực',
                    'Tương thích trực tiếp với Module Shops, Booking Tour, Nạp tiền thành viên',
                    'Lưu nhật ký giao dịch (Transaction Logs) chi tiết chống gian lận'
                ],
                changelog: 'v3.1.2 (12/2026): Bổ sung xác thực chữ ký HMAC-SHA512 mới nhất và giao diện QR responsive.'
            },
            {
                id: 'MOD-NV-03',
                category: 'module',
                catLabel: 'Module Chức Năng',
                title: 'Module Tuyển Dụng & Tìm Kiếm Việc Làm 24h',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.1 – 8.3',
                price: 1100000,
                isFree: false,
                summary: 'Cổng việc làm cho phép nhà tuyển dụng đăng tin, ứng viên tạo hồ sơ CV trực tuyến và nộp đơn chỉ với 1 click.',
                features: [
                    'Phân tách khu vực Nhà tuyển dụng (NTD) và Ứng viên tìm việc',
                    'Tạo CV trực tuyến & xuất file PDF chuẩn đẹp ngay trên web',
                    'Tìm kiếm việc làm theo ngành nghề, mức lương, địa điểm, kinh nghiệm',
                    'Tự động xuất dữ liệu có cấu trúc Google Jobs (JobPosting Schema)'
                ],
                changelog: 'v1.9.0 (10/2026): Thêm tính năng gợi ý việc làm phù hợp theo kỹ năng CV.'
            },
            {
                id: 'MOD-NV-04',
                category: 'module',
                catLabel: 'Module Chức Năng',
                title: 'Module Đặt Tour Du Lịch & Booking Khách Sạn',
                version: 'NV 4.5',
                phpReq: 'PHP 8.0 – 8.2',
                price: 1350000,
                isFree: false,
                summary: 'Quản lý lịch trình tour theo ngày, bảng giá theo mùa, đặt giữ chỗ trực tuyến và quản lý danh sách đoàn khách.',
                features: [
                    'Hiển thị lịch trình chi tiết từng ngày (Ngày 1, Ngày 2...) trực quan',
                    'Tính giá tự động theo số lượng người lớn, trẻ em và ngày khởi hành',
                    'Tích hợp đánh giá sao thực tế từ du khách đã trải nghiệm tour',
                    'Quản lý đơn đặt tour tập trung trong trang quản trị Admin NukeViet'
                ],
                changelog: 'v2.1.5 (09/2026): Bổ sung bộ lọc tour theo điểm khởi hành & thời lượng ngày.'
            },
            {
                id: 'MOD-NV-05',
                category: 'module',
                catLabel: 'Module Chức Năng',
                title: 'Module Bán Hàng & Giỏ Hàng Thông Minh (Shops Lite)',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.1 – 8.3',
                price: 0,
                isFree: true,
                summary: 'Module bán hàng gọn nhẹ, quản lý danh mục sản phẩm, thuộc tính biến thể, giỏ hàng AJAX và đơn hàng nhanh.',
                features: [
                    'Tạo nhóm sản phẩm, thông số kỹ thuật, giá khuyến mãi & tồn kho',
                    'Giỏ hàng AJAX không tải lại trang, đặt hàng nhanh không cần đăng nhập',
                    'Tích hợp nút đặt hàng qua Zalo / Hotline cho từng sản phẩm',
                    'Mã nguồn mở 100% miễn phí cho cộng đồng NukeViet'
                ],
                changelog: 'v4.5.10 (11/2026): Nâng cấp tương thích Bootstrap 5 và tốc độ truy vấn danh mục lớn.'
            },
            {
                id: 'MOD-NV-06',
                category: 'module',
                catLabel: 'Module Chức Năng',
                title: 'Module Quản Lý Văn Bản Pháp Quy & Công Văn Điện Tử',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.0 – 8.3',
                price: 0,
                isFree: true,
                summary: 'Tra cứu văn bản hành chính theo số ký hiệu, cơ quan ban hành, lĩnh vực, ngày hiệu lực và xem trước file PDF trực tuyến.',
                features: [
                    'Chuẩn hóa cho cổng thông tin điện tử cơ quan, trường học, hiệp hội',
                    'Xem trước trực tiếp tệp PDF/DOCX ngay trên trình duyệt không cần tải về',
                    'Lọc nhanh theo loại văn bản: Quyết định, Thông tư, Nghị định, Kế hoạch',
                    'Miễn phí tải về và cài đặt 1-click trong AdminCP'
                ],
                changelog: 'v2.0.3 (10/2026): Hỗ trợ nhúng trình xem PDF.js tốc độ cao trên di động.'
            },

            // --- BLOCKS (3) ---
            {
                id: 'BLK-NV-01',
                category: 'block',
                catLabel: 'Block Tiện Ích',
                title: 'Block Tin Tức Đa Cấp & Tab Chuyên Mục AJAX',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.0+',
                price: 0,
                isFree: true,
                summary: 'Hiển thị tin nổi bật theo từng tab chuyên mục con mà không cần tải lại trang, hỗ trợ 6 kiểu bố cục báo điện tử.',
                features: [
                    'Chuyển đổi giữa các chuyên mục tin tức mượt mà bằng AJAX',
                    'Tùy chọn 6 layout: Báo chí, Tạp chí, Lưới thẻ, Danh sách dọc...',
                    'Tự động cắt ảnh thumbnail chuẩn tỷ lệ WebP siêu nhẹ',
                    'Cấu hình trực tiếp trong chế độ Kéo-Thả Block của NukeViet'
                ],
                changelog: 'v1.6.0 (11/2026): Hỗ trợ đầy đủ giao diện Bootstrap 5 và Lazy-load hình ảnh.'
            },
            {
                id: 'BLK-NV-02',
                category: 'block',
                catLabel: 'Block Tiện Ích',
                title: 'Block Hero Slider & Banner Quảng Cáo Đa Thiết Bị',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.0+',
                price: 250000,
                isFree: false,
                summary: 'Trình chiếu banner cảm ứng mượt mà (SwiperJS), hỗ trợ cấu hình ảnh riêng cho màn hình Desktop và Mobile.',
                features: [
                    'Cho phép upload ảnh banner riêng cho Mobile tránh vỡ chữ',
                    'Hiệu ứng chuyển cảnh mượt 60fps, không gây giảm điểm PageSpeed',
                    'Hỗ trợ chèn nút kêu gọi hành động (CTA) và hẹn giờ hiển thị banner',
                    'Tương thích mọi giao diện NukeViet 4.5 và 5.0'
                ],
                changelog: 'v2.2.0 (12/2026): Tích hợp Swiper v11 nhẹ hơn 40% so với bản cũ.'
            },
            {
                id: 'BLK-NV-03',
                category: 'block',
                catLabel: 'Block Tiện Ích',
                title: 'Block Số Liệu Thống Kê & Logo Đối Tác Chạy Ngang',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.0+',
                price: 0,
                isFree: true,
                summary: 'Tạo khối con số ấn tượng (Counter Up) kết hợp dải logo khách hàng/đối tác chuyên nghiệp cho trang chủ doanh nghiệp.',
                features: [
                    'Hiệu ứng đếm số tự động khi người dùng cuộn tới vùng hiển thị',
                    'Tùy chỉnh biểu tượng FontAwesome, màu sắc và tiêu đề từng cột',
                    'Dải logo đối tác chạy mượt vô tận, tự dừng khi rê chuột vào',
                    'Chia sẻ miễn phí từ VinCMS'
                ],
                changelog: 'v1.4.2 (09/2026): Tối ưu IntersectionObserver không tốn tài nguyên CPU.'
            },

            // --- THEMES BOOTSTRAP 5 (3) ---
            {
                id: 'THM-NV-01',
                category: 'theme',
                catLabel: 'Theme Bootstrap 5',
                title: 'Theme TMS-Corp5 — Giao Diện Doanh Nghiệp Chuẩn Bootstrap 5',
                version: 'NV 5.0',
                phpReq: 'PHP 8.1 – 8.3',
                price: 1500000,
                isFree: false,
                summary: 'Giao diện thuần Bootstrap 5 dành riêng cho NukeViet 5.0, hỗ trợ Dark/Light header.',
                features: [
                    'Xây dựng mới 100% trên nền Bootstrap 5.3 không phụ thuộc jQuery cũ',
                    'Tích hợp sẵn 12 vị trí kéo-thả Block linh hoạt trên trang chủ',
                    'Tối ưu chuẩn SEO Schema, OpenGraph và thẻ Heading H1-H3',
                    'Đầy đủ giao diện cho Module News, Shops, Page, Contact, Users'
                ],
                changelog: 'v1.2.0 (12/2026): Bổ sung Mega Menu đa cấp và thanh tìm kiếm nhanh.'
            },
            {
                id: 'THM-NV-02',
                category: 'theme',
                catLabel: 'Theme Bootstrap 5',
                title: 'Theme TMS-EduPortal — Giao Diện Trường Học & Cổng Thông Tin',
                version: 'NV 4.5 / NV 5.0',
                phpReq: 'PHP 8.0 – 8.3',
                price: 1400000,
                isFree: false,
                summary: 'Thiết kế chuẩn mực theo quy định Cổng thông tin điện tử cơ quan nhà nước, sở ban ngành và hệ thống trường học các cấp.',
                features: [
                    'Bố cục khoa học: Tin nổi bật, Lịch công tác tuần, Văn bản chỉ đạo, Thời khóa biểu',
                    'Hỗ trợ chế độ đọc bài viết cho người cao tuổi (tăng/giảm cỡ chữ)',
                    'Tương thích hoàn hảo Module Văn bản, Thư viện ảnh, Video, Hỏi đáp',
                    'Bố cục phù hợp cổng thông tin điện tử'
                ],
                changelog: 'v2.5.0 (11/2026): Cập nhật giao diện khối Lịch công tác và Thư viện tài liệu.'
            },
            {
                id: 'THM-NV-03',
                category: 'theme',
                catLabel: 'Theme Bootstrap 5',
                title: 'Theme TMS-Starter5 — Giao Diện Nền Tảng Lập Trình Viên',
                version: 'NV 5.0',
                phpReq: 'PHP 8.1 – 8.3',
                price: 0,
                isFree: true,
                summary: 'Bộ theme khung chuẩn sạch sẽ dành cho developer NukeViet bắt đầu cắt giao diện mới trên Bootstrap 5.',
                features: [
                    'Cấu trúc thư mục Smarty gọn gàng, chú thích rõ ràng từng file .tpl',
                    'Tích hợp sẵn Sass/CSS Variables dễ dàng đổi tông màu chủ đạo',
                    'Loại bỏ các thư viện dư thừa giúp tốc độ tải trang đạt mức tối đa',
                    'Miễn phí 100% cho cộng đồng lập trình viên NukeViet'
                ],
                changelog: 'v1.0.5 (10/2026): Chuẩn hóa layout bài viết chi tiết và trang thành viên.'
            }
        ];

        // 2. DỮ LIỆU KHO WEBSITE DỰNG SẴN (6 MẪU ĐA NGÀNH)
        const READY_WEBSITES = [
            {
                code: 'WEB-NV-101',
                industry: 'news',
                industryLabel: 'Cổng thông tin - Tin tức',
                title: 'Cổng Thông Tin Điện Tử & Tạp Chí Trực Tuyến',
                version: 'NukeViet 5.0',
                price: 4500000,
                accent: '#0757c2',
                image: '',
                included: ['Module News Pro + Tin đa phương tiện', 'Block Tab chuyên mục AJAX & Tin nóng', 'Tối ưu Google News & AMP tốc độ cao', 'Full Source Code + Data mẫu tin tức']
            },
            {
                code: 'WEB-NV-102',
                industry: 'edu',
                industryLabel: 'Trường học - Giáo dục',
                title: 'Website Trường Đại Học, THPT & Trung Tâm Đào Tạo',
                version: 'NukeViet 4.5 / 5.0',
                price: 4200000,
                accent: '#1D4ED8',
                image: '',
                included: ['Module Tuyển sinh & Tra cứu điểm thi', 'Module Văn bản biểu mẫu & Tài liệu học tập', 'Lịch công tác tuần & Thư viện ảnh hoạt động', 'Full Source Code + Hướng dẫn quản trị']
            },
            {
                code: 'WEB-NV-103',
                industry: 'corp',
                industryLabel: 'Doanh nghiệp - BĐS',
                title: 'Website Tập Đoàn Xây Dựng, Cơ Khí & Bất Động Sản',
                version: 'NukeViet 5.0',
                price: 4900000,
                accent: '#0F172A',
                image: '',
                included: ['Module Dự án BĐS / Hồ sơ năng lực số', 'Hỗ trợ song ngữ Việt - Anh chuyên nghiệp', 'Tích hợp Form nhận báo giá & Bản đồ dự án', 'Full Source Code + Theme Bootstrap 5']
            },
            {
                code: 'WEB-NV-104',
                industry: 'shop',
                industryLabel: 'Bán hàng - TMĐT',
                title: 'Siêu Thị Điện Máy, Nội Thất & Thương Mại Điện Tử',
                version: 'NukeViet 4.5 / 5.0',
                price: 5500000,
                accent: '#D97706',
                image: '',
                included: ['Module Shops Pro + Bộ lọc thông số kỹ thuật', 'Tích hợp cổng thanh toán VNPay & VietQR', 'Quản lý mã khuyến mãi, Flash Sale & Đơn hàng', 'Full Source Code + Data 200 sản phẩm mẫu']
            },
            {
                code: 'WEB-NV-105',
                industry: 'gov',
                industryLabel: 'Cơ quan - Đoàn thể',
                title: 'Cổng Thông Tin Hiệp Hội, Cơ Quan & Tổ Chức Xã Hội',
                version: 'NukeViet 4.5 / 5.0',
                price: 4400000,
                accent: '#047857',
                image: '',
                included: ['Module Văn bản pháp quy & Thủ tục hành chính', 'Hệ thống Hỏi đáp trực tuyến & Góp ý công dân', 'Danh bạ hội viên & Sơ đồ tổ chức bộ máy', 'Full Source Code chuẩn an toàn thông tin']
            },
            {
                code: 'WEB-NV-106',
                industry: 'corp',
                industryLabel: 'Doanh nghiệp - BĐS',
                title: 'Website Dịch Vụ Vận Tải, Logistics & Xe Hợp Đồng',
                version: 'NukeViet 5.0',
                price: 4600000,
                accent: '#B91C1C',
                image: '',
                included: ['Module Đặt dịch vụ tính cước tuyến tự động', 'Bảng giá tuyến đường & Giới thiệu đội xe', 'Tích hợp nút gọi nhanh & Zalo tư vấn 24/7', 'Full Source Code chuẩn SEO từ khóa địa phương']
            }
        ];

        // 3. DỮ LIỆU HƯỚNG DẪN LẬP TRÌNH & TIN TỨC NUKEVIET
        const TUTORIALS_DATA = [
            {
                id: 'tut-1',
                tag: 'Lập trình Module',
                level: 'Developer',
                date: '09/12/2026',
                title: 'Hướng dẫn tạo cấu trúc Module chuẩn trên NukeViet 5.0 từ con số 0 (Admin & Site)',
                excerpt: 'Tìm hiểu kiến trúc thư mục admin, funcs, blocks, language, theme.php và quy trình đóng gói file .zip cài đặt tự động.',
                content: `
                    <p class="vp-mb-3">Trên <strong>NukeViet 5.0</strong>, cấu trúc một module chuẩn được tổ chức tách bạch giữa tầng xử lý nghiệp vụ PHP và tầng hiển thị Smarty (<code>.tpl</code>) kết hợp Bootstrap 5.</p>
                    <h4 class="vp-font-bold vp-text-slateDark vp-mb-2">1. Cấu trúc thư mục bắt buộc của Module:</h4>
                    <pre class="vp-bg-slateDark vp-text-emerald-400 vp-font-mono vp-text-xs vp-p-4 vp-rounded-xl vp-overflow-x-auto vp-mb-3">modules/ten_module/
├── admin/          # Các file xử lý trong trang quản trị AdminCP
├── funcs/          # Các file xử lý ngoài trang chủ (main.php, detail.php...)
├── blocks/         # Các block đi kèm theo module
├── language/       # File ngôn ngữ vi.php, en.php
├── action_mysql.php # Khởi tạo & xóa bảng CSDL khi cài đặt/gỡ bỏ
├── theme.php       # Hàm render giao diện Smarty
└── version.php     # Khai báo phiên bản, tác giả, quyền hạn</pre>
                    <p><strong>2. Lưu ý bảo mật:</strong> Mọi biến đầu vào từ <code>$nv_Request</code> đều phải lọc kiểu dữ liệu chặt chẽ (<code>get_title</code>, <code>get_int</code>) và sử dụng Prepared Statements của PDO (<code>$db->prepare()</code>) để chống SQL Injection tuyệt đối.</p>
                `
            },
            {
                id: 'tut-2',
                tag: 'Phát triển Block',
                level: 'Cơ bản - Trung cấp',
                date: '04/12/2026',
                title: 'Kỹ thuật lập trình Block NukeViet có form cấu hình tham số trong Admin',
                excerpt: 'Cách viết hàm nv_block_config() và nv_block_submit() giúp quản trị viên tùy chỉnh số bài viết, màu sắc ngay ngoài giao diện.',
                content: `
                    <p class="vp-mb-3">Điểm mạnh vượt trội của NukeViet là cho phép người quản trị kéo-thả và tùy chỉnh cấu hình từng Block ngay khi bật chế độ <strong>Quản lý Block</strong>.</p>
                    <p class="vp-mb-3">Mỗi file Block đặt tại <code>modules/ten_module/blocks/global.ten_block.php</code> cần khai báo 3 hàm chuẩn:</p>
                    <ul class="vp-list-disc vp-pl-5 vp-space-y-1.5 vp-mb-3">
                        <li><code>nv_block_config_ten_block($module, $data_block, $lang_block)</code>: Hiển thị form nhập tham số cấu hình.</li>
                        <li><code>nv_block_config_ten_block_submit($module, $lang_block)</code>: Tiếp nhận và lưu tham số vào CSDL.</li>
                        <li><code>nv_ten_block($block_config)</code>: Truy vấn dữ liệu (nên dùng <code>$nv_Cache</code>) và xuất HTML ra giao diện.</li>
                    </ul>
                `
            },
            {
                id: 'tut-3',
                tag: 'Tối ưu Server & SEO',
                level: 'SysAdmin',
                date: '28/11/2026',
                title: 'Cấu hình Nginx, PHP-FPM 8.3 & Redis Cache cho website tin tức',
                excerpt: 'Bộ cấu hình Rewrite chuẩn NukeViet trên Nginx, bật nén Brotli/Gzip và kích hoạt Redis Cache chịu tải hàng chục ngàn truy cập.',
                content: `
                    <p class="vp-mb-3">Khi vận hành các cổng thông tin điện tử hoặc trang tin tức lớn trên NukeViet, việc kết hợp <strong>Nginx + PHP 8.3 OPcache + Redis</strong> sẽ giảm tới 80% tải cho MySQL/MariaDB.</p>
                    <p>Bật thêm nén Gzip hoặc Brotli, đặt thời hạn lưu đệm dài cho tệp tĩnh và dùng ảnh WebP, rồi đo lại bằng Google PageSpeed Insights.</p>
                `
            }
        ];

        // State quản lý lọc & giỏ hàng
        let currentResCategory = 'all';
        let currentResVersion = 'all';
        let currentSearchKeyword = '';
        let currentSiteIndustry = 'all';
        let resourceCart = [];

        function formatCurrency(amount) {
            if (amount === 0) return 'Miễn phí';
            return amount.toLocaleString('vi-VN') + 'đ';
        }

        function showToast(msg) {
            const toast = document.getElementById('toast-notification');
            document.getElementById('toast-message').textContent = msg;
            toast.classList.remove('vp-hidden');
            toast.classList.add('vp-flex');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => {
                toast.classList.add('vp-hidden');
                toast.classList.remove('vp-flex');
            }, 3000);
        }

        // 4. RENDER KHO TÀI NGUYÊN (MODULES, BLOCKS, THEMES)
        function renderResources() {
            const grid = document.getElementById('resources-grid');
            const statusBar = document.getElementById('resource-filter-status');
            const statusText = document.getElementById('resource-filter-text');

            const filtered = NUKEVIET_RESOURCES.filter(item => {
                const matchCat = currentResCategory === 'all' || item.category === currentResCategory;
                const matchVer = currentResVersion === 'all' || item.version.includes(currentResVersion);
                const kw = currentSearchKeyword.trim().toLowerCase();
                const matchKw = !kw ||
                    item.title.toLowerCase().includes(kw) ||
                    item.summary.toLowerCase().includes(kw) ||
                    item.id.toLowerCase().includes(kw) ||
                    item.catLabel.toLowerCase().includes(kw);
                return matchCat && matchVer && matchKw;
            });

            if (currentResVersion !== 'all' || currentSearchKeyword.trim() !== '') {
                statusBar.classList.remove('vp-hidden');
                statusText.textContent = `Đang hiển thị ${filtered.length} tài nguyên phù hợp (Phiên bản: ${currentResVersion === 'all' ? 'Tất cả' : currentResVersion}${currentSearchKeyword ? ' • Từ khóa: "' + currentSearchKeyword + '"' : ''})`;
            } else {
                statusBar.classList.add('vp-hidden');
            }

            if (filtered.length === 0) {
                grid.innerHTML = `
                    <div class="vp-col-span-full vp-text-center vp-py-14 vp-bg-surface vp-rounded-3xl vp-border vp-border-slate-200">
                        <i class="fa-solid fa-folder-open vp-text-4xl vp-text-slate-300 vp-mb-3"></i>
                        <h3 class="vp-font-heading vp-font-bold vp-text-lg vp-text-slateDark">Không tìm thấy tài nguyên phù hợp</h3>
                        <p class="vp-text-xs vp-text-slate-500 vp-mt-1 vp-mb-4">Thử đổi từ khóa khác hoặc nhấn nút bên dưới để xem toàn bộ kho tài nguyên NukeViet.</p>
                        <button type="button" onclick="resetResourceFilters()" class="vp-px-5 vp-py-2.5 vp-rounded-xl vp-bg-ruby vp-text-white vp-font-bold vp-text-xs">Xem tất cả tài nguyên</button>
                    </div>
                `;
                return;
            }

            grid.innerHTML = filtered.map(item => {
                const iconClass = item.category === 'module'
                    ? 'fa-cubes vp-text-ruby vp-bg-ruby-light'
                    : item.category === 'block'
                        ? 'fa-table-cells-large vp-text-blue-600 vp-bg-blue-50'
                        : 'fa-palette vp-text-amber-600 vp-bg-amber-50';

                return `
                    <div class="vp-rounded-3xl vp-bg-white vp-border vp-border-slate-200/90 vp-p-6 vp-shadow-card-clean hover:vp-border-ruby hover:vp-shadow-portal vp-transition vp-flex vp-flex-col vp-justify-between">
                        <div>
                            <!-- Top Meta Badges -->
                            <div class="vp-flex vp-items-center vp-justify-between vp-gap-2 vp-mb-4">
                                <div class="vp-flex vp-items-center vp-gap-2">
                                    <span class="vp-w-9 vp-h-9 vp-rounded-xl ${iconClass} vp-flex vp-items-center vp-justify-center vp-text-sm vp-shrink-0">
                                        <i class="fa-solid ${iconClass.split(' ')[0]}"></i>
                                    </span>
                                    <div>
                                        <span class="vp-block vp-font-mono vp-text-[11px] vp-font-bold vp-text-slate-500">${item.id}</span>
                                        <span class="vp-block vp-text-xs vp-font-bold vp-text-slate-700">${item.catLabel}</span>
                                    </div>
                                </div>
                                <span class="vp-px-2.5 vp-py-1 vp-rounded-lg vp-bg-slateDark vp-text-emerald-400 vp-font-mono vp-text-[11px] vp-font-bold">
                                    ${item.version}
                                </span>
                            </div>

                            <!-- Title & Summary -->
                            <h3 class="vp-font-heading vp-font-extrabold vp-text-base sm:vp-text-lg vp-text-slateDark hover:vp-text-ruby vp-transition vp-cursor-pointer" onclick="openResourceDetailModal('${item.id}')">
                                ${item.title}
                            </h3>
                            <p class="vp-text-xs vp-text-slate-600 vp-mt-2 vp-leading-relaxed vp-line-clamp-3">
                                ${item.summary}
                            </p>
                        </div>

                        <!-- Bottom Price & Action Buttons -->
                        <div class="vp-mt-5 vp-pt-4 vp-border-t vp-border-slate-100 vp-space-y-3.5">
                            <div class="vp-flex vp-items-center vp-justify-between">
                                <span></span>
                                ${item.isFree
                                    ? `<span class="vp-px-3 vp-py-1 vp-rounded-full vp-bg-emerald-100 vp-text-emerald-700 vp-font-heading vp-font-extrabold vp-text-xs">Miễn phí (Free)</span>`
                                    : `<span class="vp-font-mono vp-font-extrabold vp-text-base vp-text-ruby">${formatCurrency(item.price)}</span>`
                                }
                            </div>

                            <div class="vp-grid vp-grid-cols-2 vp-gap-2">
                                <button type="button" onclick="openResourceDetailModal('${item.id}')"
                                    class="vp-py-2.5 vp-px-3 vp-rounded-xl vp-border vp-border-slate-300 hover:vp-border-slateDark vp-text-slate-700 vp-font-bold vp-text-xs vp-transition vp-flex vp-items-center vp-justify-center vp-gap-1.5">
                                    <i class="fa-solid fa-circle-info"></i> Chi tiết kỹ thuật
                                </button>
                                <button type="button" onclick="addCartItem('${item.id}', '[${item.id}] ${item.title}', ${item.price}, '${item.isFree ? 'Tải miễn phí' : 'Bản quyền vĩnh viễn'}')"
                                    class="vp-py-2.5 vp-px-3 vp-rounded-xl ${item.isFree ? 'vp-bg-emerald-700 hover:vp-bg-emerald-800' : 'vp-bg-ruby hover:vp-bg-ruby-dark'} vp-text-white vp-font-bold vp-text-xs vp-transition vp-flex vp-items-center vp-justify-center vp-gap-1.5">
                                    <i class="fa-solid ${item.isFree ? 'fa-download' : 'fa-cart-plus'}"></i>
                                    <span>${item.isFree ? 'Tải về ngay' : 'Thêm vào giỏ'}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        window.switchResourceCategory = function(cat) {
            currentResCategory = cat;
            document.querySelectorAll('.res-tab-btn').forEach(btn => {
                if (btn.getAttribute('data-res-cat') === cat) {
                    btn.classList.add('tab-pill-active');
                    btn.classList.remove('vp-text-slate-700');
                } else {
                    btn.classList.remove('tab-pill-active');
                    btn.classList.add('vp-text-slate-700');
                }
            });
            renderResources();
        };

        window.quickSearchKeyword = function(kw) {
            document.getElementById('ecosystem-search-input').value = kw;
            currentSearchKeyword = kw;
            renderResources();
            document.getElementById('kho-tai-nguyen').scrollIntoView({ behavior: 'smooth' });
        };

        window.resetResourceFilters = function() {
            currentResCategory = 'all';
            currentResVersion = 'all';
            currentSearchKeyword = '';
            document.getElementById('ecosystem-search-input').value = '';
            document.querySelectorAll('.hero-ver-btn').forEach(b => {
                b.classList.remove('ver-chip-active');
                if (b.getAttribute('data-ver') === 'all') b.classList.add('ver-chip-active');
            });
            switchResourceCategory('all');
        };

        // Modal Chi tiết kỹ thuật Module / Block / Theme
        window.openResourceDetailModal = function(resId) {
            const item = NUKEVIET_RESOURCES.find(r => r.id === resId);
            if (!item) return;

            const modal = document.getElementById('portal-modal');
            const body = document.getElementById('portal-modal-body');

            body.innerHTML = `
                <div class="vp-bg-slateDark vp-text-white vp-px-6 vp-py-4 vp-flex vp-items-center vp-justify-between vp-border-b vp-border-slate-800">
                    <div class="vp-flex vp-items-center vp-gap-2.5">
                        <span class="vp-font-mono vp-text-xs vp-font-bold vp-px-2.5 vp-py-1 vp-rounded vp-bg-ruby vp-text-white">${item.id}</span>
                        <span class="vp-text-xs vp-text-slate-300 vp-font-semibold">${item.catLabel}</span>
                    </div>
                    <button type="button" onclick="closePortalModal()" class="vp-w-8 vp-h-8 vp-rounded-full vp-bg-white/10 hover:vp-bg-white/20 vp-flex vp-items-center vp-justify-center vp-text-white">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="vp-p-6 sm:vp-p-8 vp-space-y-5">
                    <div>
                        <h3 class="vp-font-heading vp-font-extrabold vp-text-xl sm:vp-text-2xl vp-text-slateDark">${item.title}</h3>
                        <p class="vp-text-sm vp-text-slate-600 vp-mt-2 vp-leading-relaxed">${item.summary}</p>
                    </div>

                    <!-- Specs Grid -->
                    <div class="vp-grid vp-grid-cols-2 sm:vp-grid-cols-4 vp-gap-3 vp-bg-surface vp-p-4 vp-rounded-2xl vp-border vp-border-slate-200 vp-text-xs">
                        <div>
                            <span class="vp-text-slate-500 vp-block">Phiên bản NukeViet</span>
                            <strong class="vp-font-mono vp-text-slateDark vp-font-bold">${item.version}</strong>
                        </div>
                        <div>
                            <span class="vp-text-slate-500 vp-block">Yêu cầu PHP</span>
                            <strong class="vp-font-mono vp-text-emerald-600 vp-font-bold">${item.phpReq}</strong>
                        </div>
                        <div>
                            <span class="vp-text-slate-500 vp-block">Giấy phép</span>
                            <strong class="vp-text-slateDark vp-font-bold">GNU/GPL</strong>
                        </div>
                        <div>
                            <span class="vp-text-slate-500 vp-block">Đóng gói</span>
                            <strong class="vp-text-slateDark vp-font-bold">Auto-Install ZIP</strong>
                        </div>
                    </div>

                    <!-- Features -->
                    <div>
                        <h4 class="vp-font-heading vp-font-bold vp-text-sm vp-uppercase vp-tracking-wider vp-text-slateDark vp-mb-2.5">Tính năng kỹ thuật nổi bật:</h4>
                        <ul class="vp-space-y-2 vp-text-sm vp-text-slate-700">
                            ${item.features.map(f => `<li class="vp-flex vp-items-start vp-gap-2"><i class="fa-solid fa-circle-check vp-text-emerald-600 vp-mt-1"></i><span>${f}</span></li>`).join('')}
                        </ul>
                    </div>

                    <!-- Changelog -->
                    <div class="vp-p-3.5 vp-rounded-xl vp-bg-amber-50 vp-border vp-border-amber-200 vp-text-xs vp-text-amber-900">
                        <strong><i class="fa-solid fa-clock-rotate-left vp-mr-1"></i>Nhật ký cập nhật (Changelog):</strong> ${item.changelog}
                    </div>

                    <!-- Footer CTA -->
                    <div class="vp-pt-4 vp-border-t vp-border-slate-200 vp-flex vp-flex-col sm:vp-flex-row vp-items-center vp-justify-between vp-gap-3">
                        <div>
                            <span class="vp-text-xs vp-text-slate-500 vp-block">Chi phí bản quyền:</span>
                            <span class="vp-font-mono vp-font-extrabold vp-text-2xl ${item.isFree ? 'vp-text-emerald-600' : 'vp-text-ruby'}">${formatCurrency(item.price)}</span>
                        </div>
                        <div class="vp-flex vp-gap-2.5 vp-w-full sm:vp-w-auto">
                            <button type="button" onclick="closePortalModal()" class="vp-px-4 vp-py-3 vp-rounded-xl vp-border vp-border-slate-300 vp-text-slate-700 vp-font-bold vp-text-xs">Đóng</button>
                            <button type="button" onclick="addCartItem('${item.id}', '[${item.id}] ${item.title}', ${item.price}, '${item.isFree ? 'Tải miễn phí' : 'Bản quyền vĩnh viễn'}'); closePortalModal();"
                                class="vp-flex-1 sm:vp-flex-initial vp-px-6 vp-py-3 vp-rounded-xl ${item.isFree ? 'vp-bg-emerald-700 hover:vp-bg-emerald-800' : 'vp-bg-ruby hover:vp-bg-ruby-dark'} vp-text-white vp-font-heading vp-font-extrabold vp-text-xs sm:vp-text-sm">
                                <i class="fa-solid ${item.isFree ? 'fa-download' : 'fa-cart-plus'} vp-mr-1.5"></i>
                                ${item.isFree ? 'Thêm vào giỏ tải miễn phí' : 'Thêm vào Giỏ Tài Nguyên'}
                            </button>
                        </div>
                    </div>
                </div>
            `;

            modal.classList.remove('vp-hidden');
            modal.classList.add('vp-flex');
        };

        // 5. RENDER KHO WEBSITE DỰNG SẴN & MODAL XEM DEMO DESKTOP / MOBILE 375PX
        function renderReadyWebsites() {
            const grid = document.getElementById('ready-websites-grid');
            const filtered = currentSiteIndustry === 'all'
                ? READY_WEBSITES
                : READY_WEBSITES.filter(s => s.industry === currentSiteIndustry);

            grid.innerHTML = filtered.map(site => `
                <div class="vp-group vp-rounded-3xl vp-bg-white vp-border vp-border-slate-200/90 vp-overflow-hidden vp-shadow-card-clean hover:vp-shadow-portal vp-transition vp-flex vp-flex-col vp-justify-between">
                    <div>
                        <!-- Browser Header -->
                        <div class="vp-bg-slate-100 vp-px-4 vp-py-2.5 vp-border-b vp-border-slate-200 vp-flex vp-items-center vp-justify-between">
                            <div class="vp-flex vp-items-center vp-gap-1.5">
                                <span class="vp-w-2.5 vp-h-2.5 vp-rounded-full vp-bg-rose-400"></span>
                                <span class="vp-w-2.5 vp-h-2.5 vp-rounded-full vp-bg-amber-400"></span>
                                <span class="vp-w-2.5 vp-h-2.5 vp-rounded-full vp-bg-emerald-400"></span>
                            </div>
                            <span class="vp-font-mono vp-text-[11px] vp-font-bold vp-text-slate-600">${site.code} • ${site.version}</span>
                        </div>

                        <!-- Thumbnail -->
                        <div class="vp-relative vp-h-52 vp-overflow-hidden vp-bg-slateDark">
                            ${site.image ? `<img src="${site.image}"
                                 alt="${site.title}"
                                 class="vp-w-full vp-h-full vp-object-cover vp-opacity-90 group-hover:vp-scale-105 vp-transition vp-duration-500">` : `<div class="vp-w-full vp-h-full vp-flex vp-items-center vp-justify-center" style="background:linear-gradient(135deg, ${site.accent}, #0F172A)"><i class="fa-solid fa-globe vp-text-5xl vp-text-white/40"></i></div>`}
                            <div class="vp-absolute vp-inset-0 vp-bg-slateDark/65 vp-opacity-0 group-hover:vp-opacity-100 vp-transition vp-flex vp-items-center vp-justify-center vp-p-4">
                                <button type="button" onclick="openWebsiteDemoModal('${site.code}')"
                                    class="vp-px-5 vp-py-2.5 vp-rounded-xl vp-bg-white hover:vp-bg-amber-400 vp-text-slateDark vp-font-heading vp-font-extrabold vp-text-xs vp-shadow-lg vp-transition vp-flex vp-items-center vp-gap-2">
                                    <i class="fa-solid fa-desktop"></i> Xem Demo Trực Tiếp
                                </button>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="vp-p-6">
                            <div class="vp-flex vp-items-center vp-justify-between vp-gap-2 vp-mb-2">
                                <span class="vp-px-2.5 vp-py-0.5 vp-rounded-md vp-bg-ruby-light vp-text-ruby vp-text-[11px] vp-font-extrabold vp-uppercase">${site.industryLabel}</span>
                                <span class="vp-font-mono vp-font-extrabold vp-text-base vp-text-slateDark">${formatCurrency(site.price)}</span>
                            </div>
                            <h3 class="vp-font-heading vp-font-extrabold vp-text-lg vp-text-slateDark group-hover:vp-text-ruby vp-transition">
                                ${site.title}
                            </h3>
                            <ul class="vp-mt-3 vp-space-y-1.5 vp-text-xs vp-text-slate-600">
                                <li class="vp-flex vp-items-center vp-gap-1.5"><i class="fa-solid fa-check vp-text-emerald-600"></i> ${site.included[0]}</li>
                                <li class="vp-flex vp-items-center vp-gap-1.5"><i class="fa-solid fa-check vp-text-emerald-600"></i> ${site.included[3]}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="vp-px-6 vp-pb-6 vp-grid vp-grid-cols-2 vp-gap-2.5">
                        <button type="button" onclick="openWebsiteDemoModal('${site.code}')"
                            class="vp-py-2.5 vp-rounded-xl vp-border vp-border-slate-300 vp-bg-surface hover:vp-border-slateDark vp-text-slate-700 vp-font-bold vp-text-xs vp-transition">
                            Xem Demo
                        </button>
                        <button type="button" onclick="addCartItem('${site.code}', 'Web Dựng Sẵn [${site.code}] ${site.title}', ${site.price}, 'Full Source + Data mẫu')"
                            class="vp-py-2.5 vp-rounded-xl vp-bg-ruby hover:vp-bg-ruby-dark vp-text-white vp-font-bold vp-text-xs vp-transition">
                            Chọn Triển Khai
                        </button>
                    </div>
                </div>
            `).join('');
        }

        window.openWebsiteDemoModal = function(code) {
            const site = READY_WEBSITES.find(s => s.code === code);
            if (!site) return;

            const modal = document.getElementById('portal-modal');
            const body = document.getElementById('portal-modal-body');

            body.innerHTML = `
                <div class="vp-bg-slateDark vp-text-white vp-px-5 vp-py-4 vp-flex vp-flex-wrap vp-items-center vp-justify-between vp-gap-3 vp-border-b vp-border-slate-800">
                    <div class="vp-flex vp-items-center vp-gap-3">
                        <span class="vp-font-mono vp-text-xs vp-font-bold vp-px-2.5 vp-py-1 vp-rounded vp-bg-ruby vp-text-white">${site.code}</span>
                        <div>
                            <h3 class="vp-font-heading vp-font-bold vp-text-sm sm:vp-text-base vp-text-white">${site.title}</h3>
                            <p class="vp-text-[11px] vp-text-emerald-400 vp-font-mono">${site.version} • Full Source Code + Data Mẫu</p>
                        </div>
                    </div>

                    <div class="vp-flex vp-items-center vp-gap-2">
                        <div class="vp-bg-slate-800 vp-p-1 vp-rounded-xl vp-flex vp-items-center vp-gap-1">
                            <button type="button" id="vp-btn-desktop" onclick="toggleSiteViewport('desktop')"
                                class="vp-px-3 vp-py-1.5 vp-rounded-lg vp-bg-ruby vp-text-white vp-text-xs vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5">
                                <i class="fa-solid fa-desktop"></i> Desktop
                            </button>
                            <button type="button" id="vp-btn-mobile" onclick="toggleSiteViewport('mobile')"
                                class="vp-px-3 vp-py-1.5 vp-rounded-lg vp-text-slate-300 hover:vp-text-white vp-text-xs vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5">
                                <i class="fa-solid fa-mobile-screen"></i> Mobile (375px)
                            </button>
                        </div>
                        <button type="button" onclick="closePortalModal()" class="vp-w-9 vp-h-9 vp-rounded-full vp-bg-white/10 hover:vp-bg-white/20 vp-flex vp-items-center vp-justify-center vp-text-white vp-ml-1">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>

                <div class="vp-p-5 sm:vp-p-6 vp-bg-slate-100 vp-flex vp-justify-center">
                    <div id="site-preview-frame" class="vp-w-full vp-transition-all vp-duration-300 vp-bg-white vp-rounded-2xl vp-shadow-xl vp-border vp-border-slate-200 vp-overflow-hidden">
                        <div class="vp-px-4 vp-py-3 vp-flex vp-items-center vp-justify-between vp-text-white" style="background-color: ${site.accent};">
                            <span class="vp-font-heading vp-font-extrabold vp-text-xs sm:vp-text-sm">${site.code} — LIVE PREVIEW</span>
                            <div class="vp-flex vp-items-center vp-gap-3 vp-text-[11px] vp-font-semibold vp-opacity-90">
                                <span>Trang chủ</span>
                                <span>Chuyên mục</span>
                                <span>Tài nguyên</span>
                                <span>Liên hệ</span>
                            </div>
                        </div>
                        <div class="vp-relative vp-h-56 sm:vp-h-64 vp-bg-slateDark">
                            ${site.image ? `<img src="${site.image}" alt="${site.title}" class="vp-w-full vp-h-full vp-object-cover vp-opacity-80">` : `<div class="vp-w-full vp-h-full vp-flex vp-items-center vp-justify-center" style="background:linear-gradient(135deg, ${site.accent}, #0F172A)"><i class="fa-solid fa-globe vp-text-5xl vp-text-white/40"></i></div>`}
                            <div class="vp-absolute vp-inset-0 vp-bg-gradient-to-t vp-from-slateDark/90 vp-via-slateDark/40 vp-to-transparent vp-flex vp-flex-col vp-justify-end vp-p-5 vp-text-white">
                                <span class="vp-text-[10px] vp-font-mono vp-uppercase vp-tracking-widest vp-text-amber-300">${site.industryLabel} • ${site.version}</span>
                                <h4 class="vp-font-heading vp-font-extrabold vp-text-lg sm:vp-text-xl vp-mt-1">${site.title}</h4>
                            </div>
                        </div>
                        <div class="vp-p-4 vp-grid sm:vp-grid-cols-2 vp-gap-2.5 vp-bg-white">
                            ${site.included.map(inc => `
                                <div class="vp-p-2.5 vp-rounded-xl vp-bg-surface vp-border vp-border-slate-200/80 vp-text-xs vp-text-slate-700 vp-flex vp-items-start vp-gap-2">
                                    <i class="fa-solid fa-circle-check vp-text-emerald-600 vp-mt-0.5"></i>
                                    <span>${inc}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>

                <div class="vp-px-6 vp-py-4 vp-bg-white vp-border-t vp-border-slate-200 vp-flex vp-flex-col sm:vp-flex-row vp-items-center vp-justify-between vp-gap-3">
                    <div>
                        <span class="vp-text-xs vp-text-slate-500">Chi phí trọn gói Full Source + Cài đặt:</span>
                        <div class="vp-font-mono vp-font-extrabold vp-text-xl vp-text-ruby">${formatCurrency(site.price)}</div>
                    </div>
                    <div class="vp-flex vp-items-center vp-gap-2.5 vp-w-full sm:vp-w-auto">
                        <button type="button" onclick="closePortalModal()" class="vp-px-4 vp-py-2.5 vp-rounded-xl vp-border vp-border-slate-300 vp-text-slate-700 vp-font-bold vp-text-xs">Đóng</button>
                        <button type="button" onclick="addCartItem('${site.code}', 'Web Dựng Sẵn [${site.code}] ${site.title}', ${site.price}, 'Full Source + Data mẫu'); closePortalModal();"
                            class="vp-flex-1 sm:vp-flex-initial vp-px-6 vp-py-3 vp-rounded-xl vp-bg-ruby hover:vp-bg-ruby-dark vp-text-white vp-font-heading vp-font-extrabold vp-text-xs sm:vp-text-sm vp-shadow-ruby-soft">
                            Chọn Triển Khai Mẫu Này
                        </button>
                    </div>
                </div>
            `;

            modal.classList.remove('vp-hidden');
            modal.classList.add('vp-flex');
        };

        window.toggleSiteViewport = function(mode) {
            const frame = document.getElementById('site-preview-frame');
            const btnDesk = document.getElementById('vp-btn-desktop');
            const btnMob = document.getElementById('vp-btn-mobile');
            if (!frame) return;

            if (mode === 'mobile') {
                frame.className = 'vp-max-w-[375px] vp-w-full vp-transition-all vp-duration-300 vp-bg-white vp-rounded-2xl vp-shadow-xl vp-border vp-border-slate-200 vp-overflow-hidden';
                btnMob.className = 'vp-px-3 vp-py-1.5 vp-rounded-lg vp-bg-ruby vp-text-white vp-text-xs vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5';
                btnDesk.className = 'vp-px-3 vp-py-1.5 vp-rounded-lg vp-text-slate-300 hover:vp-text-white vp-text-xs vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5';
            } else {
                frame.className = 'vp-w-full vp-transition-all vp-duration-300 vp-bg-white vp-rounded-2xl vp-shadow-xl vp-border vp-border-slate-200 vp-overflow-hidden';
                btnDesk.className = 'vp-px-3 vp-py-1.5 vp-rounded-lg vp-bg-ruby vp-text-white vp-text-xs vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5';
                btnMob.className = 'vp-px-3 vp-py-1.5 vp-rounded-lg vp-text-slate-300 hover:vp-text-white vp-text-xs vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5';
            }
        };

        // 6. RENDER HƯỚNG DẪN LẬP TRÌNH & TIN TỨC CỘNG ĐỒNG
        function renderTutorialsAndNews() {
            const tutEl = document.getElementById('tutorials-list');

            tutEl.innerHTML = TUTORIALS_DATA.map(tut => `
                <article class="vp-rounded-2xl vp-bg-white vp-border vp-border-slate-200/90 vp-p-5 vp-shadow-card-clean hover:vp-border-ruby vp-transition">
                    <div class="vp-flex vp-flex-wrap vp-items-center vp-justify-between vp-gap-2 vp-mb-2">
                        <div class="vp-flex vp-items-center vp-gap-2">
                            <span class="vp-px-2.5 vp-py-0.5 vp-rounded-md vp-bg-ruby-light vp-text-ruby vp-text-[11px] vp-font-extrabold">${tut.tag}</span>
                            <span class="vp-px-2 vp-py-0.5 vp-rounded vp-bg-slate-100 vp-text-slate-600 vp-font-mono vp-text-[10px] vp-font-bold">${tut.level}</span>
                        </div>
                        <span class="vp-text-xs vp-text-slate-500"><i class="fa-regular fa-calendar vp-mr-1"></i>${tut.date}</span>
                    </div>
                    <h4 class="vp-font-heading vp-font-bold vp-text-base sm:vp-text-lg vp-text-slateDark hover:vp-text-ruby vp-transition vp-cursor-pointer" onclick="openArticleModal('tut', '${tut.id}')">
                        ${tut.title}
                    </h4>
                    <p class="vp-text-xs sm:vp-text-sm vp-text-slate-600 vp-mt-1.5 vp-leading-relaxed">${tut.excerpt}</p>
                    <button type="button" onclick="openArticleModal('tut', '${tut.id}')" class="vp-mt-3 vp-inline-flex vp-items-center vp-gap-1.5 vp-text-xs vp-font-bold vp-text-ruby hover:vp-underline">
                        <span>Đọc hướng dẫn chi tiết</span>
                        <i class="fa-solid fa-arrow-right vp-text-[10px]"></i>
                    </button>
                </article>
            `).join('');

            }

        window.openArticleModal = function(type, id) {
            const list = TUTORIALS_DATA;
            const art = list.find(a => a.id === id);
            if (!art) return;

            const modal = document.getElementById('portal-modal');
            const body = document.getElementById('portal-modal-body');

            body.innerHTML = `
                <div class="vp-bg-slateDark vp-text-white vp-px-6 vp-py-4 vp-flex vp-items-center vp-justify-between">
                    <span class="vp-text-xs vp-font-bold vp-text-amber-400 vp-uppercase">${type === 'tut' ? 'Tài liệu kỹ thuật' : 'Tin tức'}</span>
                    <button type="button" onclick="closePortalModal()" class="vp-w-8 vp-h-8 vp-rounded-full vp-bg-white/10 hover:vp-bg-white/20 vp-flex vp-items-center vp-justify-center vp-text-white">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="vp-p-6 sm:vp-p-8">
                    <div class="vp-text-xs vp-text-slate-500 vp-mb-2">Đăng ngày: ${art.date} • Chuyên mục: ${art.tag || art.badge}</div>
                    <h3 class="vp-font-heading vp-font-extrabold vp-text-xl sm:vp-text-2xl vp-text-slateDark vp-leading-snug vp-mb-4">${art.title}</h3>
                    <div class="vp-text-sm vp-text-slate-700 vp-leading-relaxed">${art.content}</div>
                    <div class="vp-mt-6 vp-pt-4 vp-border-t vp-border-slate-200 vp-flex vp-justify-between vp-items-center">
                        <span class="vp-text-xs vp-text-slate-500">Biên tập: Đội ngũ kỹ thuật VinCMS</span>
                        <button type="button" onclick="closePortalModal()" class="vp-px-5 vp-py-2.5 vp-rounded-xl vp-bg-ruby vp-text-white vp-font-bold vp-text-xs">Đóng bài viết</button>
                    </div>
                </div>
            `;

            modal.classList.remove('vp-hidden');
            modal.classList.add('vp-flex');
        };

        window.closePortalModal = function() {
            const modal = document.getElementById('portal-modal');
            modal.classList.add('vp-hidden');
            modal.classList.remove('vp-flex');
        };

        // 7. QUẢN LÝ NGĂN KÉO GIỎ TÀI NGUYÊN & BÁO GIÁ
        window.addCartItem = function(id, title, price, note) {
            const existing = resourceCart.find(i => i.id === id);
            if (existing) {
                showToast(`"${title}" đã có trong Giỏ Tài Nguyên!`);
                openCartDrawer();
                return;
            }
            resourceCart.push({ id, title, price, note });
            renderCart();
            showToast(`Đã thêm "${title}" vào Giỏ Tài Nguyên!`);
        };

        window.removeCartItem = function(idx) {
            resourceCart.splice(idx, 1);
            renderCart();
        };

        function renderCart() {
            const badge = document.getElementById('cart-count-badge');
            const container = document.getElementById('cart-items-container');
            const totalEl = document.getElementById('cart-total-price');

            badge.textContent = resourceCart.length;
            document.getElementById('cart-fcon').value = resourceCart.map(i => `- ${i.title}: ${formatCurrency(i.price)}`).join('\n');

            if (resourceCart.length === 0) {
                container.innerHTML = `
                    <div class="vp-text-center vp-py-14 vp-space-y-3">
                        <div class="vp-w-16 vp-h-16 vp-rounded-2xl vp-bg-slate-100 vp-text-slate-500 vp-flex vp-items-center vp-justify-center vp-mx-auto vp-text-2xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <p class="vp-font-heading vp-font-bold vp-text-slateDark vp-text-base">Giỏ tài nguyên đang trống</p>
                        <p class="vp-text-xs vp-text-slate-500 vp-max-w-xs vp-mx-auto">Hãy chọn Modules, Blocks, Themes NukeViet hoặc các gói Website Dựng Sẵn để tải về hoặc nhận báo giá trọn gói.</p>
                    </div>
                `;
                totalEl.textContent = '0đ';
                return;
            }

            let total = 0;
            container.innerHTML = resourceCart.map((item, idx) => {
                total += item.price;
                return `
                    <div class="vp-p-4 vp-rounded-2xl vp-bg-surface vp-border vp-border-slate-200 vp-flex vp-items-start vp-justify-between vp-gap-3">
                        <div>
                            <div class="vp-font-heading vp-font-bold vp-text-sm vp-text-slateDark">${item.title}</div>
                            <div class="vp-text-xs vp-text-slate-500 vp-mt-0.5">${item.note}</div>
                            <div class="vp-font-mono vp-font-extrabold vp-text-sm ${item.price === 0 ? 'vp-text-emerald-600' : 'vp-text-ruby'} vp-mt-1.5">
                                ${formatCurrency(item.price)}
                            </div>
                        </div>
                        <button type="button" onclick="removeCartItem(${idx})" title="Xóa" class="vp-text-slate-500 hover:vp-text-ruby vp-p-1 vp-transition">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                `;
            }).join('');

            totalEl.textContent = formatCurrency(total);
        }

        function openCartDrawer() {
            document.getElementById('cart-drawer-backdrop').classList.remove('vp-hidden');
        }

        function closeCartDrawer() {
            document.getElementById('cart-drawer-backdrop').classList.add('vp-hidden');
        }

        // 8. KHỞI TẠO SỰ KIỆN DOM
        const start = () => {
            renderResources();
            renderReadyWebsites();
            renderTutorialsAndNews();
            renderCart();

            // Hero Smart Search Form
            document.getElementById('ecosystem-search-form').addEventListener('submit', (e) => {
                e.preventDefault();
                currentSearchKeyword = document.getElementById('ecosystem-search-input').value;
                renderResources();
                document.getElementById('kho-tai-nguyen').scrollIntoView({ behavior: 'smooth' });
            });

            // Hero Version Filter Buttons
            document.querySelectorAll('.hero-ver-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.hero-ver-btn').forEach(b => b.classList.remove('ver-chip-active'));
                    btn.classList.add('ver-chip-active');
                    currentResVersion = btn.getAttribute('data-ver');
                    renderResources();
                    document.getElementById('kho-tai-nguyen').scrollIntoView({ behavior: 'smooth' });
                });
            });

            // Resource Category Tabs
            document.querySelectorAll('.res-tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    switchResourceCategory(btn.getAttribute('data-res-cat'));
                });
            });

            // Ready Website Industry Filters
            document.querySelectorAll('.site-ind-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.site-ind-btn').forEach(b => {
                        b.classList.remove('tab-pill-active');
                        b.classList.add('vp-bg-white', 'vp-text-slate-700');
                    });
                    btn.classList.add('tab-pill-active');
                    btn.classList.remove('vp-bg-white', 'vp-text-slate-700');
                    currentSiteIndustry = btn.getAttribute('data-site-ind');
                    renderReadyWebsites();
                });
            });

            // Cart Drawer Toggle
            document.getElementById('open-cart-drawer-btn').addEventListener('click', openCartDrawer);
            document.getElementById('close-cart-drawer-btn').addEventListener('click', closeCartDrawer);
            document.getElementById('cart-drawer-backdrop').addEventListener('click', (e) => {
                if (e.target.id === 'cart-drawer-backdrop') closeCartDrawer();
            });

            // Close Portal Modal on outside click
            document.getElementById('portal-modal').addEventListener('click', (e) => {
                if (e.target.id === 'portal-modal') closePortalModal();
            });

            // Mobile Navigation
            const mobileToggle = document.getElementById('mobile-nav-toggle');
            const mobileDrawer = document.getElementById('mobile-nav-drawer');
            mobileToggle.addEventListener('click', () => mobileDrawer.classList.toggle('vp-hidden'));
            document.querySelectorAll('.mobile-link').forEach(l => {
                l.addEventListener('click', () => mobileDrawer.classList.add('vp-hidden'));
            });

            // Giỏ trống thì chặn gửi; còn lại để module Liên hệ xử lý
            document.getElementById('cart-checkout-form').addEventListener('submit', (e) => {
                if (resourceCart.length === 0) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    showToast('Vui lòng chọn ít nhất 1 tài nguyên hoặc gói dịch vụ!');
                }
            });
        };
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
        else start();

})();
