<div class="vsb">
    {if $BLOCK.title}<div class="vsb-head">{$BLOCK.title}</div>{/if}
    <div class="vsb-cats">
        {foreach from=$CATS item=c}
        <a class="vsb-cat" href="{$c.link}">{if $c.image_url}<img src="{$c.image_url}" alt="">{else}<i class="{$c.icon|default:'fa-solid fa-box'}" aria-hidden="true"></i>{/if}<b>{$c.title}</b><small>{$c.total} sản phẩm</small></a>
        {/foreach}
        {if $BLOCK.extra_title}<a class="vsb-cat" href="{$EXTRA_LINK}"><i class="{$BLOCK.extra_icon|default:'fa-solid fa-percent'}" aria-hidden="true"></i><b>{$BLOCK.extra_title}</b>{if $BLOCK.extra_note}<small>{$BLOCK.extra_note}</small>{/if}</a>{/if}
    </div>
</div>
