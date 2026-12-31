<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}" data-vs-wishlist>
    {$NAV}
    {include file='flash.tpl'}
    <header class="vs-head">
        <h1>Sản phẩm yêu thích</h1>
        <p>{if $IS_USER}Các sản phẩm bạn đã lưu để xem và mua sau.{else}Lưu sản phẩm bạn thích để xem lại và mua sau.{/if}</p>
    </header>
    {if not $IS_USER}
    <div class="vs-box vs-wish-empty">
        <i class="fa-regular fa-heart" aria-hidden="true"></i>
        <p>Hãy đăng nhập để xem và lưu sản phẩm yêu thích.</p>
        <a class="vs-btn" href="{$LOGIN_LINK}">Đăng nhập</a>
    </div>
    {elseif empty($PRODUCTS)}
    <div class="vs-box vs-wish-empty" data-vs-wish-empty>
        <i class="fa-regular fa-heart" aria-hidden="true"></i>
        <p>Chưa có sản phẩm yêu thích. Bấm biểu tượng trái tim trên sản phẩm để lưu lại.</p>
        <a class="vs-btn" href="{$ALL_LINK}">Xem sản phẩm</a>
    </div>
    {else}
    <div class="vs-grid">{foreach from=$PRODUCTS item=p}{include file='card_grid.tpl' p=$p}{/foreach}</div>
    {/if}
    {$FOOTER}
</div>
