<div class="vin-ticker" >
<span class="vin-ticker__label">{$BCONFIG.title}</span>
<div class="vin-ticker__track">
{foreach from=$ITEMS item=row}
 <span class="vin-ticker__text"><a href="{$row.link}"title="{$row.title}">{$row.title}</a></span>
{/foreach}
 </div>
</div>

