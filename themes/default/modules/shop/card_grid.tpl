<article class="vs-card">
    {include file='wish_btn.tpl' p=$p}
    <a class="vs-card-img" href="{$p.link}">
        {if $p.pct}<span class="vs-badge">-{$p.pct}%</span>{elseif $p.member_pct}<span class="vs-badge">-{$p.member_pct}%</span>{/if}
        <img src="{$p.thumb_url}" alt="{$p.title}" loading="lazy">
        {if not $p.in_stock}<span class="vs-soldout">Hết hàng</span>{/if}
    </a>
    <div class="vs-card-body">
        <h3 class="vs-card-title"><a href="{$p.link}">{$p.title}</a></h3>
        {if $p.hometext}<p class="vs-card-spec">{$p.hometext}</p>{/if}
        {if $p.rating_count}<div class="vs-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> {$p.rating} <span>({$p.rating_count} đánh giá)</span></div>{/if}
        <div class="vs-card-foot">
            <div class="vs-price">
                {if $p.member_price lt $p.price}<strong>{$p.member_price|money}</strong><del>{$p.price|money}</del>
                {else}<strong>{$p.price|money}</strong>{if $p.price_old gt $p.price}<del>{$p.price_old|money}</del>{/if}{/if}
            </div>
            <a class="vs-btn vs-btn-sm" href="{$p.link}">Mua ngay <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</article>
