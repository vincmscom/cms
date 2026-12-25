{if empty($IMAGES)}
<p class="nva-empty">{$LANG->getModule('site_empty')}</p>
{else}
<div class="nva-heading">
    <h2><a href="{$ALBUM.link}">{$ALBUM.title}</a></h2>
    <a class="nva-more" href="{$ALBUM.link}">{$LANG->getModule('site_view_album')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
</div>
{include file='slideshow.tpl'}
{/if}
