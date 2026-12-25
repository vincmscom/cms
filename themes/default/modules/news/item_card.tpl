<article class="vn-card">
    {if not empty($row.image)}
    <a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}"{if $lazy} loading="lazy"{/if}></a>
    {else}
    <a href="{$row.link}" class="vn-img vn-noimg" tabindex="-1" aria-hidden="true"><i class="fa fa-newspaper-o"></i></a>
    {/if}
    <div class="vn-card-body">
        {if $D.cat}<a class="vn-badge" href="{$row.cat_link}">{$row.cat_title}</a>{/if}
        <{$tag}><a href="{$row.link}">{$row.title}</a></{$tag}>
        {include file="`$ROOT_TPL`/item_meta.tpl" row=$row}
        {if $D.summary}<p>{$row.hometext}</p>{/if}
    </div>
</article>
