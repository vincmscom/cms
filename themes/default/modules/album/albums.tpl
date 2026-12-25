{* Các thẻ album, VIEW là grid hoặc list *}
<div class="nva-albums{if $VIEW eq 'list'} is-list{/if}" data-nva-albums>
    {foreach from=$ALBUMS item=album}
    <article class="nva-card">
        <a class="nva-cover" href="{$album.link}" tabindex="-1" aria-hidden="true">
            {if $album.thumb neq ''}<img src="{$album.thumb}" alt="" loading="lazy" decoding="async" width="{$album.width}" height="{$album.height}">{/if}
        </a>
        <div class="nva-card-body">
            <h3><a href="{$album.link}">{$album.title}</a></h3>
            <div class="nva-meta">
                <span>{$album.date}</span>
                <span><i class="fa-solid fa-camera" aria-hidden="true"></i> {$album.num_images|dnumber} {$LANG->getModule('site_images')}</span>
                <span>{$album.hitstotal|dnumber} {$LANG->getModule('site_views')}</span>
                {if $album.author neq ''}<span class="nva-only-list">{$LANG->getModule('site_author')}: {$album.author}</span>{/if}
            </div>
            {if $album.summary neq ''}<p class="nva-only-list">{$album.summary}</p>{/if}
        </div>
        <a class="nva-open" href="{$album.link}" aria-label="{$LANG->getModule('site_view_album')}: {$album.title}">{$LANG->getModule('site_view_album')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </article>
    {/foreach}
</div>
