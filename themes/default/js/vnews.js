/**
 * VinCMS - Module tin tức: khách đổi dạng lưới / danh sách
 */
'use strict';

// Lưới / danh sách
(function() {
    const box = document.querySelector('[data-vn-items]');
    const bar = document.querySelector('.vn-switch');
    if (!box || !bar) {
        return;
    }
    const key = 'vnews-view' + (box.dataset.vnKey || '');
    const show = view => {
        box.classList.toggle('vn-grid', view === 'grid');
        box.classList.toggle('vn-list', view === 'list');
        bar.querySelectorAll('[data-vn-view]').forEach(btn => btn.setAttribute('aria-pressed', btn.dataset.vnView === view));
    };
    let saved = null;
    try {
        saved = localStorage.getItem(key);
    } catch (e) {
        // Trình duyệt chặn lưu trữ
    }
    show(saved === 'grid' || saved === 'list' ? saved : box.dataset.vnDefault);
    bar.hidden = false;
    bar.addEventListener('click', e => {
        const btn = e.target.closest('[data-vn-view]');
        if (!btn) {
            return;
        }
        show(btn.dataset.vnView);
        try {
            localStorage.setItem(key, btn.dataset.vnView);
        } catch (err) {
            // Bỏ qua
        }
    });
})();

// Chấm sao
(function() {
    const box = document.querySelector('.vn-rate');
    if (!box) {
        return;
    }
    box.addEventListener('click', e => {
        const btn = e.target.closest('[data-score]');
        if (!btn) {
            return;
        }
        const mess = box.querySelector('.vn-rate-mess');
        fetch(box.dataset.url + (box.dataset.url.includes('?') ? '&' : '?') + 'nocache=' + Date.now(), {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: new URLSearchParams({rate: btn.dataset.score, checkss: box.dataset.checkss})
        }).then(res => res.json()).then(res => {
            mess.textContent = res.mess;
            if (res.total !== undefined) {
                box.querySelector('[data-average]').textContent = res.average;
                box.querySelector('[data-total]').textContent = res.total;
                box.querySelectorAll('[data-score]').forEach(b => b.classList.toggle('on', Number(b.dataset.score) <= Math.round(res.average)));
            }
        }).catch(() => {
            mess.textContent = '';
        });
    });
})();

// Block tin dạng tab
(function() {
    document.querySelectorAll('.vn-tabs').forEach(box => {
        const tabs = box.querySelectorAll('[role=tab]');
        tabs.forEach(tab => tab.addEventListener('click', () => {
            tabs.forEach(t => {
                const on = t === tab;
                t.setAttribute('aria-selected', on);
                document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
            });
        }));
    });
})();
