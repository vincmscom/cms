'use strict';

/**
 * VinFengShui – Quẻ xăm: hiệu ứng xóc quẻ, đổi kiểu danh sách, bộ lọc nâng cao, gợi ý hỏi AI
 * Hỏi AI và thanh toán dùng chung xemtuoi.js
 */
(function () {
    const root = document.querySelector('[data-qx]');
    if (!root) {
        return;
    }
    const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- Xin quẻ ----------
    const form = root.querySelector('[data-qx-draw]');
    const overlay = root.querySelector('[data-qx-overlay]');
    if (form && overlay && window.fetch && window.FormData) {
        const text = overlay.querySelector('[data-qx-overlay-text]');
        const btn = form.querySelector('[data-qx-start]');
        const toast = function (mess) {
            if (window.nukeviet && typeof nukeviet.toast === 'function') {
                nukeviet.toast(mess, 'error');
            } else {
                window.alert(mess);
            }
        };
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (btn.disabled) {
                return;
            }
            btn.disabled = true;
            overlay.hidden = false;
            overlay.classList.remove('is-done');
            text.textContent = text.dataset.drawing;
            const data = new FormData(form);
            data.append('ajax', '1');
            const started = Date.now();
            const minShake = reduce ? 200 : 1800;
            fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(function (res) {
                    if (!res || res.status !== 'OK') {
                        throw new Error(res && res.mess ? res.mess : '');
                    }
                    setTimeout(function () {
                        overlay.classList.add('is-done');
                        text.textContent = text.dataset.drawn.replace('%s', res.no) + (res.title ? ' – ' + res.title : '') + (res.loai ? ' (' + res.loai + ')' : '');
                        setTimeout(function () {
                            window.location.href = res.url;
                        }, reduce ? 300 : 1300);
                    }, Math.max(0, minShake - (Date.now() - started)));
                })
                .catch(function (err) {
                    overlay.hidden = true;
                    btn.disabled = false;
                    toast(err && err.message ? err.message : 'Có lỗi kết nối, vui lòng thử lại');
                });
        });
        // Rê chuột vào nút: ống xăm rung nhẹ
        const tube = root.querySelector('[data-qx-tube]');
        if (tube && !reduce) {
            btn.addEventListener('mouseenter', () => tube.classList.add('is-shaking'));
            btn.addEventListener('mouseleave', () => tube.classList.remove('is-shaking'));
        }
    }

    // ---------- Danh sách: lưới / dòng ----------
    const grid = root.querySelector('[data-qx-grid]');
    const views = root.querySelectorAll('[data-qx-view]');
    if (grid && views.length) {
        const apply = function (v) {
            grid.classList.toggle('is-list', v === 'list');
            views.forEach(b => {
                const on = b.dataset.qxView === v;
                b.classList.toggle('active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        };
        let saved = 'grid';
        try {
            saved = localStorage.getItem('qx_view') || 'grid';
        } catch (e) {}
        apply(saved);
        views.forEach(b => b.addEventListener('click', function () {
            apply(b.dataset.qxView);
            try {
                localStorage.setItem('qx_view', b.dataset.qxView);
            } catch (e) {}
        }));
    }

    // ---------- Bộ lọc nâng cao ----------
    const advBtn = root.querySelector('[data-qx-adv]');
    if (advBtn) {
        const panel = document.getElementById(advBtn.getAttribute('aria-controls'));
        advBtn.addEventListener('click', function () {
            const open = advBtn.getAttribute('aria-expanded') !== 'true';
            advBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (panel) {
                panel.hidden = !open;
            }
        });
    }

    // ---------- Gợi ý câu hỏi AI: bấm là gửi luôn ----------
    root.querySelectorAll('[data-qx-send]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const f = chip.closest('form');
            const area = f ? f.querySelector('textarea[name="question"]') : null;
            if (!f || !area) {
                return;
            }
            area.value = chip.textContent.trim();
            // xemtuoi.js xử lý gửi qua sự kiện submit của jQuery
            setTimeout(function () {
                if (window.jQuery) {
                    window.jQuery(f).trigger('submit');
                } else if (f.requestSubmit) {
                    f.requestSubmit();
                }
            }, 0);
        });
    });
})();
