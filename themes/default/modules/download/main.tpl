<div class="dl-wrap">
    <header class="dl-hero">
        <h1>{$TITLE}</h1>
        {if not empty($INTRO)}<p>{$INTRO}</p>{/if}
        {if not empty($STATS) and not empty($STATS.total)}
        <ul class="dl-stats">
            <li>{$LANG->getModule('stat_total')}: <b>{$STATS.total}</b></li>
            <li>{$LANG->getModule('stat_hits')}: <b>{$STATS.hits}</b></li>
            {if not empty($STATS.size)}<li>{$LANG->getModule('stat_size')}: <b>{$STATS.size}</b></li>{/if}
            <li>{$LANG->getModule('stat_updated')}: <b>{$STATS.updated}</b></li>
        </ul>
        {/if}
        {if not empty($UPLOAD_URL)}<a class="btn btn-light btn-sm dl-upload" href="{$UPLOAD_URL}"><i class="fa-solid fa-circle-plus"></i> {$LANG->getModule('upload_doc')}</a>{/if}
    </header>

    <div class="dl-toolbar">
        <div class="dl-selects" data-base="{$BASE}" data-fmt="{$FILTERS.fmt}" data-sort="{$FILTERS.sort}">
            <select class="form-select form-select-sm dl-filter" data-key="fmt" aria-label="{$LANG->getModule('format')}">
                <option value="">{$LANG->getModule('format')}: {$LANG->getModule('fmt_all')}</option>
                {foreach from=$FORMATS item=f}<option value="{$f}"{if $f eq $FILTERS.fmt} selected{/if}>{$LANG->getModule("fmt_`$f`")}</option>{/foreach}
            </select>
            <select class="form-select form-select-sm dl-filter" data-key="sort" aria-label="{$LANG->getModule('sort')}">
                {foreach from=$SORTS item=s}<option value="{$s}"{if $s eq $FILTERS.sort} selected{/if}>{$LANG->getModule("sort_`$s`")}</option>{/foreach}
            </select>
        </div>
        {if not empty($TABS)}
        <nav class="dl-tabs">{foreach from=$TABS item=t}<a href="{$t.link}"{if $t.active} class="active" aria-current="page"{/if}>{$t.title} ({$t.num})</a>{/foreach}</nav>
        {/if}
        <div class="dl-viewmode btn-group" role="group" aria-label="{$LANG->getModule('view_mode')}">
            <button type="button" class="btn btn-sm" data-view="list" aria-label="{$LANG->getModule('view_list')}" title="{$LANG->getModule('view_list')}"><i class="fa-solid fa-list"></i></button>
            <button type="button" class="btn btn-sm" data-view="grid" aria-label="{$LANG->getModule('view_grid')}" title="{$LANG->getModule('view_grid')}"><i class="fa-solid fa-table-cells-large"></i></button>
        </div>
    </div>

    <div class="dl-layout{if empty($SIDEBAR)} dl-full{/if}">
        {if not empty($SIDEBAR)}<aside class="dl-side">{$SIDEBAR}</aside>{/if}
        <div class="dl-main">
            {if $SECTIONS !== null}
                {foreach from=$SECTIONS item=sec}
                <section class="dl-section">
                    <div class="dl-section-head">
                        <h2><i class="fa-solid fa-{$sec.icon}"></i> <a href="{$sec.link}">{$sec.title}</a></h2>
                        <span class="dl-pill">{$sec.num} {$LANG->getModule('items_unit')}</span>
                        <a class="dl-more" href="{$sec.link}">{$LANG->getModule('view_all')} ({$sec.num}) <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    {include file='items.tpl' ITEMS=$sec.items}
                </section>
                {foreachelse}
                <div class="alert alert-info">{$LANG->getModule('no_items')}</div>
                {/foreach}
            {elseif empty($ITEMS)}
                <div class="alert alert-info">{$LANG->getModule('no_items')}</div>
            {else}
                {include file='items.tpl'}
            {/if}
            {if not empty($GENERATE_PAGE)}<div class="dl-paging">{$GENERATE_PAGE}</div>{/if}
        </div>
    </div>
</div>
