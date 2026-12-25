{* Dải ảnh nhỏ, đồng thời là dữ liệu cho khung trình diễn *}
<div class="nva-strip"{if not $SLIDER.thumbs} hidden{/if}>
    <button type="button" class="nva-round" data-a="strip-prev" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></button>
    <div class="nva-thumbs">
        {foreach from=$IMAGES item=image name=slide}
        <button type="button" data-src="{$image.src}" data-thumb="{$image.thumb}" data-title="{$image.title}" data-desc="{$image.text}" data-date="{$image.date}" data-info="{$image.dimension}, {$image.filesize}"{if $SLIDER.download} data-download="{$image.download}"{/if} aria-label="{$LANG->getModule('slide_goto', $smarty.foreach.slide.iteration)}" aria-current="{if $smarty.foreach.slide.first}true{else}false{/if}">{if $SLIDER.thumbs}<img src="{$image.thumb}" alt="" loading="lazy" decoding="async" width="{$image.width}" height="{$image.height}">{/if}<span>{$smarty.foreach.slide.iteration}</span></button>
        {/foreach}
    </div>
    <button type="button" class="nva-round" data-a="strip-next" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></button>
</div>
