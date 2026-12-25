<div class="vnews vnb vn-tabs vn-{$D.color} vn-r{$D.ratio}">
    <div class="vn-tablist" role="tablist">
        {foreach from=$TABS key=key item=items name=tabs}
        <button type="button" role="tab" id="{$UID}-{$key}-t" aria-controls="{$UID}-{$key}" aria-selected="{if $smarty.foreach.tabs.first}true{else}false{/if}">{$LANG->getModule($key)}</button>
        {/foreach}
    </div>
    {foreach from=$TABS key=key item=items name=panels}
    <ol class="vn-rank" role="tabpanel" id="{$UID}-{$key}" aria-labelledby="{$UID}-{$key}-t"{if not $smarty.foreach.panels.first} hidden{/if}>
        {foreach from=$items item=row}
        <li><h4><a href="{$row.link}">{$row.title}</a></h4></li>
        {/foreach}
    </ol>
    {/foreach}
</div>
