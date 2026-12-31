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
            <div class="vsb-grid">{foreach from=$t.products item=p}{include file='block_gcard.tpl' p=$p}{foreachelse}<p class="vs-muted">Chưa có sản phẩm.</p>{/foreach}</div>
        </div>
        {/foreach}
    </div>
</div>
