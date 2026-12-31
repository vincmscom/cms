<div class="kd">
    <header class="kd-head"><h1>{$TITLE}</h1><p class="kd-links"><a href="{$CAST_URL}">{'Gieo quẻ'|t:'kinhdich'}</a></p></header>
    <input type="search" class="kd-search" id="kd-search" placeholder="{'Tìm theo tên hoặc số quẻ'|t:'kinhdich'|escape}" aria-label="{'Tìm quẻ'|t:'kinhdich'|escape}">
    <ul class="kd-grid" id="kd-grid">
        {foreach $LIST as $row}<li data-name="{$row.id} {$row.fullname|escape} {$row.alias}"><a href="{$row.link}">{include file='hex.tpl' bits=$row.bits}<span>{$row.id}. {$row.fullname|escape}</span></a></li>{/foreach}
    </ul>
</div>
