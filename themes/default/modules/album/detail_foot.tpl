{if not empty($RELATED)}
<section class="nva-section">
    <div class="nva-heading">
        <h2>{$LANG->getModule('site_related')}</h2>
        <a class="nva-more" href="{$ALBUM.cat_link}">{$LANG->getModule('site_view_all')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    {include file='albums.tpl' ALBUMS=$RELATED VIEW='grid'}
</section>
{/if}
<script type="application/ld+json">{$SCHEMA nofilter}</script>
