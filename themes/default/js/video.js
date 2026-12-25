/**
 * Module Video: đổi dạng xem, bộ lọc, thích, lưu, đăng ký, phát video trong block.
 * Không phụ thuộc thư viện ngoài
 */
(function() {
    'use strict';

    if (window.nvVideoReady) {
        return;
    }
    window.nvVideoReady = true;

    // Thông báo ngắn
    function toast(text) {
        document.querySelectorAll('.nvv-toast').forEach(el => el.remove());
        const el = document.createElement('div');
        el.className = 'nvv-toast';
        el.setAttribute('role', 'status');
        el.textContent = text;
        document.body.append(el);
        setTimeout(() => el.remove(), 3000);
    }

    async function post(url, data) {
        const body = new URLSearchParams(data);
        const res = await fetch(url, {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: body
        });
        return res.json();
    }

    // Quản trị xóa video ngoài site
    function remove(btn) {
        const run = () => post(btn.dataset.url, {
            action: 'delete',
            'ids[]': btn.dataset.id,
            checkss: btn.dataset.checkss
        }).then(res => {
            if (res.status !== 'success') {
                toast(res.mess);
            } else if (btn.dataset.redirect) {
                location.href = btn.dataset.redirect;
            } else {
                location.reload();
            }
        }).catch(e => toast(e.message));
        const text = window.nv_is_del_confirm ? window.nv_is_del_confirm[0] : 'Delete?';
        if (window.nukeviet && window.nukeviet.confirm) {
            window.nukeviet.confirm(text, run);
        } else if (window.confirm(text)) {
            run();
        }
    }

    // Dạng lưới, danh sách
    function setView(mode) {
        document.querySelectorAll('[data-nvv-view]').forEach(b => b.setAttribute('aria-pressed', b.dataset.nvvView === mode));
        document.querySelectorAll('.nvv-panel .nvv-grid').forEach(g => g.classList.toggle('is-list', mode === 'list'));
        document.cookie = 'nvv_view=' + mode + ';path=/;max-age=31536000;SameSite=Lax';
    }

    // Thích, lưu, đăng ký
    function userAction(btn) {
        const area = btn.closest('[data-nvv-user]');
        if (area.dataset.login) {
            location.href = area.dataset.login;
            return;
        }
        btn.disabled = true;
        post(area.dataset.url, {
            nvv_action: btn.dataset.nvvAction,
            id: area.dataset.id,
            checkss: area.dataset.checkss
        }).then(res => {
            toast(res.mess);
            if (res.status !== 'success') {
                return;
            }
            btn.setAttribute('aria-pressed', res.on);
            const num = btn.querySelector('[data-num]');
            if (num) {
                num.textContent = res.num === '0' ? '' : res.num;
            }
            if (btn.dataset.on) {
                btn.textContent = res.on ? btn.dataset.on : btn.dataset.off;
                const count = area.querySelector('[data-sub-num]');
                count.textContent = count.dataset.text.replace('#', res.num);
            }
        }).catch(e => toast(e.message)).finally(() => {
            btn.disabled = false;
        });
    }

    function copy(btn) {
        const url = btn.dataset.url;
        const done = () => {
            btn.closest('details')?.removeAttribute('open');
            toast(btn.dataset.done);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(done);
            return;
        }
        const ipt = document.createElement('textarea');
        ipt.value = url;
        ipt.style.cssText = 'position:fixed;opacity:0';
        document.body.append(ipt);
        ipt.select();
        document.execCommand('copy');
        ipt.remove();
        done();
    }

    function frame(src, title) {
        const el = document.createElement('iframe');
        el.allow = 'autoplay; fullscreen; encrypted-media; picture-in-picture; web-share';
        el.referrerPolicy = 'strict-origin-when-cross-origin';
        el.allowFullscreen = true;
        el.title = title;
        el.src = src;
        return el;
    }

    // Lựa chọn của người xem, trình duyệt chặn lưu thì dùng tạm trong trang
    function pref(name, value) {
        try {
            if (value === undefined) {
                return localStorage.getItem('nvv_' + name) === '1';
            }
            localStorage.setItem('nvv_' + name, value ? '1' : '0');
        } catch (e) {
            return false;
        }
    }

    function setWide(on) {
        const box = document.querySelector('[data-nvv-detail]');
        box.classList.toggle('is-wide', on);
        box.querySelector('[data-toggle="nvv-wide"]').setAttribute('aria-pressed', on);
    }

    // Phát video trong block, hết video trên hosting thì tự chuyển sang video kế tiếp
    function playItem(player, link) {
        player.querySelectorAll('.nvv-playlist li').forEach(li => li.classList.toggle('active', li === link.parentElement));
        const title = player.querySelector('.nvv-now a');
        title.textContent = link.querySelector('span').textContent;
        title.href = link.href;

        let el;
        if (link.dataset.type === 'file') {
            el = document.createElement('video');
            el.controls = true;
            el.playsInline = true;
            el.src = link.dataset.src;
            el.addEventListener('ended', () => {
                const next = link.parentElement.nextElementSibling;
                next && playItem(player, next.querySelector('a'));
            });
        } else {
            el = frame(link.dataset.src, title.textContent);
        }
        player.querySelector('.nvv-screen').replaceChildren(el);
        // Trình duyệt chặn tự phát thì người xem bấm nút trên khung video
        link.dataset.type === 'file' && el.play().catch(() => {});
    }

    document.addEventListener('click', e => {
        const hit = selector => e.target.closest(selector);
        let el;
        document.querySelectorAll('.nvv-share[open]').forEach(d => !d.contains(e.target) && d.removeAttribute('open'));

        if ((el = hit('[data-nvv-view]'))) {
            setView(el.dataset.nvvView);
        } else if ((el = hit('[data-nvv-action]'))) {
            userAction(el);
        } else if ((el = hit('[data-toggle="nvv-copy"]'))) {
            copy(el);
        } else if ((el = hit('[data-toggle="nvv-delete"]'))) {
            e.preventDefault();
            remove(el);
        } else if ((el = hit('[data-toggle="nvv-start"]'))) {
            el.parentElement.querySelector('video').play();
        } else if ((el = hit('[data-toggle="nvv-wide"]'))) {
            const on = el.getAttribute('aria-pressed') !== 'true';
            setWide(on);
            pref('wide', on);
        } else if ((el = hit('[data-toggle="nvv-text"]'))) {
            const open = el.getAttribute('aria-expanded') !== 'true';
            el.previousElementSibling.classList.toggle('is-short', !open);
            el.setAttribute('aria-expanded', open);
            el.textContent = open ? el.dataset.on : el.dataset.off;
        } else if (!e.ctrlKey && !e.metaKey && !e.shiftKey && (el = hit('[data-toggle="nvv-embed"]'))) {
            e.preventDefault();
            el.replaceWith(frame(el.dataset.src, el.dataset.title));
        } else if ((el = hit('[data-nvv-find] [data-cat]'))) {
            const form = el.closest('form');
            form.elements.cat.value = el.dataset.cat;
            syncChips(form);
        } else if (!e.ctrlKey && !e.metaKey && !e.shiftKey && (el = hit('[data-nvv-play], .nvv-playlist a'))) {
            e.preventDefault();
            const player = el.closest('[data-nvv-player]');
            playItem(player, el.matches('[data-nvv-play]') ? player.querySelector('.nvv-playlist a') : el);
        }
    });

    function syncChips(form) {
        form.querySelectorAll('[data-cat]').forEach(b => b.setAttribute('aria-pressed', b.dataset.cat === form.elements.cat.value));
    }

    // Bỏ các ô để mặc định cho địa chỉ gọn
    document.addEventListener('submit', e => {
        if (!e.target.matches('[data-nvv-filter], [data-nvv-find]')) {
            return;
        }
        const defaults = {q: '', cat: '0', sort: 'new', time: 'all'};
        const off = [...e.target.elements].filter(i => i.name in defaults && i.value.trim() === defaults[i.name]);
        off.forEach(i => { i.disabled = true; });
        setTimeout(() => off.forEach(i => { i.disabled = false; }), 500);
    });
    document.addEventListener('change', e => {
        if (e.target.matches('[data-nvv-filter] select')) {
            e.target.form.requestSubmit();
        } else if (e.target.matches('[data-nvv-find] [name="cat"]')) {
            syncChips(e.target.form);
        }
    });

    // Trang chi tiết
    const detail = document.querySelector('[data-nvv-detail]');
    if (detail) {
        const video = detail.querySelector('.nvv-screen video');
        const big = detail.querySelector('[data-toggle="nvv-start"]');
        const next = detail.querySelector('[data-nvv-next]');
        pref('wide') && setWide(true);

        // Nút phát lớn ẩn đi khi video chạy
        big && video.addEventListener('play', () => big.remove(), {once: true});

        // Bài giới thiệu dài thì thu gọn
        const text = detail.querySelector('[data-nvv-text]');
        if (text && text.scrollHeight > 300) {
            text.classList.add('is-short');
            text.nextElementSibling.hidden = false;
        }

        // Hết video thì sang video tiếp theo. Dấu #play báo cho trang sau tự phát
        if (next) {
            next.checked = pref('next');
            next.addEventListener('change', () => pref('next', next.checked));
            video.addEventListener('ended', () => {
                if (next.checked) {
                    location.href = detail.dataset.next + '#play';
                }
            });
        }
        if (location.hash === '#play') {
            history.replaceState(null, '', location.pathname + location.search);
            // Trình duyệt chặn tự phát thì người xem bấm nút phát
            video ? video.play().catch(() => {}) : detail.querySelector('[data-toggle="nvv-embed"]')?.click();
        }
    }
})();
