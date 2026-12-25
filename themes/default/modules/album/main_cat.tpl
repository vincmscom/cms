{foreach from=$SECTIONS item=cat}
<section class="nva-section">
    <div class="nva-heading">
        <h2><a href="{$cat.link}">{$cat.title}</a> <span class="nva-badge">{$cat.num|dnumber} Album</span></h2>
        <a class="nva-more" href="{$cat.link}">{$LANG->getModule('site_view_all')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    {include file='albums.tpl' ALBUMS=$cat.albums VIEW=$cat.view}
</section>
{foreachelse}
<p class="nva-empty">{$LANG->getModule('site_empty')}</p>
{/foreach}
