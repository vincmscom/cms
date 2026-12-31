<div class="vsb" data-cart="{$CART_URL}" data-checkss="{$CHECKSS}">
    <div class="vsb-head">{if $BLOCK.title}{$BLOCK.title}{else}Sản phẩm nổi bật{/if}{if $BLOCK.tag}<span class="vsb-title-tag"><i class="fa-solid fa-star" aria-hidden="true"></i> {$BLOCK.tag}</span>{/if}</div>
    <div class="vsb-row3">
        {foreach from=$PRODUCTS item=p}
        <div class="vsb-hcard">
            <a href="{$p.link}"><img src="{$p.thumb_url}" alt="" loading="lazy"></a>
            <div>
                <h4><a href="{$p.link}">{$p.title}</a></h4>
                <div class="vsb-hcard-foot"><strong>{$p.member_price|money}</strong>{if not $p.has_options and $p.in_stock}<a class="vs-btn vs-btn-sm" href="{$p.link}" data-vs-add="{$p.id}">Thêm <i class="fa-solid fa-plus" aria-hidden="true"></i></a>{else}<a class="vs-btn vs-btn-sm" href="{$p.link}">Chọn</a>{/if}</div>
            </div>
        </div>
        {foreachelse}
        <p class="vs-muted">Chưa có sản phẩm.</p>
        {/foreach}
    </div>
</div>
