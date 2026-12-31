{if $FLASH}<div class="alert alert-{$FLASH.type} py-2">{$FLASH.mess}</div>{/if}
{if isset($ADDON)}
<div class="mb-3 d-flex align-items-center gap-2"><a class="btn btn-sm btn-outline-secondary" href="{$BACK}">&larr; Gói mở rộng</a><h2 class="h5 mb-0">{$ADDON.title}</h2></div>
{$ADDON_HTML}
{else}
<div class="card mb-3"><div class="card-body">
    <p class="mb-2">Gói mở rộng (addon) thêm chức năng cho cửa hàng: thanh toán ví QR, trợ lý AI, hãng vận chuyển, tạo đơn tay... Mỗi addon là một tệp zip, tải lên một lần, bật cho cửa hàng này và cấu hình ngay tại đây. Addon đang bật có trang quản trị sẽ có mục riêng trên menu bên trái, tắt hoặc gỡ addon thì mục đó mất.</p>
    {if $CAN_UPLOAD}
    <form method="post" action="{$ACTION}" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="upload">
        <input type="file" class="form-control w-auto" name="addon_zip" accept=".zip" required>
        <button type="submit" class="btn btn-primary">Tải lên addon</button>
        <span class="small text-muted">Tải bản mới của addon đã có thì addon được cập nhật, giữ nguyên cấu hình.</span>
    </form>
    {else}<p class="small text-muted mb-0">Quản trị tối cao mới tải addon lên được.</p>{/if}
</div></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Addon</th><th>Loại</th><th>Tình trạng</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
    {foreach from=$LIST item=a}
    <tr>
        <td><b>{$a.title}</b> <small class="text-muted">{$a.name} {$a.version}</small>{if $a.paid} <span class="badge text-bg-warning">Tính phí</span>{/if}
            {if $a.description}<div class="small text-muted">{$a.description}</div>{/if}
            {if $a.missing and not $a.enabled}<div class="small text-danger">Cần bật trước: {$a.missing}</div>{/if}</td>
        <td>{$a.type_text}</td>
        <td>{if $a.enabled}<span class="badge text-bg-success">Đang bật</span>{elseif $a.installed}<span class="badge text-bg-secondary">Đã tắt</span>{else}<span class="badge text-bg-light">Chưa cài</span>{/if}{if $a.update} <span class="badge text-bg-info">Có bản mới, bấm Bật lại</span>{/if}</td>
        <td class="text-end">
            {if $a.link}<a class="btn btn-sm btn-primary" href="{$a.link}">Mở</a>{/if}
            {if $CAN_MANAGE}
            {if not $a.enabled or $a.update}
            <form method="post" action="{$ACTION}" class="d-inline-flex gap-1 align-items-center">
                <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="enable"><input type="hidden" name="name" value="{$a.name}">
                {if $a.paid}<input class="form-control form-control-sm" style="width:12rem" name="license" value="{$a.license}" placeholder="Mã bản quyền cho {$DOMAIN}" aria-label="Mã bản quyền">{/if}
                <button type="submit" class="btn btn-sm btn-success">Bật</button>
            </form>
            {/if}
            {if $a.enabled}
            <form method="post" action="{$ACTION}" class="d-inline"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="disable"><input type="hidden" name="name" value="{$a.name}"><button type="submit" class="btn btn-sm btn-outline-secondary">Tắt</button></form>
            {/if}
            {if $a.installed}
            <form method="post" action="{$ACTION}" class="d-inline" onsubmit="return confirm('Gỡ addon sẽ xóa dữ liệu của addon (cấu hình, bảng riêng). Đơn hàng và vận đơn của cửa hàng vẫn giữ. Tiếp tục?')">
                <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="uninstall"><input type="hidden" name="name" value="{$a.name}">
                {if $CAN_UPLOAD}<label class="small me-1"><input type="checkbox" name="delete_files" value="1"> xóa tệp</label>{/if}
                <button type="submit" class="btn btn-sm btn-outline-danger">Gỡ</button>
            </form>
            {/if}
            {/if}
        </td>
    </tr>
    {foreachelse}
    <tr><td colspan="4" class="text-muted">Chưa có addon nào. Tải tệp zip addon lên ở trên.</td></tr>
    {/foreach}
    </tbody>
</table></div></div>
{/if}
