{include file='box_open.tpl' NAME=$LANG->getModule('category')}
<ul class="nvv-cats">
    {foreach from=$CATS item=cat}
    <li><a href="{$cat.link}"{if $cat.active} class="active" aria-current="page"{/if} style="--nvv-lev: {$cat.lev}"><i class="fa-solid {if $cat.active}fa-folder-open{else}fa-folder{/if}" aria-hidden="true"></i> <span>{$cat.title}</span>{if $BLOCK.show_num}<b>{$cat.num}</b>{/if}</a></li>
    {/foreach}
</ul>
{include file='box_close.tpl'}
