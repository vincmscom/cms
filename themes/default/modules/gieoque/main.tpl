<div class="gq">
    <div class="gq-head"><h1>{$TITLE}</h1>{if $HISTORY_URL}<a href="{$HISTORY_URL}">{'Lịch sử gieo quẻ'|t:'gieoque'}</a>{/if}</div>
    <div class="gq-sets">
        {foreach $SETS as $row}
        <a class="gq-setcard" href="{$row.link}"><strong>{$row.title|escape}</strong><span>{$row.text|truncate:140|escape}</span><em>{$row.total} quẻ</em></a>
        {foreachelse}
        <p>{'Chưa có bộ xăm nào.'|t:'gieoque'}</p>
        {/foreach}
    </div>
    <p class="gq-note">{'Nội dung quẻ mang tính tham khảo và giải trí.'|t:'gieoque'}</p>
</div>
