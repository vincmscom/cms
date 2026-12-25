/**
 * Module Album: lọc ảnh, trình diễn tự động, xem ảnh toàn khung.
 * Không phụ thuộc thư viện ngoài
 */
(function() {
    'use strict';

    if (window.nvAlbumReady) {
        return;
    }
    window.nvAlbumReady = true;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let lightboxOpen = false;

    const icon = name => '<i class="fa-solid fa-' + name + '" aria-hidden="true"></i>';

    // Vuốt ngang trên màn hình cảm ứng
    function onSwipe(el, callback) {
        let start = null;
        el.addEventListener('touchstart', e => {
            start = e.touches.length === 1 ? [e.touches[0].clientX, e.touches[0].clientY] : null;
        }, {passive: true});
        el.addEventListener('touchend', e => {
            if (!start) {
                return;
            }
            const x = e.changedTouches[0].clientX - start[0], y = e.changedTouches[0].clientY - start[1];
            start = null;
            if (Math.abs(x) > 40 && Math.abs(x) > Math.abs(y) * 1.5) {
                callback(x < 0 ? 1 : -1);
            }
        }, {passive: true});
    }

    function toggleFullscreen(el) {
        if (document.fullscreenElement) {
            document.exitFullscreen();
            return true;
        }
        if (el.requestFullscreen) {
            el.requestFullscreen().catch(() => {});
            return true;
        }
        // iPhone không cho phóng toàn màn hình với phần tử thường
        return false;
    }

    // ---- Khung trình diễn ----
    function initPlayer(root) {
        const stage = root.querySelector('.nva-stage');
        const frames = root.querySelector('.nva-frames');
        const strip = root.querySelector('.nva-thumbs');
        const items = Array.from(strip.children);
        const live = root.closest('.nva') && root.closest('.nva').querySelector('[data-nva-live]');
        const act = name => root.querySelector('[data-a="' + name + '"]');
        const out = (name, fn) => root.querySelectorAll('[data-o="' + name + '"]').forEach(fn);
        const total = items.length;
        const preload = new Map();
        let interval = parseInt(root.dataset.interval, 10) || 4000;
        let current = 0, timer = 0, token = 0;
        let paused = false, hover = false, visible = true;

        const full = act('full');
        full && full.addEventListener('click', () => {
            if (!toggleFullscreen(root)) {
                const link = document.createElement('a');
                link.href = items[current].dataset.src;
                link.dataset.caption = items[current].dataset.title;
                openLightbox([link], link, {});
            }
        });
        const info = act('info');
        info && info.addEventListener('click', () => {
            const panel = root.querySelector('.nva-info');
            panel.hidden = !panel.hidden;
            info.setAttribute('aria-pressed', String(!panel.hidden));
        });
        const audioBtn = act('audio');
        let audio = null;
        audioBtn && audioBtn.addEventListener('click', () => {
            if (!audio) {
                audio = new Audio(audioBtn.dataset.src);
                audio.loop = true;
                ['play', 'pause'].forEach(name => audio.addEventListener(name, () => {
                    audioBtn.setAttribute('aria-pressed', String(!audio.paused));
                    audioBtn.querySelector('i').className = 'fa-solid fa-volume-' + (audio.paused ? 'xmark' : 'high');
                }));
            }
            audio.paused ? audio.play().catch(() => {}) : audio.pause();
        });
        if (total < 2) {
            return;
        }

        function load(index) {
            const src = items[(index + total) % total].dataset.src;
            if (!preload.has(src)) {
                const img = new Image();
                img.src = src;
                preload.set(src, img);
            }
            return preload.get(src);
        }

        function schedule() {
            clearTimeout(timer);
            if (!paused && !hover && visible && !document.hidden && !lightboxOpen) {
                timer = setTimeout(() => go(current + 1, 1), interval);
            }
        }

        function go(index, dir) {
            index = (index + total) % total;
            clearTimeout(timer);
            if (index === current) {
                schedule();
                return;
            }
            const id = ++token;
            const img = load(index);
            // Người xem đã chuyển sang ảnh khác trong lúc chờ tải thì bỏ qua
            const run = () => id === token && show(index, dir);
            if (img.complete) {
                run();
            } else {
                img.addEventListener('load', run, {once: true});
                img.addEventListener('error', run, {once: true});
            }
        }

        function show(index, dir) {
            const data = items[index].dataset;
            // Bỏ khung cũ còn đang chạy hiệu ứng, chỉ giữ khung đang hiện
            Array.from(frames.children).slice(0, -1).forEach(el => el.remove());
            const prev = frames.lastElementChild;
            const next = prev.cloneNode(true);
            next.querySelector('.nva-blur').src = data.thumb;
            const img = next.querySelector('.nva-full');
            img.src = data.src;
            img.alt = data.title || root.dataset.alt;
            frames.append(next);
            current = index;
            if (reduceMotion.matches || !next.animate) {
                prev.remove();
            } else {
                const fade = root.dataset.effect === 'fade';
                const options = {duration: fade ? 700 : 500, easing: 'ease-in-out', fill: 'both'};
                const anim = next.animate(fade ? [{opacity: 0}, {opacity: 1}] : [{transform: 'translateX(' + dir * 100 + '%)'}, {transform: 'none'}], options);
                fade || prev.animate([{transform: 'none'}, {transform: 'translateX(' + -dir * 100 + '%)'}], options);
                anim.onfinish = () => prev.remove();
            }
            update();
            load(index + 1);
            schedule();
        }

        function update() {
            const data = items[current].dataset;
            out('index', el => el.textContent = current + 1);
            out('title', el => el.textContent = data.title);
            out('desc', el => el.textContent = data.desc || data.title);
            out('date', el => el.textContent = data.date);
            out('size', el => el.textContent = data.info);
            out('bar', el => el.style.width = (current + 1) / total * 100 + '%');
            out('download', el => el.href = data.download);
            if (seek) {
                seek.value = current + 1;
                seek.style.setProperty('--p', current / (total - 1) * 100 + '%');
            }
            items.forEach((item, i) => item.setAttribute('aria-current', String(i === current)));
            // Cuộn riêng dải ảnh nhỏ, không làm cuộn trang
            const item = items[current];
            scrollStrip(item.offsetLeft - (strip.clientWidth - item.clientWidth) / 2);
        }

        function scrollStrip(left) {
            strip.scrollTo({left: left, behavior: reduceMotion.matches ? 'auto' : 'smooth'});
        }

        function setPaused(value) {
            paused = value;
            const label = root.dataset[paused ? 'tPlay' : 'tPause'];
            play.querySelector('i').className = 'fa-solid fa-' + (paused ? 'play' : 'pause');
            const text = play.querySelector('span');
            if (text) {
                text.textContent = label;
            } else {
                play.setAttribute('aria-label', label);
            }
            if (live) {
                live.classList.toggle('is-off', paused);
                live.querySelector('span').textContent = live.dataset[paused ? 'off' : 'on'];
                live.querySelector('i').className = 'fa-solid fa-' + (paused ? 'pause' : 'play');
            }
            schedule();
        }

        const seek = act('seek');
        const speed = act('speed');
        const play = act('play');
        act('prev').addEventListener('click', () => go(current - 1, -1));
        act('next').addEventListener('click', () => go(current + 1, 1));
        play.addEventListener('click', () => setPaused(!paused));
        seek && seek.addEventListener('input', () => go(seek.value - 1, seek.value - 1 > current ? 1 : -1));
        speed && speed.addEventListener('change', () => {
            interval = speed.value * 1000;
            schedule();
        });
        items.forEach((item, i) => item.addEventListener('click', () => go(i, i > current ? 1 : -1)));
        act('strip-prev').addEventListener('click', () => scrollStrip(strip.scrollLeft - strip.clientWidth * .8));
        act('strip-next').addEventListener('click', () => scrollStrip(strip.scrollLeft + strip.clientWidth * .8));
        stage.addEventListener('keydown', e => {
            if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
                e.preventDefault();
                go(current + (e.key === 'ArrowLeft' ? -1 : 1), e.key === 'ArrowLeft' ? -1 : 1);
            } else if (e.key === ' ' && e.target === stage) {
                e.preventDefault();
                setPaused(!paused);
            }
        });
        onSwipe(stage, dir => go(current + dir, dir));

        // Tạm dừng khi rê chuột vào ảnh, khi khung nằm ngoài màn hình hoặc chuyển tab
        stage.addEventListener('pointerenter', e => {
            hover = e.pointerType === 'mouse' && !document.fullscreenElement;
            schedule();
        });
        stage.addEventListener('pointerleave', () => {
            hover = false;
            schedule();
        });
        document.addEventListener('visibilitychange', schedule);
        document.addEventListener('nva.lightbox', schedule);
        document.addEventListener('fullscreenchange', () => {
            hover = false;
            schedule();
        });
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(entries => {
                visible = entries[entries.length - 1].isIntersecting;
                schedule();
            }).observe(stage);
        }
        setPaused(false);
        load(1);
    }

    // ---- Lọc, sắp xếp, phân trang ảnh trong album ----
    function initPhotos(root) {
        const list = root.querySelector('.nva-photos');
        if (!list) {
            return;
        }
        const all = Array.from(list.children).map((el, i) => ({
            el: el,
            index: i,
            key: el.dataset.key,
            title: el.querySelector('[data-nva-zoom]').dataset.caption,
            text: normalize(el.querySelector('[data-nva-zoom]').dataset.caption + ' ' + el.querySelector('[data-nva-zoom]').dataset.desc)
        }));
        const perPage = parseInt(list.dataset.perPage, 10) || all.length;
        const pages = root.querySelector('[data-nva-pages]');
        const input = root.querySelector('[data-nva-q]');
        const sort = root.querySelector('[data-nva-sort]');
        const pills = root.querySelectorAll('.nva-pills button');
        const state = {key: '0', page: 1};

        // Tìm không phân biệt hoa thường và dấu tiếng Việt
        function normalize(text) {
            return text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
        }

        function render() {
            const q = input ? normalize(input.value.trim()) : '';
            const order = sort ? sort.value : 'first';
            const found = all.filter(item => (state.key === '0' || item.key === state.key) && item.text.includes(q));
            if (order === 'last') {
                found.reverse();
            } else if (order === 'title') {
                // Ảnh chưa có chú thích xếp cuối
                found.sort((a, b) => !a.title - !b.title || a.title.localeCompare(b.title, document.documentElement.lang || 'vi', {numeric: true}) || a.index - b.index);
            }
            const count = Math.max(1, Math.ceil(found.length / perPage));
            state.page = Math.min(state.page, count);
            const start = (state.page - 1) * perPage;
            all.forEach(item => {
                item.el.hidden = true;
                item.el.dataset.out = '1';
            });
            found.forEach((item, i) => {
                delete item.el.dataset.out;
                item.el.hidden = i < start || i >= start + perPage;
                list.append(item.el);
            });
            root.querySelector('[data-nva-none]').hidden = found.length > 0;
            const shown = Math.min(perPage, found.length - start);
            root.querySelector('[data-nva-count]').textContent = found.length ? root.dataset.showing.replace('%s', shown).replace('%s', found.length) + ' ' + root.dataset.unit : '';
            pager(count);
        }

        function pager(count) {
            pages.textContent = '';
            if (count < 2) {
                return;
            }
            const ul = document.createElement('ul');
            ul.className = 'pagination';
            const add = (label, page, cls) => {
                const li = document.createElement('li');
                li.className = 'page-item' + (cls ? ' ' + cls : '');
                const btn = document.createElement(page ? 'button' : 'span');
                btn.className = 'page-link';
                btn.textContent = label;
                if (page) {
                    btn.type = 'button';
                    btn.disabled = cls === 'disabled';
                    cls === 'active' && btn.setAttribute('aria-current', 'page');
                    btn.addEventListener('click', () => {
                        state.page = page;
                        render();
                        root.scrollIntoView({behavior: reduceMotion.matches ? 'auto' : 'smooth', block: 'start'});
                    });
                }
                li.append(btn);
                ul.append(li);
            };
            add('← ' + root.dataset.tPrev, state.page - 1 || 1, state.page === 1 ? 'disabled' : '');
            for (let i = 1, last = 0; i <= count; i++) {
                if (i === 1 || i === count || Math.abs(i - state.page) < 2) {
                    i - last > 1 && add('…', 0, 'disabled');
                    add(i, i, i === state.page ? 'active' : '');
                    last = i;
                }
            }
            add(root.dataset.tNext + ' →', Math.min(count, state.page + 1), state.page === count ? 'disabled' : '');
            pages.append(ul);
        }

        const reset = () => {
            state.page = 1;
            render();
        };
        input && input.addEventListener('input', reset);
        sort && sort.addEventListener('change', reset);
        pills.forEach(pill => pill.addEventListener('click', () => {
            pills.forEach(el => el.setAttribute('aria-pressed', String(el === pill)));
            state.key = pill.dataset.key;
            reset();
        }));
        render();
    }

    // ---- Xem ảnh toàn khung ----
    function openLightbox(links, link, text) {
        const many = links.length > 1;
        const box = document.createElement('div');
        const button = (cls, name, label) => '<button type="button" class="nva-round ' + cls + '" aria-label="' + label.replace(/"/g, '&quot;') + '">' + icon(name) + '</button>';
        let index = links.indexOf(link);

        box.className = 'nva-lightbox';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        box.innerHTML = '<div class="nva-lightbox-top"><span aria-live="polite"></span>' +
            '<a class="nva-round nva-save" download>' + icon('download') + '</a>' +
            button('nva-max', 'expand', text.tFull || 'Full screen') + button('nva-close', 'xmark', text.tClose || 'Close') + '</div>' +
            '<div class="nva-lightbox-main"><img alt="">' +
            (many ? button('nva-prev', 'chevron-left', text.tPrev || 'Previous') + button('nva-next', 'chevron-right', text.tNext || 'Next') : '') + '</div>' +
            '<div class="nva-lightbox-caption"></div>';
        const $ = selector => box.querySelector(selector);
        const img = $('img'), caption = $('.nva-lightbox-caption'), save = $('.nva-save');
        save.setAttribute('aria-label', text.tDownload || 'Download');

        function show(step) {
            index = (index + step + links.length) % links.length;
            const data = links[index].dataset;
            img.classList.add('is-loading');
            img.src = links[index].href;
            img.alt = data.caption || '';
            save.hidden = !data.download;
            save.style.display = data.download ? '' : 'none';
            save.href = data.download || '';
            $('.nva-lightbox-top > span').textContent = many ? (index + 1) + ' / ' + links.length : '';
            caption.textContent = [data.caption, data.desc].filter(Boolean).join('\n');
            if (data.albumUrl) {
                const a = document.createElement('a');
                a.href = data.albumUrl;
                a.textContent = data.album;
                data.caption && caption.append(' ');
                caption.append(a);
            }
            if (many) {
                new Image().src = links[(index + 1) % links.length].href;
            }
        }

        function onKey(e) {
            if (e.key === 'Escape') {
                hide();
            } else if (many && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) {
                show(e.key === 'ArrowLeft' ? -1 : 1);
            } else if (e.key === 'Tab') {
                // Giữ con trỏ bàn phím trong hộp xem ảnh
                const items = Array.from(box.querySelectorAll('button, a')).filter(el => el.offsetParent);
                e.preventDefault();
                items[(items.indexOf(document.activeElement) + (e.shiftKey ? -1 : 1) + items.length) % items.length].focus();
            }
        }

        function hide() {
            document.removeEventListener('keydown', onKey);
            document.fullscreenElement === box && document.exitFullscreen();
            document.documentElement.style.overflow = overflow;
            box.remove();
            lightboxOpen = false;
            document.dispatchEvent(new Event('nva.lightbox'));
            links[index].isConnected && links[index].focus({preventScroll: true});
        }

        ['load', 'error'].forEach(name => img.addEventListener(name, () => img.classList.remove('is-loading')));
        $('.nva-close').addEventListener('click', hide);
        $('.nva-max').addEventListener('click', () => toggleFullscreen(box));
        document.fullscreenEnabled || $('.nva-max').remove();
        if (many) {
            $('.nva-prev').addEventListener('click', () => show(-1));
            $('.nva-next').addEventListener('click', () => show(1));
            onSwipe($('.nva-lightbox-main'), show);
        }
        document.addEventListener('keydown', onKey);

        const overflow = document.documentElement.style.overflow;
        document.documentElement.style.overflow = 'hidden';
        document.body.append(box);
        lightboxOpen = true;
        document.dispatchEvent(new Event('nva.lightbox'));
        show(0);
        $('.nva-close').focus();

        return box;
    }

    function share(btn) {
        const url = document.querySelector('link[rel="canonical"]')?.href || location.href;
        if (navigator.share) {
            navigator.share({title: btn.dataset.title, url: url}).catch(() => {});
            return;
        }
        const label = btn.querySelector('span'), old = label.textContent;
        const done = () => {
            label.textContent = btn.dataset.copied;
            setTimeout(() => label.textContent = old, 2000);
        };
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(done).catch(() => window.prompt(old, url));
        } else {
            window.prompt(old, url);
        }
    }

    function init() {
        document.querySelectorAll('[data-nva-player]').forEach(initPlayer);
        document.querySelectorAll('[data-nva-photos]').forEach(initPhotos);

        document.querySelectorAll('[data-nva-filter]').forEach(form => {
            form.elements.sort.addEventListener('change', () => form.requestSubmit());
            // Bỏ tham số rỗng để địa chỉ gọn
            form.addEventListener('submit', () => {
                form.elements.q.disabled = !form.elements.q.value.trim();
                form.elements.sort.disabled = form.elements.sort.value === 'new';
            });
        });
        window.addEventListener('pageshow', () => document.querySelectorAll('[data-nva-filter] :disabled').forEach(el => el.disabled = false));

        document.addEventListener('click', e => {
            const view = e.target.closest('[data-nva-view]');
            if (view) {
                const value = view.dataset.nvaView;
                document.cookie = 'nva_view=' + value + ';path=/;max-age=31536000;samesite=lax' + (location.protocol === 'https:' ? ';secure' : '');
                document.querySelectorAll('[data-nva-view]').forEach(el => el.setAttribute('aria-pressed', String(el.dataset.nvaView === value)));
                document.querySelectorAll('.nva-main [data-nva-albums]').forEach(el => el.classList.toggle('is-list', value === 'list'));
                return;
            }
            const shareBtn = e.target.closest('[data-nva-share]');
            if (shareBtn) {
                share(shareBtn);
                return;
            }
            const opener = e.target.closest('[data-nva-zoom], [data-nva-open], [data-nva-full]');
            const gallery = opener && opener.closest('[data-nva-gallery]');
            // Vẫn cho mở ảnh ở tab mới bằng Ctrl hoặc Shift
            if (gallery && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
                e.preventDefault();
                const links = Array.from(gallery.querySelectorAll('li:not([data-out]) [data-nva-zoom]'));
                const box = openLightbox(links, opener.closest('li').querySelector('[data-nva-zoom]'), gallery.dataset);
                opener.hasAttribute('data-nva-full') && toggleFullscreen(box);
            }
        });
    }

    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
})();
