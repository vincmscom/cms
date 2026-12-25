<div class="vnews vnb vnb-{$STYLE} vn-{$D.color} vn-r{$D.ratio}">
    {if $STYLE eq 'list'}
    <ul class="vn-others">
        {foreach from=$ITEMS item=row}
        <li>
            {if $IMG and not empty($row.image)}<a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}" loading="lazy"></a>{/if}
            <div><h4><a href="{$row.link}">{$row.title}</a></h4>{if $D.date}<div class="vn-meta"><time>{$row.date}</time></div>{/if}</div>
        </li>
        {/foreach}
    </ul>
    {elseif $STYLE eq 'timeline'}
    <ul class="vn-timeline">
        {foreach from=$ITEMS item=row}
        <li><time>{$row.time}</time><h4><a href="{$row.link}">{$row.title}</a></h4></li>
        {/foreach}
    </ul>
    {else}
    <div class="vn-wrap{if count($ITEMS) eq 1} vn-solo{/if}">
        {foreach from=$ITEMS item=row name=lead}
        {if $smarty.foreach.lead.first}
        <article class="vn-lead">
            {if $IMG and not empty($row.image)}<a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}" loading="lazy"></a>{/if}
            <div><h3><a href="{$row.link}">{$row.title}</a></h3>{if $D.date}<div class="vn-meta"><time>{$row.date}</time></div>{/if}</div>
        </article>
        {/if}
        {/foreach}
        {if count($ITEMS) gt 1}
        <ul class="vn-rest">
            {foreach from=$ITEMS item=row name=more}
            {if not $smarty.foreach.more.first}
            <li>
                {if $STYLE neq 'split' and $IMG and not empty($row.image)}<a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}" loading="lazy"></a>{/if}
                <h4><a href="{$row.link}">{$row.title}</a></h4>
            </li>
            {/if}
            {/foreach}
        </ul>
        {/if}
    </div>
    {/if}
</div>
