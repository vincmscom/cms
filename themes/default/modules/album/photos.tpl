{* Lưới ảnh. PER_PAGE > 0 thì album.js phân trang, lọc và sắp xếp ngay trên trang *}
{if empty($IMAGES)}
<p class="nva-empty">{$LANG->getModule('site_empty')}</p>
{else}
<ul class="nva-photos" data-nva-gallery data-per-page="{$PER_PAGE}" {include file='gallery_text.tpl'}>
    {foreach from=$IMAGES item=image name=photo}
    <li data-key="{$image.key|default:0}"{if $PER_PAGE and $smarty.foreach.photo.iteration > $PER_PAGE} hidden{/if}>
        <div class="nva-photo">
            <a href="{$image.src}" data-nva-zoom data-caption="{$image.title}" data-desc="{$image.text}"{if $DOWNLOAD} data-download="{$image.download}"{/if}{if isset($image.album_link)} data-album="{$image.album_title}" data-album-url="{$image.album_link}"{/if}>
                <img src="{$image.thumb}" alt="{$image.title|default:($image.album_title|default:($ALBUM.title|default:''))}"{if $smarty.foreach.photo.iteration > 4} loading="lazy"{/if} decoding="async" width="{$image.width}" height="{$image.height}">
            </a>
            <span class="nva-chip nva-index">{$START + $smarty.foreach.photo.iteration} / {$TOTAL}</span>
            <button type="button" class="nva-chip nva-expand" data-nva-full aria-label="{$LANG->getModule('site_fullscreen')}" title="{$LANG->getModule('site_fullscreen')}"><i class="fa-solid fa-expand" aria-hidden="true"></i></button>
            <div class="nva-photo-tools">
                <button type="button" class="nva-chip" data-nva-open><i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i> {$LANG->getModule('site_view_photo')}</button>
                {if $DOWNLOAD}<a class="nva-chip" href="{$image.download}" download><i class="fa-solid fa-download" aria-hidden="true"></i> {$LANG->getModule('site_download')}</a>{/if}
            </div>
        </div>
        {if isset($image.album_link)}
        <a class="nva-caption" href="{$image.album_link}">{$image.title|default:$image.album_title}</a>
        {elseif $image.title neq ''}
        <div class="nva-caption">{$image.title}</div>
        {/if}
    </li>
    {/foreach}
</ul>
{/if}
