<article class="vs-mini">
    {include file='wish_btn.tpl' p=$p}
    <a class="vs-mini-img" href="{$p.link}"><img src="{$p.thumb_url}" alt="{$p.title}" loading="lazy">{if $p.pct}<span class="vs-badge">-{$p.pct}%</span>{elseif $p.member_pct}<span class="vs-badge">-{$p.member_pct}%</span>{/if}</a>
    <div class="vs-mini-body">
        <h3><a href="{$p.link}">{$p.title}</a></h3>
        {if $p.hometext}<p class="vs-card-spec">{$p.hometext}</p>{/if}
        {if $p.rating_count}<div class="vs-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> {$p.rating} <span>({$p.rating_count} đánh giá)</span></div>{/if}
        <div class="vs-card-foot">
            <div class="vs-price">{if $p.member_price lt $p.price}<strong>{$p.member_price|money}</strong>{else}<strong>{$p.price|money}</strong>{/if}</div>
            <a class="vs-btn vs-btn-sm" href="{$p.link}">Mua ngay <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</article>
