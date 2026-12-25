<article class="nva">
    {include file='detail_head.tpl' MODE='slideshow'}
    {include file='slideshow.tpl'}
    {if not empty($ALBUM.description)}<div class="nva-desc mt-4">{$ALBUM.description}</div>{/if}
    {include file='detail_foot.tpl'}
</article>
