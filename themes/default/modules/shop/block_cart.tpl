<div class="vsb vsb-cart{if empty($LINES)} is-empty{/if}" data-vs-mini-cart="{$CART_URL}">
    <div class="vsb-head">{if $BLOCK.title}{$BLOCK.title}{else}Giỏ hàng của bạn{/if}&nbsp;<span class="vs-muted fw-normal">(<span data-vs-mini-count>{$TOTALS.qty}</span> sản phẩm)</span></div>
    <div data-vs-mini-lines>
        {foreach from=$LINES item=l}
        <div class="vsb-cart-line"><img src="{$l.image}" alt=""><div><b>{$l.product.title}</b><small>SL: {$l.qty} • <strong>{$l.total|money}</strong></small></div></div>
        {foreachelse}
        <p class="vs-muted my-2">Giỏ hàng đang trống.</p>
        {/foreach}
    </div>
    <div class="vsb-cart-sum"><span>Tạm tính:</span><b data-vs-mini-sum>{($TOTALS.subtotal - $TOTALS.group_discount)|money}</b></div>
    <a class="vs-btn w-100" href="{$CHECKOUT_LINK}">Tiến hành thanh toán <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    <a class="d-block text-center mt-2 small" href="{$CART_LINK}">Xem giỏ hàng</a>
</div>
