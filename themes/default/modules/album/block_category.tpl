{function albumTree items=[] level=0}
<ul{if $level} class="nva-sub"{/if}>
    {foreach from=$items item=cat}
    <li>
        <a href="{$cat.link}"{if $cat.active} class="active" aria-current="page"{/if}>
            <i class="{if $level}fa-solid fa-turn-up fa-rotate-90{else}{$cat.icon}{/if}" aria-hidden="true"></i>
            <span>{$cat.title}</span>
            {if $SHOW_NUM}<b>{$cat.num|dnumber}</b>{/if}
        </a>
        {if not empty($cat.sub)}{albumTree items=$cat.sub level=$level+1}{/if}
    </li>
    {/foreach}
</ul>
{/function}
{assign var="ALL" value="`$LANG->getModule('site_all')` (`$TOTAL`)"}
{include file='box_open.tpl' ICON='fa-solid fa-images' NAME=$LANG->getModule('site_cats') LINK=$MORE LINK_TEXT=$ALL BADGE=''}
<nav class="nva-tree">{albumTree items=$TREE}</nav>
{if empty($CONFIG.compact)}<a class="nva-box-more" href="{$MORE}">{$LANG->getModule('site_all_cats', $TOTAL)} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>{/if}
{include file='box_close.tpl'}
