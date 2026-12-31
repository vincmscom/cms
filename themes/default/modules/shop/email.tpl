<div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#1f2937;max-width:640px;margin:0 auto">
    <h2 style="color:#0e9f6e;margin:0 0 12px">{$CONFIG.shop_name}</h2>
    {if $TYPE eq 'admin'}
    <p>Có đơn hàng mới <b>{$ORDER.code}</b> của <b>{$ORDER.name}</b> ({$ORDER.phone}), tổng <b>{$ORDER.total|money}</b>, thanh toán bằng {$ORDER.pay_text}.</p>
    <p><a href="{$ADMIN_LINK}">Xem đơn trong trang quản trị</a></p>
    {else}
    <p>Chào {$ORDER.name},</p>
    {if $TYPE eq 'new'}<p>Cảm ơn bạn đã đặt hàng. Mã đơn của bạn là <b>{$ORDER.code}</b>. {if $ORDER.status eq 'pending'}Đơn sẽ được xử lý ngay khi cửa hàng nhận được thanh toán, hạn thanh toán: <b>{$ORDER.pay_expire|vsdate:'H:i d/m/Y'}</b>.{/if}</p>
    {elseif $TYPE eq 'paid'}<p>Cửa hàng đã nhận <b>{$ORDER.total|money}</b> cho đơn <b>{$ORDER.code}</b>. Đơn hàng đang được chuẩn bị.</p>
    {elseif $TYPE eq 'shipping'}<p>Đơn <b>{$ORDER.code}</b> đã được giao cho đơn vị vận chuyển{if $ORDER.tracking_code}, mã vận đơn <b>{$ORDER.tracking_code}</b>{/if}.</p>
    {elseif $TYPE eq 'completed'}<p>Đơn <b>{$ORDER.code}</b> đã giao thành công. Cảm ơn bạn đã mua sắm, bạn có thể đánh giá sản phẩm trên trang chi tiết.</p>
    {elseif $TYPE eq 'cancelled'}<p>Đơn <b>{$ORDER.code}</b> đã hủy{if $ORDER.cancel_reason}: {$ORDER.cancel_reason}{/if}.</p>
    {elseif $TYPE eq 'refunded'}<p>Đơn <b>{$ORDER.code}</b> đã hủy và hoàn tiền{if $ORDER.userid} về ví của bạn{/if}{if $ORDER.cancel_reason}. Lý do: {$ORDER.cancel_reason}{/if}.</p>{/if}
    {/if}
    <table style="width:100%;border-collapse:collapse;margin:12px 0">
        {foreach from=$ITEMS item=i}
        <tr><td style="padding:6px 0;border-bottom:1px solid #e5e7eb">{$i.title}{if not empty($i.options)}<br><small style="color:#6b7280">{foreach from=$i.options item=o name=op}{$o.label}: {$o.value}{if not $smarty.foreach.op.last}; {/if}{/foreach}</small>{/if}</td><td style="padding:6px 0;border-bottom:1px solid #e5e7eb;text-align:center">x{$i.qty}</td><td style="padding:6px 0;border-bottom:1px solid #e5e7eb;text-align:right">{$i.total|money}</td></tr>
        {/foreach}
        <tr><td colspan="2" style="padding:6px 0;text-align:right">Tổng thanh toán</td><td style="padding:6px 0;text-align:right"><b>{$ORDER.total|money}</b></td></tr>
    </table>
    {if $TYPE neq 'admin'}<p><a href="{$ORDER_LINK}" style="display:inline-block;background:#0e9f6e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">Xem đơn hàng</a></p>{/if}
    {if $CONFIG.hotline}<p style="color:#6b7280">Hỗ trợ: {$CONFIG.hotline}</p>{/if}
</div>
