<div class="nvv-mini">
    {foreach from=$items item=row}
    <article>
        {include file='thumb.tpl' row=$row}
        <div>
            <h3><a href="{$row.link}" title="{$row.title}">{$row.title}</a></h3>
            <div class="nvv-meta"><span>{if $CONFIG.show_views}{$LANG->getModule('views', $row.views_short)}{else}{$row.date}{/if}</span></div>
        </div>
    </article>
    {/foreach}
</div>
