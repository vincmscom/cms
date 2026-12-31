<article class="vsb-gcard">
    <a class="vsb-img" href="{$p.link}"><img src="{$p.thumb_url}" alt="{$p.title}" loading="lazy">{if $p.pct}<span class="vs-badge">-{$p.pct}%</span>{elseif $p.member_pct}<span class="vs-badge">-{$p.member_pct}%</span>{/if}</a>
    <div class="vsb-gcard-body">
        <h4><a href="{$p.link}">{$p.title}</a></h4>
        {if $p.hometext}<small class="vs-card-spec">{$p.hometext}</small>{/if}
        <div class="vsb-gcard-price"><strong>{$p.member_price|money}</strong>{if $p.rating_count}<span class="vs-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> {$p.rating}</span>{/if}</div>
        <a class="vs-btn vs-btn-sm" href="{$p.link}">Mua ngay</a>
    </div>
</article>
