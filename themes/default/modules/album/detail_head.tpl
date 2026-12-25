{* Đầu trang album, dùng cho cả dạng lưới và trình diễn. MODE là grid hoặc slideshow *}
<header class="nva-head">
    <div class="nva-head-main">
        <div class="nva-labels">
            <a class="nva-tag" href="{$ALBUM.cat_link}">{$ALBUM.cat_title}</a>
            {if $MODE eq 'slideshow'}<span class="nva-live" data-nva-live data-on="{$LANG->getModule('site_playing')}" data-off="{$LANG->getModule('site_paused')}"><i class="fa-solid fa-play" aria-hidden="true"></i> <span>{$LANG->getModule('site_playing')}</span></span>{/if}
        </div>
        <h1 class="nva-title">{$ALBUM.title}</h1>
        <div class="nva-meta">
            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {$ALBUM.date}</span>
            <span><i class="fa-solid fa-camera" aria-hidden="true"></i> {$ALBUM.num_images|dnumber} {$LANG->getModule('site_photo_unit')}</span>
            <span><i class="fa-regular fa-eye" aria-hidden="true"></i> {$ALBUM.hitstotal|dnumber} {$LANG->getModule('site_views')}</span>
            {if $ALBUM.author neq ''}<span><i class="fa-regular fa-user" aria-hidden="true"></i> {$ALBUM.author}</span>{/if}
            {if $MODE eq 'grid'}
            <span><i class="fa-regular fa-hard-drive" aria-hidden="true"></i> {$LANG->getModule('site_size')}: {$ALBUM.size}</span>
            {else}
            <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {$LANG->getModule('site_time_per', $SLIDER.interval / 1000)}</span>
            {/if}
            {if $ALBUM.admin_edit neq ''}<a href="{$ALBUM.admin_edit}"><i class="fa-solid fa-pen" aria-hidden="true"></i> {$LANG->getGlobal('edit')}</a>{/if}
        </div>
    </div>
    <div class="nva-actions">
        {if $MODE eq 'grid'}
        <a class="btn nva-btn-main" href="{$SLIDE_LINK}" rel="nofollow"><i class="fa-solid fa-play" aria-hidden="true"></i> {$LANG->getModule('site_play')}</a>
        {else}
        <a class="btn btn-outline-primary" href="{$GRID_LINK}" rel="nofollow"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {$LANG->getModule('site_back_grid')}</a>
        {/if}
        {if $ZIP_LINK neq ''}<a class="btn btn-outline-primary" href="{$ZIP_LINK}" rel="nofollow" data-nva-zip><i class="fa-solid fa-download" aria-hidden="true"></i> {$LANG->getModule('site_zip')} <small>(ZIP, {$ALBUM.size})</small></a>{/if}
        <button type="button" class="btn nva-btn-plain" data-nva-share data-title="{$ALBUM.title}" data-copied="{$LANG->getModule('site_copied')}"><i class="fa-solid fa-share-nodes" aria-hidden="true"></i> <span>{$LANG->getModule('site_share')}</span></button>
        {if $MODE eq 'grid'}<a class="btn nva-btn-plain" href="{$ALBUM.cat_link}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {$LANG->getModule('site_back_list')}</a>{/if}
    </div>
</header>
