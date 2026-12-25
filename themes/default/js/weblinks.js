/**
 * VinCMS - Module liên kết website
 */

'use strict';

(function() {
    if (window.vinWeblinks) {
        return;
    }
    window.vinWeblinks = true;

    const run = () => {
        const box = document.querySelector('[data-wl-items]');
        const tabs = document.querySelectorAll('[data-wl-view]');

        // Đổi lưới, danh sách ngay trên trình duyệt
        const show = view => {
            box.classList.toggle('is-grid', view === 'grid');
            box.classList.toggle('is-list', view === 'list');
            tabs.forEach(t => t.classList.toggle('active', t.dataset.wlView === view));
        };
        if (box) {
            tabs.forEach(tab => tab.addEventListener('click', e => {
                if (e.ctrlKey || e.metaKey || e.shiftKey) {
                    return;
                }
                e.preventDefault();
                show(tab.dataset.wlView);
                try {
                    localStorage.setItem('wl_view', tab.dataset.wlView);
                } catch (err) {
                    // Trình duyệt chặn lưu trữ thì bỏ qua
                }
            }));
            // Địa chỉ ghi rõ kiểu xem thì theo địa chỉ, không thì theo lần chọn trước
            if (!/[?&]view=/.test(location.search)) {
                try {
                    const saved = localStorage.getItem('wl_view');
                    (saved === 'grid' || saved === 'list') && show(saved);
                } catch (err) {
                    // Bỏ qua
                }
            }
        }

        // Sao chép địa chỉ
        document.querySelectorAll('[data-wl-copy]').forEach(btn => btn.addEventListener('click', () => {
            const text = btn.dataset.wlCopy;
            const done = () => {
                const label = btn.querySelector('span'), old = label.textContent;
                label.textContent = btn.dataset.done;
                setTimeout(() => label.textContent = old, 2000);
            };
            const fallback = () => window.prompt('URL', text);
            navigator.clipboard ? navigator.clipboard.writeText(text).then(done, fallback) : fallback();
        }));
    };

    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', run) : run();
}());
