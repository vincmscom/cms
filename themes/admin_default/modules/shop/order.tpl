<div class="vsa">
    {include file='flash.tpl'}
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <h2 class="h4 mb-0 me-2">Đơn {$ORDER.code}</h2>
        <span class="badge text-bg-{$ORDER.status_tone} fs-6">{$ORDER.status_text}</span>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="{$LINK}main"><i class="fa-solid fa-arrow-left"></i> Danh sách</a>
            <a class="btn btn-outline-secondary btn-sm" href="{$VIEW_LINK}" target="_blank" rel="noopener">Trang đơn của khách</a>
            <a class="btn btn-outline-secondary btn-sm" href="{$PRINT_LINK}" target="_blank" rel="noopener"><i class="fa-solid fa-print"></i> In hóa đơn</a>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Khách hàng &amp; giao hàng</h3>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><b>{$ORDER.name}</b>{if $ORDER.userid} <span class="badge text-bg-light">Thành viên #{$ORDER.userid}</span>{else} <span class="badge text-bg-light">Khách vãng lai</span>{/if}</p>
                        <p class="mb-1"><i class="fa-solid fa-phone"></i> {$ORDER.phone}{if $ORDER.email} • {$ORDER.email}{/if}</p>
                        <p class="mb-1"><i class="fa-solid fa-location-dot"></i> {$ORDER.address}{if $ORDER.area_text}, {$ORDER.area_text|escape:"html"}{/if}</p>
                        {if $ORDER.note}<p class="mb-1"><i class="fa-regular fa-note-sticky"></i> {$ORDER.note}</p>{/if}
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1">Giao hàng: <b>{$ORDER.ship_title}</b> ({$CARRIER})</p>
                        <p class="mb-1">Mã vận đơn: <b>{$ORDER.tracking_code|default:'—'}</b></p>
                        {if $SHIPMENT}<div class="border rounded p-2 mb-2 small">
                            <div><b>{$SHIPMENT.carrier_title}</b> {$SHIPMENT.code}: <span class="badge text-bg-{if $SHIPMENT.phase eq 'delivered'}success{elseif $SHIPMENT.phase eq 'cancelled' or $SHIPMENT.phase eq 'returned'}danger{else}info{/if}">{$SHIPMENT.status_text}</span></div>
                            <div>Phí hãng: {$SHIPMENT.fee|money}{if $SHIPMENT.cod_amount gt 0} • Thu hộ: {$SHIPMENT.cod_amount|money}{/if}{if $SHIPMENT.expected_time} • Dự kiến giao: {$SHIPMENT.expected_time|vsdate:'d/m/Y'}{/if}</div>
                            {if $SHIPMENT.phase neq 'cancelled'}<form method="post" action="{$ACTION}" class="d-flex flex-wrap gap-1 mt-1" target="_self"><input type="hidden" name="checkss" value="{$CHECKSS}">
                                <button class="btn btn-sm btn-outline-primary" name="action" value="ship_print" formtarget="_blank">In nhãn</button>
                                <button class="btn btn-sm btn-outline-secondary" name="action" value="ship_refresh">Cập nhật trạng thái</button>
                                {if $SHIPMENT.phase eq 'pending'}<button class="btn btn-sm btn-outline-danger" name="action" value="ship_cancel" onclick="return confirm('Hủy vận đơn này bên hãng?')">Hủy vận đơn</button>{/if}
                            </form>{/if}
                        </div>{/if}
                        {if $ORDER.vat}<p class="mb-1">Hóa đơn VAT: <b>{$ORDER.company_name}</b><br>MST: {$ORDER.company_tax}<br>{$ORDER.company_address}{if $ORDER.company_email}<br>{$ORDER.company_email}{/if}</p>{/if}
                    </div>
                </div>
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Sản phẩm</h3>
                <table class="table align-middle">
                    <thead><tr><th>Sản phẩm</th><th>SKU</th><th class="text-end">Đơn giá</th><th class="text-end">SL</th><th class="text-end">Thành tiền</th></tr></thead>
                    <tbody>
                    {foreach from=$ITEMS item=i}
                    <tr><td><div class="d-flex gap-2 align-items-center"><img src="{$i.image_url}" alt="" width="48" height="48" class="rounded object-fit-cover"><div><b>{$i.title}</b>{if not empty($i.options)}<br><small class="text-muted">{foreach from=$i.options item=op name=f}{$op.label}: {$op.value}{if not $smarty.foreach.f.last}; {/if}{/foreach}</small>{/if}</div></div></td><td>{$i.sku}</td><td class="text-end">{$i.unit_price|money}</td><td class="text-end">{$i.qty}</td><td class="text-end">{$i.total|money}</td></tr>
                    {/foreach}
                    </tbody>
                    <tfoot>
                        <tr><td colspan="4" class="text-end">Tạm tính</td><td class="text-end">{$ORDER.subtotal|money}</td></tr>
                        {if $ORDER.group_discount}<tr><td colspan="4" class="text-end">{$ORDER.group_label} (-{$ORDER.group_pct|round}%)</td><td class="text-end text-danger">-{$ORDER.group_discount|money}</td></tr>{/if}
                        {if $ORDER.coupon_discount}<tr><td colspan="4" class="text-end">Mã {$ORDER.coupon_code}</td><td class="text-end text-danger">-{$ORDER.coupon_discount|money}</td></tr>{/if}
                        {foreach from=$ORDER.extra_discounts item=d}<tr><td colspan="4" class="text-end">{$d.label}</td><td class="text-end text-danger">-{$d.amount|money}</td></tr>{/foreach}
                        <tr><td colspan="4" class="text-end">Phí vận chuyển</td><td class="text-end">{$ORDER.ship_fee|money}</td></tr>
                        <tr><td colspan="4" class="text-end fw-bold">Tổng</td><td class="text-end fw-bold fs-5">{$ORDER.total|money}</td></tr>
                    </tfoot>
                </table>
            </div></div>
            <div class="card"><div class="card-body">
                {$ADDON_HTML|default:''}
                <h3 class="h6 text-uppercase text-muted">Nhật ký</h3>
                <ul class="list-unstyled mb-0 small">{foreach from=$LOGS item=l}<li class="border-bottom py-1"><span class="text-muted">{$l.add_time|vsdate:'H:i d/m/Y'}</span> <span class="badge text-bg-light">{$LANG->getModule("st_{$l.status}")}</span> {$l.note}{if $l.admin_id} <span class="text-muted">(quản trị #{$l.admin_id})</span>{/if}</li>{/foreach}</ul>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Thanh toán</h3>
                <p class="mb-1">Cách trả: <b>{$ORDER.pay_text}</b></p>
                <p class="mb-1">Đã nhận: <b>{$ORDER.paid|money}</b>{if $ORDER.paid_time} lúc {$ORDER.paid_time|vsdate:'H:i d/m/Y'}{/if}</p>
                {if $ORDER.status eq 'pending' and $ORDER.pay_expire}<p class="mb-1">Hạn thanh toán: {$ORDER.pay_expire|vsdate:'H:i d/m/Y'}</p>{/if}
                {if $ORDER.is_cod}<p class="mb-1">Thu tiền khi giao hàng. Bấm "Giao hàng thành công" là đơn được tính đã thu đủ.</p>{/if}
                {foreach from=$PAY_INFO key=k item=v}<p class="mb-1">{$k}: {$v}</p>{/foreach}
                {if $ORDER.status eq 'pending' and $ORDER.pay_method eq 'bank'}
                <form method="post" action="{$ACTION}" class="mt-2" data-vsa-confirm="Xác nhận đã nhận {$ORDER.total|money} cho đơn {$ORDER.code}? Hãy kiểm tra tài khoản ngân hàng trước."><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="mark_paid"><button class="btn btn-success w-100" type="submit"><i class="fa-solid fa-money-bill-wave"></i> Đã nhận tiền chuyển khoản</button></form>
                {/if}
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Xử lý đơn</h3>
                {if in_array('processing', $FLOW)}
                <form method="post" action="{$ACTION}" class="mb-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="processing"><button class="btn btn-info w-100" type="submit"><i class="fa-solid fa-box"></i> Chuyển sang đang xử lý tại kho</button></form>
                {/if}
                {if in_array('shipping', $FLOW)}
                <form method="post" action="{$ACTION}" class="mb-2 border rounded p-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="shipping">
                    <input class="form-control form-control-sm mb-2" name="tracking_code" maxlength="50" placeholder="Mã vận đơn (nếu có)" value="{$ORDER.tracking_code}">
                    <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-truck"></i> Đã giao cho đơn vị vận chuyển</button></form>
                {/if}
                {if in_array('completed', $FLOW)}
                <form method="post" action="{$ACTION}" class="mb-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="completed"><button class="btn btn-success w-100" type="submit"><i class="fa-solid fa-circle-check"></i> Giao hàng thành công</button></form>
                {/if}
                {if in_array('cancelled', $FLOW) or $ORDER.is_cod}
                <form method="post" action="{$ACTION}" class="mb-2 border rounded p-2" data-vsa-confirm="Hủy đơn {$ORDER.code}? Hàng sẽ trả về kho."><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="cancel">
                    <input class="form-control form-control-sm mb-2" name="note" maxlength="255" placeholder="Lý do hủy">
                    <button class="btn btn-outline-danger w-100" type="submit">Hủy đơn</button></form>
                {/if}
                {if in_array('refunded', $FLOW) and not $ORDER.is_cod}
                <form method="post" action="{$ACTION}" class="mb-2 border border-danger rounded p-2" data-vsa-confirm="Hủy và hoàn {$ORDER.paid|money} cho đơn {$ORDER.code}? Không hoàn tác được."><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="refund">
                    <input class="form-control form-control-sm mb-2" name="note" maxlength="255" placeholder="Lý do (bắt buộc)" required>
                    {if $ORDER.status eq 'completed'}<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="restock" value="1" id="vsa-restock"><label class="form-check-label small" for="vsa-restock">Khách đã trả hàng về kho, cộng lại tồn kho</label></div>{/if}
                    <button class="btn btn-danger w-100" type="submit">Hủy đơn và hoàn tiền</button>
                    <small class="text-muted d-block mt-1">{if $ORDER.pay_method eq 'bank' or $ORDER.pay_method eq 'cod'}Anh tự chuyển trả tiền cho khách.{else}Cổng thanh toán của đơn tự hoàn tiền (ví nội bộ: hoàn về ví, khách vãng lai: tạo phiếu chờ hoàn).{/if}</small></form>
                {/if}
                {if empty($FLOW)}<p class="text-muted mb-0">Đơn đã đóng.</p>{/if}
                {if $ORDER.status eq 'shipping'}
                <form method="post" action="{$ACTION}" class="mt-2 d-flex gap-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="tracking"><input class="form-control form-control-sm" name="tracking_code" value="{$ORDER.tracking_code}" maxlength="50" placeholder="Sửa mã vận đơn"><button class="btn btn-sm btn-outline-secondary" type="submit">Lưu</button></form>
                {/if}
            </div></div>
            <div class="card"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Ghi chú nội bộ</h3>
                <form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="admin_note">
                    <textarea class="form-control mb-2" name="admin_note" rows="3">{$ORDER.admin_note}</textarea>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Lưu ghi chú</button></form>
                <form method="post" action="{$ACTION}" class="mt-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="resend"><button class="btn btn-sm btn-link px-0" type="submit"><i class="fa-regular fa-envelope"></i> Gửi lại email trạng thái cho khách</button></form>
            </div></div>
        </div>
    </div>
</div>
