<div class="vsa">
    {include file='flash.tpl'}
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card"><div class="card-body">
                <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th style="width:80px">Thứ tự</th><th>Tên</th><th class="text-end">Sản phẩm</th><th>Hiện</th><th></th></tr></thead>
                    <tbody>
                    {foreach from=$LIST item=r}
                    <tr>
                        <td><form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="weight"><input type="hidden" name="id" value="{$r.id}"><select class="form-select form-select-sm" name="value" onchange="this.form.submit()">{for $i=1 to $r.siblings}<option value="{$i}"{if $i eq $r.weight} selected{/if}>{$i}</option>{/for}</select></form></td>
                        <td>{if $KIND eq 'cats'}{'— '|str_repeat:$r.level}{if $r.icon}<i class="{$r.icon} text-success me-1"></i>{/if}{/if}{if $KIND eq 'brands' and $r.logo_url}<img src="{$r.logo_url}" alt="" height="20" class="me-1">{/if}<a href="{$ACTION}&amp;id={$r.id}">{$r.title}</a><br><small class="text-muted">{$r.alias}</small></td>
                        <td class="text-end">{if $KIND eq 'cats'}{$r.total}{else}{$r.num}{/if}</td>
                        <td><form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="{$r.id}"><button class="btn btn-sm {if $r.status}btn-success{else}btn-outline-secondary{/if}" type="submit">{if $r.status}Hiện{else}Ẩn{/if}</button></form></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{$ACTION}&amp;id={$r.id}"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" action="{$ACTION}" class="d-inline" data-vsa-confirm="Xóa “{$r.title}”?"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{$r.id}"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có dữ liệu.</td></tr>
                    {/foreach}
                    </tbody>
                </table>
                </div>
            </div></div>
        </div>
        <div class="col-lg-5">
            <form class="card" method="post" action="{$ACTION}">
                <div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">{if $ITEM.id}Sửa{else}Thêm mới{/if}</h3>
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="{$ITEM.id}">
                    {if $KIND eq 'cats'}
                    <div class="mb-3"><label class="form-label">Thuộc chuyên mục</label><select class="form-select" name="parentid"><option value="0">— Cấp cao nhất —</option>{foreach from=$CATS item=c}{if $c.id neq $ITEM.id}<option value="{$c.id}"{if $ITEM.parentid eq $c.id} selected{/if}>{'— '|str_repeat:$c.level}{$c.title}</option>{/if}{/foreach}</select></div>
                    {/if}
                    <div class="mb-3"><label class="form-label">Tên <span class="text-danger">*</span></label><input class="form-control" name="title" value="{$ITEM.title}" maxlength="150" required></div>
                    <div class="mb-3"><label class="form-label">Liên kết tĩnh</label><input class="form-control" name="alias" value="{$ITEM.alias}" maxlength="150" placeholder="Để trống sẽ tạo từ tên"></div>
                    {if $KIND eq 'cats'}
                    <div class="mb-3"><label class="form-label">Biểu tượng Font Awesome</label><input class="form-control" name="icon" value="{$ITEM.icon}" maxlength="100" placeholder="fa-solid fa-laptop"><div class="form-text">Hiện ở block danh mục.</div></div>
                    <div class="mb-3"><label class="form-label">Ảnh (thay cho biểu tượng)</label><div class="input-group"><input class="form-control" id="vs-cimg" name="image" value="{$ITEM.image_url}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="vs-cimg" data-path="{$UPLOAD_CAT}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button></div></div>
                    <div class="mb-3"><label class="form-label">Mô tả</label><textarea class="form-control" name="description" rows="3">{$ITEM.description}</textarea></div>
                    <div class="mb-3"><label class="form-label">Từ khóa</label><input class="form-control" name="keywords" value="{$ITEM.keywords}" maxlength="255"></div>
                    {elseif $KIND eq 'brands'}
                    <div class="mb-3"><label class="form-label">Logo</label><div class="input-group"><input class="form-control" id="vs-logo" name="logo" value="{$ITEM.logo_url}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="vs-logo" data-path="{$UPLOAD_CAT}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button></div></div>
                    {else}
                    <div class="mb-3"><label class="form-label">Mô tả ngắn</label><input class="form-control" name="description" value="{$ITEM.description}" maxlength="255"></div>
                    <p class="small text-muted">Nhóm dùng cho các block (sản phẩm mới, bán chạy, nổi bật, khuyến mãi...) và trang lọc theo nhóm. Gắn sản phẩm vào nhóm ở trang sửa sản phẩm.</p>
                    {/if}
                    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="vs-st"{if $ITEM.status} checked{/if}><label class="form-check-label" for="vs-st">Hiện</label></div>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                    {if $ITEM.id}<a class="btn btn-outline-secondary" href="{$ACTION}">Thêm mới</a>{/if}
                </div>
            </form>
        </div>
    </div>
</div>
