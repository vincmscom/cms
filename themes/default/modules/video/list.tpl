<div class="nvv">
    <div class="nvv-panel">
        <header class="nvv-title">
            <h1>{$INFO.title}</h1>
            <span class="nvv-count">{$LANG->getModule('num_videos', $TOTAL)}</span>
            {if $INFO.description neq ''}<p>{$INFO.description}</p>{/if}
        </header>
        <div class="nvv-panel-body">
            {if not empty($SUBS)}
            <nav class="nvv-chips" aria-label="{$LANG->getModule('category')}">
                {foreach from=$SUBS item=sub}<a href="{$sub.link}">{$sub.title}</a>{/foreach}
            </nav>
            {/if}
            <div class="nvv-toolbar">
                {if not empty($FORM)}
                <form class="nvv-filter" method="get" action="{$FORM.action}" data-nvv-filter>
                    {foreach from=$FORM.hidden key=key item=value}<input type="hidden" name="{$key}" value="{$value}">{/foreach}
                    <label class="nvv-search">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" class="form-control" name="q" value="{$FILTER.q}" maxlength="100" placeholder="{$LANG->getModule('filter_in')}" aria-label="{$LANG->getModule('filter_in')}">
                    </label>
                    {if not empty($INFO.cats)}
                    <select class="form-select" name="cat" aria-label="{$LANG->getModule('category')}">
                        <option value="0">{$LANG->getModule('all_cats')}</option>
                        {foreach from=$INFO.cats item=cat}<option value="{$cat.catid}"{if $FILTER.cat eq $cat.catid} selected{/if}>{for $i=1 to $cat.lev}&nbsp;&nbsp;&nbsp;{/for}{$cat.title}</option>{/foreach}
                    </select>
                    {/if}
                    <select class="form-select" name="sort" aria-label="{$LANG->getModule('sort')}">
                        {foreach from=$SORTS item=key}<option value="{$key}"{if $FILTER.sort eq $key} selected{/if}>{$LANG->getModule("sort_`$key`")}</option>{/foreach}
                    </select>
                    <select class="form-select" name="time" aria-label="{$LANG->getModule('time')}">
                        {foreach from=$TIMES item=key}<option value="{$key}"{if $FILTER.time eq $key} selected{/if}>{$LANG->getModule("time_`$key`")}</option>{/foreach}
                    </select>
                    <noscript><button type="submit" class="nvv-btn">{$LANG->getGlobal('search')}</button></noscript>
                </form>
                {/if}
                {include file='view.tpl'}
            </div>
            {if not empty($LIST.items)}
            {include file='grid.tpl' items=$LIST.items}
            {else}
            <p class="nvv-empty">{$INFO.empty|default:$LANG->getModule('no_video')}</p>
            {/if}
            {if $LIST.pages}<div class="nvv-pages">{$LIST.pages}</div>{/if}
        </div>
    </div>
</div>
