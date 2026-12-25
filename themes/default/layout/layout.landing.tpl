{include file='header_only.tpl'}
{if $HOME and $smarty.const.NV_LANG_INTERFACE eq 'vi'}
{* ===== Cấu hình nhanh trang chủ: đổi link tải mã nguồn ở đây khi đã có ===== *}
{assign var='DOWNLOAD_URL' value="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=contact"}
{assign var='DOWNLOAD_TEXT' value='Nhận bản cài đặt'}
{assign var='HOMEURL' value="{$smarty.const.NV_BASE_SITEURL}"}
{assign var='CONTACTURL' value="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=contact"}
<link rel="stylesheet" href="{$smarty.const.NV_STATIC_URL}themes/{$GCONFIG.module_theme}/css/landing.css">
<div class="vl" data-bs-theme="dark">
    <header class="vl-nav">
        <div class="vl-wrap">
            <a class="vl-logo" href="{$HOMEURL}">
                <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                    <path d="M10 20h24l18 54c-3 8-11 10-17 2L10 20Z" fill="#0ea5e9"/>
                    <path d="M41 78 72 28h18L55 84c-5 6-12 3-14-6Z" fill="#10b981"/>
                    <path d="M62 12h12l-3 9H59zM79 5h11l-3 8H76z" fill="#00e676"/>
                </svg>
                <span>VIN<span class="vl-grad">CMS</span></span>
            </a>
            <nav class="vl-menu" aria-label="Menu trang chủ">
                <a href="#tinh-nang">Tính năng</a>
                <a href="#cai-dat">Cài đặt</a>
                <a href="#bai-viet">Bài viết</a>
                <a href="#lo-trinh">Lộ trình</a>
                <a href="#hoi-dap">Hỏi đáp</a>
                <a href="{$CONTACTURL}">Liên hệ</a>
            </nav>
            <div class="vl-user" data-toggle="site-user-area">[USER_BUTTON]</div>
            <details class="vl-mob">
                <summary aria-label="Mở menu"><i class="fa-solid fa-bars" aria-hidden="true"></i></summary>
                <div>
                    <a href="#tinh-nang">Tính năng</a>
                    <a href="#cai-dat">Cài đặt</a>
                    <a href="#bai-viet">Bài viết</a>
                    <a href="#lo-trinh">Lộ trình</a>
                    <a href="#hoi-dap">Hỏi đáp</a>
                    <a href="{$CONTACTURL}">Liên hệ</a>
                </div>
            </details>
        </div>
    </header>

    <main>
        <section class="vl-hero">
            <div class="vl-wrap">
                <span class="vl-badge"><strong>VinCMS 1.0</strong> · Turbo Management System</span>
                <h1>Quản trị nội dung <span class="vl-grad">nhanh và gọn.</span></h1>
                <p class="vl-lead">CMS mã nguồn mở, miễn phí, phát triển từ NukeViet 5. Chạy trên hosting thông thường, giữ cấu trúc module, block và giao diện quen thuộc.</p>
                <div class="vl-actions">
                    <a class="vl-btn vl-primary" href="{$DOWNLOAD_URL}"><i class="fa-solid fa-bolt" aria-hidden="true"></i> {$DOWNLOAD_TEXT}</a>
                    <a class="vl-btn" href="#tinh-nang">Xem tính năng</a>
                </div>
                <div class="vl-scores">
                    <ul>
                        <li><b>97</b>Hiệu suất</li>
                        <li><b>100</b>Hỗ trợ tiếp cận</li>
                        <li><b>100</b>Phương pháp hay nhất</li>
                        <li><b>100</b>SEO</li>
                    </ul>
                    <small>Google PageSpeed Insights đo trên vincms.com (di động), tháng 12/2026. Kết quả thay đổi theo hosting và nội dung.</small>
                </div>
            </div>
        </section>

        <section class="vl-sec vl-alt" id="tinh-nang">
            <div class="vl-wrap">
                <div class="vl-head">
                    <h2>Gọn gàng mà <span class="vl-grad">đủ dùng</span></h2>
                    <p class="vl-muted">Những gì có sẵn ngay sau khi cài đặt.</p>
                </div>
                <div class="vl-grid">
                    <div class="vl-card"><i class="vl-ico fa-solid fa-cubes" aria-hidden="true"></i><h3>Module, block, giao diện</h3><p>Giữ cấu trúc NukeViet 5 nên dễ mở rộng và tận dụng tài nguyên sẵn có.</p></div>
                    <div class="vl-card"><i class="vl-ico fa-solid fa-bolt" aria-hidden="true"></i><h3>Tối ưu tốc độ</h3><p>Gộp CSS, JS lõi, tải trễ hình ảnh. Bộ nhớ đệm bằng file, Redis hoặc Memcached.</p></div>
                    <div class="vl-card"><i class="vl-ico fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i><h3>Chuẩn SEO</h3><p>Sitemap, thẻ Open Graph, canonical và dữ liệu có cấu trúc JSON-LD.</p></div>
                    <div class="vl-card"><i class="vl-ico fa-solid fa-shield-halved" aria-hidden="true"></i><h3>Bảo mật tài khoản</h3><p>Xác thực hai bước, khóa đăng nhập (passkey) và phân quyền quản trị.</p></div>
                    <div class="vl-card"><i class="vl-ico fa-solid fa-gauge-high" aria-hidden="true"></i><h3>Quản trị hiện đại</h3><p>Giao diện quản trị mới, có chế độ nền tối và ô tìm nhanh chức năng.</p></div>
                    <div class="vl-card"><i class="vl-ico fa-solid fa-language" aria-hidden="true"></i><h3>Đa ngôn ngữ</h3><p>Xây dựng website nhiều ngôn ngữ trên cùng một bộ mã.</p></div>
                </div>
            </div>
        </section>

        <section class="vl-sec" id="cai-dat">
            <div class="vl-wrap">
                <div class="vl-head">
                    <h2>Cài đặt trong <span class="vl-grad">3 bước</span></h2>
                    <p class="vl-muted">Không cần dòng lệnh.</p>
                </div>
                <div class="vl-grid">
                    <div class="vl-card"><span class="vl-tag">Bước 1</span><h3>Tải mã lên hosting</h3><p>Giải nén bộ cài vào thư mục website. Yêu cầu PHP 8.2 trở lên.</p></div>
                    <div class="vl-card"><span class="vl-tag">Bước 2</span><h3>Tạo cơ sở dữ liệu</h3><p>MySQL 5.7.9 hoặc MariaDB 10.2.2 trở lên.</p></div>
                    <div class="vl-card"><span class="vl-tag">Bước 3</span><h3>Mở trình cài đặt</h3><p>Truy cập tên miền, làm theo hướng dẫn trên màn hình và tạo tài khoản quản trị.</p></div>
                </div>
            </div>
        </section>

        <section class="vl-sec vl-alt" id="bai-viet">
            <div class="vl-wrap">
                <div class="vl-head"><h2>Bài viết <span class="vl-grad">mới</span></h2></div>
                {if not empty($LANDING_NEWS)}
                <div class="vl-grid">
                    {foreach from=$LANDING_NEWS item=row}
                    <article class="vl-card vl-post">
                        <time>{$row.date}</time>
                        <h3><a href="{$row.link}">{$row.title}</a></h3>
                        <p>{$row.hometext|strip_tags|truncate:140:'…'}</p>
                    </article>
                    {/foreach}
                </div>
                {else}
                <p class="vl-muted">Chưa có bài viết.</p>
                {/if}
            </div>
        </section>

        <section class="vl-sec" id="lo-trinh">
            <div class="vl-wrap">
                <div class="vl-head"><h2>Lộ trình</h2></div>
                <div class="vl-grid">
                    <div class="vl-card"><span class="vl-tag">Đã có</span><h3>VinCMS 1.0</h3><ul><li>Giao diện quản trị mới</li><li>Tối ưu tốc độ và SEO</li><li>Hỗ trợ tiếp cận</li></ul></div>
                    <div class="vl-card"><span class="vl-tag">Tiếp theo</span><h3>API cho ứng dụng di động</h3><ul><li>Tài khoản người dùng</li><li>Liên hệ</li><li>Sau đó đến các module khác</li></ul></div>
                    <div class="vl-card"><span class="vl-tag">Sau đó</span><h3>Phát hành rộng rãi</h3><ul><li>Bộ cài cho cộng đồng</li><li>Tài liệu hướng dẫn</li></ul></div>
                </div>
            </div>
        </section>

        <section class="vl-sec vl-alt" id="hoi-dap">
            <div class="vl-wrap vl-faq">
                <div class="vl-head"><h2>Câu hỏi thường gặp</h2></div>
                <details open><summary>VinCMS có miễn phí không?</summary><p>Có. VinCMS phát hành theo giấy phép GNU/GPL phiên bản 2 hoặc mới hơn. Khi phân phối lại, bạn cần giữ giấy phép và ghi nhận bản quyền.</p></details>
                <details><summary>VinCMS liên quan thế nào với NukeViet?</summary><p>VinCMS được phát triển từ mã nguồn mở NukeViet CMS 5 của VINADES.,JSC.</p></details>
                <details><summary>Dùng được module, giao diện NukeViet không?</summary><p>VinCMS giữ cấu trúc của NukeViet 5. Module hoặc giao diện viết cho bản 5 nên được cài thử trước khi dùng cho website thật.</p></details>
                <details><summary>Cần hosting như thế nào?</summary><p>Hosting thông thường có PHP 8.2 trở lên và MySQL 5.7.9 hoặc MariaDB 10.2.2 trở lên.</p></details>
            </div>
        </section>

        <section class="vl-sec">
            <div class="vl-wrap">
                <div class="vl-cta">
                    <h2>Sẵn sàng dùng thử <span class="vl-grad">VinCMS?</span></h2>
                    <p class="vl-muted">Để lại thông tin hoặc gửi thư đến support@vincms.com.</p>
                    <div class="vl-actions"><a class="vl-btn vl-primary" href="{$DOWNLOAD_URL}">{$DOWNLOAD_TEXT}</a></div>
                </div>
            </div>
        </section>
    </main>

    <footer class="vl-footer">
        <div class="vl-wrap">
            <div class="vl-cols">
                <div><strong class="text-white">VinCMS</strong><br>Turbo Management System<br>Hồ Chí Minh, Việt Nam</div>
                <div>Điện thoại: <a href="tel:0904999955">0904999955</a><br>Email: <a href="mailto:support@vincms.com">support@vincms.com</a><br>Phát triển từ NukeViet CMS</div>
            </div>
            [FOOTER_COPYRIGHT]
        </div>
    </footer>
</div>
{if $COOKIE_NOTICE}
<div class="cookie-notice">
    <button type="button" class="btn-close" aria-label="{$LANG->getGlobal('close')}" data-toggle="cookie_notice_hide"></button>
    {$LANG->getGlobal('cookie_notice', "{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=siteterms&amp;{$smarty.const.NV_OP_VARIABLE}=privacy{$GCONFIG.rewrite_exturl}")}
</div>
{/if}
{else}
{include file='header_extended.tpl'}
<div class="main-content">
    <div class="container g-4 py-4">
        [THEME_ERROR_INFO]
        [HEADER]
        <main class="main-content-full">
            {$MODULE_CONTENT}
        </main>
    </div>
</div>
{include file='footer_extended.tpl'}
{/if}
{include file='footer_only.tpl'}
<noscript>
    <div class="alert alert-danger" role="alert">{$LANG->getGlobal('nojs')}</div>
</noscript>
