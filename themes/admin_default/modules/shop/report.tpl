<div class="vsa">
    {include file='flash.tpl'}
    <div class="card mb-3">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="get" action="{$smarty.const.NV_BASE_ADMINURL}index.php">
                <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
                <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="{$MODULE_NAME}">
                <input type="hidden" name="{$smarty.const.NV_OP_VARIABLE}" value="report">
                <div class="col-6 col-md-2"><label class="form-label">Từ ngày</label><input type="date" class="form-control" name="from" value="{$FROM}"></div>
                <div class="col-6 col-md-2"><label class="form-label">Đến ngày</label><input type="date" class="form-control" name="to" value="{$TO}"></div>
                <div class="col-6 col-md-2"><label class="form-label">Xem theo</label><select class="form-select" name="group"><option value="day"{if $GROUP eq 'day'} selected{/if}>Ngày</option><option value="month"{if $GROUP eq 'month'} selected{/if}>Tháng</option></select></div>
                <div class="col-6 col-md-auto"><button class="btn btn-primary" type="submit"><i class="fa-solid fa-chart-column"></i> Xem</button> <a class="btn btn-outline-success" href="{$EXPORT_LINK}"><i class="fa-solid fa-file-excel"></i> Xuất Excel</a></div>
                <div class="col-12 d-flex flex-wrap gap-1 mt-2">
                    {foreach from=$PRESETS item=p}<a class="btn btn-sm {if $p.from eq $FROM and $p.to eq $TO}btn-secondary{else}btn-outline-secondary{/if}" href="{$LINK}report&amp;from={$p.from}&amp;to={$p.to}">{$p.label}</a>{/foreach}
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Doanh thu</small><b>{$SUM.revenue|money}</b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Số đơn tính doanh thu</small><b>{$SUM.orders|dnumber}</b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Giá trị trung bình mỗi đơn</small><b>{$AVG|money}</b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Giảm giá đã áp dụng</small><b>{$SUM.discount|money}</b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Phí giao hàng thu</small><b>{$SUM.ship|money}</b></div></div></div>
    </div>
    <p class="text-muted small">Tính các đơn đã thanh toán, đang xử lý, đang giao và đã giao, theo ngày thanh toán (đơn thanh toán khi nhận hàng tính vào ngày giao thành công). Không tính đơn đã hủy, đã hoàn tiền.
        Trong kỳ có {$PLACED|dnumber} đơn mới đặt{if isset($LOST.cancelled)}, {$LOST.cancelled.num|dnumber} đơn hủy ({$LOST.cancelled.amount|money}){/if}{if isset($LOST.refunded)}, {$LOST.refunded.num|dnumber} đơn hoàn tiền ({$LOST.refunded.amount|money}){/if}.</p>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header fw-semibold">Doanh thu theo {if $GROUP eq 'month'}tháng{else}ngày{/if}</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 vsa-report">
                        <thead><tr><th>{if $GROUP eq 'month'}Tháng{else}Ngày{/if}</th><th class="text-end">Số đơn</th><th class="text-end">Tiền hàng</th><th class="text-end">Giảm giá</th><th class="text-end">Phí giao</th><th class="text-end">Doanh thu</th><th class="d-none d-md-table-cell" style="width:22%"></th></tr></thead>
                        <tbody>
                        {foreach from=$PERIODS item=p}
                        <tr{if not $p.orders} class="text-muted"{/if}>
                            <td>{$p.label}{if $p.weekday eq 7} <small class="text-danger">CN</small>{/if}</td>
                            <td class="text-end">{$p.orders}</td>
                            <td class="text-end">{$p.subtotal|money}</td>
                            <td class="text-end">{if $p.discount}-{$p.discount|money}{else}0 đ{/if}</td>
                            <td class="text-end">{$p.ship|money}</td>
                            <td class="text-end fw-semibold">{$p.revenue|money}</td>
                            <td class="d-none d-md-table-cell"><div class="vsa-bar"><i style="width:{$p.bar}%"></i></div></td>
                        </tr>
                        {/foreach}
                        </tbody>
                        <tfoot><tr class="fw-semibold"><td>Tổng</td><td class="text-end">{$SUM.orders}</td><td class="text-end">{$SUM.subtotal|money}</td><td class="text-end">{if $SUM.discount}-{$SUM.discount|money}{else}0 đ{/if}</td><td class="text-end">{$SUM.ship|money}</td><td class="text-end">{$SUM.revenue|money}</td><td class="d-none d-md-table-cell"></td></tr></tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header fw-semibold">Sản phẩm bán chạy</div>
                <ul class="list-group list-group-flush">
                    {foreach from=$TOP item=r name=top}
                    <li class="list-group-item d-flex justify-content-between gap-2"><span><b>{$smarty.foreach.top.iteration}.</b> <a href="{$LINK}products&amp;id={$r.product_id}">{$r.title}</a><br><small class="text-muted">{$r.qty} sản phẩm, {$r.orders} đơn</small></span><b class="text-nowrap">{$r.amount|money}</b></li>
                    {foreachelse}
                    <li class="list-group-item text-muted">Chưa có đơn trong kỳ.</li>
                    {/foreach}
                </ul>
                {if not empty($TOP)}<div class="card-footer small text-muted">Tiền hàng của sản phẩm, trước giảm giá theo đơn.</div>{/if}
            </div>
            <div class="card">
                <div class="card-header fw-semibold">Theo hình thức thanh toán</div>
                <ul class="list-group list-group-flush">
                    {foreach from=$BY_PAY item=r}
                    <li class="list-group-item d-flex justify-content-between gap-2"><span>{$r.title}<br><small class="text-muted">{$r.orders} đơn</small></span><b class="text-nowrap">{$r.revenue|money}</b></li>
                    {foreachelse}
                    <li class="list-group-item text-muted">Chưa có đơn trong kỳ.</li>
                    {/foreach}
                </ul>
            </div>
        </div>
    </div>
</div>
