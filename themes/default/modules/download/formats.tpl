<div class="dl-widget dl-box">
    <h2 class="dl-box-title">{$LANG->getModule('filter_format')}</h2>
    <ul class="dl-cats">
        {foreach from=$FORMATS key=f item=num}
        <li{if $f eq $FMT} class="current"{/if}><a rel="nofollow" href="{$BASE}{if $f neq $FMT}&amp;fmt={$f}{/if}"><i class="{if $f eq $FMT}fa-solid fa-square-check{else}fa-regular fa-square{/if}"></i><span>{$LANG->getModule("fmt_`$f`")}</span><b>{$num}</b></a></li>
        {/foreach}
    </ul>
</div>
