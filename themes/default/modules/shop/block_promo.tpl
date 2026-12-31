<div class="vsb">
    <div class="vsb-head">{if $BLOCK.title}{$BLOCK.title}{else}Khuyến mãi đặc biệt{/if}{if $BLOCK.tag}<span class="vsb-title-tag"><i class="fa-solid fa-bolt" aria-hidden="true"></i> {$BLOCK.tag}</span>{elseif $MAX_OFF}<span class="vsb-title-tag"><i class="fa-solid fa-bolt" aria-hidden="true"></i> -{$MAX_OFF}%</span>{/if}</div>
    <div class="vsb-row3">
        {foreach from=$PRODUCTS item=p}
        <div class="vsb-hcard">
            <a href="{$p.link}"><img src="{$p.thumb_url}" alt="" loading="lazy"></a>
            {if $p.off}<span class="vs-badge">-{$p.off}%</span>{/if}
            <div>
                <h4><a href="{$p.link}">{$p.title}</a></h4>
                {if $p.strike}<del>{$p.strike|money}</del>{/if}
                <div class="vsb-hcard-foot"><strong>{$p.member_price|money}</strong><a class="vs-btn vs-btn-sm" href="{$p.link}">Mua ngay</a></div>
            </div>
        </div>
        {foreachelse}
        <p class="vs-muted">Chưa có sản phẩm khuyến mãi.</p>
        {/foreach}
    </div>
</div>
