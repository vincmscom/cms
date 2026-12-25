<div class="news vstack gap-4">
    {if not empty($TITLE)}
    <header>
        <h1 class="fs-3 fw-semibold mb-1">{$TITLE}</h1>
        {if not empty($INTRO)}<p class="text-secondary mb-0">{$INTRO}</p>{/if}
    </header>
    {/if}
    {if empty($ITEMS)}
    <div class="alert alert-info mb-0">{$LANG->getModule('no_articles')}</div>
    {/if}
    {if $VIEW eq 'grid' and not empty($ITEMS)}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        {foreach from=$ITEMS item=row name=grid}
        <article class="col">
            {if not empty($row.image)}
            <a href="{$row.link}" class="ratio ratio-16x9 d-block mb-2" tabindex="-1">
                <img class="object-fit-cover rounded" src="{$row.image}" alt="{$row.imagealt}"{if $smarty.foreach.grid.index gt 2} loading="lazy"{/if}>
            </a>
            {/if}
            <h2 class="fs-6 fw-semibold mb-1"><a href="{$row.link}">{$row.title}</a></h2>
            <div class="small text-secondary"><time>{$row.date}</time></div>
        </article>
        {/foreach}
    </div>
    {else}
    {foreach from=$ITEMS item=row name=list}
    <article class="row g-3 pb-4 border-bottom">
        {if not empty($row.image)}
        <div class="col-4">
            <a href="{$row.link}" class="ratio ratio-16x9 d-block" tabindex="-1">
                <img class="object-fit-cover rounded" src="{$row.image}" alt="{$row.imagealt}"{if not $smarty.foreach.list.first} loading="lazy"{/if}>
            </a>
        </div>
        {/if}
        <div class="{if not empty($row.image)}col-8{else}col-12{/if}">
            <h2 class="fs-5 fw-semibold mb-1"><a href="{$row.link}">{$row.title}</a></h2>
            <div class="small text-secondary mb-1"><time>{$row.date}</time></div>
            <p class="mb-0 d-none d-sm-block">{$row.hometext}</p>
        </div>
    </article>
    {/foreach}
    {/if}
    {if not empty($GENERATE_PAGE)}
    <div class="d-flex justify-content-center">{$GENERATE_PAGE}</div>
    {/if}
</div>
