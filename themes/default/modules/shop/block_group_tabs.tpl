<div class="vsb">
    {if $BLOCK.title}<div class="vsb-head">{$BLOCK.title}</div>{/if}
    {if count($TABS) gt 1}
    <ul class="vsb-tabs" role="tablist">
        {foreach from=$TABS item=t name=tb}<li><button type="button" class="{if $smarty.foreach.tb.first}active{/if}" data-bs-toggle="tab" data-bs-target="#{$UID}-{$t.key}" role="tab">{$t.title}</button></li>{/foreach}
    </ul>
    {/if}
    <div class="tab-content">
        {foreach from=$TABS item=t name=tb}
        <div class="tab-pane fade{if $smarty.foreach.tb.first} show active{/if}" id="{$UID}-{$t.key}" role="tabpanel">
            {foreach from=$t.products item=p}
            <div class="vsb-lrow">
                <a href="{$p.link}"><img src="{$p.thumb_url}" alt="" loading="lazy"></a>
                <div>
                    {if $p.cat_title}<span class="vs-chip-cat">{$p.cat_title}</span>{/if}
                    <h4><a href="{$p.link}">{$p.title}</a></h4>
                    {if $p.hometext}<small>{$p.hometext}</small>{/if}
                </div>
                <div class="vsb-lrow-side"><strong>{$p.member_price|money}</strong><a class="vs-btn vs-btn-sm" href="{$p.link}">Mua ngay <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            </div>
            {foreachelse}
            <p class="vs-muted">Chưa có sản phẩm.</p>
            {/foreach}
        </div>
        {/foreach}
    </div>
</div>
