<div class="kd">
    <header class="kd-head"><h1>{$TITLE}</h1><p class="kd-links"><a href="{$CAST_URL}">{'Gieo quẻ mới'|t:'kinhdich'}</a></p></header>
    {if $ERROR}<div class="kd-note kd-error" role="alert">{$ERROR|escape}</div>{/if}
    <ul class="kd-history">
        {foreach $LIST as $row}
        <li>
            {include file='hex.tpl' bits=$row.bits}
            <div><a href="{$row.link}"><strong>{$row.title|escape}</strong></a><p>{if $row.question}{$row.question|escape}{else}{$row.topic}{/if}</p><small>{$row.time}{if $row.num}, {$row.num} câu luận giải{/if}</small></div>
            <form method="post" action="{$ACTION}" data-confirm="Xóa quẻ này cùng các câu luận giải? Không khôi phục được và không hoàn phí.">
                <input type="hidden" name="delete" value="{$row.id}"><input type="hidden" name="checkss" value="{$CHECKSS}">
                <button type="submit" class="kd-link" aria-label="Xóa quẻ {$row.title|escape}">{'Xóa'|t:'kinhdich'}</button>
            </form>
        </li>
        {foreachelse}<li>{'Bạn chưa gieo quẻ nào.'|t:'kinhdich'}</li>{/foreach}
    </ul>
    <div class="text-center">{$PAGES}</div>
</div>
