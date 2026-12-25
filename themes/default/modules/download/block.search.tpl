{if not empty($CSS)}<link rel="stylesheet" href="{$CSS}">{/if}
<div class="dl-widget{if $BOXED} dl-box{/if}">
    {if $BOXED}<h2 class="dl-box-title">{$LANG->getModule('search_docs')} <i class="fa-solid fa-magnifying-glass"></i></h2>{/if}
    <form method="get" action="{$ACTION}" class="dl-search" role="search">
        {foreach from=$HIDDEN key=k item=v}<input type="hidden" name="{$k}" value="{$v}">{/foreach}
        <input type="search" class="form-control" name="q" value="{$Q}" maxlength="100" aria-label="{$LANG->getModule('keyword')}" placeholder="{$LANG->getModule('keyword')}">
        <select class="form-select" name="catid" aria-label="{$LANG->getModule('category')}"><option value="0">{$LANG->getModule('all_categories')}</option>{foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CATID} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}</select>
        {if not empty($FORMATS)}
        <fieldset class="dl-chips">
            <legend>{$LANG->getModule('format')}:</legend>
            <input type="radio" name="fmt" value="" id="{$UID}-all"{if empty($FMT)} checked{/if}><label for="{$UID}-all">{$LANG->getModule('fmt_all')}</label>
            {foreach from=$FORMATS item=f}<input type="radio" name="fmt" value="{$f}" id="{$UID}-{$f}"{if $f eq $FMT} checked{/if}><label for="{$UID}-{$f}">{$LANG->getModule("fmt_`$f`")}</label>{/foreach}
        </fieldset>
        {/if}
        <select class="form-select" name="sort" aria-label="{$LANG->getModule('sort')}">{foreach from=$SORTS item=s}<option value="{$s}"{if $s eq $SORT} selected{/if}>{$LANG->getModule('sort')}: {$LANG->getModule("sort_`$s`")}</option>{/foreach}</select>
        <button type="submit" class="btn dl-gradient"><i class="fa-solid fa-magnifying-glass"></i> {$LANG->getModule('search_docs')}</button>
        <div class="dl-hint">{$LANG->getModule('search_hint')} {$TOTAL}</div>
    </form>
</div>
