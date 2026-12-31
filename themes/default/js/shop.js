/**
 * VIN CMS Content Management System
 * Module cửa hàng (shop): tìm kiếm Ajax, chọn phiên bản tính tiền, giỏ hàng, thanh toán
 * Mọi form vẫn chạy khi tắt JavaScript; tệp này chỉ làm cho thao tác nhanh hơn.
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 */
(function () {
    'use strict';

    var money = function (n) {
        n = Math.round(Number(n) || 0);
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' đ';
    };
    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
        });
    };
    var rootOf = function (el) {
        return el.closest('[data-vs-root]') || document.querySelector('[data-vs-root]');
    };
    var ajax = function (url, data) {
        var opts = {method: data ? 'POST' : 'GET', headers: {'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'};
        if (data) {
            opts.body = data;
        }
        return fetch(url, opts).then(function (r) {
            return r.text();
        }).then(function (t) {
            // Máy chủ in thêm cảnh báo trước JSON (chế độ gỡ lỗi): bỏ phần trước dấu { đầu tiên
            try {
                return JSON.parse(t);
            } catch (e) {
                var i = t.indexOf('{"');
                if (i > 0) {
                    return JSON.parse(t.slice(i));
                }
                throw e;
            }
        });
    };

    var toastTimer;
    var toast = function (mess, isError, link) {
        var el = document.querySelector('.vs-toast');
        if (!el) {
            el = document.createElement('div');
            el.className = 'vs-toast';
            el.setAttribute('role', 'status');
            document.body.appendChild(el);
        }
        el.className = 'vs-toast' + (isError ? ' err' : '');
        el.innerHTML = esc(mess) + (link ? ' <a href="' + esc(link.url) + '">' + esc(link.text) + '</a>' : '');
        requestAnimationFrame(function () {
            el.classList.add('show');
        });
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            el.classList.remove('show');
        }, 3500);
    };

    // Cập nhật số lượng giỏ hàng và block giỏ hàng trên trang
    var updateCart = function (res, cartUrl) {
        if (typeof res.count !== 'undefined') {
            document.querySelectorAll('[data-vs-cart-count]').forEach(function (el) {
                el.textContent = res.count;
            });
        }
        var blocks = document.querySelectorAll('[data-vs-mini-cart]');
        if (!blocks.length) {
            return;
        }
        ajax((blocks[0].getAttribute('data-vs-mini-cart') || cartUrl) + (cartUrl.indexOf('?') > -1 ? '&' : '?') + 'mini=1').then(function (mini) {
            blocks.forEach(function (box) {
                var list = box.querySelector('[data-vs-mini-lines]');
                var sum = box.querySelector('[data-vs-mini-sum]');
                var cnt = box.querySelector('[data-vs-mini-count]');
                cnt && (cnt.textContent = mini.count);
                sum && (sum.textContent = mini.subtotal);
                if (list) {
                    list.innerHTML = mini.lines.length ? mini.lines.map(function (l) {
                        return '<div class="vsb-cart-line"><img src="' + esc(l.image) + '" alt=""><div><b>' + esc(l.title) + '</b><small>SL: ' + l.qty + ' • <strong>' + esc(l.total) + '</strong></small></div></div>';
                    }).join('') : '<p class="vs-muted my-2">Giỏ hàng đang trống.</p>';
                }
                box.classList.toggle('is-empty', !mini.lines.length);
            });
        });
    };

    var addToCart = function (root, fd, done) {
        var url = root.getAttribute('data-cart');
        fd.append('checkss', root.getAttribute('data-checkss'));
        ajax(url, fd).then(function (res) {
            if (res.status === 'success') {
                toast(res.mess || 'Đã thêm vào giỏ hàng', false, {url: url, text: 'Xem giỏ hàng'});
                updateCart(res, url);
            } else {
                toast(res.mess || 'Lỗi', true);
            }
            done && done(res);
        }).catch(function () {
            toast('Không kết nối được, vui lòng thử lại', true);
            done && done({status: 'error'});
        });
    };

    // ------------------------------------------------------------------
    // Gợi ý tìm kiếm
    // ------------------------------------------------------------------
    var initSuggest = function (input) {
        var url = input.getAttribute('data-vs-suggest');
        var form = input.closest('form');
        var host = input.closest('.vs-searchbar, .vsb-search, .vs-nav-search') || form;
        var box = document.createElement('div');
        var timer;
        var last = null;
        box.className = 'vs-suggest';
        box.hidden = true;
        host.style.position = host.style.position || 'relative';
        host.appendChild(box);
        input.setAttribute('aria-autocomplete', 'list');

        var render = function (res, q) {
            var html = '';
            if (res.trending && res.trending.length) {
                html += '<h6>Xu hướng tìm kiếm:</h6><div class="vs-suggest-tags">' + res.trending.map(function (t) {
                    return '<a href="' + esc(t.url) + '">#' + esc(t.text) + '</a>';
                }).join('') + '</div>';
            }
            if (q.length >= 2) {
                if (res.cats && res.cats.length) {
                    html += '<h6>Chuyên mục gợi ý:</h6><div class="vs-suggest-cats">' + res.cats.map(function (c) {
                        return '<a href="' + esc(c.url) + '"><i class="fa-regular fa-folder"></i> ' + (c.parent ? esc(c.parent) + ' <i class="fa-solid fa-angle-right"></i> ' : '') + esc(c.title) + ' <span>(' + c.count + ' kết quả)</span></a>';
                    }).join('') + '</div>';
                }
                html += '<h6>Sản phẩm gợi ý:</h6>';
                if (res.products && res.products.length) {
                    html += res.products.map(function (p) {
                        return '<div class="vs-suggest-item"><img src="' + esc(p.image) + '" alt=""><div><b>' + esc(p.title) + '</b><small>' + (p.sku ? 'SKU: ' + esc(p.sku) + ' • ' : '') + esc(p.cat) + '</small></div>'
                            + '<div class="vs-suggest-price">' + (p.pct ? '<span class="vs-pct">-' + p.pct + '%</span>' : '') + '<span style="display:inline-block"><strong>' + esc(p.price) + '</strong>' + (p.old ? '<del>' + esc(p.old) + '</del>' : '') + '</span></div>'
                            + '<div class="vs-suggest-act"><a class="vs-btn vs-btn-sm vs-btn-light" href="' + esc(p.url) + '">Xem</a>'
                            + (p.quick ? '<button type="button" class="vs-btn vs-btn-sm" data-vs-quick="' + p.id + '">Thêm</button>' : '<a class="vs-btn vs-btn-sm" href="' + esc(p.url) + '">Thêm</a>') + '</div></div>';
                    }).join('');
                    html += '<a class="vs-suggest-all" href="' + esc(res.all) + '">Xem tất cả ' + res.total + ' kết quả <i class="fa-solid fa-arrow-right"></i></a>';
                } else {
                    html += '<div class="vs-suggest-empty">Không tìm thấy sản phẩm phù hợp.</div>';
                }
            }
            box.innerHTML = html;
            box.hidden = html === '';
        };

        var load = function () {
            var q = input.value.trim();
            var cat = form && form.querySelector('[name=cat]') ? form.querySelector('[name=cat]').value : '';
            var key = q + '|' + cat;
            if (key === last) {
                box.hidden = box.innerHTML === '';
                return;
            }
            last = key;
            if (q.length >= 2) {
                box.hidden = false;
                box.innerHTML = '<div class="vs-suggest-empty"><span class="vs-spin"></span> Đang tìm...</div>';
            }
            ajax(url + (url.indexOf('?') > -1 ? '&' : '?') + 'json=1&q=' + encodeURIComponent(q) + (cat ? '&cat=' + encodeURIComponent(cat) : '')).then(function (res) {
                if (last === key) {
                    render(res, q);
                }
            }).catch(function () {
                box.hidden = true;
            });
        };

        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(load, 250);
        });
        input.addEventListener('focus', load);
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                box.hidden = true;
            }
        });
        document.addEventListener('click', function (e) {
            if (!host.contains(e.target)) {
                box.hidden = true;
            }
        });
        box.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-vs-quick]');
            if (!btn) {
                return;
            }
            var root = rootOf(input);
            if (!root || !root.getAttribute('data-cart')) {
                return;
            }
            var fd = new FormData();
            fd.append('action', 'add');
            fd.append('product_id', btn.getAttribute('data-vs-quick'));
            fd.append('qty', '1');
            btn.disabled = true;
            addToCart(root, fd, function () {
                btn.disabled = false;
            });
        });
    };

    // ------------------------------------------------------------------
    // Chi tiết sản phẩm: chọn phiên bản, lựa chọn thêm, tính tiền
    // ------------------------------------------------------------------
    var initBuy = function (form) {
        var data;
        try {
            data = JSON.parse(form.getAttribute('data-vs-buy'));
        } catch (e) {
            return;
        }
        var root = rootOf(form);
        var $ = function (sel) {
            return form.querySelector(sel);
        };
        var qtyInput = $('[name=qty]');
        var picked = function (axis) {
            var el = form.querySelector('[data-vs-axis="' + axis + '"]:checked');
            return el ? el.value : '';
        };
        var findVariant = function (o1, o2) {
            for (var i = 0; i < data.variants.length; i++) {
                var v = data.variants[i];
                if ((v.o1 === '' || v.o1 === o1) && (v.o2 === '' || v.o2 === o2)) {
                    return v;
                }
            }
            return null;
        };
        var update = function () {
            var v = null;
            var price = data.base;
            var stock = data.track ? data.stock : -1;
            if (data.variants.length) {
                var o1 = picked(1);
                // Giá trị trục 2 không có hoặc hết hàng với lựa chọn trục 1 thì làm mờ
                form.querySelectorAll('[data-vs-axis="2"]').forEach(function (r) {
                    var cand = findVariant(o1, r.value);
                    var lab = form.querySelector('label[for="' + r.id + '"]');
                    lab && lab.classList.toggle('vs-off', !cand || (data.track && cand.stock <= 0));
                });
                v = findVariant(o1, picked(2));
                if (v) {
                    price += v.add;
                    stock = data.track ? v.stock : -1;
                    $('[data-vs-variant]').value = v.id;
                    var sku = root.querySelector('[data-vs-sku]');
                    sku && v.sku && (sku.textContent = v.sku);
                    if (v.img) {
                        var main = root.querySelector('[data-vs-main-img]');
                        main && (main.src = v.img);
                    }
                } else {
                    $('[data-vs-variant]').value = 0;
                    stock = 0;
                }
            }
            form.querySelectorAll('[data-vs-addon]:checked').forEach(function (r) {
                var id = parseInt(r.value, 10);
                data.addons.forEach(function (a) {
                    a.id === id && (price += a.price);
                });
            });
            var qty = Math.max(data.min, parseInt(qtyInput.value, 10) || data.min);
            if (stock >= 0 && qty > stock && stock > 0) {
                qty = stock;
            }
            qty = Math.min(qty, data.max);
            qtyInput.value = qty;
            var discount = data.pct > 0 ? Math.round(price * data.pct / 100) : 0;
            var unit = root.querySelector('[data-vs-unit]');
            unit && (unit.textContent = money(price));
            var dis = root.querySelector('[data-vs-discount]');
            dis && (dis.textContent = '-' + money(discount));
            var total = root.querySelector('[data-vs-total]');
            total && (total.textContent = money((price - discount) * qty));
            var out = stock === 0;
            var st = root.querySelector('[data-vs-stock-text]');
            if (st) {
                st.textContent = out ? 'Hết hàng' : 'Còn hàng';
                st.className = out ? 'vs-red' : 'vs-green';
            }
            var left = root.querySelector('[data-vs-stock-left]');
            left && (left.textContent = stock > 0 && stock <= 5 ? 'Chỉ còn ' + stock + ' sản phẩm' : '');
            form.querySelectorAll('[data-vs-buy-btn],[data-vs-add-btn]').forEach(function (b) {
                b.disabled = out;
            });
        };
        form.addEventListener('change', update);
        qtyInput.addEventListener('input', function () {
            clearTimeout(qtyInput._t);
            qtyInput._t = setTimeout(update, 400);
        });
        form.querySelectorAll('[data-vs-step]').forEach(function (b) {
            b.addEventListener('click', function () {
                qtyInput.value = (parseInt(qtyInput.value, 10) || 1) + parseInt(b.getAttribute('data-vs-step'), 10);
                update();
            });
        });
        form.addEventListener('submit', function (e) {
            var btn = e.submitter;
            if (!btn || btn.value !== 'add') {
                return;
            }
            e.preventDefault();
            var fd = new FormData(form);
            fd.set('action', 'add');
            fd.delete('checkss');
            btn.disabled = true;
            addToCart(root, fd, function () {
                btn.disabled = false;
            });
        });
        update();
    };

    // ------------------------------------------------------------------
    // Giỏ hàng: các form gửi bằng Ajax, thay lại phần thân giỏ
    // ------------------------------------------------------------------
    var initCart = function (wrap) {
        var root = rootOf(wrap);
        var busy = false;
        var send = function (form, extra) {
            if (busy) {
                return;
            }
            var fd = new FormData(form);
            extra && Object.keys(extra).forEach(function (k) {
                fd.set(k, extra[k]);
            });
            fd.set('body', '1');
            busy = true;
            wrap.style.opacity = '.6';
            ajax(form.action, fd).then(function (res) {
                if (res.html) {
                    wrap.innerHTML = res.html;
                }
                if (res.status !== 'success' && res.mess) {
                    toast(res.mess, true);
                } else if (res.mess) {
                    toast(res.mess);
                }
                updateCart(res, root.getAttribute('data-cart'));
            }).catch(function () {
                // Không gọi được bằng Ajax: gửi form như bình thường (ô số lượng đã mang số mới)
                var qi = form.querySelector('[data-vs-qty-input]');
                qi && extra && extra.qty !== undefined && (qi.value = extra.qty);
                form.submit();
            }).finally(function () {
                busy = false;
                wrap.style.opacity = '';
            });
        };
        // Nút cộng, trừ: xử lý ngay khi bấm (không dựa vào e.submitter, trình duyệt cũ không có)
        wrap.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-vs-step]');
            var form = btn && btn.closest('[data-vs-qty]');
            if (!form || !wrap.contains(form)) {
                return;
            }
            e.preventDefault();
            var inp = form.querySelector('[data-vs-qty-input]');
            var max = parseInt(inp.getAttribute('max'), 10) || 999;
            var qty = Math.min(max, Math.max(0, (parseInt(inp.value, 10) || 0) + parseInt(btn.getAttribute('data-vs-step'), 10)));
            inp.value = qty;
            send(form, {qty: qty, step: ''});
        });
        wrap.addEventListener('submit', function (e) {
            var form = e.target.closest('[data-vs-cart-form]');
            if (!form) {
                return;
            }
            e.preventDefault();
            var msg = form.getAttribute('data-vs-confirm');
            if (msg && !window.confirm(msg)) {
                return;
            }
            // Ô số lượng: Enter gửi đúng số đang gõ (trình duyệt coi nút trừ là nút mặc định nên bỏ step)
            send(form, form.hasAttribute('data-vs-qty') ? {step: ''} : null);
        });
        wrap.addEventListener('change', function (e) {
            if (e.target.matches('[data-vs-qty-input]')) {
                send(e.target.form, {step: ''});
            }
        });
    };

    // ------------------------------------------------------------------
    // Thanh toán: đổi cách giao hàng thì tính lại tổng, mở ô hóa đơn VAT
    // ------------------------------------------------------------------
    var initCheckout = function (form) {
        var grand = form.querySelector('[data-vs-grand]');
        var fee = form.querySelector('[data-vs-ship-fee]');
        var area = form.querySelector('[data-vs-area]');
        var setFee = function (f) {
            fee && (fee.textContent = f > 0 ? money(f) : 'Miễn phí');
            grand && (grand.textContent = money((parseInt(grand.getAttribute('data-base'), 10) || 0) + f));
        };
        var shipPicked = function () {
            return form.querySelector('[data-vs-ship]:checked');
        };
        // Địa chỉ 2 cấp: chọn tỉnh thì tải phường xã; chọn phường xã thì hỏi phí, thời gian giao của mọi phương thức
        var areaLoad = function (level) {
            if (!area) {
                return;
            }
            var p = area.querySelector('[data-vs-area-level="p"]');
            var w = area.querySelector('[data-vs-area-level="w"]');
            level === 'p' && (w.value = '0');
            var url = area.getAttribute('data-url');
            ajax(url + (url.indexOf('?') < 0 ? '?' : '&') + 'action=' + (level === 'p' ? 'areas' : 'quote') + '&p=' + encodeURIComponent(p.value) + '&w=' + encodeURIComponent(w.value) + '&nocache=' + Date.now()).then(function (r) {
                if (!r || r.status !== 'success') {
                    return;
                }
                if (level === 'p') {
                    w.innerHTML = '<option value="0">Chọn phường xã</option>' + r.wards.map(function (a) {
                        return '<option value="' + esc(a.id) + '">' + esc(a.name) + '</option>';
                    }).join('');
                }
                Object.keys(r.methods || {}).forEach(function (id) {
                    var m = r.methods[id];
                    var row = form.querySelector('[data-vs-ship-row="' + id + '"]');
                    if (!row) {
                        return;
                    }
                    var radio = row.querySelector('[data-vs-ship]');
                    radio.setAttribute('data-fee', m.fee);
                    row.querySelector('[data-vs-ship-price]').textContent = m.fee > 0 ? '+' + money(m.fee) : 'Miễn phí';
                    var eta = row.querySelector('[data-vs-ship-eta]');
                    eta && (eta.textContent = m.eta ? 'Dự kiến giao ' + m.eta + '. ' : '');
                    // Hãng không giao tới phường xã này: ẩn, khách đang chọn thì chuyển sang phương thức khác
                    row.classList.toggle('d-none', !m.ok);
                    if (!m.ok && radio.checked) {
                        radio.checked = false;
                        var next = form.querySelector('[data-vs-ship-row]:not(.d-none) [data-vs-ship]');
                        next && (next.checked = true);
                    }
                });
                var cur = shipPicked();
                cur && setFee(parseInt(cur.getAttribute('data-fee'), 10) || 0);
            }).catch(function () {});
        };
        form.addEventListener('change', function (e) {
            if (e.target.matches('[data-vs-ship]')) {
                setFee(parseInt(e.target.getAttribute('data-fee'), 10) || 0);
            }
            if (e.target.matches('[data-vs-area-level]')) {
                areaLoad(e.target.getAttribute('data-vs-area-level'));
            }
            if (e.target.matches('[data-vs-vat]')) {
                var box = document.getElementById('vs-vat-box');
                box && box.classList.toggle('show', e.target.checked);
            }
        });
        form.addEventListener('submit', function () {
            var btn = form.querySelector('[data-vs-place]');
            if (btn) {
                setTimeout(function () {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="vs-spin"></span> Đang xử lý...';
                }, 0);
            }
        });
    };

    // Trang đơn chờ thanh toán: hỏi lại mỗi 5 giây, tiền về thì tải lại trang
    var initPoll = function (el) {
        var url = el.getAttribute('data-vs-poll');
        var n = 0;
        var tick = function () {
            if (document.hidden || n > 360) {
                return;
            }
            n++;
            ajax(url).then(function (res) {
                if (res.paid || res.status !== 'pending') {
                    location.reload();
                }
            }).catch(function () {});
        };
        setInterval(tick, 5000);
    };

    var init = function () {
        document.querySelectorAll('[data-vs-root], .vsb').forEach(function (r) {
            r.classList.add('vs-js');
        });
        document.querySelectorAll('[data-vs-suggest]').forEach(initSuggest);
        document.querySelectorAll('[data-vs-buy]').forEach(initBuy);
        document.querySelectorAll('[data-vs-cart-body]').forEach(initCart);
        document.querySelectorAll('[data-vs-checkout]').forEach(initCheckout);
        document.querySelectorAll('[data-vs-poll]').forEach(initPoll);

        // Bộ lọc tự gửi khi đổi lựa chọn
        document.querySelectorAll('[data-vs-filter]').forEach(function (f) {
            f.addEventListener('change', function () {
                f.submit();
            });
        });
        document.querySelectorAll('[data-vs-autosubmit]').forEach(function (s) {
            s.addEventListener('change', function () {
                var f = s.form || document.getElementById(s.getAttribute('form'));
                f && f.submit();
            });
        });
        // Ảnh thu nhỏ
        document.querySelectorAll('[data-vs-thumb]').forEach(function (b) {
            b.addEventListener('click', function () {
                var root = rootOf(b);
                var main = root.querySelector('[data-vs-main-img]');
                main && (main.src = b.getAttribute('data-vs-thumb'));
                b.parentNode.querySelectorAll('button').forEach(function (x) {
                    x.classList.toggle('active', x === b);
                });
            });
        });
        // Hỏi lại trước thao tác hủy, xóa
        document.addEventListener('submit', function (e) {
            var f = e.target;
            if (f.hasAttribute('data-vs-confirm') && !f.hasAttribute('data-vs-cart-form') && !window.confirm(f.getAttribute('data-vs-confirm'))) {
                e.preventDefault();
            }
        });
        // Nút thêm nhanh ở block (sản phẩm không có lựa chọn)
        document.addEventListener('click', function (e) {
            var b = e.target.closest('[data-vs-add]');
            if (!b) {
                return;
            }
            var box = b.closest('[data-cart]');
            if (!box) {
                return;
            }
            e.preventDefault();
            var fd = new FormData();
            fd.append('action', 'add');
            fd.append('product_id', b.getAttribute('data-vs-add'));
            fd.append('qty', '1');
            b.classList.add('disabled');
            addToCart(box, fd, function (res) {
                b.classList.remove('disabled');
                if (res.status !== 'success' && b.href) {
                    location.href = b.href;
                }
            });
        });
    };

    // ------------------------------------------------------------------
    // Yêu thích: nút trái tim trên thẻ sản phẩm và trang chi tiết
    // ------------------------------------------------------------------
    document.addEventListener('submit', function (e) {
        var form = e.target.closest('[data-vs-wish]');
        if (!form) {
            return;
        }
        e.preventDefault();
        var btn = form.querySelector('[data-vs-wish-id]');
        if (!btn || btn.classList.contains('busy')) {
            return;
        }
        var id = btn.getAttribute('data-vs-wish-id');
        btn.classList.add('busy');
        ajax(form.getAttribute('action'), new FormData(form)).then(function (res) {
            btn.classList.remove('busy');
            if (res.status !== 'success') {
                toast(res.mess || 'Lỗi', true, res.login ? {url: res.login, text: 'Đăng nhập'} : null);
                return;
            }
            document.querySelectorAll('[data-vs-wish-id="' + id + '"]').forEach(function (b) {
                b.classList.toggle('on', !!res.wished);
                b.setAttribute('aria-pressed', res.wished ? 'true' : 'false');
                b.setAttribute('title', res.wished ? 'Bỏ khỏi yêu thích' : 'Thêm vào yêu thích');
                var icon = b.querySelector('i');
                icon && (icon.className = (res.wished ? 'fa-solid' : 'fa-regular') + ' fa-heart');
            });
            document.querySelectorAll('[data-vs-wish-count]').forEach(function (el) {
                el.textContent = res.count;
            });
            // Trang danh sách yêu thích: bỏ thẻ sản phẩm vừa bỏ thích
            var page = form.closest('[data-vs-wishlist]');
            if (page && !res.wished) {
                var card = form.closest('.vs-card');
                card && card.remove();
                if (!page.querySelector('.vs-card')) {
                    location.reload();
                }
            }
            toast(res.mess);
        }).catch(function () {
            btn.classList.remove('busy');
            toast('Không kết nối được, vui lòng thử lại', true);
        });
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
