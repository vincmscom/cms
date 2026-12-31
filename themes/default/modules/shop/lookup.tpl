<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}">
    {$NAV}
    {include file='flash.tpl'}
    <header class="vs-head">
        <h1>Tra cứu đơn hàng</h1>
        <p><a href="{$LOGIN_LINK}">Đăng nhập</a> để xem toàn bộ đơn hàng của bạn, hoặc tra cứu đơn đặt khi chưa đăng nhập.</p>
    </header>
    <div class="row g-4">
        <div class="col-lg-6">
            <form class="vs-box vs-sec" method="post" action="{$ACTION}">
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="action" value="lookup">
                {if $ERROR}<div class="alert alert-danger">{$ERROR}</div>{/if}
                <label class="form-label" for="vs-lk-code">Mã đơn hàng</label>
                <input class="form-control mb-3" id="vs-lk-code" name="code" value="{$LOOKUP.code}" placeholder="DH-26123456" required maxlength="20">
                <label class="form-label" for="vs-lk-contact">Số điện thoại hoặc email đặt hàng</label>
                <input class="form-control mb-3" id="vs-lk-contact" name="contact" value="{$LOOKUP.contact}" required maxlength="100">
                <button type="submit" class="vs-btn">Tra cứu</button>
            </form>
        </div>
        {if not empty($RECENT)}
        <div class="col-lg-6">
            <div class="vs-box vs-sec">
                <h2>Đơn vừa đặt trên thiết bị này</h2>
                <ul class="vs-logs">{foreach from=$RECENT item=o}<li><a href="{$o.link}"><b>{$o.code}</b></a> • {$o.total|money} • <span class="vs-status vs-status-{$o.status_tone}">{$o.status_text}</span></li>{/foreach}</ul>
            </div>
        </div>
        {/if}
    </div>
    {$FOOTER}
</div>
