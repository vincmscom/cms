{include file='box_open.tpl' NAME=$LANG->getModule('popular')}
{if $BLOCK.columns gt 1}
<div class="nvv-grid" style="--nvv-cols: {$BLOCK.columns}">
    {foreach from=$ITEMS item=row}{include file='card.tpl' row=$row}{/foreach}
</div>
{else}
{include file='mini.tpl' items=$ITEMS}
{/if}
{include file='box_close.tpl'}
