<div class="vsa">
    {include file='flash.tpl'}
    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link{if $STATUS eq 0} active{/if}" href="{$ACTION}&amp;status=0">Chờ duyệt ({$COUNTS[0]|default:0})</a></li>
        <li class="nav-item"><a class="nav-link{if $STATUS eq 1} active{/if}" href="{$ACTION}&amp;status=1">Đang hiện ({$COUNTS[1]|default:0})</a></li>
        <li class="nav-item"><a class="nav-link{if $STATUS eq 2} active{/if}" href="{$ACTION}&amp;status=2">Đã ẩn ({$COUNTS[2]|default:0})</a></li>
    </ul>
    {foreach from=$LIST item=r}
    <div class="card mb-2"><div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <b>{$r.name}</b><span class="text-warning">{for $i=1 to $r.rating}<i class="fa-solid fa-star"></i>{/for}</span>
            <small class="text-muted">{$r.add_time|vsdate:'H:i d/m/Y'} • {$r.product_title}{if $r.order_id} • đã mua{/if}</small>
            <div class="ms-auto d-flex gap-1">
                {if $r.status neq 1}<form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="approve"><input type="hidden" name="id" value="{$r.id}"><input type="hidden" name="back_status" value="{$STATUS}"><button class="btn btn-sm btn-success" type="submit">Hiện</button></form>{/if}
                {if $r.status neq 2}<form method="post" action="{$ACTION}"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="hide"><input type="hidden" name="id" value="{$r.id}"><input type="hidden" name="back_status" value="{$STATUS}"><button class="btn btn-sm btn-outline-secondary" type="submit">Ẩn</button></form>{/if}
                <form method="post" action="{$ACTION}" data-vsa-confirm="Xóa đánh giá này?"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="{$r.id}"><input type="hidden" name="back_status" value="{$STATUS}"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button></form>
            </div>
        </div>
        <p class="my-2">{$r.content}</p>
        <form method="post" action="{$ACTION}" class="d-flex gap-2"><input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="reply"><input type="hidden" name="id" value="{$r.id}"><input type="hidden" name="back_status" value="{$STATUS}">
            <textarea class="form-control form-control-sm" name="reply" rows="1" placeholder="Trả lời khách">{$r.reply_text}</textarea><button class="btn btn-sm btn-outline-primary" type="submit">Lưu</button></form>
    </div></div>
    {foreachelse}
    <div class="card"><div class="card-body text-center text-muted">Không có đánh giá.</div></div>
    {/foreach}
    {if $PAGES}<div class="mt-3">{$PAGES}</div>{/if}
</div>
