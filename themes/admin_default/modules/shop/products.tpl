<div class="vsa">
    {include file='flash.tpl'}
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 align-items-end mb-3">
                <form class="d-flex flex-wrap gap-2 align-items-end" method="get" action="{$smarty.const.NV_BASE_ADMINURL}index.php">
                    <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
                    <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="{$MODULE_NAME}">
                    <input type="hidden" name="{$smarty.const.NV_OP_VARIABLE}" value="products">
                    <input class="form-control w-auto" name="q" value="{$FILTER.q}" placeholder="Tên hoặc SKU">
                    <select class="form-select w-auto" name="cat"><option value="0">Mọi chuyên mục</option>{foreach from=$CATS item=c}<option value="{$c.id}"{if $FILTER.cat eq $c.id} selected{/if}>{'— '|str_repeat:$c.level}{$c.title}</option>{/foreach}</select>
                    <select class="form-select w-auto" name="stock"><option value="">Mọi tồn kho</option><option value="low"{if $FILTER.stock eq 'low'} selected{/if}>Sắp hết hàng</option></select>
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                <a class="btn btn-success ms-auto" href="{$LINK}products&amp;add=1"><i class="fa-solid fa-plus"></i> Thêm sản phẩm</a>
            </div>
            {if empty($CATS)}<div class="alert alert-info">Hãy tạo <a href="{$LINK}cats">chuyên mục</a> trước khi thêm sản phẩm.</div>{/if}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th style="width:64px"></th><th>Sản phẩm</th><th>Chuyên mục</th><th class="text-end">Giá</th><th class="text-end">Tồn kho</th><th class="text-end">Đã bán</th><th>Hiện</th><th></th></tr></thead>
                    <tbody>
                    {foreach from=$LIST item=p}
                    <tr>
                        <td><img src="{$p.thumb_url}" alt="" width="56" height="42" class="rounded object-fit-cover"></td>
                        <td><a href="{$LINK}products&amp;id={$p.id}" class="fw-semibold">{$p.title}</a><br><small class="text-muted">{if $p.sku}SKU: {$p.sku} • {/if}{if $p.num_variants}{$p.num_variants} phiên bản{else}không có phiên bản{/if}</small></td>
                        <td>{$p.cat_title}</td>
                        <td class="text-end">{$p.price|money}{if $p.price_old gt $p.price}<br><small class="text-muted text-decoration-line-through">{$p.price_old|money}</small>{/if}</td>
                        <td class="text-end">{if $p.track_stock}<span class="{if $p.total_stock le $CONFIG.low_stock}text-danger fw-bold{/if}">{$p.total_stock}</span>{else}<span class="text-muted">Không giới hạn</span>{/if}</td>
                        <td class="text-end">{$p.sold}</td>
                        <td><form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="{$p.id}"><button type="submit" class="btn btn-sm {if $p.status}btn-success{else}btn-outline-secondary{/if}">{if $p.status}Đang bán{else}Ẩn{/if}</button></form></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="{$p.link}" target="_blank" rel="noopener" title="Xem"><i class="fa-solid fa-eye"></i></a>
                            <a class="btn btn-sm btn-outline-primary" href="{$LINK}products&amp;id={$p.id}" title="Sửa"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" action="{$ACTION}" class="d-inline"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="copy"><input type="hidden" name="id" value="{$p.id}"><button type="submit" class="btn btn-sm btn-outline-secondary" title="Nhân bản"><i class="fa-regular fa-copy"></i></button></form>
                            <form method="post" action="{$ACTION}" class="d-inline" data-vsa-confirm="Xóa sản phẩm “{$p.title}”?"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{$p.id}"><button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="fa-solid fa-trash"></i></button></form>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="8" class="text-center text-muted py-4">Chưa có sản phẩm.</td></tr>
                    {/foreach}
                    </tbody>
                </table>
            </div>
            <div class="text-muted small">Tổng {$TOTAL} sản phẩm</div>
            {if $PAGES}<div class="mt-3">{$PAGES}</div>{/if}
        </div>
    </div>
</div>
