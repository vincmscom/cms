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
    {if empty($BLOCKS)}
    <div class="alert alert-info mb-0">{$LANG->getModule('no_articles')}</div>
    {/if}
    {foreach from=$BLOCKS item=block name=blocks}
    {assign var=style value=$block.style}
    {assign var=thumbs value=($style neq 4 and $style neq 5)}
    <section class="vn-box vn-s{$style}">
        <header class="vn-box-head">
            <h2><a href="{$block.link}">{$block.title}</a></h2>
            <nav class="vn-sub">
                {foreach from=$block.children item=child}<a href="{$child.link}">{$child.title}</a>{/foreach}
                {if not $block.own}<a class="vn-more" href="{$block.link}">{$LANG->getModule('more')} &rsaquo;</a>{/if}
            </nav>
        </header>
        {if $style eq 3}
        <div class="vn-items vn-grid vn-c{$D.columns}">
            {foreach from=$block.items item=row}
            {include file="`$ROOT_TPL`/item_card.tpl" row=$row lazy=(not $smarty.foreach.blocks.first) tag='h3'}
            {/foreach}
        </div>
        {else}
        <div class="vn-split{if count($block.items) eq 1} vn-solo{/if}">
            {foreach from=$block.items item=row name=lead}
            {if $smarty.foreach.lead.first}
            <article class="vn-lead">
                {if not empty($row.image)}
                <a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}"{if not $smarty.foreach.blocks.first} loading="lazy"{/if}></a>
                {else}
    <a href="{$row.link}" class="vn-img vn-noimg" tabindex="-1" aria-hidden="true"><i class="fa fa-newspaper-o"></i></a>
    {/if}
                <div class="vn-lead-body">
                    <h3><a href="{$row.link}">{$row.title}</a></h3>
                    {include file="`$ROOT_TPL`/item_meta.tpl" row=$row}
                    {if $D.summary}<p>{$row.hometext}</p>{/if}
                </div>
            </article>
            {/if}
            {/foreach}
            {if count($block.items) gt 1}
            <ul class="vn-others">
                {foreach from=$block.items item=row name=more}
                {if not $smarty.foreach.more.first}
                <li>
                    {if $thumbs and not empty($row.image)}
                    <a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}" loading="lazy"></a>
                    {/if}
                    <div>
                        <h4><a href="{$row.link}">{$row.title}</a></h4>
                        {include file="`$ROOT_TPL`/item_meta.tpl" row=$row}
                    </div>
                </li>
                {/if}
                {/foreach}
            </ul>
            {/if}
        </div>
        {/if}
    </section>
    {/foreach}
</div>
