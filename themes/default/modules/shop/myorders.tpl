<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}">
    {$NAV}
    {include file='flash.tpl'}
    <header class="vs-head">
        <h1>Đơn hàng của tôi</h1>
        <p>Quản lý lịch sử mua hàng, trạng thái vận chuyển và hóa đơn của bạn.</p>
    </header>
    {$ADDON_HTML|default:''}
    <div class="vs-stats">
        <div class="vs-box"><i class="fa-solid fa-box" aria-hidden="true"></i><div><b>{$STATS.bought}</b><small>đơn hàng đã mua</small></div></div>
        <div class="vs-box"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><div><b>{$STATS.shipping}</b><small>đang giao</small></div></div>
        <div class="vs-box"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><div><b>{$STATS.completed}</b><small>đã hoàn thành</small></div></div>
        <div class="vs-box"><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i><div><b>{$STATS.spent|money}</b><small>tổng chi tiêu</small></div></div>
    </div>
    <div class="vs-otabs">
        <div class="vs-pills">
            <a href="{$TAB_LINKS.all}" class="{if $TAB eq 'all'}active{/if}">Tất cả ({$TAB_COUNTS.all})</a>
            <a href="{$TAB_LINKS.pending}" class="{if $TAB eq 'pending'}active{/if}">Chờ thanh toán ({$TAB_COUNTS.pending})</a>
            <a href="{$TAB_LINKS.processing}" class="{if $TAB eq 'processing'}active{/if}">Đang xử lý ({$TAB_COUNTS.processing})</a>
            <a href="{$TAB_LINKS.shipping}" class="{if $TAB eq 'shipping'}active{/if}">Đang giao ({$TAB_COUNTS.shipping})</a>
            <a href="{$TAB_LINKS.completed}" class="{if $TAB eq 'completed'}active{/if}">Đã hoàn thành ({$TAB_COUNTS.completed})</a>
            <a href="{$TAB_LINKS.cancelled}" class="{if $TAB eq 'cancelled'}active{/if}">Đã hủy ({$TAB_COUNTS.cancelled})</a>
        </div>
        <form class="vs-osearch" method="get" action="{$FORM.url}">
            {foreach from=$FORM.hidden key=name item=value}<input type="hidden" name="{$name}" value="{$value}">{/foreach}
            {if $TAB neq 'all'}<input type="hidden" name="tab" value="{$TAB}">{/if}
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="q" value="{$Q}" placeholder="Tìm kiếm theo mã đơn hàng hoặc tên sản phẩm..." aria-label="Tìm đơn hàng">
        </form>
    </div>
    {foreach from=$ORDERS item=o}
    <div class="vs-box vs-ocard">
        <div class="vs-ocard-head">
            <span>Mã đơn hàng: <b>{$o.code}</b></span><span class="vs-dot">•</span><span>Ngày đặt: {$o.add_time|vsdate:'d/m/Y'}</span><span class="vs-dot">•</span>
            <span class="vs-status vs-status-{$o.status_tone}">{$o.status_text|upper}</span>
            <span class="vs-ocard-note">{if $o.status eq 'completed'}Đã giao thành công ngày {$o.done_time|vsdate:'d/m/Y'}{elseif $o.status eq 'pending'}{if $o.can_pay}Thanh toán trước {$o.pay_expire|vsdate:'H:i d/m'}{else}Quá hạn thanh toán{/if}{elseif $o.status eq 'shipping' and $o.tracking_code}Mã vận đơn: {$o.tracking_code}{elseif $o.ship_note}{$o.ship_note}{/if}</span>
        </div>
        <div class="vs-ocard-body">
            {if not empty($o.items)}{assign var=first value=$o.items[0]}
            <img src="{$first.image_url}" alt="" loading="lazy">
            <div class="vs-ocard-info">
                <b>{$first.title}</b>
                <small>{foreach from=$first.options item=op name=f}{$op.label}: {$op.value}{if not $smarty.foreach.f.last} • {/if}{/foreach}{if not empty($first.options)} • {/if}Số lượng: {$first.qty}</small>
                {if count($o.items) gt 1}<small class="vs-muted">và {count($o.items)-1} sản phẩm khác</small>{/if}
            </div>
            {/if}
            <div class="vs-ocard-total"><small>Tổng tiền:</small><b>{$o.total|money}</b><small>{if $o.is_paid}Đã thanh toán{elseif $o.status eq 'refunded'}Đã hoàn tiền{elseif $o.status eq 'cancelled'}Đã hủy{else}Chờ thanh toán{/if} • {$o.pay_text}</small></div>
            <div class="vs-ocard-actions">
                <a class="vs-btn vs-btn-sm" href="{$o.link}">{if $o.can_pay}Thanh toán{else}Xem chi tiết{/if}</a>
                <a class="vs-btn vs-btn-sm vs-btn-light" href="{$o.invoice_link}" target="_blank" rel="noopener"><i class="fa-solid fa-download" aria-hidden="true"></i> Tải hóa đơn PDF</a>
                <form method="post" action="{$CART_ACTION}" class="d-inline">
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <input type="hidden" name="action" value="reorder">
                    <input type="hidden" name="code" value="{$o.code}">
                    <button type="submit" class="vs-btn vs-btn-sm vs-btn-light">Mua lại</button>
                </form>
            </div>
        </div>
    </div>
    {foreachelse}
    <div class="vs-box vs-empty"><i class="fa-solid fa-box-open" aria-hidden="true"></i><p>{if $Q neq '' or $TAB neq 'all'}Không có đơn hàng phù hợp.{else}Bạn chưa có đơn hàng nào.{/if}</p><a class="vs-btn" href="{$HOME_LINK}">Mua sắm ngay</a></div>
    {/foreach}
    {if $PAGES}<div class="vs-pages">{$PAGES}</div>{/if}
    {$FOOTER}
</div>
