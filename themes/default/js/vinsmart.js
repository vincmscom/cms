/* VinSmart: theo file mẫu HTML */
document.addEventListener('DOMContentLoaded', function () {
        (function () {
            'use strict';

            const header = document.getElementById('vinHeader');
            const nav = document.getElementById('vinNav');
            const overlay = document.getElementById('vinOverlay');
            const openNavBtn = document.getElementById('vinOpenNav');
            const closeNavBtn = document.getElementById('vinCloseNav');
            const backTopBtn = document.getElementById('vinBackTop');

            // Modal
            const modal = document.getElementById('vinModal');
            const modalTitle = document.getElementById('vinModalTitle');
            const modalMsg = document.getElementById('vinModalMsg');
            const modalClose = document.getElementById('vinModalClose');

            function showModal(title, msg) {
                modalTitle.textContent = title;
                modalMsg.textContent = msg;
                modal.classList.add('is-open');
            }
            function hideModal() {
                modal.classList.remove('is-open');
            }
            modalClose.addEventListener('click', hideModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) hideModal();
            });

            document.querySelectorAll('[data-modal-title]').forEach(function (el) {
                el.addEventListener('click', function () {
                    showModal(this.getAttribute('data-modal-title'), this.getAttribute('data-modal-msg'));
                });
            });

            // Submenu accordion on mobile (shared HTML with desktop hover)
            document.querySelectorAll('[data-sub-toggle]').forEach(function (toggle) {
                toggle.addEventListener('click', function (e) {
                    if (window.innerWidth <= 991) {
                        e.preventDefault();
                        e.stopPropagation();
                        const parent = this.closest('.vin-nav__item.has-sub');
                        const isOpen = parent.classList.contains('is-sub-open');
                        document.querySelectorAll('.vin-nav__item.has-sub').forEach(function (el) {
                            el.classList.remove('is-sub-open');
                        });
                        if (!isOpen) parent.classList.add('is-sub-open');
                    }
                });
            });

            // Cấp 3 trở đi: di động bấm để mở, máy tính tự đổi sang trái nếu tràn màn hình
            document.querySelectorAll('.vin-submenu__item.has-sub').forEach(function (item) {
                const link = item.querySelector(':scope > .vin-submenu__link');
                const sub = item.querySelector(':scope > .vin-submenu');
                link.addEventListener('click', function (e) {
                    if (window.innerWidth <= 991) {
                        e.preventDefault();
                        item.classList.toggle('is-sub-open');
                    }
                });
                item.addEventListener('mouseenter', function () {
                    sub.classList.remove('is-flip');
                    sub.classList.toggle('is-flip', sub.getBoundingClientRect().right > document.documentElement.clientWidth);
                });
            });

            document.querySelectorAll('.vin-submenu__item:not(.has-sub) > .vin-submenu__link, .vin-submenu > li:not(.vin-submenu__item) > .vin-submenu__link').forEach(function (subLink) {
                subLink.addEventListener('click', function () {
                    closeMenu();
                });
            });

            // Mobile Drawer
            function openMenu() {
                header.classList.add('is-menu-open');
                document.body.classList.add('is-menu-open');
                nav.classList.add('is-open');
                overlay.classList.add('is-active');
            }
            function closeMenu() {
                nav.classList.remove('is-open');
                overlay.classList.remove('is-active');
                header.classList.remove('is-menu-open');
                document.body.classList.remove('is-menu-open');
            }
            // Đang mở menu di động mà màn hình rộng ra (xoay máy, phóng to cửa sổ) thì đóng lại, bỏ lớp phủ tối
            window.matchMedia('(min-width: 992px)').addEventListener('change', function (e) {
                if (e.matches) {
                    closeMenu();
                    document.querySelectorAll('.is-sub-open').forEach(function (el) { el.classList.remove('is-sub-open'); });
                }
                // Máy tính xổ menu con theo :focus-within, nên mục vừa chạm trên di động phải bỏ chọn
                if (nav.contains(document.activeElement)) document.activeElement.blur();
            });

            document.querySelectorAll('.vin-nav__item.has-sub').forEach(function (item) {
                item.addEventListener('mouseleave', function () {
                    if (window.innerWidth > 991 && item.contains(document.activeElement)) document.activeElement.blur();
                });
            });

            openNavBtn.addEventListener('click', openMenu);
            closeNavBtn.addEventListener('click', closeMenu);
            overlay.addEventListener('click', closeMenu);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (nav.classList.contains('is-open')) closeMenu();
                    if (modal.classList.contains('is-open')) hideModal();
                }
            });

            document.querySelectorAll('.vin-nav__link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 991 && this.hasAttribute('data-sub-toggle')) {
                        return;
                    }
                    document.querySelectorAll('.vin-nav__link').forEach(function (l) { l.classList.remove('is-active'); });
                    this.classList.add('is-active');
                    closeMenu();
                });
            });

            // Scroll effects: sticky shadow & back-to-top button
            window.addEventListener('scroll', function () {
                const y = window.scrollY;
                header.classList.toggle('is-scrolled', y > 12);
                backTopBtn.classList.toggle('is-visible', y > 360);
            }, { passive: true });

            backTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Search bar toggle
            const searchToggle = document.getElementById('vinSearchToggle');
            const searchBar = document.getElementById('vinSearchBar');
            
            const searchInput = document.getElementById('vinSearchInput');

            searchToggle.addEventListener('click', function () {
                const isOpen = searchBar.classList.toggle('is-open');
                if (isOpen) setTimeout(function () { searchInput.focus(); }, 200);
            });

            // Language switcher
            document.querySelectorAll('.vin-lang-switch button:not(.is-active)').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    showModal('Thông báo', 'Phiên bản ngôn ngữ này đang được hoàn thiện.');
                });
            });

            // Newsletter form in footer
            const newsletterForm = document.getElementById('vinNewsletterForm');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const emailInput = this.querySelector('input[type="email"]');
                    if (!emailInput || !emailInput.value.trim()) return;
                    showModal('Thông báo', 'Chức năng đăng ký bản tin đang được hoàn thiện.');
                });
            }
        })();
});
