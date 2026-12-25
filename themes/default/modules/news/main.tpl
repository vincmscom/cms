<div class="vnews vn-{$D.color} vn-r{$D.ratio}">
    {if not empty($TITLE)}
    <header class="vn-title">
        <h1>{$TITLE}</h1>
        {if not empty($INTRO)}<p>{$INTRO}</p>{/if}
    </header>
    {/if}
    {if not empty($SUBNAV)}
    <nav class="vn-chips">
        {foreach from=$SUBNAV item=s}<a href="{$s.link}"{if $s.active} class="active" aria-current="page"{/if}>{$s.title}</a>{/foreach}
    </nav>
    {/if}
    {if not empty($SWITCH_KEY) and not empty($ITEMS)}
    <div class="vn-switch" hidden>
        <button type="button" data-vn-view="grid" title="{$LANG->getModule('view_as_grid')}" aria-label="{$LANG->getModule('view_as_grid')}"><i class="fa fa-th-large" aria-hidden="true"></i></button>
        <button type="button" data-vn-view="list" title="{$LANG->getModule('view_as_list')}" aria-label="{$LANG->getModule('view_as_list')}"><i class="fa fa-list" aria-hidden="true"></i></button>
    </div>
    {/if}
    {if not empty($TOOLBAR)}
    <form class="vn-toolbar" method="get" action="{$TOOLBAR.action}" role="search">
        {foreach from=$TOOLBAR.hidden key=name item=value}<input type="hidden" name="{$name|escape}" value="{$value|escape}">{/foreach}
        <input type="search" class="form-control vn-q" name="vq" value="{$TOOLBAR.q}" maxlength="100" placeholder="{$LANG->getModule('search_title')}" aria-label="{$LANG->getModule('search_title')}">
        <select class="form-select" name="vc" aria-label="{$LANG->getModule('category')}">
            <option value="0">{$LANG->getModule('all_categories')}</option>
            {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $TOOLBAR.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}
        </select>
        <select class="form-select" name="vs" aria-label="{$LANG->getModule('sort')}">
            <option value="new">{$LANG->getModule('sort_new')}</option>
            <option value="hot"{if $TOOLBAR.sort eq 'hot'} selected{/if}>{$LANG->getModule('sort_hot')}</option>
        </select>
        <button type="submit" class="vn-btn">{$LANG->getModule('search')}</button>
        {if $TOOLBAR.filtered}<a class="vn-reset" href="{$TOOLBAR.reset}">{$LANG->getModule('reset')}</a>{/if}
        <div class="vn-switch" hidden>
            <button type="button" data-vn-view="grid" title="{$LANG->getModule('view_as_grid')}" aria-label="{$LANG->getModule('view_as_grid')}"><i class="fa fa-th-large" aria-hidden="true"></i></button>
            <button type="button" data-vn-view="list" title="{$LANG->getModule('view_as_list')}" aria-label="{$LANG->getModule('view_as_list')}"><i class="fa fa-list" aria-hidden="true"></i></button>
        </div>
    </form>
    {/if}
    {if empty($ITEMS)}
    <div class="alert alert-info mb-0">{if not empty($TOOLBAR.filtered)}{$LANG->getModule('no_result')}{else}{$LANG->getModule('no_articles')}{/if}</div>
    {else}
    <div class="vn-items vn-{$VIEW} vn-c{$D.columns}" data-vn-items data-vn-default="{$VIEW}" data-vn-key="{$SWITCH_KEY}">
        {foreach from=$ITEMS item=row name=list}
        {include file="`$ROOT_TPL`/item_card.tpl" row=$row lazy=($smarty.foreach.list.index gt 2) tag='h2'}
        {/foreach}
    </div>
    {/if}
    {if not empty($GENERATE_PAGE)}
    <div class="vn-pages">{$GENERATE_PAGE}</div>
    {/if}
</div>
