<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}">
    <div class="vs-secure-bar">
        <a href="{$CART_LINK}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Giỏ hàng</a>
        {include file='steps.tpl' STEP=2 STEP_NOTE=''}
        <span><i class="fa-solid fa-lock" aria-hidden="true"></i> Kết nối bảo mật{if $CONFIG.hotline} • Hotline: <b>{$CONFIG.hotline}</b>{/if}</span>
    </div>
    {include file='flash.tpl'}
    {if not empty($ERRORS.form)}<div class="alert alert-danger" role="alert">{$ERRORS.form}</div>{/if}

    <form class="vs-checkout" method="post" action="{$ACTION}" data-vs-checkout novalidate>
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <input type="hidden" name="action" value="place">
        <div class="vs-checkout-main">
            <section class="vs-box vs-sec">
                <h2>Thông tin giao hàng <small>/ Shipping address</small></h2>
                {if not $IS_USER}<p class="vs-muted small">Đã có tài khoản? <a href="{$LOGIN_LINK}">Đăng nhập</a> để trả bằng ví và theo dõi đơn dễ hơn.</p>{/if}
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="vs-name">Người nhận</label>
                        <input class="form-control{if isset($ERRORS.name)} is-invalid{/if}" id="vs-name" name="name" value="{$FORM.name}" maxlength="100" required autocomplete="name">
                        {if isset($ERRORS.name)}<div class="invalid-feedback">{$ERRORS.name}</div>{/if}
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="vs-phone">Số điện thoại</label>
                        <input class="form-control{if isset($ERRORS.phone)} is-invalid{/if}" id="vs-phone" name="phone" value="{$FORM.phone}" maxlength="20" required inputmode="tel" autocomplete="tel">
                        {if isset($ERRORS.phone)}<div class="invalid-feedback">{$ERRORS.phone}</div>{/if}
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="vs-email">Email{if $IS_USER} <span class="vs-muted">(không bắt buộc)</span>{/if}</label>
                        <input type="email" class="form-control{if isset($ERRORS.email)} is-invalid{/if}" id="vs-email" name="email" value="{$FORM.email}" maxlength="100"{if not $IS_USER} required{/if} autocomplete="email">
                        {if isset($ERRORS.email)}<div class="invalid-feedback">{$ERRORS.email}</div>{/if}
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="vs-address">Địa chỉ nhận hàng</label>
                        <input class="form-control{if isset($ERRORS.address)} is-invalid{/if}" id="vs-address" name="address" value="{$FORM.address}" maxlength="255" required autocomplete="street-address" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                        {if isset($ERRORS.address)}<div class="invalid-feedback">{$ERRORS.address}</div>{/if}
                    </div>
                    {if $AREA_READY}
                    <div class="col-12 vs-area" data-vs-area data-url="{$AREA_URL}">
                        <div class="row g-2">
                            <div class="col-md-6"><label class="form-label" for="vs-ap">Tỉnh / thành</label>
                                <select class="form-select{if isset($ERRORS.area)} is-invalid{/if}" id="vs-ap" name="area_province" data-vs-area-level="p"><option value="0">Chọn tỉnh thành</option>{foreach $PROVINCES as $a}<option value="{$a.id}"{if $FORM.area_province eq $a.id} selected{/if}>{$a.name|escape:"html"}</option>{/foreach}</select></div>
                            <div class="col-md-6"><label class="form-label" for="vs-aw">Phường / xã</label>
                                <select class="form-select{if isset($ERRORS.area)} is-invalid{/if}" id="vs-aw" name="area_ward" data-vs-area-level="w"><option value="0">Chọn phường xã</option>{foreach $WARDS as $a}<option value="{$a.id}"{if $FORM.area_ward eq $a.id} selected{/if}>{$a.name|escape:"html"}</option>{/foreach}</select></div>
                        </div>
                        {if isset($ERRORS.area)}<div class="vs-red small mt-1">{$ERRORS.area}</div>{/if}
                        <noscript><button type="submit" class="btn btn-sm btn-outline-secondary mt-2" name="action" value="area">Cập nhật phường xã và phí giao</button></noscript>
                    </div>
                    {/if}
                    <div class="col-12">
                        <label class="form-label" for="vs-note">Ghi chú</label>
                        <input class="form-control" id="vs-note" name="note" value="{$FORM.note}" maxlength="500" placeholder="Ví dụ: giao giờ hành chính">
                    </div>
                </div>
            </section>

            <section class="vs-box vs-sec">
                <h2>Phương thức giao hàng <small>/ Delivery method</small></h2>
                {if isset($ERRORS.ship)}<div class="vs-red small mb-2">{$ERRORS.ship}</div>{/if}
                <div class="vs-choices">
                    {foreach from=$SHIPS item=s}
                    <label class="vs-choice{if not $SHIP_INFO[$s.id].ok} d-none{/if}" data-vs-ship-row="{$s.id}">
                        <input type="radio" name="ship" value="{$s.id}"{if $FORM.ship eq $s.id} checked{/if} data-vs-ship data-fee="{$SHIP_QUOTES[$s.id]}" data-api="{$s.api}">
                        <span class="vs-choice-body">
                            <b>{$s.title} (<span data-vs-ship-price>{if $SHIP_QUOTES[$s.id] gt 0}+{$SHIP_QUOTES[$s.id]|money}{else}Miễn phí{/if}</span>)</b>
                            <small><span data-vs-ship-eta>{if $SHIP_INFO[$s.id].eta}Dự kiến giao {$SHIP_INFO[$s.id].eta}. {/if}</span>{$s.note}{if $s.free_over gt 0 and $SHIP_QUOTES[$s.id] gt 0} • Miễn phí cho đơn từ {$s.free_over|money}{/if}</small>
                        </span>
                    </label>
                    {foreachelse}
                    <p class="vs-red">Cửa hàng chưa có phương thức giao hàng.</p>
                    {/foreach}
                </div>
            </section>

            <section class="vs-box vs-sec">
                <h2>Hóa đơn doanh nghiệp <small>/ Company invoice</small></h2>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="vat" value="1" id="vs-vat"{if $FORM.vat} checked{/if} data-vs-vat aria-controls="vs-vat-box">
                    <label class="form-check-label" for="vs-vat">Xuất hóa đơn VAT cho Công ty / Doanh nghiệp</label>
                </div>
                <div class="vs-vat-box{if $FORM.vat} show{/if}" id="vs-vat-box">
                    <div class="row g-3 mt-1">
                        <div class="col-md-8">
                            <label class="form-label" for="vs-cn">Tên công ty</label>
                            <input class="form-control{if isset($ERRORS.company_name)} is-invalid{/if}" id="vs-cn" name="company_name" value="{$FORM.company_name}" maxlength="250">
                            {if isset($ERRORS.company_name)}<div class="invalid-feedback">{$ERRORS.company_name}</div>{/if}
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="vs-ct">Mã số thuế</label>
                            <input class="form-control{if isset($ERRORS.company_tax)} is-invalid{/if}" id="vs-ct" name="company_tax" value="{$FORM.company_tax}" maxlength="14" inputmode="numeric">
                            {if isset($ERRORS.company_tax)}<div class="invalid-feedback">{$ERRORS.company_tax}</div>{/if}
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="vs-ca">Địa chỉ công ty</label>
                            <input class="form-control{if isset($ERRORS.company_address)} is-invalid{/if}" id="vs-ca" name="company_address" value="{$FORM.company_address}" maxlength="255">
                            {if isset($ERRORS.company_address)}<div class="invalid-feedback">{$ERRORS.company_address}</div>{/if}
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="vs-ce">Email nhận hóa đơn</label>
                            <input type="email" class="form-control{if isset($ERRORS.company_email)} is-invalid{/if}" id="vs-ce" name="company_email" value="{$FORM.company_email}" maxlength="100">
                            {if isset($ERRORS.company_email)}<div class="invalid-feedback">{$ERRORS.company_email}</div>{/if}
                        </div>
                    </div>
                </div>
            </section>

            <section class="vs-box vs-sec">
                <h2>Phương thức thanh toán <small>/ Payment method</small></h2>
                {if isset($ERRORS.pay_method)}<div class="vs-red small mb-2">{$ERRORS.pay_method}</div>{/if}
                <div class="vs-choices">
                    {foreach from=$PAY_LIST item=pm}
                    <label class="vs-choice">
                        <input type="radio" name="pay_method" value="{$pm.code}"{if $FORM.pay_method eq $pm.code} checked{/if}>
                        <span class="vs-choice-body">
                            <b>{if $pm.code eq 'cod'}<i class="fa-solid fa-truck" aria-hidden="true"></i>{elseif $pm.code eq 'bank'}<i class="fa-solid fa-building-columns" aria-hidden="true"></i>{elseif $pm.code eq 'wallet'}<i class="fa-solid fa-wallet" aria-hidden="true"></i>{else}<i class="fa-solid fa-qrcode" aria-hidden="true"></i>{/if} {$pm.title}</b>
                            {if $pm.note}<small>{$pm.note}</small>{/if}
                        </span>
                    </label>
                    {foreachelse}
                    <p class="vs-red">Cửa hàng chưa bật cách thanh toán nào.</p>
                    {/foreach}
                </div>
            </section>
        </div>

        <aside class="vs-box vs-summary vs-sticky">
            <h2>Tóm tắt đơn hàng</h2>
            <div class="vs-sum-items">
                {foreach from=$LINES item=l}
                <div class="vs-sum-item">
                    <img src="{$l.image}" alt="" loading="lazy">
                    <div>
                        <b>{$l.product.title}</b>
                        <small>{foreach from=$l.options item=o name=op}{$o.label}: {$o.value}{if not $smarty.foreach.op.last} • {/if}{/foreach}{if not empty($l.options)} • {/if}Số lượng: {$l.qty}</small>
                    </div>
                    <span>{$l.total|money}</span>
                </div>
                {/foreach}
            </div>
            <div class="vs-sum-row"><span>Tạm tính:</span><b>{$TOTALS.subtotal|money}</b></div>
            {if $TOTALS.group_discount}<div class="vs-sum-row vs-red"><span>{$TOTALS.group_label} (-{$TOTALS.group_pct|round}%):</span><b>-{$TOTALS.group_discount|money}</b></div>{/if}
            {if $TOTALS.coupon_discount}<div class="vs-sum-row vs-green"><span>Mã giảm giá áp dụng ({$TOTALS.coupon_code}):</span><b>-{$TOTALS.coupon_discount|money} <i class="fa-solid fa-check" aria-hidden="true"></i></b></div>{/if}
            {foreach from=$TOTALS.discounts item=d}<div class="vs-sum-row vs-green"><span>{$d.label}:</span><b>-{$d.amount|money}</b></div>{/foreach}
            {$ADDON_HTML|default:''}
            <div class="vs-sum-row"><span>Phí vận chuyển:</span><b data-vs-ship-fee>{if $TOTALS.ship_fee gt 0}{$TOTALS.ship_fee|money}{else}Miễn phí{/if}</b></div>
            <div class="vs-sum-row"><span>Thuế VAT ({$CONFIG.vat_rate}%):</span><b>{$CONFIG.vat_note}</b></div>
            <div class="vs-sum-total"><span>Tổng tiền thanh toán:</span><b data-vs-grand data-base="{$BASE_TOTAL}">{$TOTALS.total|money}</b></div>
            {if $CONFIG.vat_note}<div class="vs-ok-note"><i class="fa-solid fa-check" aria-hidden="true"></i> Giá {$CONFIG.vat_note|lower} VAT</div>{/if}
            {if $CONFIG.terms}<div class="vs-terms small vs-muted">{$CONFIG.terms}</div>{/if}
            <button type="submit" class="vs-btn vs-btn-lg w-100 mt-3"{if empty($PAY_LIST) or empty($SHIPS)} disabled{/if} data-vs-place>Đặt hàng <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            <div class="vs-muted small text-center mt-2">Kết nối bảo mật • Đơn hàng được xác nhận ngay khi thanh toán</div>
            <a class="vs-back" href="{$CART_LINK}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Quay lại giỏ hàng</a>
        </aside>
    </form>
</div>
