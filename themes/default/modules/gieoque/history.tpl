<div class="gq">
    <div class="gq-head"><h1>{'Lịch sử gieo quẻ'|t:'gieoque'}</h1></div>
    <ul class="gq-history">
        {foreach $LIST as $row}
        <li><a href="{$row.link}"><strong>Quẻ {$row.num}: {$row.title|escape}</strong> <em class="gq-{$row.tone}">{$row.level|escape}</em><span>{$row.set_title|escape} · {$row.time}{if $row.asked} · {$row.asked} câu hỏi AI{/if}</span>{if $row.question}<span>{$row.question|escape}</span>{/if}</a></li>
        {foreachelse}
        <li>{'Bạn chưa gieo quẻ nào.'|t:'gieoque'} <a href="{$MAIN_URL}">{'Gieo quẻ đầu tiên'|t:'gieoque'}</a></li>
        {/foreach}
    </ul>
    <div class="text-center">{$PAGES}</div>
</div>
