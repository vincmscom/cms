<form class="vs-wish-form{if isset($wmode) and $wmode} vs-wish-{$wmode}{/if}" method="post" action="{$WISH_URL}" data-vs-wish>
    <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="toggle"><input type="hidden" name="product_id" value="{$p.id}">
    <button type="submit" class="vs-wish{if $p.wished} on{/if}" data-vs-wish-id="{$p.id}" aria-pressed="{if $p.wished}true{else}false{/if}" title="{if $p.wished}Bỏ khỏi yêu thích{else}Thêm vào yêu thích{/if}" aria-label="Yêu thích"><i class="fa-{if $p.wished}solid{else}regular{/if} fa-heart" aria-hidden="true"></i>{if isset($wmode) and $wmode eq 'big'} <span>Yêu thích</span>{/if}</button>
</form>
