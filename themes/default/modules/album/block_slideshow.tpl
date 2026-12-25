{assign var="AUTO" value=$LANG->getModule('site_auto', $SLIDER.interval / 1000)}
{include file='box_open.tpl' ICON='fa-solid fa-film' NAME=$LANG->getModule('site_slideshow') LINK='' LINK_TEXT='' BADGE=$LANG->getModule('site_playing')}
<div class="nva-player is-small" data-nva-player data-interval="{$SLIDER.interval}" data-effect="{$SLIDER.effect}" data-alt="{$ALBUM.title}" data-t-play="{$LANG->getModule('slide_play')}" data-t-pause="{$LANG->getModule('slide_pause')}">
    <div class="nva-screen">
        <div class="nva-stage" style="--nva-ratio: {$SLIDER.ratio}">
            {include file='stage.tpl'}
        </div>
        <div class="nva-panel">
            {if $SHOW_TITLE}<h3><a href="{$ALBUM.link}">{$ALBUM.title}</a></h3>{/if}
            {if count($IMAGES) > 1}
            <div class="nva-progress"><span><span data-o="index">1</span> / {count($IMAGES)}</span><i><b data-o="bar" style="width: {100 / count($IMAGES)}%"></b></i></div>
            <div class="nva-buttons">
                <button type="button" data-a="prev" aria-label="{$LANG->getModule('slide_prev')}"><i class="fa-solid fa-backward-step" aria-hidden="true"></i></button>
                <button type="button" data-a="play"><i class="fa-solid fa-pause" aria-hidden="true"></i></button>
                <button type="button" data-a="next" aria-label="{$LANG->getModule('slide_next')}"><i class="fa-solid fa-forward-step" aria-hidden="true"></i></button>
                <button type="button" data-a="full" aria-label="{$LANG->getModule('site_fullscreen')}"><i class="fa-solid fa-expand" aria-hidden="true"></i></button>
                <span class="nva-chip">{$AUTO}</span>
            </div>
            {/if}
        </div>
    </div>
    {include file='slides.tpl'}
</div>
{include file='box_close.tpl'}
