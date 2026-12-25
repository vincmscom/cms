{include file='box_open.tpl' ICON='fa-regular fa-image' NAME=$LANG->getModule('site_newest') LINK=$MORE LINK_TEXT=$LANG->getModule('site_view_all') BADGE=''}
{if $STYLE eq 'grid'}
<div class="nva-mini-grid" style="--nva-cols: {$COLS}">
    {foreach from=$ALBUMS item=album}
    <article>
        <a class="nva-cover" href="{$album.link}" tabindex="-1" aria-hidden="true">{if $album.thumb neq ''}<img src="{$album.thumb}" alt="" loading="lazy" decoding="async" width="{$album.width}" height="{$album.height}">{/if}</a>
        <h3><a href="{$album.link}">{$album.title}</a></h3>
        <div class="nva-meta"><span>{$album.ago}</span><span><i class="fa-solid fa-camera" aria-hidden="true"></i> {$album.num_images|dnumber} {$LANG->getModule('site_images')}</span></div>
    </article>
    {/foreach}
</div>
{else}
<div class="nva-mini-list">
    {foreach from=$ALBUMS item=album}
    <article>
        <a class="nva-cover" href="{$album.link}" tabindex="-1" aria-hidden="true">{if $album.thumb neq ''}<img src="{$album.thumb}" alt="" loading="lazy" decoding="async" width="{$album.width}" height="{$album.height}">{/if}</a>
        <div>
            <h3><a href="{$album.link}">{$album.title}</a></h3>
            <div class="nva-meta">
                <span>{$album.ago}</span>
                {if empty($CONFIG.compact)}
                <span><i class="fa-solid fa-camera" aria-hidden="true"></i> {$album.num_images|dnumber} {$LANG->getModule('site_images')}</span>
                <span class="nva-cat nva-c{$album.color}">{$album.cat_title}</span>
                {/if}
            </div>
        </div>
    </article>
    {/foreach}
</div>
{/if}
{if not $CONFIG.framed}<a class="nva-box-more" href="{$MORE}">{$LANG->getModule('site_view_all')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>{/if}
{include file='box_close.tpl'}
