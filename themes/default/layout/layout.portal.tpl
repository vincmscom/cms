{include file='header_only.tpl'}
{if $HOME and $smarty.const.NV_LANG_INTERFACE eq 'vi'}
{assign var='MODURL' value="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}="}
{assign var='CONTACTURL' value="{$MODURL}contact"}
{assign var='LOGINURL' value="{$MODURL}users&amp;{$smarty.const.NV_OP_VARIABLE}=login"}
<link rel="stylesheet" href="{$smarty.const.NV_STATIC_URL}themes/{$GCONFIG.module_theme}/css/portal.css">
<div id="vp">
    <!-- ==================== 1. TOP UTILITY BAR & STICKY HEADER ==================== -->
    <div class="vp-bg-slateDark-deep vp-text-slate-300 vp-text-xs vp-py-2 vp-border-b vp-border-white/10 vp-hidden lg:vp-block">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8 vp-flex vp-justify-between vp-items-center">
            <div class="vp-flex vp-items-center vp-space-x-5">
                <span class="vp-flex vp-items-center vp-gap-2 vp-text-emerald-400 vp-font-mono vp-text-[11px]">
                    <span class="vp-w-2 vp-h-2 vp-rounded-full vp-bg-emerald-400 animate-status"></span>
                    <span>VinCMS 1.0 • Yêu cầu PHP 8.2 trở lên</span>
                </span>
                <span class="vp-text-white/15">|</span>
                <a href="tel:0904999955" class="hover:vp-text-white vp-transition vp-flex vp-items-center vp-gap-1.5">
                    <i class="fa-solid fa-headset vp-text-ruby-bright"></i>
                    <span>Hỗ trợ kỹ thuật: <strong class="vp-font-mono vp-text-white">0904999955</strong></span>
                </a>
                <span class="vp-text-white/15">|</span>
                <a href="mailto:support@vincms.com" class="hover:vp-text-white vp-transition">support@vincms.com</a>
            </div>

            <div class="vp-flex vp-items-center vp-space-x-4">
                <a href="#huong-dan-tin-tuc" class="hover:vp-text-amber-400 vp-transition">Tài liệu lập trình</a>
                <span class="vp-text-white/15">|</span>
                <a href="{$LOGINURL}" class="vp-text-white hover:vp-text-amber-400 vp-font-semibold vp-transition vp-flex vp-items-center vp-gap-1.5">
                    <i class="fa-solid fa-code-branch vp-text-ruby-bright"></i>
                    <span>Cổng Thành Viên & Tải Source</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Header -->
    <header class="vp-sticky vp-top-0 vp-z-50 vp-bg-white/95 vp-backdrop-blur-md vp-border-b vp-border-slate-200/80 vp-transition-all">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <div class="vp-flex vp-justify-between vp-items-center vp-h-20">
                <!-- Brand Logo -->
                <a href="{$smarty.const.NV_BASE_SITEURL}" class="vp-flex vp-items-center vp-gap-2 vp-group vp-shrink-0">
                    <svg viewBox="0 0 100 100" fill="none" aria-hidden="true" class="vp-w-11 vp-h-11"><path d="M10 20h24l18 54c-3 8-11 10-17 2L10 20Z" fill="#0ea5e9"/><path d="M41 78 72 28h18L55 84c-5 6-12 3-14-6Z" fill="#10b981"/><path d="M62 12h12l-3 9H59zM79 5h11l-3 8H76z" fill="#00c767"/></svg>
                    <span>
                        <span class="vp-block vp-font-heading vp-font-extrabold vp-text-xl vp-tracking-tight vp-text-slateDark">VIN<span class="vp-text-ruby">CMS</span></span>
                        <span class="vp-hidden 2xl:block vp-font-mono vp-text-[10px] vp-font-semibold vp-text-slate-500 vp-tracking-wider">Turbo Management System</span>
                    </span>
                </a>

                <!-- Desktop Navigation (6 Required Items) -->
                <nav class="vp-hidden xl:vp-flex vp-items-center vp-space-x-4 vp-ml-4 vp-mr-2 vp-whitespace-nowrap vp-text-[13px] vp-font-bold vp-text-slate-700">
                    <a href="#thiet-ke-web-nukeviet" class="hover:vp-text-ruby vp-transition vp-py-2">Thiết kế Web</a>
                    <a href="#kho-tai-nguyen" onclick="switchResourceCategory('theme')" class="hover:vp-text-ruby vp-transition vp-py-2">Kho Giao Diện (Themes)</a>
                    <a href="#kho-tai-nguyen" onclick="switchResourceCategory('module')" class="hover:vp-text-ruby vp-transition vp-py-2 vp-flex vp-items-center vp-gap-1">
                        <span>Modules & Blocks</span>
                        </a>
                    <a href="#web-dung-san" class="hover:vp-text-ruby vp-transition vp-py-2">Web Dựng Sẵn</a>
                    <a href="#huong-dan-tin-tuc" class="hover:vp-text-ruby vp-transition vp-py-2">Hướng Dẫn & Tài Liệu</a>
                    <a href="#huong-dan-tin-tuc" class="hover:vp-text-ruby vp-transition vp-py-2">Tin Tức</a>
                </nav>

                <!-- Action Buttons: Giỏ Tài Nguyên + Gửi Yêu Cầu -->
                <div class="vp-flex vp-items-center vp-gap-2.5">
                    <button type="button" id="open-cart-drawer-btn" aria-label="Mở giỏ tài nguyên"
                        class="vp-relative vp-px-3.5 vp-py-2.5 vp-rounded-xl vp-border vp-border-slate-200 vp-bg-slate-50 hover:vp-border-ruby hover:vp-bg-ruby-light vp-text-slateDark hover:vp-text-ruby vp-font-bold vp-text-xs sm:vp-text-sm vp-transition vp-flex vp-items-center vp-gap-2">
                        <i class="fa-solid fa-box-archive vp-text-ruby"></i>
                        <span class="vp-hidden 2xl:inline">Giỏ Tài Nguyên</span>
                        <span id="cart-count-badge" class="vp-inline-flex vp-items-center vp-justify-center vp-min-w-[20px] vp-h-5 vp-px-1.5 vp-rounded-full vp-bg-slateDark vp-text-white vp-font-mono vp-text-[11px] vp-font-bold">
                            0
                        </span>
                    </button>

                    <a href="#gui-yeu-cau"
                        class="vp-hidden sm:vp-inline-flex vp-items-center vp-gap-2 vp-px-4 vp-py-2.5 vp-rounded-xl vp-bg-gradient-to-r vp-from-ruby vp-to-ruby-dark hover:vp-brightness-110 vp-text-white vp-font-heading vp-font-bold vp-text-xs sm:vp-text-sm vp-shadow-ruby-soft vp-transition">
                        <i class="fa-solid fa-paper-plane vp-text-xs"></i>
                        <span>Gửi Yêu Cầu</span>
                    </a>

                    <div data-toggle="site-user-area">[USER_BUTTON]</div>

                    <!-- Mobile Menu Toggle -->
                    <button type="button" id="mobile-nav-toggle" aria-label="Mở menu điều hướng" class="xl:vp-hidden vp-p-2.5 vp-rounded-xl vp-text-slate-700 hover:vp-bg-slate-100">
                        <i class="fa-solid fa-bars vp-text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-nav-drawer" class="vp-hidden xl:vp-hidden vp-bg-white vp-border-t vp-border-slate-100 vp-px-4 vp-pt-3 vp-pb-6 vp-shadow-2xl">
            <div class="vp-flex vp-flex-col vp-space-y-1 vp-text-sm vp-font-bold vp-text-slate-700">
                <a href="#thiet-ke-web-nukeviet" class="mobile-link vp-px-3.5 vp-py-2.5 vp-rounded-xl hover:vp-bg-ruby-light hover:vp-text-ruby">1. Thiết kế Web</a>
                <a href="#kho-tai-nguyen" onclick="switchResourceCategory('theme')" class="mobile-link vp-px-3.5 vp-py-2.5 vp-rounded-xl hover:vp-bg-ruby-light hover:vp-text-ruby">2. Kho Giao Diện (Themes)</a>
                <a href="#kho-tai-nguyen" onclick="switchResourceCategory('module')" class="mobile-link vp-px-3.5 vp-py-2.5 vp-rounded-xl hover:vp-bg-ruby-light hover:vp-text-ruby">3. Modules & Blocks</a>
                <a href="#web-dung-san" class="mobile-link vp-px-3.5 vp-py-2.5 vp-rounded-xl hover:vp-bg-ruby-light hover:vp-text-ruby">4. Web Dựng Sẵn</a>
                <a href="#huong-dan-tin-tuc" class="mobile-link vp-px-3.5 vp-py-2.5 vp-rounded-xl hover:vp-bg-ruby-light hover:vp-text-ruby">5. Hướng Dẫn & Tài Liệu</a>
                <a href="#huong-dan-tin-tuc" class="mobile-link vp-px-3.5 vp-py-2.5 vp-rounded-xl hover:vp-bg-ruby-light hover:vp-text-ruby">6. Tin Tức</a>
            </div>
            <div class="vp-mt-4 vp-pt-4 vp-border-t vp-border-slate-100 vp-grid vp-grid-cols-2 vp-gap-2.5">
                <a href="{$LOGINURL}" class="vp-py-2.5 vp-rounded-xl vp-border vp-border-slate-300 vp-text-slateDark vp-font-bold vp-text-xs vp-text-center">Đăng nhập tải source</a>
                <a href="#gui-yeu-cau" class="mobile-link vp-py-2.5 vp-rounded-xl vp-bg-ruby vp-text-white vp-font-bold vp-text-xs vp-text-center">Gửi Yêu Cầu</a>
            </div>
        </div>
    </header>
    <main>

    <!-- ==================== 2. HERO SECTION HIỆN ĐẠI & TÌM KIẾM HỆ SINH THÁI ==================== -->
    <section class="nukeviet-hero-bg vp-relative vp-py-14 lg:py-22 vp-text-white vp-overflow-hidden">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8 vp-relative vp-z-10">
            <div class="vp-grid lg:vp-grid-cols-12 vp-gap-12 vp-items-center">

                <!-- Left: NukeViet Ecosystem Pitch & Smart Search Bar -->
                <div class="lg:vp-col-span-7 vp-space-y-6">
                    <div class="vp-inline-flex vp-items-center vp-gap-2 vp-px-3.5 vp-py-1.5 vp-rounded-full vp-bg-white/10 vp-backdrop-blur-md vp-border vp-border-white/15 vp-text-xs vp-font-extrabold vp-tracking-wider vp-text-amber-300 vp-uppercase">
                        <i class="fa-solid fa-cubes vp-text-ruby-bright"></i>
                        <span>Tài nguyên & giải pháp mã nguồn mở VinCMS</span>
                    </div>

                    <h1 class="vp-font-heading vp-text-3xl sm:vp-text-5xl vp-font-extrabold vp-leading-[1.15] vp-tracking-tight">
                        Hệ Sinh Thái <span class="vp-text-transparent vp-bg-clip-text vp-bg-gradient-to-r vp-from-red-400 vp-via-rose-400 vp-to-amber-300">VinCMS</span>: Modules, Themes & Thiết Kế Web Chuẩn SEO
                    </h1>

                    <p class="vp-text-slate-300 vp-text-base sm:vp-text-lg vp-leading-relaxed vp-max-w-2xl">
                        <strong>VinCMS</strong> là CMS mã nguồn mở phát triển từ <strong>NukeViet 5</strong>. Tại đây có <strong>module, block, giao diện mẫu</strong>, tài liệu hướng dẫn lập trình và dịch vụ thiết kế website.
                    </p>

                    <!-- Smart Ecosystem Search Box + Version Quick Filter -->
                    <div class="vp-bg-white/10 vp-backdrop-blur-md vp-border vp-border-white/20 vp-p-4 vp-rounded-3xl vp-space-y-3.5 vp-shadow-2xl">
                        <form id="ecosystem-search-form" class="vp-flex vp-flex-col sm:vp-flex-row vp-gap-2.5">
                            <div class="vp-flex-1 vp-relative">
                                <i class="fa-solid fa-magnifying-glass vp-text-slate-400 vp-absolute vp-left-4 vp-top-3.5 vp-text-sm"></i>
                                <input type="text" id="ecosystem-search-input"
                                    placeholder="Tìm Module bất động sản, Block tin tức, Theme trường học, VNPay..."
                                    class="vp-w-full vp-rounded-2xl vp-bg-white vp-text-slateDark vp-pl-10 vp-pr-4 vp-py-3 vp-text-xs sm:vp-text-sm vp-font-semibold placeholder:vp-text-slate-400 focus:vp-outline-none focus:vp-ring-2 focus:vp-ring-ruby">
                            </div>
                            <button type="submit"
                                class="vp-px-6 vp-py-3 vp-rounded-2xl vp-bg-gradient-to-r vp-from-ruby vp-to-ruby-dark hover:vp-brightness-110 vp-text-white vp-font-heading vp-font-extrabold vp-text-xs sm:vp-text-sm vp-shadow-ruby-soft vp-transition vp-shrink-0 vp-flex vp-items-center vp-justify-center vp-gap-2">
                                <i class="fa-solid fa-bolt"></i>
                                <span>Tìm Tài Nguyên</span>
                            </button>
                        </form>

                        <!-- Quick Version Filter & Popular Tags -->
                        <div class="vp-flex vp-flex-wrap vp-items-center vp-justify-between vp-gap-2 vp-pt-1 vp-text-xs">
                            <div class="vp-flex vp-flex-wrap vp-items-center vp-gap-1.5">
                                <span class="vp-text-slate-400 vp-font-semibold vp-mr-1">Phiên bản:</span>
                                <button type="button" data-ver="all" class="hero-ver-btn ver-chip-active vp-px-2.5 vp-py-1 vp-rounded-lg vp-border vp-border-white/20 vp-font-mono vp-text-[11px] vp-font-bold vp-transition">Tất cả</button>
                                <button type="button" data-ver="NV 4.5" class="hero-ver-btn vp-bg-white/5 hover:vp-bg-white/15 vp-px-2.5 vp-py-1 vp-rounded-lg vp-border vp-border-white/20 vp-font-mono vp-text-[11px] vp-font-bold vp-transition">NukeViet 4.5</button>
                                <button type="button" data-ver="NV 5.0" class="hero-ver-btn vp-bg-white/5 hover:vp-bg-white/15 vp-px-2.5 vp-py-1 vp-rounded-lg vp-border vp-border-white/20 vp-font-mono vp-text-[11px] vp-font-bold vp-transition">NukeViet 5.0</button>
                            </div>
                            <div class="vp-flex vp-flex-wrap vp-items-center vp-gap-1.5 vp-text-[11px] vp-text-slate-300">
                                <span class="vp-text-slate-400">Gợi ý:</span>
                                <button type="button" onclick="quickSearchKeyword('Bất động sản')" class="vp-underline hover:vp-text-amber-300">Bất động sản</button>
                                <span>•</span>
                                <button type="button" onclick="quickSearchKeyword('VNPay')" class="vp-underline hover:vp-text-amber-300">Cổng VNPay</button>
                                <span>•</span>
                                <button type="button" onclick="quickSearchKeyword('Bootstrap 5')" class="vp-underline hover:vp-text-amber-300">Theme Bootstrap 5</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Ecosystem Metrics & Architecture Showcase -->
                <div class="lg:vp-col-span-5">
                    <div class="vp-rounded-3xl vp-bg-slateDark-card/90 vp-backdrop-blur-md vp-border vp-border-slate-700/80 vp-p-6 sm:vp-p-7 vp-shadow-2xl vp-space-y-5">
                        <div class="vp-flex vp-items-center vp-justify-between vp-pb-4 vp-border-b vp-border-slate-700/80">
                            <div class="vp-flex vp-items-center vp-gap-2.5">
                                <div class="vp-w-10 vp-h-10 vp-rounded-xl vp-bg-ruby/20 vp-border vp-border-ruby/40 vp-text-ruby-bright vp-flex vp-items-center vp-justify-center vp-text-lg">
                                    <i class="fa-solid fa-server"></i>
                                </div>
                                <div>
                                    <h2 class="vp-font-heading vp-font-extrabold vp-text-base vp-text-white">VinCMS Open-Source Hub</h2>
                                    <p class="vp-font-mono vp-text-[11px] vp-text-emerald-400">Mã nguồn mở • GNU/GPL</p>
                                </div>
                            </div>
                            <span class="vp-px-2.5 vp-py-1 vp-rounded-lg vp-bg-amber-400/15 vp-text-amber-300 vp-font-mono vp-text-[11px] vp-font-bold">v1.0</span>
                        </div>

                        <!-- 4 Ecosystem Metrics -->
                        <div class="vp-grid vp-grid-cols-2 vp-gap-3.5">
                            {* Số liệu trên trang: chỉ ghi số đo hoặc chứng minh được *}
                            <div class="vp-p-4 vp-rounded-2xl vp-bg-slateDark/80 vp-border vp-border-slate-700/60">
                                <div class="vp-font-mono vp-text-2xl vp-font-extrabold vp-text-white">97</div>
                                <div class="vp-text-xs vp-font-semibold vp-text-slate-300 vp-mt-0.5">PageSpeed di động</div>
                                <div class="vp-text-[11px] vp-text-slate-400 vp-mt-1">Đo trên vincms.com, 12/2026</div>
                            </div>
                            <div class="vp-p-4 vp-rounded-2xl vp-bg-slateDark/80 vp-border vp-border-slate-700/60">
                                <div class="vp-font-mono vp-text-2xl vp-font-extrabold vp-text-amber-400">100</div>
                                <div class="vp-text-xs vp-font-semibold vp-text-slate-300 vp-mt-0.5">Tiếp cận & SEO</div>
                                <div class="vp-text-[11px] vp-text-slate-400 vp-mt-1">Theo PageSpeed Insights</div>
                            </div>
                            <div class="vp-p-4 vp-rounded-2xl vp-bg-slateDark/80 vp-border vp-border-slate-700/60">
                                <div class="vp-font-mono vp-text-2xl vp-font-extrabold vp-text-emerald-400">8.2+</div>
                                <div class="vp-text-xs vp-font-semibold vp-text-slate-300 vp-mt-0.5">PHP</div>
                                <div class="vp-text-[11px] vp-text-slate-400 vp-mt-1">MySQL hoặc MariaDB</div>
                            </div>
                            <div class="vp-p-4 vp-rounded-2xl vp-bg-slateDark/80 vp-border vp-border-slate-700/60">
                                <div class="vp-font-mono vp-text-2xl vp-font-extrabold vp-text-rose-400">GPL</div>
                                <div class="vp-text-xs vp-font-semibold vp-text-slate-300 vp-mt-0.5">Mã nguồn mở</div>
                                <div class="vp-text-[11px] vp-text-slate-400 vp-mt-1">Phiên bản 2 trở lên</div>
                            </div>
                        </div>

                        <!-- Key Advantage Highlight -->
                        <div class="vp-p-4 vp-rounded-2xl vp-bg-gradient-to-r vp-from-ruby/20 vp-to-slateDark vp-border vp-border-ruby/30 vp-flex vp-items-center vp-justify-between vp-gap-3">
                            <div class="vp-text-xs vp-space-y-1">
                                <div class="vp-font-heading vp-font-bold vp-text-white">Nâng cấp NukeViet 4.x lên NukeViet 5.0</div>
                                <p class="vp-text-slate-300 vp-text-[11px]">Chuyển dữ liệu, giữ đường dẫn SEO và làm mới giao diện.</p>
                            </div>
                            <a href="#thiet-ke-web-nukeviet" class="vp-px-3.5 vp-py-2 vp-rounded-xl vp-bg-white vp-text-slateDark vp-font-heading vp-font-extrabold vp-text-xs vp-shrink-0 hover:vp-bg-amber-400 vp-transition">
                                Xem gói
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== 3. KHO TÀI NGUYÊN NUKEVIET (MODULES, BLOCKS, THEMES) ==================== -->
    <section id="kho-tai-nguyen" class="vp-py-16 lg:vp-py-24 vp-bg-white vp-border-b vp-border-slate-200/80">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <!-- Header -->
            <div class="vp-flex vp-flex-col lg:vp-flex-row lg:vp-items-end vp-justify-between vp-mb-10 vp-gap-6">
                <div>
                    <span class="vp-inline-flex vp-items-center vp-gap-1.5 vp-px-3 vp-py-1 vp-rounded-full vp-bg-ruby-light vp-text-ruby vp-text-xs vp-font-extrabold vp-uppercase vp-tracking-wider vp-mb-2.5">
                        <i class="fa-solid fa-puzzle-piece"></i> Kho Tài Nguyên Mã Nguồn Mở
                    </span>
                    <h2 class="vp-font-heading vp-text-2xl sm:vp-text-4xl vp-font-extrabold vp-text-slateDark">
                        Modules Chức Năng, Blocks Tiện Ích & Giao Diện (Themes)
                    </h2>
                    <p class="vp-text-slate-600 vp-mt-2 vp-text-sm sm:vp-text-base vp-max-w-2xl">
                        Toàn bộ tài nguyên được kiểm duyệt mã nguồn sạch, đóng gói chuẩn trình cài đặt tự động của NukeViet (không cần can thiệp lõi hệ thống).
                    </p>
                </div>

                <!-- Interactive Category Tabs -->
                <div class="vp-flex vp-flex-wrap vp-gap-2 vp-bg-surface vp-p-1.5 vp-rounded-2xl vp-border vp-border-slate-200 vp-self-start lg:vp-self-end">
                    <button type="button" data-res-cat="all" class="res-tab-btn tab-pill-active vp-px-4 vp-py-2.5 vp-rounded-xl vp-border vp-border-transparent vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                        Tất cả (12)
                    </button>
                    <button type="button" data-res-cat="module" class="res-tab-btn vp-text-slate-700 hover:vp-text-ruby vp-px-4 vp-py-2.5 vp-rounded-xl vp-border vp-border-transparent vp-text-xs sm:vp-text-sm vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5">
                        <i class="fa-solid fa-cubes vp-text-xs"></i> Modules (6)
                    </button>
                    <button type="button" data-res-cat="block" class="res-tab-btn vp-text-slate-700 hover:vp-text-ruby vp-px-4 vp-py-2.5 vp-rounded-xl vp-border vp-border-transparent vp-text-xs sm:vp-text-sm vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5">
                        <i class="fa-solid fa-table-cells-large vp-text-xs"></i> Blocks (3)
                    </button>
                    <button type="button" data-res-cat="theme" class="res-tab-btn vp-text-slate-700 hover:vp-text-ruby vp-px-4 vp-py-2.5 vp-rounded-xl vp-border vp-border-transparent vp-text-xs sm:vp-text-sm vp-font-bold vp-transition vp-flex vp-items-center vp-gap-1.5">
                        <i class="fa-solid fa-palette vp-text-xs"></i> Themes Bootstrap 5 (3)
                    </button>
                </div>
            </div>

            <!-- Active Filter Status Bar -->
            <div id="resource-filter-status" class="vp-hidden vp-mb-6 vp-px-4 vp-py-3 vp-rounded-2xl vp-bg-amber-50 vp-border vp-border-amber-200 vp-flex vp-items-center vp-justify-between vp-text-xs sm:vp-text-sm">
                <span id="resource-filter-text" class="vp-font-semibold vp-text-amber-900">Đang lọc tài nguyên...</span>
                <button type="button" onclick="resetResourceFilters()" class="vp-text-ruby vp-font-bold hover:vp-underline">Xóa bộ lọc</button>
            </div>

            <!-- Resources Grid -->
            <div id="resources-grid" class="vp-grid sm:vp-grid-cols-2 lg:vp-grid-cols-3 vp-gap-6">
                <!-- Populated dynamically via JS -->
            </div>
        </div>
    </section>

    <!-- ==================== 4. KHO WEBSITE DỰNG SẴN (ĐÓNG GÓI SOURCE + DATA MẪU) ==================== -->
    <section id="web-dung-san" class="vp-py-16 lg:vp-py-24 vp-bg-surface vp-border-b vp-border-slate-200/80">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <div class="vp-text-center vp-max-w-3xl vp-mx-auto vp-mb-10">
                <span class="vp-inline-flex vp-items-center vp-gap-1.5 vp-px-3.5 vp-py-1 vp-rounded-full vp-bg-amber-100 vp-text-amber-900 vp-text-xs vp-font-extrabold vp-uppercase vp-tracking-wider vp-mb-3">
                    <i class="fa-solid fa-rocket"></i> Triển Khai Nhanh 24 Giờ
                </span>
                <h2 class="vp-font-heading vp-text-2xl sm:vp-text-4xl vp-font-extrabold vp-text-slateDark">
                    Kho Website NukeViet Dựng Sẵn (Full Source + Data Mẫu)
                </h2>
                <p class="vp-text-slate-600 vp-mt-3 vp-text-sm sm:vp-text-base">
                    Các bộ website hoàn chỉnh đã cài sẵn đầy đủ Modules, Blocks, giao diện chuẩn SEO và dữ liệu mẫu minh họa. Hỗ trợ xem thử trực tiếp trên Desktop và Mobile trước khi chọn triển khai.
                </p>
            </div>

            <!-- Industry Filter Pills -->
            <div class="vp-flex vp-flex-wrap vp-justify-center vp-gap-2.5 vp-mb-10">
                <button type="button" data-site-ind="all" class="site-ind-btn tab-pill-active vp-px-4 vp-py-2.5 vp-rounded-full vp-border vp-border-slate-300 vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                    Tất cả ngành nghề (6)
                </button>
                <button type="button" data-site-ind="news" class="site-ind-btn vp-bg-white vp-text-slate-700 hover:vp-border-ruby vp-px-4 vp-py-2.5 vp-rounded-full vp-border vp-border-slate-300 vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                    Cổng thông tin - Tin tức
                </button>
                <button type="button" data-site-ind="edu" class="site-ind-btn vp-bg-white vp-text-slate-700 hover:vp-border-ruby vp-px-4 vp-py-2.5 vp-rounded-full vp-border vp-border-slate-300 vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                    Trường học - Giáo dục
                </button>
                <button type="button" data-site-ind="corp" class="site-ind-btn vp-bg-white vp-text-slate-700 hover:vp-border-ruby vp-px-4 vp-py-2.5 vp-rounded-full vp-border vp-border-slate-300 vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                    Doanh nghiệp - BĐS
                </button>
                <button type="button" data-site-ind="shop" class="site-ind-btn vp-bg-white vp-text-slate-700 hover:vp-border-ruby vp-px-4 vp-py-2.5 vp-rounded-full vp-border vp-border-slate-300 vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                    Bán hàng - TMĐT
                </button>
                <button type="button" data-site-ind="gov" class="site-ind-btn vp-bg-white vp-text-slate-700 hover:vp-border-ruby vp-px-4 vp-py-2.5 vp-rounded-full vp-border vp-border-slate-300 vp-text-xs sm:vp-text-sm vp-font-bold vp-transition">
                    Cơ quan - Đoàn thể
                </button>
            </div>

            <!-- Ready Websites Grid -->
            <div id="ready-websites-grid" class="vp-grid sm:vp-grid-cols-2 lg:vp-grid-cols-3 vp-gap-7">
                <!-- Populated dynamically via JS -->
            </div>
        </div>
    </section>

    <!-- ==================== 5. DỊCH VỤ THIẾT KẾ WEBSITE & LẬP TRÌNH MODULE NUKEVIET ==================== -->
    <section id="thiet-ke-web-nukeviet" class="vp-py-16 lg:vp-py-24 vp-bg-white vp-border-b vp-border-slate-200/80">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <div class="vp-text-center vp-max-w-3xl vp-mx-auto vp-mb-14">
                <span class="vp-inline-flex vp-items-center vp-gap-1.5 vp-px-3.5 vp-py-1 vp-rounded-full vp-bg-ruby-light vp-text-ruby vp-text-xs vp-font-extrabold vp-uppercase vp-tracking-wider vp-mb-3">
                    <i class="fa-solid fa-laptop-code"></i> Dịch Vụ Kỹ Thuật Chuyên Sâu
                </span>
                <h2 class="vp-font-heading vp-text-2xl sm:vp-text-4xl vp-font-extrabold vp-text-slateDark">
                    Thiết Kế Website & Lập Trình Module NukeViet Theo Yêu Cầu
                </h2>
                <p class="vp-text-slate-600 vp-mt-3 vp-text-sm sm:vp-text-base">
                    Phát triển giải pháp độc quyền trên nền tảng lõi NukeViet, tối ưu Core Web Vitals, chuẩn bảo mật và bàn giao toàn bộ mã nguồn sạch 100%.
                </p>
            </div>

            <div class="vp-grid lg:vp-grid-cols-3 vp-gap-8 vp-items-stretch">
                <!-- Package 1: Thiết kế Web chuẩn giao diện mẫu -->
                <div class="vp-rounded-3xl vp-bg-surface vp-border vp-border-slate-200/90 vp-p-7 sm:vp-p-8 vp-shadow-card-clean hover:vp-shadow-portal vp-transition vp-flex vp-flex-col vp-justify-between">
                    <div>
                        <div class="vp-flex vp-items-center vp-justify-between vp-mb-3">
                            <span class="vp-font-mono vp-text-xs vp-font-bold vp-text-slate-500">GÓI TRIỂN KHAI NHANH</span>
                            <span class="vp-px-3 vp-py-1 vp-rounded-full vp-bg-slate-200/70 vp-text-slateDark vp-text-xs vp-font-bold">24h – 48h</span>
                        </div>
                        <h3 class="vp-font-heading vp-text-2xl vp-font-extrabold vp-text-slateDark">Website NukeViet Dựng Sẵn</h3>
                        <p class="vp-text-xs vp-text-slate-500 vp-mt-1.5 vp-leading-relaxed">
                            Chọn giao diện từ kho Web Dựng Sẵn, tùy biến màu sắc, logo, cấu hình chuẩn SEO và hướng dẫn quản trị chi tiết.
                        </p>

                        <div class="vp-my-6 vp-pb-6 vp-border-b vp-border-slate-200">
                            <div class="vp-text-xs vp-text-slate-500 vp-font-semibold">Chi phí trọn gói từ</div>
                            <div class="vp-font-mono vp-text-3xl sm:vp-text-4xl vp-font-extrabold vp-text-slateDark vp-mt-1">3.900.000đ</div>
                            <div class="vp-text-xs vp-text-emerald-700 vp-font-bold vp-mt-1.5"><i class="fa-solid fa-check vp-mr-1"></i>Bàn giao Full Source Code & Bảo hành trọn đời</div>
                        </div>

                        <ul class="vp-space-y-3 vp-text-sm vp-text-slate-700">
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-emerald-600 vp-mt-1"></i><span>Cài đặt lõi <strong>NukeViet 4.5 hoặc 5.0</strong> mới nhất</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-emerald-600 vp-mt-1"></i><span>Tích hợp sẵn các Modules & Blocks theo mẫu chọn</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-emerald-600 vp-mt-1"></i><span>Tối ưu hiển thị Responsive trên Mobile & Tablet</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-emerald-600 vp-mt-1"></i><span>Tặng chứng chỉ SSL miễn phí & cấu hình Sitemap SEO</span></li>
                        </ul>
                    </div>

                    <button type="button" onclick="addCartItem('pkg-nv-ready', 'Gói Website NukeViet Dựng Sẵn (Trọn gói)', 3900000, 'Trọn gói')"
                        class="vp-mt-8 vp-w-full vp-py-3.5 vp-rounded-xl vp-border-2 vp-border-slateDark vp-text-slateDark hover:vp-bg-slateDark hover:vp-text-white vp-font-heading vp-font-bold vp-text-sm vp-transition">
                        Thêm Vào Giỏ Báo Giá
                    </button>
                </div>

                <!-- Package 2: Thiết kế UI/UX Độc Quyền (Featured) -->
                <div class="vp-rounded-3xl vp-bg-white vp-border-2 vp-border-ruby vp-p-7 sm:vp-p-8 vp-shadow-portal vp-relative vp-flex vp-flex-col vp-justify-between">
                    <div class="vp-absolute -vp-top-3.5 vp-left-1/2 -vp-translate-x-1/2 vp-bg-gradient-to-r vp-from-ruby vp-to-ruby-dark vp-text-white vp-text-xs vp-font-extrabold vp-uppercase vp-px-4 vp-py-1 vp-rounded-full vp-shadow-md vp-tracking-wider vp-whitespace-nowrap">
                        Khuyên Dùng • Độc Quyền UI/UX
                    </div>

                    <div>
                        <div class="vp-flex vp-items-center vp-justify-between vp-mb-3">
                            <span class="vp-font-mono vp-text-xs vp-font-bold vp-text-ruby">GÓI DOANH NGHIỆP & CỔNG TT</span>
                            <span class="vp-px-3 vp-py-1 vp-rounded-full vp-bg-ruby-light vp-text-ruby vp-text-xs vp-font-bold">Thiết kế riêng</span>
                        </div>
                        <h3 class="vp-font-heading vp-text-2xl vp-font-extrabold vp-text-slateDark">Thiết Kế Web NukeViet Độc Quyền</h3>
                        <p class="vp-text-xs vp-text-slate-500 vp-mt-1.5 vp-leading-relaxed">
                            Thiết kế giao diện Theme Bootstrap 5 độc quyền theo bộ nhận diện thương hiệu, tối ưu tốc độ tải trang.
                        </p>

                        <div class="vp-my-6 vp-pb-6 vp-border-b vp-border-slate-100">
                            <div class="vp-text-xs vp-text-slate-500 vp-font-semibold">Chi phí trọn gói từ</div>
                            <div class="vp-flex vp-items-baseline vp-gap-2.5 vp-mt-1">
                                <span class="vp-font-mono vp-text-3xl sm:vp-text-4xl vp-font-extrabold vp-text-ruby">8.500.000đ</span>
                                <span class="vp-text-xs vp-line-through vp-text-slate-500">11.000.000đ</span>
                            </div>
                            <div class="vp-text-xs vp-text-amber-700 vp-font-bold vp-mt-1.5"><i class="fa-solid fa-gift vp-mr-1"></i>Tặng Tên miền .COM + Cloud Hosting NVMe 1 năm</div>
                        </div>

                        <ul class="vp-space-y-3 vp-text-sm vp-text-slate-700">
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-ruby vp-mt-1"></i><span>Thiết kế UI/UX độc quyền theo chuẩn nhận diện thương hiệu</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-ruby vp-mt-1"></i><span>Lập trình bộ <strong>Blocks & Modules tùy biến</strong> theo nghiệp vụ</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-ruby vp-mt-1"></i><span>Đa ngôn ngữ Việt - Anh - Nhật, chuẩn SEO Google Schema</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-ruby vp-mt-1"></i><span>Bàn giao toàn bộ mã nguồn sạch & <strong>Bảo hành trọn đời</strong></span></li>
                        </ul>
                    </div>

                    <button type="button" onclick="addCartItem('pkg-nv-custom', 'Thiết Kế Website NukeViet Độc Quyền UI/UX', 8500000, 'Trọn gói')"
                        class="vp-mt-8 vp-w-full vp-py-4 vp-rounded-xl vp-bg-gradient-to-r vp-from-ruby vp-to-ruby-dark hover:vp-brightness-110 vp-text-white vp-font-heading vp-font-extrabold vp-text-sm vp-shadow-ruby-soft vp-transition">
                        Chọn Gói Thiết Kế Độc Quyền
                    </button>
                </div>

                <!-- Package 3: Lập trình Module riêng & Nâng cấp NV4 -> NV5 -->
                <div class="vp-rounded-3xl vp-bg-slateDark vp-text-white vp-border vp-border-slate-800 vp-p-7 sm:vp-p-8 vp-shadow-card-clean hover:vp-shadow-portal vp-transition vp-flex vp-flex-col vp-justify-between">
                    <div>
                        <div class="vp-flex vp-items-center vp-justify-between vp-mb-3">
                            <span class="vp-font-mono vp-text-xs vp-font-bold vp-text-amber-400">CUSTOM DEV & MIGRATION</span>
                            <span class="vp-px-3 vp-py-1 vp-rounded-full vp-bg-white/10 vp-text-amber-300 vp-text-xs vp-font-bold">Lập trình lõi</span>
                        </div>
                        <h3 class="vp-font-heading vp-text-2xl vp-font-extrabold vp-text-white">Lập Trình Module & Nâng Cấp NV5</h3>
                        <p class="vp-text-xs vp-text-slate-400 vp-mt-1.5 vp-leading-relaxed">
                            Viết module chức năng riêng theo quy trình doanh nghiệp, tích hợp API thanh toán/ERP hoặc nâng cấp NukeViet 4 lên 5.
                        </p>

                        <div class="vp-my-6 vp-pb-6 vp-border-b vp-border-white/10">
                            <div class="vp-text-xs vp-text-slate-400 vp-font-semibold">Chi phí thực hiện</div>
                            <div class="vp-font-mono vp-text-3xl sm:vp-text-4xl vp-font-extrabold vp-text-amber-400 vp-mt-1">Từ 2.500.000đ</div>
                            <div class="vp-text-xs vp-text-emerald-400 vp-font-bold vp-mt-1.5"><i class="fa-solid fa-shield-halved vp-mr-1"></i>Giữ nguyên 100% dữ liệu & Link SEO cũ</div>
                        </div>

                        <ul class="vp-space-y-3 vp-text-sm vp-text-slate-200">
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-amber-400 vp-mt-1"></i><span>Lập trình Module chuyên biệt chuẩn kiến trúc NukeViet</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-amber-400 vp-mt-1"></i><span>Nâng cấp phiên bản <strong>NukeViet 3.x / 4.x lên NukeViet 5.0</strong></span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-amber-400 vp-mt-1"></i><span>Tích hợp cổng thanh toán VNPay, MoMo, VietQR, Hóa đơn ĐT</span></li>
                            <li class="vp-flex vp-items-start vp-gap-2.5"><i class="fa-solid fa-circle-check vp-text-amber-400 vp-mt-1"></i><span>Rà soát lỗ hổng bảo mật, diệt mã độc & tối ưu VPS Nginx</span></li>
                        </ul>
                    </div>

                    <a href="#gui-yeu-cau"
                        class="vp-mt-8 vp-w-full vp-py-3.5 vp-rounded-xl vp-bg-white hover:vp-bg-amber-400 vp-text-slateDark vp-font-heading vp-font-extrabold vp-text-sm vp-text-center vp-transition">
                        Gửi Yêu Cầu Lập Trình Riêng
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 6. TRUNG TÂM HƯỚNG DẪN LẬP TRÌNH NUKEVIET & TIN TỨC (2 CỘT) ==================== -->
    <section id="huong-dan-tin-tuc" class="vp-py-16 lg:vp-py-24 vp-bg-surface vp-border-b vp-border-slate-200/80">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <div class="vp-text-center vp-max-w-3xl vp-mx-auto vp-mb-14">
                <span class="vp-inline-flex vp-items-center vp-gap-1.5 vp-px-3.5 vp-py-1 vp-rounded-full vp-bg-slate-200/80 vp-text-slateDark vp-text-xs vp-font-extrabold vp-uppercase vp-tracking-wider vp-mb-3">
                    <i class="fa-solid fa-book-open-reader vp-text-ruby"></i> Tri Thức & Cộng Đồng NukeViet
                </span>
                <h2 class="vp-font-heading vp-text-2xl sm:vp-text-4xl vp-font-extrabold vp-text-slateDark">
                    Hướng Dẫn Lập Trình NukeViet & Tin Tức Công Nghệ
                </h2>
                <p class="vp-text-slate-600 vp-mt-3 vp-text-sm sm:vp-text-base">
                    Chia sẻ tài liệu kỹ thuật thực chiến dành cho lập trình viên, quản trị viên website NukeViet và cập nhật các bản phát hành mới nhất.
                </p>
            </div>

            <!-- 2-Column Layout: Left = Technical Tutorials, Right = NukeViet Community News -->
            <div class="vp-grid lg:vp-grid-cols-12 vp-gap-8">

                <!-- Left Column (7 cols): Hướng dẫn lập trình & Quản trị kỹ thuật NukeViet -->
                <div class="lg:vp-col-span-7 vp-space-y-5">
                    <div class="vp-flex vp-items-center vp-justify-between vp-border-b vp-border-slate-200 vp-pb-3">
                        <h3 class="vp-font-heading vp-font-extrabold vp-text-xl vp-text-slateDark vp-flex vp-items-center vp-gap-2.5">
                            <span class="vp-w-8 vp-h-8 vp-rounded-lg vp-bg-ruby vp-text-white vp-flex vp-items-center vp-justify-center vp-text-sm"><i class="fa-solid fa-terminal"></i></span>
                            <span>Tài Liệu Hướng Dẫn Lập Trình & Kỹ Thuật</span>
                        </h3>
                        <span class="vp-font-mono vp-text-xs vp-text-slate-500">Docs & Tutorials</span>
                    </div>

                    <div id="tutorials-list" class="vp-space-y-4">
                        <!-- Rendered via JS -->
                    </div>
                </div>

                <!-- Right Column (5 cols): Tin tức cộng đồng & Cập nhật NukeViet -->
                <div class="lg:vp-col-span-5 vp-space-y-5">
                    <div class="vp-flex vp-items-center vp-justify-between vp-border-b vp-border-slate-200 vp-pb-3">
                        <h3 class="vp-font-heading vp-font-extrabold vp-text-xl vp-text-slateDark vp-flex vp-items-center vp-gap-2.5">
                            <span class="vp-w-8 vp-h-8 vp-rounded-lg vp-bg-slateDark vp-text-amber-400 vp-flex vp-items-center vp-justify-center vp-text-sm"><i class="fa-solid fa-newspaper"></i></span>
                            <span>Tin Tức VinCMS</span>
                        </h3>
                        <span class="vp-font-mono vp-text-xs vp-text-ruby vp-font-bold">Mới nhất</span>
                    </div>

                    <div id="news-list" class="vp-space-y-4">
                        {if not empty($LANDING_NEWS)}
                        {foreach from=$LANDING_NEWS item=row}
                        <article class="vp-rounded-2xl vp-bg-white vp-border vp-border-slate-200/90 vp-p-5 vp-shadow-card-clean hover:vp-border-slateDark vp-transition">
                            <span class="vp-block vp-text-xs vp-text-slate-500 vp-mb-2">{$row.date}</span>
                            <h4 class="vp-font-heading vp-font-bold vp-text-base vp-text-slateDark"><a class="hover:vp-text-ruby vp-transition" href="{$row.link}">{$row.title}</a></h4>
                            <p class="vp-text-xs vp-text-slate-600 vp-mt-1.5 vp-leading-relaxed">{$row.hometext|strip_tags|truncate:140:'…'}</p>
                        </article>
                        {/foreach}
                        {else}
                        <p class="vp-text-sm vp-text-slate-500">Chưa có bài viết.</p>
                        {/if}
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== 7. FORM GỬI YÊU CẦU TƯ VẤN & HỖ TRỢ KỸ THUẬT ==================== -->
    <section id="gui-yeu-cau" class="vp-py-16 lg:vp-py-20 vp-bg-white">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <div class="vp-rounded-3xl vp-bg-gradient-to-br vp-from-slateDark vp-via-slateDark-card vp-to-ruby-dark vp-p-8 sm:vp-p-12 vp-text-white vp-shadow-2xl">
                <div class="vp-grid lg:vp-grid-cols-12 vp-gap-10 vp-items-center">
                    <div class="lg:vp-col-span-6 vp-space-y-5">
                        <span class="vp-inline-flex vp-items-center vp-gap-1.5 vp-px-3 vp-py-1 vp-rounded-full vp-bg-white/10 vp-text-amber-300 vp-text-xs vp-font-extrabold vp-uppercase">
                            <i class="fa-solid fa-code"></i> Đồng Hành Cùng Doanh Nghiệp & Lập Trình Viên
                        </span>
                        <h2 class="vp-font-heading vp-text-2xl sm:vp-text-4xl vp-font-extrabold vp-leading-tight">
                            Bạn Cần Lập Trình Module Riêng Hoặc Triển Khai Website NukeViet?
                        </h2>
                        <p class="vp-text-slate-300 vp-text-sm sm:vp-text-base vp-leading-relaxed">
                            Đội ngũ <strong>VinCMS</strong> sẵn sàng tư vấn kiến trúc cơ sở dữ liệu, tối ưu tốc độ tải trang và báo giá trọn gói trong 15 phút.
                        </p>

                        <div class="vp-grid sm:vp-grid-cols-2 vp-gap-4 vp-pt-2">
                            <div class="vp-p-4 vp-rounded-2xl vp-bg-white/5 vp-border vp-border-white/10">
                                <div class="vp-text-xs vp-text-slate-400">Hotline Kỹ Thuật 24/7</div>
                                <a href="tel:0904999955" class="vp-font-mono vp-font-extrabold vp-text-lg vp-text-amber-400 hover:vp-underline vp-mt-0.5 vp-block">0904999955</a>
                            </div>
                            <div class="vp-p-4 vp-rounded-2xl vp-bg-white/5 vp-border vp-border-white/10">
                                <div class="vp-text-xs vp-text-slate-400">Zalo Tư Vấn Source & Web</div>
                                <a href="https://zalo.me/0904999955" target="_blank" rel="noopener noreferrer" class="vp-font-mono vp-font-extrabold vp-text-lg vp-text-emerald-400 hover:vp-underline vp-mt-0.5 vp-block">0904999955</a>
                            </div>
                        </div>
                    </div>

                    <div class="lg:vp-col-span-6">
                        <div class="vp-bg-white vp-text-slate-800 vp-rounded-3xl vp-p-6 sm:vp-p-8 vp-shadow-2xl">
                            <h3 class="vp-font-heading vp-text-xl vp-font-extrabold vp-text-slateDark vp-mb-1">Gửi Yêu Cầu Thiết Kế / Lập Trình</h3>
                            <p class="vp-text-xs vp-text-slate-500 vp-mb-5">Nhận tư vấn giải pháp kỹ thuật và báo giá chi tiết qua Zalo / Email.</p>

                            <form id="custom-request-form" class="vp-space-y-4" action="{$CONTACTURL}" method="post" data-toggle="ajax-form" data-precheck="nv_precheck_form" novalidate{$CAPTCHA_ATTRS}>
                                <input type="hidden" name="checkss" value="{$CHECKSS}">
                                <div class="vp-grid sm:vp-grid-cols-2 vp-gap-3.5">
                                    <div>
                                        <label class="vp-block vp-text-xs vp-font-bold vp-text-slate-600 vp-uppercase vp-mb-1" for="req-name">Họ tên / Đơn vị *</label>
                                        <input type="text" id="req-name" name="fname" required data-valid placeholder="Nhập họ tên hoặc công ty..."
                                            class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-px-3.5 vp-py-2.5 vp-text-sm focus:vp-border-ruby focus:vp-outline-none">
                                    </div>
                                    <div>
                                        <label class="vp-block vp-text-xs vp-font-bold vp-text-slate-600 vp-uppercase vp-mb-1" for="req-phone">Số điện thoại / Zalo *</label>
                                        <input type="tel" id="req-phone" name="fphone" required data-valid placeholder="0909 xxx xxx"
                                            class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-px-3.5 vp-py-2.5 vp-text-sm vp-font-semibold focus:vp-border-ruby focus:vp-outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="vp-block vp-text-xs vp-font-bold vp-text-slate-600 vp-uppercase vp-mb-1" for="req-email">Email *</label>
                                    <input type="email" id="req-email" name="femail" required data-valid placeholder="ban@email.com" class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-px-3.5 vp-py-2.5 vp-text-sm focus:vp-border-ruby focus:vp-outline-none">
                                </div>
                                <div>
                                    <label class="vp-block vp-text-xs vp-font-bold vp-text-slate-600 vp-uppercase vp-mb-1" for="req-type">Loại dịch vụ quan tâm</label>
                                    <select id="req-type" name="ftitle" class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-px-3.5 vp-py-2.5 vp-text-sm vp-font-medium focus:vp-border-ruby focus:vp-outline-none">
                                        <option value="Thiết kế Website NukeViet trọn gói">Thiết kế Website NukeViet trọn gói</option>
                                        <option value="Mua Module / Block / Theme NukeViet">Mua Module / Block / Theme NukeViet</option>
                                        <option value="Triển khai Website Dựng Sẵn (Full Source + Data)">Triển khai Website Dựng Sẵn (Full Source + Data)</option>
                                        <option value="Lập trình Module chức năng riêng theo yêu cầu">Lập trình Module chức năng riêng theo yêu cầu</option>
                                        <option value="Nâng cấp NukeViet 4 lên 5 & Tối ưu bảo mật">Nâng cấp NukeViet 4 lên 5 & Tối ưu bảo mật</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="vp-block vp-text-xs vp-font-bold vp-text-slate-600 vp-uppercase vp-mb-1" for="req-detail">Nội dung yêu cầu chi tiết *</label>
                                    <textarea id="req-detail" name="fcon" rows="3" required data-valid placeholder="Mô tả chức năng cần làm, phiên bản NukeViet đang dùng hoặc tên mẫu giao diện bạn chọn..."
                                        class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-px-3.5 vp-py-2.5 vp-text-sm focus:vp-border-ruby focus:vp-outline-none"></textarea>
                                </div>
                                <button type="submit"
                                    class="vp-w-full vp-py-4 vp-rounded-xl vp-bg-gradient-to-r vp-from-ruby vp-to-ruby-dark hover:vp-brightness-110 vp-text-white vp-font-heading vp-font-extrabold vp-text-sm vp-uppercase vp-tracking-wide vp-shadow-ruby-soft vp-transition vp-flex vp-items-center vp-justify-center vp-gap-2">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Gửi Yêu Cầu Ngay</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </main>

    <!-- ==================== 8. FOOTER CHUYÊN NGHIỆP ==================== -->
    <footer class="vp-bg-slateDark-deep vp-text-slate-400 vp-pt-16 vp-pb-10 vp-border-t vp-border-white/10">
        <div class="vp-max-w-7xl vp-mx-auto vp-px-4 sm:vp-px-6 lg:vp-px-8">
            <div class="vp-grid sm:vp-grid-cols-2 lg:vp-grid-cols-4 vp-gap-10 vp-pb-12 vp-border-b vp-border-white/10">
                <!-- Col 1 -->
                <div class="vp-space-y-4">
                    <div class="vp-font-heading vp-font-extrabold vp-text-xl vp-text-white">VIN<span class="vp-text-ruby-bright">CMS</span></div>
                    <p class="vp-text-xs vp-leading-relaxed">CMS mã nguồn mở phát triển từ NukeViet 5: thiết kế website chuẩn SEO, module, block, giao diện và website dựng sẵn.</p>
                    <div class="vp-text-xs vp-space-y-1.5 vp-text-slate-300">
                        <div><i class="fa-solid fa-location-dot vp-text-ruby-bright vp-mr-2"></i>Hồ Chí Minh, Việt Nam</div>
                        <div><i class="fa-solid fa-globe vp-text-ruby-bright vp-mr-2"></i>https://vincms.com</div>
                        <div><i class="fa-solid fa-phone vp-text-ruby-bright vp-mr-2"></i>0904999955 • support@vincms.com</div>
                    </div>
                </div>

                <!-- Col 2 -->
                <div>
                    <h2 class="vp-font-heading vp-font-bold vp-text-white vp-text-xs vp-uppercase vp-tracking-wider vp-mb-4">Kho Tài Nguyên NukeViet</h2>
                    <ul class="vp-space-y-2.5 vp-text-xs">
                        <li><a href="#kho-tai-nguyen" onclick="switchResourceCategory('module')" class="hover:vp-text-white vp-transition">Modules chức năng NukeViet 4.5 / 5.0</a></li>
                        <li><a href="#kho-tai-nguyen" onclick="switchResourceCategory('block')" class="hover:vp-text-white vp-transition">Blocks giao diện & Tiện ích mở rộng</a></li>
                        <li><a href="#kho-tai-nguyen" onclick="switchResourceCategory('theme')" class="hover:vp-text-white vp-transition">Kho Giao diện (Themes) Bootstrap 5</a></li>
                        <li><a href="#web-dung-san" class="hover:vp-text-white vp-transition">Website NukeViet dựng sẵn (Full Source)</a></li>
                    </ul>
                </div>

                <!-- Col 3 -->
                <div>
                    <h2 class="vp-font-heading vp-font-bold vp-text-white vp-text-xs vp-uppercase vp-tracking-wider vp-mb-4">Dịch Vụ & Tài Liệu</h2>
                    <ul class="vp-space-y-2.5 vp-text-xs">
                        <li><a href="#thiet-ke-web-nukeviet" class="hover:vp-text-white vp-transition">Thiết kế Website NukeViet độc quyền</a></li>
                        <li><a href="#thiet-ke-web-nukeviet" class="hover:vp-text-white vp-transition">Nâng cấp NukeViet 4.x lên NukeViet 5.0</a></li>
                        <li><a href="#huong-dan-tin-tuc" class="hover:vp-text-white vp-transition">Hướng dẫn lập trình Module & Block</a></li>
                        <li><a href="#huong-dan-tin-tuc" class="hover:vp-text-white vp-transition">Tin tức VinCMS</a></li>
                    </ul>
                </div>

                <!-- Col 4 -->
                <div>
                    <h2 class="vp-font-heading vp-font-bold vp-text-white vp-text-xs vp-uppercase vp-tracking-wider vp-mb-4">Cam Kết Chất Lượng</h2>
                    <ul class="vp-space-y-2.5 vp-text-xs">
                        <li class="vp-flex vp-items-center vp-gap-2"><i class="fa-solid fa-check vp-text-emerald-400"></i> 100% Mã nguồn mở sạch, không mã hóa</li>
                        <li class="vp-flex vp-items-center vp-gap-2"><i class="fa-solid fa-check vp-text-emerald-400"></i> Cài đặt tự động chuẩn quy trình NukeViet</li>
                        <li class="vp-flex vp-items-center vp-gap-2"><i class="fa-solid fa-check vp-text-emerald-400"></i> Hỗ trợ cập nhật bản vá bảo mật miễn phí</li>
                        <li class="vp-flex vp-items-center vp-gap-2"><i class="fa-solid fa-check vp-text-emerald-400"></i> Bảo hành kỹ thuật website trọn đời</li>
                    </ul>
                </div>
            </div>

            <div class="vp-pt-8 vp-flex vp-flex-col sm:vp-flex-row vp-justify-between vp-items-center vp-gap-4 vp-text-xs">
                <div>[FOOTER_COPYRIGHT]</div>
            </div>
        </div>
    </footer>

    <!-- ==================== NGĂN KÉO GIỎ TÀI NGUYÊN & BÁO GIÁ (SLIDE-OVER DRAWER) ==================== -->
    <div id="cart-drawer-backdrop" class="vp-fixed vp-inset-0 vp-z-50 vp-hidden vp-bg-slateDark-deep/75 vp-backdrop-blur-sm vp-transition-opacity">
        <div class="vp-fixed vp-inset-y-0 vp-right-0 vp-max-w-md vp-w-full vp-bg-white vp-shadow-2xl vp-flex vp-flex-col vp-justify-between">
            <!-- Header -->
            <div class="vp-p-6 vp-bg-slateDark vp-text-white vp-flex vp-items-center vp-justify-between vp-border-b vp-border-slate-800">
                <div class="vp-flex vp-items-center vp-gap-3">
                    <div class="vp-w-10 vp-h-10 vp-rounded-xl vp-bg-ruby vp-flex vp-items-center vp-justify-center vp-text-white">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                    <div>
                        <h3 class="vp-font-heading vp-font-extrabold vp-text-lg">Giỏ Tài Nguyên & Báo Giá</h3>
                        <p class="vp-text-[11px] vp-text-slate-400">Modules, Blocks, Themes & Web Dựng Sẵn</p>
                    </div>
                </div>
                <button type="button" id="close-cart-drawer-btn" aria-label="Đóng giỏ tài nguyên" class="vp-w-9 vp-h-9 vp-rounded-full vp-bg-white/10 hover:vp-bg-white/20 vp-flex vp-items-center vp-justify-center vp-text-white vp-transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Cart Items List -->
            <div id="cart-items-container" class="vp-flex-1 vp-overflow-y-auto vp-p-6 vp-space-y-3">
                <!-- Populated dynamically -->
            </div>

            <!-- Cart Checkout Form -->
            <div class="vp-p-6 vp-bg-surface vp-border-t vp-border-slate-200 vp-space-y-4">
                <div class="vp-flex vp-items-center vp-justify-between">
                    <span class="vp-text-sm vp-font-bold vp-text-slate-600">Tổng dự toán thanh toán:</span>
                    <span id="cart-total-price" class="vp-font-mono vp-font-extrabold vp-text-2xl vp-text-ruby">0đ</span>
                </div>

                <form id="cart-checkout-form" class="vp-space-y-2.5" action="{$CONTACTURL}" method="post" data-toggle="ajax-form" data-precheck="nv_precheck_form" novalidate{$CAPTCHA_ATTRS}>
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <input type="hidden" name="ftitle" value="Báo giá giỏ tài nguyên">
                    <input type="hidden" name="fcon" id="cart-fcon" value="">
                    <input type="text" id="cart-user-name" name="fname" required data-valid aria-label="Họ tên" placeholder="Họ tên hoặc Tên đơn vị *"
                        class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-bg-white vp-px-3.5 vp-py-2.5 vp-text-sm focus:vp-border-ruby focus:vp-outline-none">
                    <input type="email" id="cart-user-email" name="femail" required data-valid aria-label="Email" placeholder="Email nhận source *" class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-bg-white vp-px-3.5 vp-py-2.5 vp-text-sm focus:vp-border-ruby focus:vp-outline-none">
                    <input type="tel" id="cart-user-contact" name="fphone" required data-valid aria-label="Số điện thoại" placeholder="Số điện thoại / Zalo *"
                        class="vp-w-full vp-rounded-xl vp-border vp-border-slate-300 vp-bg-white vp-px-3.5 vp-py-2.5 vp-text-sm vp-font-semibold focus:vp-border-ruby focus:vp-outline-none">
                    <button type="submit"
                        class="vp-w-full vp-py-3.5 vp-rounded-xl vp-bg-gradient-to-r vp-from-ruby vp-to-ruby-dark hover:vp-brightness-110 vp-text-white vp-font-heading vp-font-extrabold vp-text-sm vp-uppercase vp-tracking-wide vp-shadow-ruby-soft vp-transition">
                        Đăng Ký Nhận Source & Báo Giá
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CHI TIẾT KỸ THUẬT / DEMO LIVE / BÀI VIẾT ==================== -->
    <div id="portal-modal" class="vp-fixed vp-inset-0 vp-z-50 vp-hidden vp-items-center vp-justify-center vp-bg-slateDark-deep/80 vp-backdrop-blur-sm vp-p-3 sm:vp-p-5">
        <div class="vp-bg-white vp-rounded-3xl vp-max-w-4xl vp-w-full vp-overflow-hidden vp-shadow-2xl vp-border vp-border-slate-200">
            <div id="portal-modal-body" class="vp-max-h-[90vh] vp-overflow-y-auto">
                <!-- Dynamic Modal Content -->
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast-notification" class="vp-fixed vp-bottom-5 vp-right-5 vp-z-50 vp-hidden vp-bg-slateDark vp-text-white vp-px-5 vp-py-3.5 vp-rounded-2xl vp-shadow-2xl vp-border vp-border-slate-700 vp-items-center vp-gap-3 vp-text-xs sm:vp-text-sm vp-font-bold">
        <i class="fa-solid fa-circle-check vp-text-emerald-400 vp-text-base"></i>
        <span id="toast-message">Đã thêm tài nguyên vào giỏ!</span>
    </div>

</div>
{if $COOKIE_NOTICE}
<div class="cookie-notice">
    <button type="button" class="btn-close" aria-label="{$LANG->getGlobal('close')}" data-toggle="cookie_notice_hide"></button>
    {$LANG->getGlobal('cookie_notice', "{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=siteterms&amp;{$smarty.const.NV_OP_VARIABLE}=privacy{$GCONFIG.rewrite_exturl}")}
</div>
{/if}
<script src="{$smarty.const.NV_STATIC_URL}themes/{$GCONFIG.module_theme}/js/portal.js"></script>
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
