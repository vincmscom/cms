<div class="vnews vn-{$D.color} vn-r{$D.ratio}">
    <div class="vn-detail-wrap">
        <div class="vn-detail{if empty($RELATED)} vn-solo{/if}">
            <article class="vn-article">
                {if $DATA.draft}
                <div class="alert alert-warning">{$LANG->getModule('draft_preview')}</div>
                {/if}
                <header>
                    {if $D.cat}<a class="vn-badge" href="{$DATA.cat_link}">{$DATA.cat_title}</a>{/if}
                    <h1>{$DATA.title}</h1>
                    <div class="vn-meta">
                        {if not empty($DATA.author)}<span><i class="fa fa-user" aria-hidden="true"></i> {$DATA.author}</span>{/if}
                        {if $D.date}<time><i class="fa fa-clock-o" aria-hidden="true"></i> {$DATA.date}</time>{/if}
                        {if $D.views}<span><i class="fa fa-eye" aria-hidden="true"></i> {$DATA.views} {$LANG->getModule('views')|lower}</span>{/if}
                        {if not empty($DATA.edit_link)}<a href="{$DATA.edit_link}">{$LANG->getGlobal('edit')}</a>{/if}
                    </div>
                </header>
                {if not empty($DATA.hometext)}<p class="vn-lede">{$DATA.hometext}</p>{/if}
                {if not empty($DATA.image)}
                <img class="vn-cover" src="{$DATA.image}" alt="{$DATA.imagealt}" fetchpriority="high">
                {/if}
                <div class="news-body clearfix">{$DATA.bodyhtml}</div>
                {if not empty($RATE)}
                <div class="vn-rate" data-url="{$RATE.url}" data-checkss="{$RATE.checkss}">
                    <span class="vn-rate-label">{$LANG->getModule('rate_label')}:</span>
                    <span class="vn-stars">
                        {for $i=1 to 5}<button type="button" data-score="{$i}" class="{if $i le round($RATE.average)}on{/if}" aria-label="{$i} {$LANG->getModule('rate_star')}">&#9733;</button>{/for}
                    </span>
                    <span class="vn-rate-info"><b data-average>{$RATE.average}</b>/5 (<span data-total>{$RATE.total}</span> {$LANG->getModule('rate_count')})</span>
                    <span class="vn-rate-mess" role="status"></span>
                </div>
                {/if}
                {if not empty($GROUPS)}
                <div class="vn-chips">
                    {foreach from=$GROUPS item=g}<a href="{$g.link}">{$g.title}</a>{/foreach}
                </div>
                {/if}
                {if not empty($TAGS)}
                <div class="vn-tags">
                    <span>{$LANG->getModule('tags')}:</span>
                    {foreach from=$TAGS item=t}<a href="{$t.link}">#{$t.title}</a>{/foreach}
                </div>
                {/if}
                {if not empty($COMMENT)}<section class="vn-comment">{$COMMENT}</section>{/if}
            </article>
            {if not empty($RELATED)}
            <aside class="vn-aside">
                <h2>{$LANG->getModule('other_news')}</h2>
                <ul class="vn-others">
                    {foreach from=$RELATED item=row}
                    <li>
                        {if not empty($row.image)}<a href="{$row.link}" class="vn-img" tabindex="-1"><img src="{$row.image}" alt="{$row.imagealt}" loading="lazy"></a>{/if}
                        <div>
                            <h3><a href="{$row.link}">{$row.title}</a></h3>
                            {include file="`$ROOT_TPL`/item_meta.tpl" row=$row}
                        </div>
                    </li>
                    {/foreach}
                </ul>
            </aside>
            {/if}
        </div>
    </div>
</div>
