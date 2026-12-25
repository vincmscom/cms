{* Trình diễn cỡ lớn, cần có ALBUM, IMAGES và SLIDER *}
<div class="nva-player" data-nva-player data-interval="{$SLIDER.interval}" data-effect="{$SLIDER.effect}" data-alt="{$ALBUM.title}" data-t-play="{$LANG->getModule('slide_play')}" data-t-pause="{$LANG->getModule('slide_pause')}">
    <div class="nva-screen">
        <div class="nva-stage" style="--nva-ratio: {$SLIDER.ratio}" tabindex="0" role="region" aria-roledescription="carousel" aria-label="{$ALBUM.title}">
            {include file='stage.tpl'}
            <div class="nva-label is-start"><i class="fa-solid fa-camera" aria-hidden="true"></i> <span><span data-o="index">1</span> / {count($IMAGES)}</span> <span data-o="title">{$IMAGES[0].title}</span></div>
            <div class="nva-label is-end"><span data-o="date">{$IMAGES[0].date}</span></div>
            {if count($IMAGES) > 1}
            <button type="button" class="nva-round nva-prev" data-a="prev" aria-label="{$LANG->getModule('slide_prev')}"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
            <button type="button" class="nva-round nva-next" data-a="next" aria-label="{$LANG->getModule('slide_next')}"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
            {/if}
        </div>
        <div class="nva-controls">
            {if count($IMAGES) > 1}
            <button type="button" class="nva-pause" data-a="play"><i class="fa-solid fa-pause" aria-hidden="true"></i> <span>{$LANG->getModule('slide_pause')}</span></button>
            <select class="nva-speed" data-a="speed" aria-label="{$LANG->getModule('slide_time')}">
                {assign var="now" value=$SLIDER.interval / 1000}
                {foreach from=$SPEEDS item=speed}
                <option value="{$speed}"{if $speed eq $now} selected{/if}>{$LANG->getModule('site_speed', $speed)}</option>
                {/foreach}
            </select>
            <input type="range" class="nva-seek" data-a="seek" min="1" max="{count($IMAGES)}" value="1" aria-label="{$LANG->getModule('site_position')}">
            {/if}
            <div class="nva-tools">
                {if $SLIDER.download}<a class="nva-tool" data-o="download" href="{$IMAGES[0].download}" download><i class="fa-solid fa-download" aria-hidden="true"></i> <span>{$LANG->getModule('site_download_photo')}</span></a>{/if}
                <button type="button" class="nva-tool" data-a="full"><i class="fa-solid fa-expand" aria-hidden="true"></i> <span>{$LANG->getModule('site_fullscreen')}</span></button>
                {if $SLIDER.audio neq ''}<button type="button" class="nva-tool" data-a="audio" data-src="{$SLIDER.audio}" aria-pressed="false"><i class="fa-solid fa-volume-xmark" aria-hidden="true"></i> <span>{$LANG->getModule('site_audio')}</span></button>{/if}
                <button type="button" class="nva-tool" data-a="info" aria-pressed="true"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <span>{$LANG->getModule('site_info')}</span></button>
            </div>
        </div>
        {include file='slides.tpl'}
    </div>
    <div class="nva-info" data-o="info">
        <h2>{$LANG->getModule('site_photo_desc')} <span data-o="index">1</span>/{count($IMAGES)}</h2>
        <p data-o="desc">{$IMAGES[0].text|default:$IMAGES[0].title}</p>
        {if $SLIDER.download}
        <a data-o="download" href="{$IMAGES[0].download}" download><i class="fa-solid fa-download" aria-hidden="true"></i> {$LANG->getModule('site_download_original')} (<span data-o="size">{$IMAGES[0].dimension}, {$IMAGES[0].filesize}</span>)</a>
        {else}
        <span class="nva-muted" data-o="size">{$IMAGES[0].dimension}, {$IMAGES[0].filesize}</span>
        {/if}
    </div>
</div>
