<div class="vsa">
    {include file='flash.tpl'}
    {if not $PAY_READY}<div class="alert alert-warning">Chưa bật cách thanh toán nào, khách chưa đặt hàng được. Vào Cấu hình để bật thanh toán khi nhận hàng hoặc chuyển khoản.</div>{/if}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Doanh thu hôm nay</small><b>{$STATS.today|money}</b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Doanh thu tháng này</small><b><a href="{$LINK}report">{$STATS.month|money}</a></b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Đơn cần giao</small><b><a href="{$BASE}&amp;status=paid">{$STATS.to_ship}</a></b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Chờ thanh toán</small><b><a href="{$BASE}&amp;status=pending">{$STATS.pending}</a></b></div></div></div>
        <div class="col-6 col-lg"><div class="card vsa-stat"><div class="card-body"><small>Sắp hết hàng</small><b><a href="{$LINK}products&amp;stock=low">{$STATS.low_stock}</a></b></div></div></div>
    </div>
    <div class="card">
        <div class="card-body">
            <form class="row g-2 align-items-end mb-3" method="get" action="{$smarty.const.NV_BASE_ADMINURL}index.php">
                <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
                <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="{$MODULE_NAME}">
                <div class="col-md-3"><label class="form-label">Tìm</label><input class="form-control" name="q" value="{$FILTER.q}" placeholder="Mã đơn, tên, điện thoại, email"></div>
                <div class="col-md-2"><label class="form-label">Trạng thái</label><select class="form-select" name="status"><option value="">Tất cả</option>{foreach from=$STATUSES item=s}<option value="{$s}"{if $FILTER.status eq $s} selected{/if}>{$LANG->getModule("st_{$s}")} ({$COUNTS[$s]|default:0})</option>{/foreach}</select></div>
                <div class="col-md-2"><label class="form-label">Từ ngày</label><input type="date" class="form-control" name="from" value="{$FILTER.from}"></div>
                <div class="col-md-2"><label class="form-label">Đến ngày</label><input type="date" class="form-control" name="to" value="{$FILTER.to}"></div>
                <div class="col-md-3"><button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Lọc</button> <a class="btn btn-outline-secondary" href="{$BASE}">Bỏ lọc</a> <a class="btn btn-outline-success" href="{$EXPORT_LINK}" title="Xuất các đơn đang lọc ra tệp Excel"><i class="fa-solid fa-file-excel"></i> Xuất Excel</a></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th class="text-end">Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                    {foreach from=$ORDERS item=o}
                    <tr>
                        <td><a href="{$LINK}order&amp;id={$o.id}" class="fw-semibold">{$o.code}</a>{if $o.vat}<br><span class="badge text-bg-light">VAT</span>{/if}</td>
                        <td>{$o.name}<br><small class="text-muted">{$o.phone}{if not $o.userid} • khách vãng lai{/if}</small></td>
                        <td>{$o.add_time|vsdate:'d/m/Y H:i'}</td>
                        <td class="text-end fw-semibold">{$o.total|money}</td>
                        <td>{$o.pay_text}</td>
                        <td><span class="badge text-bg-{$o.status_tone}">{$o.status_text}</span></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{$LINK}order&amp;id={$o.id}">Xem</a></td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng.</td></tr>
                    {/foreach}
                    </tbody>
                </table>
            </div>
            {if $PAGES}<div class="mt-3">{$PAGES}</div>{/if}
        </div>
    </div>
</div>
