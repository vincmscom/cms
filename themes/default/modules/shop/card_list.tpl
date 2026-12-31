<article class="vs-row">
    <a class="vs-row-img" href="{$p.link}"><img src="{$p.thumb_url}" alt="{$p.title}" loading="lazy">{if not $p.in_stock}<span class="vs-soldout">Hết hàng</span>{/if}</a>
    <div class="vs-row-body">
        <div class="vs-row-meta">
            {if $p.cat_title}<span class="vs-chip-cat">{$p.cat_title}</span>{/if}
            {if $p.pct}<span class="vs-badge-red">-{$p.pct}%</span>{elseif $p.member_pct}<span class="vs-badge-red">-{$p.member_pct}%</span>{/if}
            {if $p.rating_count}<span class="vs-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> {$p.rating} <span>({$p.rating_count} đánh giá)</span></span>{/if}
        </div>
        <h3 class="vs-row-title"><a href="{$p.link}">{$p.title}</a></h3>
        {if $p.hometext}<p class="vs-card-spec">{$p.hometext}</p>{/if}
        {if not empty($p.highlight_list)}<ul class="vs-checks">{foreach from=$p.highlight_list item=h}<li><i class="fa-solid fa-check" aria-hidden="true"></i> {$h}</li>{/foreach}</ul>{/if}
    </div>
    <div class="vs-row-side">
        <div class="vs-price vs-price-lg">
            {if $p.member_price lt $p.price}<strong>{$p.member_price|money}</strong><del>{$p.price|money}</del>
            {else}<strong>{$p.price|money}</strong>{if $p.price_old gt $p.price}<del>{$p.price_old|money}</del>{/if}{/if}
        </div>
        <small class="vs-muted">{if $p.min_qty gt 1}Áp dụng đơn hàng từ {$p.min_qty} {$p.unit|default:'sản phẩm'}{else}Giá đã bao gồm VAT{/if}</small>
        <div class="vs-row-actions">
            <a class="vs-btn vs-btn-sm" href="{$p.link}">Mua ngay <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="vs-btn vs-btn-sm vs-btn-light" href="{$p.link}">Chi tiết</a>
            {include file='wish_btn.tpl' p=$p wmode='inline'}
        </div>
    </div>
</article>
