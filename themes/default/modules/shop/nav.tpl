<nav class="vs-nav" aria-label="Cửa hàng">
    <div class="vs-nav-links">
        <a href="{$HOME_LINK}"{if $ACTIVE eq 'main'} class="active"{/if}>Trang chủ</a>
        <a href="{$ALL_LINK}"{if $ACTIVE eq 'products'} class="active"{/if}>Sản phẩm</a>
        <a href="{$PROMO_LINK}"{if $ACTIVE eq 'promo'} class="active"{/if}>Chương trình ưu đãi</a>
        <a href="{$MYORDERS_LINK}"{if $ACTIVE eq 'myorders'} class="active"{/if}>Đơn hàng của tôi</a>
        {if $IS_USER}<a href="{$WISH_LINK}"{if $ACTIVE eq 'wishlist'} class="active"{/if}>Yêu thích (<span data-vs-wish-count>{$WISH_COUNT}</span>)</a>{/if}
        <a href="{$CART_LINK}"{if $ACTIVE eq 'cart'} class="active"{/if}>Giỏ hàng (<span data-vs-cart-count>{$CART_COUNT}</span>)</a>
    </div>
    <form class="vs-nav-search" method="get" action="{$ACTION.url}" role="search">
        {foreach from=$ACTION.hidden key=name item=value}<input type="hidden" name="{$name}" value="{$value}">{/foreach}
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" name="q" placeholder="Tìm kiếm..." aria-label="Tìm sản phẩm" autocomplete="off" data-vs-suggest="{$SEARCH_URL}">
    </form>
</nav>
