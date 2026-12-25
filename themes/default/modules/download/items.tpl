<div class="dl-items dl-{$VIEW}">
    {foreach from=$ITEMS item=row}
    <article class="dl-item">
        {if not empty($row.image)}<a href="{$row.link}" class="dl-pic" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}" width="52" height="60" loading="lazy"></a>{else}<span class="dl-ficon dl-f-{$row.fmt}" aria-hidden="true"><b>{if empty($row.ext)}LINK{else}{$row.ext|upper}{/if}</b></span>{/if}
        <div class="dl-info">
            <h3 class="dl-name"><a href="{$row.link}">{$row.title}</a>{if $row.is_new} <span class="dl-new">{$LANG->getModule('new_badge')}</span>{/if}</h3>
            <div class="dl-meta">
                {if not empty($row.version)}<span class="dl-ver">{$row.version}</span>{/if}
                {if not empty($row.size_text)}<span>{$row.size_text}</span>{/if}
                <span>{$LANG->getModule('updated')}: {$row.date}</span>
                <span><i class="fa-solid fa-download"></i> {$row.hits_text}</span>
                {if not empty($row.score)}<span><i class="fa-solid fa-star dl-star"></i> <b>{$row.score}</b> ({$row.rating_num})</span>{/if}
            </div>
            {if not empty($row.tags)}<div class="dl-tags">{foreach from=$row.tags item=tag}<span>{$tag}</span>{/foreach}</div>{/if}
        </div>
        <a class="btn dl-btn" href="{if empty($row.direct)}{$row.link}{else}{$row.direct}{/if}"{if not empty($row.direct)} rel="nofollow"{/if}><i class="fa-solid fa-download"></i> <span>{if empty($row.direct)}{$LANG->getModule('view_download')}{else}{$LANG->getModule('download')}{/if}</span></a>
    </article>
    {/foreach}
</div>
