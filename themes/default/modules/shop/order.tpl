<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}">
    {if $JUST_PLACED}
    <div class="vs-secure-bar">
        <a href="{$HOME_LINK}"><i class="fa-solid fa-store" aria-hidden="true"></i> {$CONFIG.shop_name}</a>
        {include file='steps.tpl' STEP=$STEP STEP_NOTE=$STEP_NOTE}
        <span><i class="fa-solid fa-lock" aria-hidden="true"></i> Kết nối bảo mật{if $CONFIG.hotline} • Hotline: <b>{$CONFIG.hotline}</b>{/if}</span>
    </div>
    {else}
    {$NAV}
    {/if}
    {include file='flash.tpl'}

    {if $ORDER.is_paid}
    <div class="vs-hero vs-hero-ok">
        <div class="vs-hero-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></div>
        <div>
            <h1>{if $ORDER.status eq 'completed'}Đơn hàng đã giao thành công!{else}Đặt hàng &amp; thanh toán thành công!{/if}</h1>
            <p>Cảm ơn bạn <b>{$ORDER.name}</b>, đơn hàng của bạn đã được xác nhận và thanh toán.</p>
            <div class="vs-hero-facts">
                <div><small>Mã đơn hàng</small><b>{$ORDER.code}</b></div>
                <div><small>Trạng thái</small><b class="vs-green"><i class="fa-solid fa-circle" aria-hidden="true"></i> {$ORDER.status_text|upper}</b></div>
                <div><small>Thông báo</small><b>{if $ORDER.email}Thông tin đơn hàng đã được gửi qua email {$ORDER.email}{else}Bạn có thể xem lại đơn trong mục Đơn hàng của tôi{/if}</b></div>
            </div>
        </div>
    </div>
    {elseif $ORDER.is_cod}
    <div class="vs-hero vs-hero-ok">
        <div class="vs-hero-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></div>
        <div>
            <h1>Đặt hàng thành công!</h1>
            <p>Cảm ơn bạn <b>{$ORDER.name}</b>. Bạn thanh toán <b>{$ORDER.total|money}</b> khi nhận hàng.</p>
            <div class="vs-hero-facts">
                <div><small>Mã đơn hàng</small><b>{$ORDER.code}</b></div>
                <div><small>Trạng thái</small><b class="vs-green"><i class="fa-solid fa-circle" aria-hidden="true"></i> {$ORDER.status_text|upper}</b></div>
                <div><small>Phương thức</small><b>{$ORDER.pay_text}</b></div>
            </div>
        </div>
    </div>
    {elseif $ORDER.status eq 'pending'}
    <div class="vs-hero vs-hero-wait" data-vs-poll="{$CHECK_URL}">
        <div class="vs-hero-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></div>
        <div>
            <h1>Đơn hàng đang chờ thanh toán</h1>
            <p>Cảm ơn bạn <b>{$ORDER.name}</b>. {if $ORDER.can_pay}{if $EXPIRE_TEXT}Hãy thanh toán trước <b>{$EXPIRE_TEXT}</b>, quá hạn đơn sẽ tự hủy.{else}Cửa hàng xử lý đơn sau khi nhận được tiền.{/if}{else}Đơn đã quá hạn thanh toán.{/if}</p>
            <div class="vs-hero-facts">
                <div><small>Mã đơn hàng</small><b>{$ORDER.code}</b></div>
                <div><small>Số tiền</small><b>{$ORDER.total|money}</b></div>
                <div><small>Phương thức</small><b>{$ORDER.pay_text}</b></div>
            </div>
            {if $PAY_INFO}<div class="mt-3">{$PAY_INFO}</div>{/if}
            {if $CAN_START}
            <form method="post" action="{$ACTION}" class="mt-3">
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="pay">
                <button type="submit" class="vs-btn vs-btn-lg"><i class="fa-solid fa-qrcode" aria-hidden="true"></i> Thanh toán ngay</button>
            </form>
            <p class="vs-muted small mt-2">Trang này tự cập nhật khi tiền về.</p>
            {/if}
        </div>
    </div>
    {else}
    <div class="vs-hero vs-hero-off">
        <div class="vs-hero-icon"><i class="fa-solid fa-xmark" aria-hidden="true"></i></div>
        <div>
            <h1>Đơn hàng {$ORDER.status_text|lower}</h1>
            <p>{if $ORDER.cancel_reason}Lý do: {$ORDER.cancel_reason}{/if}{if $ORDER.status eq 'refunded' and $ORDER.paid gt 0} Cửa hàng đã hoàn tiền hoặc sẽ liên hệ để hoàn tiền cho bạn.{/if}</p>
            <div class="vs-hero-facts"><div><small>Mã đơn hàng</small><b>{$ORDER.code}</b></div></div>
        </div>
    </div>
    {/if}

    <div class="vs-order">
        <div class="vs-order-main">
            <section class="vs-box vs-sec">
                <h2>Thông tin đơn hàng &amp; giao hàng <small>/ Order &amp; shipping details</small></h2>
                <p>Người nhận: <b>{$ORDER.name}</b> <span class="vs-dot">•</span> Số điện thoại: <b>{$ORDER.phone}</b>{if $ORDER.email} <span class="vs-dot">•</span> Email: <b>{$ORDER.email}</b>{/if}</p>
                <p>Địa chỉ nhận hàng: <b>{$ORDER.address}{if $ORDER.area_text}, {$ORDER.area_text|escape:"html"}{/if}</b></p>
                <p>Hình thức giao hàng: <b>{$ORDER.ship_title}{if $ORDER.ship_note} ({$ORDER.ship_note}){/if}</b>{if $ORDER.tracking_code} <span class="vs-dot">•</span> Mã vận đơn: <b>{$ORDER.tracking_code}</b>{/if}</p>
                {if $ORDER.vat}<p>Hóa đơn doanh nghiệp: <b>{$ORDER.company_name}</b> <span class="vs-dot">•</span> MST: <b>{$ORDER.company_tax}</b><br>Địa chỉ: {$ORDER.company_address}</p>{/if}
                {if $ORDER.note}<p>Ghi chú: {$ORDER.note}</p>{/if}
            </section>
            {if $ORDER.status neq 'cancelled' and $ORDER.status neq 'refunded'}
            <section class="vs-box vs-sec">
                <h2>Tiến độ đơn hàng <small>/ Delivery tracking timeline</small></h2>
                <ol class="vs-timeline">
                    {foreach from=$TIMELINE item=s}<li class="{if $s.done}done{/if}"><span class="vs-tl-dot">{if $s.done}<i class="fa-solid fa-check" aria-hidden="true"></i>{/if}</span><b>{$s.title}</b>{if $s.time}<small><i class="fa-solid fa-check" aria-hidden="true"></i> {$s.time|vsdate:'d/m'}</small>{/if}</li>{/foreach}
                </ol>
            </section>
            {/if}
            <section class="vs-box vs-sec">
                <h2>Sản phẩm đã đặt <small>/ Ordered item summary</small></h2>
                {foreach from=$ITEMS item=i}
                <div class="vs-oitem">
                    <img src="{$i.image_url}" alt="" loading="lazy">
                    <div>
                        <b>{$i.title}</b>
                        <small>{foreach from=$i.options item=o name=op}{$o.label}: {$o.value}{if not $smarty.foreach.op.last} • {/if}{/foreach}{if not empty($i.options)} • {/if}Số lượng: {$i.qty}</small>
                        {if $i.sku}<small>SKU: {$i.sku}</small>{/if}
                    </div>
                    <span>{$i.total|money}</span>
                </div>
                {/foreach}
            </section>
            {if not empty($LOGS)}
            <section class="vs-box vs-sec">
                <h2>Lịch sử đơn hàng</h2>
                <ul class="vs-logs">{foreach from=$LOGS item=l}<li><small>{$l.add_time|vsdate:'H:i d/m/Y'}</small> {$l.note}</li>{/foreach}</ul>
            </section>
            {/if}
        </div>
        <aside class="vs-order-side">
            <div class="vs-box vs-summary">
                <h2>Tóm tắt thanh toán <small>/ Payment receipt summary</small></h2>
                <div class="vs-sum-row"><span>Phương thức:</span><b>{$ORDER.pay_text}{if $ORDER.is_paid} — Thành công{/if}</b></div>
                <div class="vs-sum-row"><span>Tạm tính:</span><b>{$ORDER.subtotal|money}</b></div>
                {if $ORDER.group_discount}<div class="vs-sum-row vs-red"><span>{$ORDER.group_label} (-{$ORDER.group_pct|round}%):</span><b>-{$ORDER.group_discount|money}</b></div>{/if}
                {if $ORDER.coupon_discount}<div class="vs-sum-row vs-red"><span>Mã giảm giá ({$ORDER.coupon_code}):</span><b>-{$ORDER.coupon_discount|money}</b></div>{/if}
                {foreach from=$ORDER.extra_discounts item=d}<div class="vs-sum-row vs-red"><span>{$d.label}:</span><b>-{$d.amount|money}</b></div>{/foreach}
                <div class="vs-sum-row"><span>Phí vận chuyển:</span><b>{if $ORDER.ship_fee gt 0}{$ORDER.ship_fee|money}{else}Miễn phí{/if}</b></div>
                <div class="vs-sum-total"><span>{if $ORDER.is_paid}Tổng đã thanh toán:{else}Tổng cần thanh toán:{/if}</span><b>{$ORDER.total|money}</b></div>
                {if $CONFIG.vat_note}<div class="vs-ok-note"><i class="fa-solid fa-check" aria-hidden="true"></i> Giá {$CONFIG.vat_note|lower} VAT</div>{/if}
                {$ADDON_HTML|default:''}
                <a class="vs-btn vs-btn-lg w-100 mt-3" href="{$INVOICE_LINK}" target="_blank" rel="noopener"><i class="fa-solid fa-download" aria-hidden="true"></i> Tải hóa đơn &amp; biên lai (PDF)</a>
                <div class="vs-btn-pair">
                    <a class="vs-btn vs-btn-light" href="{$MYORDERS_LINK}"><i class="fa-solid fa-box" aria-hidden="true"></i> Theo dõi đơn hàng</a>
                    <a class="vs-btn vs-btn-light" href="{$HOME_LINK}"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Tiếp tục mua sắm</a>
                </div>
                {if $ORDER.status eq 'completed' or $ORDER.status eq 'cancelled' or $ORDER.status eq 'refunded'}
                <form method="post" action="{$CART_ACTION}" class="mt-2">
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <input type="hidden" name="action" value="reorder">
                    <input type="hidden" name="code" value="{$ORDER.code}">
                    {if not $ORDER.userid}<input type="hidden" name="t" value="{$ORDER.token}">{/if}
                    <button type="submit" class="vs-btn vs-btn-outline w-100"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Mua lại</button>
                </form>
                {/if}
                {if $ORDER.can_cancel}
                <details class="vs-cancel mt-3">
                    <summary>Hủy đơn hàng</summary>
                    <form method="post" action="{$ACTION}" data-vs-confirm="Bạn chắc chắn hủy đơn {$ORDER.code}?">
                        <input type="hidden" name="checkss" value="{$CHECKSS}">
                        <input type="hidden" name="action" value="cancel">
                        <input class="form-control form-control-sm mb-2" name="reason" maxlength="200" placeholder="Lý do hủy (không bắt buộc)">
                        <button type="submit" class="vs-btn vs-btn-sm vs-btn-danger">Xác nhận hủy</button>
                    </form>
                </details>
                {/if}
            </div>
            <div class="vs-box vs-summary mt-3">
                <h2>Hỗ trợ khách hàng <small>/ Support</small></h2>
                {if $CONFIG.hotline}<p><i class="fa-solid fa-phone" aria-hidden="true"></i> Hotline hỗ trợ: <b>{$CONFIG.hotline}</b></p>{/if}
                {if $CONFIG.email}<p><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email: <b>{$CONFIG.email}</b></p>{/if}
                <p class="vs-muted small mb-0">Cần hỗ trợ? Hãy liên hệ và báo mã đơn {$ORDER.code}.</p>
            </div>
        </aside>
    </div>
    {$FOOTER}
</div>
