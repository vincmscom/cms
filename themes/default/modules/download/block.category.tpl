{if not empty($CSS)}<link rel="stylesheet" href="{$CSS}">{/if}
<div class="dl-widget{if $BOXED} dl-box{/if}">
    {if $BOXED}<h2 class="dl-box-title">{$LANG->getModule('doc_categories')} <i class="fa-solid fa-folder-tree"></i></h2>{/if}
    <ul class="dl-cats">
        {foreach from=$DATA item=c}
        <li class="dl-lev{$c.lev}{if $c.current} current{/if}"><a href="{$c.link}"><i class="fa-solid fa-{if not empty($c.icon)}{$c.icon}{else}folder-open{/if} dl-c{$c@index % 4}"></i><span>{$c.title}</span><b>{$c.num}</b></a></li>
        {/foreach}
    </ul>
    <a class="dl-foot" href="{$MAIN_URL}">{$LANG->getModule('all_cats_link')} ({$NUM_CATS}) <i class="fa-solid fa-arrow-right"></i></a>
</div>
