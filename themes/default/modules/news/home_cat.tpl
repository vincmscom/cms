<div class="news vstack gap-4">
    {if empty($BLOCKS)}
    <div class="alert alert-info mb-0">{$LANG->getModule('no_articles')}</div>
    {/if}
    {foreach from=$BLOCKS item=block name=blocks}
    <section>
        <header class="border-bottom border-2 border-primary pb-2 mb-3">
            <h2 class="fs-5 fw-semibold mb-0"><a href="{$block.link}">{$block.title}</a></h2>
        </header>
        <div class="row g-3">
            {foreach from=$block.items item=row name=items}
            {if $smarty.foreach.items.first}
            <article class="col-md-6">
                {if not empty($row.image)}
                <a href="{$row.link}" class="ratio ratio-16x9 d-block mb-2" tabindex="-1">
                    <img class="object-fit-cover rounded" src="{$row.image}" alt="{$row.imagealt}"{if not $smarty.foreach.blocks.first} loading="lazy"{/if}>
                </a>
                {/if}
                <h3 class="fs-5 fw-semibold mb-1"><a href="{$row.link}">{$row.title}</a></h3>
                <div class="small text-secondary mb-1"><time>{$row.date}</time></div>
                <p class="mb-0">{$row.hometext}</p>
            </article>
            {/if}
            {/foreach}
            {if count($block.items) gt 1}
            <div class="col-md-6 vstack gap-3">
                {foreach from=$block.items item=row name=more}
                {if not $smarty.foreach.more.first}
                <article class="d-flex gap-2">
                    {if not empty($row.image)}
                    <a href="{$row.link}" class="flex-shrink-0" style="width:96px" tabindex="-1">
                        <span class="ratio ratio-4x3 d-block"><img class="object-fit-cover rounded" src="{$row.image}" alt="{$row.imagealt}" loading="lazy"></span>
                    </a>
                    {/if}
                    <div>
                        <h3 class="fs-6 mb-1"><a href="{$row.link}">{$row.title}</a></h3>
                        <div class="small text-secondary"><time>{$row.date}</time></div>
                    </div>
                </article>
                {/if}
                {/foreach}
            </div>
            {/if}
        </div>
    </section>
    {/foreach}
</div>
