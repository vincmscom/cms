<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Hóa đơn {$ORDER.code} - {$CONFIG.shop_name}</title>
    <link rel="stylesheet" href="{$CSS}">
</head>
<body class="vs-print-body">
<div class="vs-print-bar">
    <button type="button" onclick="window.print()">In / Lưu PDF</button>
    <a href="{$ORDER_LINK}">Quay lại đơn hàng</a>
    <span>Chọn “Lưu thành PDF” trong hộp thoại in để tải tệp PDF.</span>
</div>
<div class="vs-invoice">
    <header>
        <div>
            <h1>{$CONFIG.shop_name}</h1>
            <p>{$SITE_NAME}{if $CONFIG.hotline}<br>Hotline: {$CONFIG.hotline}{/if}{if $CONFIG.email}<br>Email: {$CONFIG.email}{/if}</p>
        </div>
        <div class="vs-inv-title">
            <h2>{if $ORDER.is_paid}HÓA ĐƠN BÁN HÀNG &amp; BIÊN LAI{else}PHIẾU ĐẶT HÀNG{/if}</h2>
            <p>Mã đơn: <b>{$ORDER.code}</b><br>Ngày đặt: {$DATE}<br>Trạng thái: <b>{$ORDER.status_text}</b>{if $ORDER.paid_time}<br>Thanh toán: {$ORDER.paid_time|vsdate:'d/m/Y H:i'}{/if}</p>
        </div>
    </header>
    <section class="vs-inv-parties">
        <div>
            <h3>Người nhận</h3>
            <p><b>{$ORDER.name}</b><br>{$ORDER.phone}{if $ORDER.email}<br>{$ORDER.email}{/if}<br>{$ORDER.address}{if $ORDER.area_text}, {$ORDER.area_text|escape:"html"}{/if}</p>
        </div>
        {if $ORDER.vat}
        <div>
            <h3>Thông tin xuất hóa đơn VAT</h3>
            <p><b>{$ORDER.company_name}</b><br>MST: {$ORDER.company_tax}<br>{$ORDER.company_address}{if $ORDER.company_email}<br>{$ORDER.company_email}{/if}</p>
        </div>
        {/if}
        <div>
            <h3>Giao hàng &amp; thanh toán</h3>
            <p>{$ORDER.ship_title}{if $ORDER.tracking_code}<br>Mã vận đơn: {$ORDER.tracking_code}{/if}<br>{$ORDER.pay_text}{if $ORDER.invoice_id}<br>Mã giao dịch: TXN-{$ORDER.invoice_id|string_format:'%08d'}{/if}</p>
        </div>
    </section>
    <table>
        <thead><tr><th>#</th><th>Sản phẩm</th><th>SKU</th><th class="r">Đơn giá</th><th class="r">SL</th><th class="r">Thành tiền</th></tr></thead>
        <tbody>
            {foreach from=$ITEMS item=i name=it}
            <tr><td>{$smarty.foreach.it.iteration}</td><td><b>{$i.title}</b>{if not empty($i.options)}<br><small>{foreach from=$i.options item=o name=op}{$o.label}: {$o.value}{if not $smarty.foreach.op.last}; {/if}{/foreach}</small>{/if}</td><td>{$i.sku}</td><td class="r">{$i.unit_price|money}</td><td class="r">{$i.qty}</td><td class="r">{$i.total|money}</td></tr>
            {/foreach}
        </tbody>
        <tfoot>
            <tr><td colspan="5" class="r">Tạm tính</td><td class="r">{$ORDER.subtotal|money}</td></tr>
            {if $ORDER.group_discount}<tr><td colspan="5" class="r">{$ORDER.group_label} (-{$ORDER.group_pct|round}%)</td><td class="r">-{$ORDER.group_discount|money}</td></tr>{/if}
            {if $ORDER.coupon_discount}<tr><td colspan="5" class="r">Mã giảm giá {$ORDER.coupon_code}</td><td class="r">-{$ORDER.coupon_discount|money}</td></tr>{/if}
            {foreach from=$ORDER.extra_discounts item=d}<tr><td colspan="5" class="r">{$d.label}</td><td class="r">-{$d.amount|money}</td></tr>{/foreach}
            <tr><td colspan="5" class="r">Phí vận chuyển</td><td class="r">{if $ORDER.ship_fee}{$ORDER.ship_fee|money}{else}Miễn phí{/if}</td></tr>
            <tr class="t"><td colspan="5" class="r">{if $ORDER.is_paid}Tổng đã thanh toán{else}Tổng cần thanh toán{/if}</td><td class="r">{$ORDER.total|money}</td></tr>
        </tfoot>
    </table>
    <p class="vs-inv-note">Giá {$CONFIG.vat_note|lower} thuế VAT {$CONFIG.vat_rate}%. Đây là biên lai bán hàng của cửa hàng, hóa đơn điện tử VAT (nếu yêu cầu) được gửi riêng theo quy định.</p>
</div>
<script>if (location.search.indexOf('print=1') > -1) { window.addEventListener('load', function () { window.print(); }); }</script>
</body>
</html>
