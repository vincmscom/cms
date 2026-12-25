<div class="nva">
    {if $CONFIG.show_banner}
    <header class="nva-banner">
        <h1>{$PAGE.title}</h1>
        {if not empty($PAGE.intro)}<p>{$PAGE.intro}</p>{/if}
        <div class="nva-stats">
            {if empty($PAGE.group)}
            <span>{$LANG->getModule('site_total')}: <b>{$STATS.albums|dnumber} Album</b></span>
            <span>{$LANG->getModule('site_photo')}: <b>{$STATS.images|dnumber}</b></span>
            <span>{$LANG->getModule('site_view_count')}: <b>{$STATS.views|dnumber}</b></span>
            {if $STATS.ago neq ''}<span>{$LANG->getModule('site_updated')}: <b>{$STATS.ago}</b></span>{/if}
            {else}
            <span>{$LANG->getModule('site_total')}: <b>{$PAGE.total|dnumber} Album</b></span>
            {/if}
        </div>
        {if $ADD_LINK neq ''}<a class="btn btn-sm btn-light nva-add" href="{$ADD_LINK}"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i> {$LANG->getModule('album_add')}</a>{/if}
    </header>
    {else}
    <h1 class="nva-title">{$PAGE.title}</h1>
    {if not empty($PAGE.intro)}<p class="nva-muted">{$PAGE.intro}</p>{/if}
    {/if}

    <div class="nva-toolbar">
        <nav class="nva-tabs" aria-label="{$LANG->getModule('cats')}">
            <a href="{$HOME_LINK}"{if not empty($PAGE.home)} class="active" aria-current="page"{/if}>{$LANG->getModule('site_all')} <span>({$TOTAL|dnumber})</span></a>
            {foreach from=$TABS item=cat}
            <a href="{$cat.link}"{if $cat.active} class="active" aria-current="page"{/if}>{$cat.title} <span>({$cat.num|dnumber})</span></a>
            {/foreach}
        </nav>
        <form class="nva-filter" method="get" action="{$ACTION|escape}" data-nva-filter>
            {foreach from=$HIDDEN key=key item=value}
            <input type="hidden" name="{$key|escape}" value="{$value|escape}">
            {/foreach}
            <label class="nva-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" class="form-control" name="q" value="{$FILTER.q}" maxlength="100" placeholder="{$LANG->getModule('site_search')}" aria-label="{$LANG->getModule('site_search')}">
            </label>
            <select class="form-select" name="sort" aria-label="{$LANG->getModule('sort')}">
                {foreach from=$SORTS item=key}
                <option value="{$key}"{if $FILTER.sort eq $key} selected{/if}>{$LANG->getModule("sort_`$key`")}</option>
                {/foreach}
            </select>
            {if not empty($PAGE.view)}
            <div class="nva-view" role="group" aria-label="{$LANG->getModule('view_mode')}">
                <button type="button" data-nva-view="grid" aria-pressed="{if $PAGE.view eq 'grid'}true{else}false{/if}" title="{$LANG->getModule('view_grid')}" aria-label="{$LANG->getModule('view_grid')}"><i class="fa-solid fa-table-cells-large" aria-hidden="true"></i></button>
                <button type="button" data-nva-view="list" aria-pressed="{if $PAGE.view eq 'list'}true{else}false{/if}" title="{$LANG->getModule('view_list')}" aria-label="{$LANG->getModule('view_list')}"><i class="fa-solid fa-list" aria-hidden="true"></i></button>
            </div>
            {/if}
        </form>
    </div>
    {if not empty($SUBCATS)}
    <nav class="nva-pills mb-4" aria-label="{$LANG->getModule('cats')}">
        {foreach from=$SUBCATS item=cat}
        <a href="{$cat.link}">{$cat.title}</a>
        {/foreach}
    </nav>
    {/if}

    <div class="nva-columns{if $SIDEBAR neq ''} has-sidebar{/if}">
        <div class="nva-main">
            {$BODY}
            {if not empty($PAGE.total)}
            <div class="nva-foot">
                <div>{if not empty($PAGE.pages)}{$PAGE.pages}{/if}</div>
                <span class="nva-muted">{$LANG->getModule('site_showing', $PAGE.shown, $PAGE.total)} {if not empty($PAGE.unit)}{$LANG->getModule($PAGE.unit)}{else}Album{/if}</span>
            </div>
            {/if}
        </div>
        {if $SIDEBAR neq ''}
        <aside class="nva-side">
            {$SIDEBAR}
        </aside>
        {/if}
    </div>
</div>
