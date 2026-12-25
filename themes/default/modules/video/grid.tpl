<div class="nvv-grid{if $VIEW eq 'list'} is-list{/if}" style="--nvv-cols: {$CONFIG.per_line}">
    {foreach from=$items item=row}{include file='card.tpl' row=$row}{/foreach}
</div>
