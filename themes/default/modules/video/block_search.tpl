{include file='box_open.tpl' NAME=$LANG->getModule('search')}
<form class="nvv-find" method="get" action="{$FORM.action}" data-nvv-find>
    {foreach from=$FORM.hidden key=key item=value}<input type="hidden" name="{$key}" value="{$value}">{/foreach}
    <label class="nvv-search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" class="form-control" name="q" value="{$FILTER.q}" maxlength="100" placeholder="{$LANG->getModule('search_hint')}" aria-label="{$LANG->getModule('search_hint')}">
    </label>
    <select class="form-select" name="cat" aria-label="{$LANG->getModule('category')}">
        <option value="0">{$LANG->getModule('search_cat')}</option>
        {foreach from=$CATS item=cat}<option value="{$cat.catid}"{if $FILTER.cat eq $cat.catid} selected{/if}>{for $i=1 to $cat.lev}&nbsp;&nbsp;&nbsp;{/for}{$cat.title}</option>{/foreach}
    </select>
    {if not empty($CHIPS)}
    <div class="nvv-chips">
        <button type="button" data-cat="0" aria-pressed="{if $FILTER.cat}false{else}true{/if}">{$LANG->getModule('all')}</button>
        {foreach from=$CHIPS item=cat}<button type="button" data-cat="{$cat.catid}" aria-pressed="{if $FILTER.cat eq $cat.catid}true{else}false{/if}">{$cat.title}</button>{/foreach}
    </div>
    {/if}
    <select class="form-select nvv-find-sort" name="sort" aria-label="{$LANG->getModule('sort')}">
        {foreach from=$SORTS item=key}<option value="{$key}"{if $FILTER.sort eq $key} selected{/if}>{$LANG->getModule("sort_`$key`")}</option>{/foreach}
    </select>
    <button type="submit" class="nvv-submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> {$LANG->getModule('search')}</button>
</form>
{include file='box_close.tpl'}
