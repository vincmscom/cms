<div class="vsa">
    {include file='flash.tpl'}
    <div class="row g-3">
        <div class="col-lg-7"><div class="card"><div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Mã</th><th>Giảm</th><th>Điều kiện</th><th>Hiệu lực</th><th class="text-end">Đã dùng</th><th></th></tr></thead>
                <tbody>
                {foreach from=$LIST item=c}
                <tr>
                    <td><a href="{$ACTION}&amp;id={$c.id}" class="fw-semibold">{$c.code}</a>{if not $c.status} <span class="badge text-bg-secondary">Tắt</span>{/if}<br><small class="text-muted">{$c.title}</small></td>
                    <td>{if $c.type eq 'pct'}{$c.value|round:2}%{if $c.max_discount gt 0}<br><small class="text-muted">tối đa {$c.max_discount|money}</small>{/if}{else}{$c.value|money}{/if}</td>
                    <td><small>{if $c.min_order}Đơn từ {$c.min_order|money}{else}—{/if}{if $c.per_user}<br>{$c.per_user} lần/tài khoản{/if}</small></td>
                    <td><small>{if $c.start_time}{$c.start_time|vsdate:'d/m/Y'}{else}…{/if} → {if $c.end_time}{$c.end_time|vsdate:'d/m/Y'}{else}…{/if}</small></td>
                    <td class="text-end">{$c.used}{if $c.max_uses}/{$c.max_uses}{/if}</td>
                    <td class="text-end text-nowrap">
                        <form method="post" action="{$ACTION}" class="d-inline"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="{$c.id}"><button class="btn btn-sm btn-outline-secondary" type="submit">{if $c.status}Tắt{else}Bật{/if}</button></form>
                        <form method="post" action="{$ACTION}" class="d-inline" data-vsa-confirm="Xóa mã {$c.code}?"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{$c.id}"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có mã giảm giá.</td></tr>
                {/foreach}
                </tbody>
            </table>
        </div></div></div>
        <div class="col-lg-5">
            <form class="card" method="post" action="{$ACTION}"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">{if $ITEM.id}Sửa mã{else}Thêm mã giảm giá{/if}</h3>
                <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="{$ITEM.id}">
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label">Mã <span class="text-danger">*</span></label><input class="form-control text-uppercase" name="code" value="{$ITEM.code}" maxlength="30" required placeholder="VINSHOP500"></div>
                    <div class="col-6"><label class="form-label">Kiểu</label><select class="form-select" name="type"><option value="fixed"{if $ITEM.type eq 'fixed'} selected{/if}>Số tiền</option><option value="pct"{if $ITEM.type eq 'pct'} selected{/if}>Phần trăm</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label">Mô tả</label><input class="form-control" name="title" value="{$ITEM.title}" maxlength="250"></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label">Mức giảm <span class="text-danger">*</span></label><input class="form-control" name="value" value="{$ITEM.value}" inputmode="decimal"></div>
                    <div class="col-6"><label class="form-label">Giảm tối đa (đ)</label><input class="form-control" name="max_discount" value="{$ITEM.max_discount}" inputmode="numeric"><div class="form-text">Cho kiểu phần trăm, 0 là không giới hạn.</div></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label">Đơn tối thiểu (đ)</label><input class="form-control" name="min_order" value="{$ITEM.min_order}" inputmode="numeric"></div>
                    <div class="col-3"><label class="form-label">Tổng lượt</label><input type="number" class="form-control" name="max_uses" value="{$ITEM.max_uses}" min="0"></div>
                    <div class="col-3"><label class="form-label">Mỗi tài khoản</label><input type="number" class="form-control" name="per_user" value="{$ITEM.per_user}" min="0"></div>
                </div>
                <div class="form-text mb-2">0 là không giới hạn. Đặt “Mỗi tài khoản” lớn hơn 0 thì khách phải đăng nhập mới dùng được mã.</div>
                <div class="row g-2 mb-3">
                    <div class="col-6"><label class="form-label">Bắt đầu</label><input type="date" class="form-control" name="start_time" value="{$ITEM.start_date}"></div>
                    <div class="col-6"><label class="form-label">Kết thúc</label><input type="date" class="form-control" name="end_time" value="{$ITEM.end_date}"></div>
                </div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="vs-cst"{if $ITEM.status} checked{/if}><label class="form-check-label" for="vs-cst">Bật</label></div>
                <button type="submit" class="btn btn-primary">Lưu</button>
                {if $ITEM.id}<a class="btn btn-outline-secondary" href="{$ACTION}">Thêm mới</a>{/if}
            </div></form>
        </div>
    </div>
</div>
