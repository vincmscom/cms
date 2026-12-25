<article class="news-detail vstack gap-3">
    {if $DATA.draft}
    <div class="alert alert-warning mb-0">{$LANG->getModule('draft_preview')}</div>
    {/if}
    <header>
        <h1 class="fs-2 fw-semibold mb-2">{$DATA.title}</h1>
        <div class="small text-secondary d-flex flex-wrap gap-3">
            <time>{$DATA.date}</time>
            {if not empty($DATA.edit_link)}<a href="{$DATA.edit_link}">{$LANG->getGlobal('edit')}</a>{/if}
        </div>
    </header>
    {if not empty($DATA.hometext)}<p class="fw-semibold mb-0">{$DATA.hometext}</p>{/if}
    {if not empty($DATA.image)}
    <img class="img-fluid rounded w-100" src="{$DATA.image}" alt="{$DATA.imagealt}" fetchpriority="high">
    {/if}
    <div class="news-body clearfix">{$DATA.bodyhtml}</div>
    {if not empty($GROUPS)}
    <div class="d-flex flex-wrap gap-2">
        {foreach from=$GROUPS item=g}<a class="badge text-bg-light border" href="{$g.link}">{$g.title}</a>{/foreach}
    </div>
    {/if}
    {if not empty($TAGS)}
    <div class="d-flex flex-wrap align-items-center gap-2 small">
        <span class="text-secondary">{$LANG->getModule('tags')}:</span>
        {foreach from=$TAGS item=t}<a href="{$t.link}">#{$t.title}</a>{/foreach}
    </div>
    {/if}
    {if not empty($RELATED)}
    <section class="pt-3 border-top">
        <h2 class="fs-5 fw-semibold">{$LANG->getModule('related')}</h2>
        <ul class="mb-0">
            {foreach from=$RELATED item=r}<li class="mb-1"><a href="{$r.link}">{$r.title}</a> <span class="small text-secondary">({$r.date})</span></li>{/foreach}
        </ul>
    </section>
    {/if}
    {if not empty($COMMENT)}<section>{$COMMENT}</section>{/if}
</article>
