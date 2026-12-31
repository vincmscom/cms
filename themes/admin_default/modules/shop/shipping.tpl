<div class="vsa">
    {include file='flash.tpl'}
    <div class="row g-3">
        <div class="col-lg-7"><div class="card"><div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th style="width:80px">Thứ tự</th><th>Phương thức</th><th class="text-end">Phí</th><th class="text-end">Miễn phí từ</th><th>Đơn vị</th><th></th></tr></thead>
                <tbody>
                {foreach from=$LIST item=s}
                <tr>
                    <td><form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="weight"><input type="hidden" name="id" value="{$s.id}"><select class="form-select form-select-sm" name="value" onchange="this.form.submit()">{for $i=1 to count($LIST)}<option value="{$i}"{if $i eq $s.weight} selected{/if}>{$i}</option>{/for}</select></form></td>
                    <td><a href="{$ACTION}&amp;id={$s.id}" class="fw-semibold">{$s.title}</a>{if not $s.status} <span class="badge text-bg-secondary">Tắt</span>{/if}<br><small class="text-muted">{$s.note}</small></td>
                    <td class="text-end">{if $s.fee}{$s.fee|money}{else}Miễn phí{/if}</td>
                    <td class="text-end">{if $s.free_over}{$s.free_over|money}{else}—{/if}</td>
                    <td><small>{$CARRIERS[$s.carrier]|default:$s.carrier}</small></td>
                    <td class="text-end text-nowrap">
                        <form method="post" action="{$ACTION}" class="d-inline"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="{$s.id}"><button class="btn btn-sm btn-outline-secondary" type="submit">{if $s.status}Tắt{else}Bật{/if}</button></form>
                        <form method="post" action="{$ACTION}" class="d-inline" data-vsa-confirm="Xóa “{$s.title}”?"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{$s.id}"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có phương thức giao hàng, khách sẽ không đặt được.</td></tr>
                {/foreach}
                </tbody>
            </table>
        </div></div></div>
        <div class="col-lg-5">
            <form class="card" method="post" action="{$ACTION}"><div class="card-body">
                <h3 class="h6 text-uppercase text-muted">{if $ITEM.id}Sửa{else}Thêm phương thức{/if}</h3>
                <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="{$ITEM.id}">
                <div class="mb-2"><label class="form-label">Tên <span class="text-danger">*</span></label><input class="form-control" name="title" value="{$ITEM.title}" maxlength="150" required placeholder="Giao hàng tiêu chuẩn"></div>
                <div class="mb-2"><label class="form-label">Thời gian giao dự kiến</label><input class="form-control" name="note" value="{$ITEM.note}" maxlength="255" placeholder="Dự kiến giao: 2-3 ngày làm việc"></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label">Phí (đ)</label><input class="form-control" name="fee" value="{$ITEM.fee}" inputmode="numeric"></div>
                    <div class="col-6"><label class="form-label">Miễn phí cho đơn từ (đ)</label><input class="form-control" name="free_over" value="{$ITEM.free_over}" inputmode="numeric"><div class="form-text">0 là không miễn phí.</div></div>
                </div>
                <div class="mb-3"><label class="form-label">Đơn vị vận chuyển</label><select class="form-select" name="carrier">{foreach from=$CARRIERS key=k item=n}<option value="{$k}"{if $ITEM.carrier eq $k} selected{/if}>{$n}</option>{/foreach}</select><div class="form-text">Hãng vận chuyển (GHN, J&amp;T...) là gói thêm, cài xong sẽ hiện ở đây. Phí trên dùng tạm khi hãng chưa báo giá được.</div></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="vs-sst"{if $ITEM.status} checked{/if}><label class="form-check-label" for="vs-sst">Bật</label></div>
                <button type="submit" class="btn btn-primary">Lưu</button>
                {if $ITEM.id}<a class="btn btn-outline-secondary" href="{$ACTION}">Thêm mới</a>{/if}
            </div></form>
        </div>
    </div>
</div>
<div class="card mt-3"><div class="card-body">
    <h3 class="h6">Danh sách địa chỉ 2 cấp (tỉnh/thành, phường/xã)</h3>
    <p class="mb-2">{if $AREA_COUNT}Đang có {$AREA_COUNT} tỉnh thành.{else}Chưa có danh sách: trang thanh toán chưa hiện ô chọn tỉnh, phường xã và hãng vận chuyển chưa báo giá được.{/if} Khách chọn địa chỉ theo danh sách này một lần, mỗi hãng tự đối chiếu sang mã riêng của hãng.</p>
    {if $IS_SPADMIN}
    <div class="d-flex flex-wrap gap-3">
        {if $AREA_SOURCES}<form method="post" action="{$ACTION}" class="d-flex gap-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="area_carrier">
            <select class="form-select form-select-sm w-auto" name="carrier" aria-label="Lấy từ hãng">{foreach $AREA_SOURCES as $k => $t}<option value="{$k}">{$t}</option>{/foreach}</select>
            <button class="btn btn-sm btn-primary" onclick="return confirm('Thay toàn bộ danh sách địa chỉ bằng danh sách của hãng?')">Lấy từ hãng</button></form>{/if}
        <form method="post" action="{$ACTION}" enctype="multipart/form-data" class="d-flex gap-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="area_file">
            <input type="file" class="form-control form-control-sm w-auto" name="area_json" accept=".json" required aria-label="Tệp JSON">
            <button class="btn btn-sm btn-outline-primary" onclick="return confirm('Thay toàn bộ danh sách địa chỉ bằng tệp này?')">Tải tệp JSON</button></form>
    </div>
    <div class="form-text">Tệp JSON dạng [&#123;"name": "Tỉnh...", "wards": ["Phường...", "Xã..."]&#125;, ...]. Đơn cũ giữ nguyên địa chỉ đã lưu.</div>
    {/if}
</div></div>
