{if not empty($CSS)}<link rel="stylesheet" href="{$CSS}">{/if}
<div class="dl-widget{if $BOXED} dl-box{/if}">
    {if $BOXED}<h2 class="dl-box-title">{$LANG->getModule($STYLE)} <i class="fa-solid {if $STYLE eq 'latest'}fa-upload{else}fa-fire{/if}"></i></h2>{/if}
    <ul class="dl-list-mini">
        {foreach from=$DATA item=row}
        <li>
            {if $STYLE eq 'popular'}<em>{if $row@iteration < 10}0{/if}{$row@iteration}</em>
            {elseif not empty($CFG.showimage) and not empty($row.image)}<img class="dl-mini-pic" src="{$row.image}" alt="{$row.imagealt}" width="36" height="42" loading="lazy">
            {else}<span class="dl-ficon dl-sm dl-f-{$row.fmt}" aria-hidden="true"><b>{if empty($row.ext)}LINK{else}{$row.ext|upper}{/if}</b></span>{/if}
            <div>
                <a href="{$row.link}">{$row.title}</a>
                <small>{if $STYLE eq 'popular'}<i class="fa-solid fa-download"></i> {$row.hits_text}{else}{$row.ago}{if not empty($row.size_text)} • {$row.size_text}{/if}{/if}</small>
            </div>
            {if $STYLE eq 'latest'}<a class="dl-round" href="{if empty($row.direct)}{$row.link}{else}{$row.direct}{/if}"{if not empty($row.direct)} rel="nofollow"{/if} aria-label="{$LANG->getModule('download')}: {$row.title}"><i class="fa-solid fa-download"></i></a>{/if}
        </li>
        {/foreach}
    </ul>
    <a class="dl-foot" href="{$MAIN_URL}">{$LANG->getModule('all_files_link')} ({$TOTAL}) <i class="fa-solid fa-arrow-right"></i></a>
</div>
