{if empty($LINES)}
<div class="vs-box vs-empty">
    <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
    <p>Giỏ hàng đang trống.</p>
    <a class="vs-btn" href="{$HOME_LINK}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Tiếp tục mua sắm</a>
</div>
{else}
<div class="vs-cart">
    <div class="vs-box vs-cart-list">
        <div class="vs-cart-head">
            <form method="post" action="{$ACTION}" class="d-inline" data-vs-cart-form>
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="check_all">
                <input type="hidden" name="value" value="{if $ALL_CHECKED}0{else}1{/if}">
                <button type="submit" class="vs-check-btn{if $ALL_CHECKED} on{/if}" aria-pressed="{if $ALL_CHECKED}true{else}false{/if}"><span class="vs-box-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span> Chọn tất cả ({count($LINES)} sản phẩm)</button>
            </form>
            <span class="vs-dot">•</span>
            <form method="post" action="{$ACTION}" class="d-inline" data-vs-cart-form data-vs-confirm="Xóa các sản phẩm đã chọn khỏi giỏ?">
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="remove_checked">
                <button type="submit" class="vs-link-btn"{if not $CHECKED_COUNT} disabled{/if}>Xóa các mục đã chọn</button>
            </form>
        </div>
        {foreach from=$LINES item=l}
        <div class="vs-cart-line{if $l.error neq ''} has-error{/if}">
            <form method="post" action="{$ACTION}" data-vs-cart-form>
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="check">
                <input type="hidden" name="id" value="{$l.id}">
                <input type="hidden" name="value" value="{if $l.checked}0{else}1{/if}">
                <button type="submit" class="vs-check-btn{if $l.checked} on{/if}" aria-pressed="{if $l.checked}true{else}false{/if}" aria-label="Chọn sản phẩm"><span class="vs-box-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span></button>
            </form>
            <a class="vs-cart-img" href="{$l.product.link}"><img src="{$l.image|default:$l.product.thumb_url}" alt="" loading="lazy"></a>
            <div class="vs-cart-info">
                <a class="vs-cart-title" href="{$l.product.link}">{if $l.error eq 'missing'}Sản phẩm không còn bán{else}{$l.product.title}{/if}</a>
                {if $l.error neq 'missing'}<div class="vs-muted small">{if $l.product.brand_title}Thương hiệu: {$l.product.brand_title} • {/if}SKU: {$l.sku}</div>{/if}
                {if not empty($l.options)}<div class="vs-tags">{foreach from=$l.options item=o}<span>{$o.label}: {$o.value}</span>{/foreach}</div>{/if}
                {if $l.error eq 'stock'}<div class="vs-red small"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Sản phẩm đã hết hàng</div>
                {elseif $l.error eq 'stock_left'}<div class="vs-red small"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Chỉ còn {$l.stock} sản phẩm, hãy giảm số lượng</div>
                {elseif $l.error eq 'variant' or $l.error eq 'missing'}<div class="vs-red small"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Lựa chọn này không còn bán, hãy xóa khỏi giỏ</div>{/if}
            </div>
            <div class="vs-cart-price">
                <b>{$l.unit|money}</b>
                {if $MEMBER[0] gt 0 and not $l.no_group}<small class="vs-red">{$MEMBER[1]} -{$MEMBER[0]|round}%: {($l.unit*(100-$MEMBER[0])/100)|round|money}</small>{/if}
            </div>
            <form method="post" action="{$ACTION}" class="vs-qty" data-vs-cart-form data-vs-qty>
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="qty">
                <input type="hidden" name="id" value="{$l.id}">
                <button type="submit" name="step" value="minus" data-vs-step="-1" aria-label="Giảm">−</button>
                <input type="number" name="qty" value="{$l.qty}" min="0" max="{$CONFIG.max_qty}" inputmode="numeric" aria-label="Số lượng" data-vs-qty-input>
                <button type="submit" name="step" value="plus" data-vs-step="1" aria-label="Tăng">+</button>
            </form>
            <div class="vs-cart-total">{if $MEMBER[0] gt 0 and not $l.no_group}{($l.total*(100-$MEMBER[0])/100)|round|money}{else}{$l.total|money}{/if}</div>
            <form method="post" action="{$ACTION}" data-vs-cart-form>
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="id" value="{$l.id}">
                <button type="submit" class="vs-link-btn vs-del"><i class="fa-regular fa-trash-can" aria-hidden="true"></i> Xóa</button>
            </form>
        </div>
        {/foreach}
    </div>

    <aside class="vs-box vs-summary">
        <h2>Tóm tắt đơn hàng</h2>
        <div class="vs-sum-row"><span>Tạm tính ({$TOTALS.qty} sản phẩm):</span><b>{$TOTALS.subtotal|money}</b></div>
        {if $TOTALS.group_discount}<div class="vs-sum-row vs-red"><span>{$TOTALS.group_label} (-{$TOTALS.group_pct|round}%):</span><b>-{$TOTALS.group_discount|money}</b></div>{/if}
        {if $TOTALS.coupon_discount}<div class="vs-sum-row vs-green"><span>Mã giảm giá ({$TOTALS.coupon_code}):</span><b>-{$TOTALS.coupon_discount|money}</b></div>{/if}
        {foreach from=$TOTALS.discounts item=d}<div class="vs-sum-row vs-green"><span>{$d.label}:</span><b>-{$d.amount|money}</b></div>{/foreach}
        <div class="vs-sum-row"><span>Phí vận chuyển:</span><b>Tính ở bước sau</b></div>
        <div class="vs-sum-row"><span>Thuế VAT ({$CONFIG.vat_rate}%):</span><b>{$CONFIG.vat_note}</b></div>
        <form method="post" action="{$ACTION}" class="vs-coupon" data-vs-cart-form>
            <input type="hidden" name="checkss" value="{$CHECKSS}">
            {if $TOTALS.coupon_code}
            <input type="hidden" name="action" value="coupon_remove">
            <span class="vs-coupon-on"><i class="fa-solid fa-ticket" aria-hidden="true"></i> {$TOTALS.coupon_code}</span>
            <button type="submit" class="vs-link-btn">Bỏ mã</button>
            {else}
            <input type="hidden" name="action" value="coupon">
            <input type="text" name="coupon" value="{$TOTALS.coupon_input}" placeholder="Nhập mã giảm giá / voucher..." maxlength="30" aria-label="Mã giảm giá">
            <button type="submit" class="vs-link-btn">Áp dụng</button>
            {/if}
        </form>
        {if $TOTALS.coupon_error and $TOTALS.coupon_input}<div class="vs-red small mb-2">{$TOTALS.coupon_error}</div>{/if}
        {$ADDON_HTML|default:''}
        <div class="vs-sum-total"><span>Tổng thanh toán:</span><b>{$TOTALS.total|money}</b></div>
        {if $CONFIG.vat_note}<div class="vs-ok-note"><i class="fa-solid fa-check" aria-hidden="true"></i> Giá {$CONFIG.vat_note|lower} VAT</div>{/if}
        {if $CHECKED_COUNT and not $HAS_ERROR}
        <a class="vs-btn vs-btn-lg w-100 mt-3" href="{$CHECKOUT_LINK}">Tiến hành thanh toán <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        {else}
        <button type="button" class="vs-btn vs-btn-lg w-100 mt-3" disabled>Tiến hành thanh toán</button>
        <div class="vs-muted small mt-2 text-center">{if not $CHECKED_COUNT}Hãy chọn ít nhất một sản phẩm.{else}Hãy sửa các sản phẩm báo lỗi trước khi thanh toán.{/if}</div>
        {/if}
        <a class="vs-back" href="{$HOME_LINK}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Tiếp tục mua sắm</a>
    </aside>
</div>
{/if}
