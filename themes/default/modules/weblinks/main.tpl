<div class="wl">
    <header class="wl-header">
        {if not empty($CAT)}<span class="wl-caticon" style="--wl-color:{$CAT.color}" aria-hidden="true"><i class="fa-solid fa-{$CAT.icon}"></i></span>{/if}
        <div>
            <h1 class="fs-3 fw-semibold mb-0">{$TITLE}</h1>
            {if not empty($INTRO)}<p class="text-secondary mb-0">{$INTRO}</p>{/if}
        </div>
    </header>

    <div class="wl-toolbar">
        <form class="wl-search" method="get" action="{$BAR.action}" role="search">
            {foreach from=$BAR.hidden key=k item=v}<input type="hidden" name="{$k}" value="{$v}">{/foreach}
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input class="form-control" type="search" name="q" value="{$BAR.q}" maxlength="100" placeholder="{$LANG->getModule('search_link')}" aria-label="{$LANG->getModule('search_link')}">
        </form>
        <div class="wl-views" role="group" aria-label="{$LANG->getModule('view')}">
            <a class="wl-view{if $VIEW eq 'cat'} active{/if}" href="{$BAR.base}&amp;view=cat"><i class="fa-solid fa-list-ul" aria-hidden="true"></i> {$LANG->getModule('view_cat_tab')}</a>
            <a class="wl-view{if $VIEW eq 'grid'} active{/if}" href="{$BAR.base}&amp;view=grid" data-wl-view="grid"><i class="fa-solid fa-grip" aria-hidden="true"></i> {$LANG->getModule('view_grid')}</a>
            <a class="wl-view{if $VIEW eq 'list'} active{/if}" href="{$BAR.base}&amp;view=list" data-wl-view="list"><i class="fa-solid fa-bars" aria-hidden="true"></i> {$LANG->getModule('view_list')}</a>
        </div>
        <nav class="wl-chips" aria-label="{$LANG->getModule('category')}">
            <a class="wl-chip{if $BAR.all} active{/if}" href="{$BAR.base}">{$LANG->getModule('all')}</a>
            {foreach from=$BAR.chips item=c}<a class="wl-chip{if $c.active} active{/if}" href="{$c.link}">{$c.title}</a>{/foreach}
        </nav>
        {if not empty($SUBCATS)}
        <nav class="wl-chips is-sub">{foreach from=$SUBCATS item=c}<a class="wl-chip" href="{$c.link}">{$c.title}</a>{/foreach}</nav>
        {/if}
    </div>

    {if not empty($BAR.q)}<p class="text-secondary mb-0">{$TOTAL} {$LANG->getModule('results')}: <strong>{$BAR.q}</strong></p>{/if}

    {if $VIEW eq 'cat' and empty($CAT)}
    <div class="wl-cards">
        {foreach from=$BLOCKS item=block}
        <section class="wl-card" style="--wl-color:{$block.color}">
            <div class="wl-card-top">
                <span class="wl-caticon" aria-hidden="true"><i class="fa-solid fa-{$block.icon}"></i></span>
                <span class="wl-count">{$block.num}</span>
            </div>
            <h2 class="wl-card-title"><a href="{$block.link}">{$block.title}</a></h2>
            <ul class="wl-mini">
                {foreach from=$block.items item=row}
                <li>{include file='logo.tpl'}<a href="{$row.link}">{$row.title}</a></li>
                {/foreach}
            </ul>
            <a class="btn btn-sm btn-outline-secondary wl-more" href="{$block.link}">{$LANG->getModule('view_all_num')} ({$block.num}) <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </section>
        {/foreach}
    </div>
    {if empty($BLOCKS)}<div class="alert alert-info mb-0">{$LANG->getModule('no_links')}</div>{/if}
    {elseif empty($ITEMS)}
    <div class="alert alert-info mb-0">{$LANG->getModule('no_links')}</div>
    {else}
    {include file='items.tpl' LAYOUT=($VIEW eq 'list') ? 'list' : 'grid'}
    {/if}

    {if not empty($GENERATE_PAGE)}<div class="d-flex justify-content-center">{$GENERATE_PAGE}</div>{/if}
</div>
