<section id="{$SLIDER_ID}" class="carousel slide home-slider home-slider-{$BCONFIG.imgmode}" aria-roledescription="carousel" aria-label="{$BCONFIG.title}"{if $BCONFIG.interval and count($ITEMS) gt 1} data-bs-ride="carousel" data-bs-interval="{$BCONFIG.interval * 1000}"{else} data-bs-interval="false"{/if}>
    {if count($ITEMS) gt 1}
    <div class="carousel-indicators">
        {foreach from=$ITEMS key=i item=r}<button type="button" data-bs-target="#{$SLIDER_ID}" data-bs-slide-to="{$i}"{if $i eq 0} class="active" aria-current="true"{/if} aria-label="{$LANG->getModule('slide')} {$i + 1}"></button>{/foreach}
    </div>
    {/if}
    <div class="carousel-inner">
        {foreach from=$ITEMS key=i item=r}
        {assign var='attrs' value="href=\"`$r.link`\""}
        {if $r.newtab}{assign var='attrs' value="`$attrs` target=\"_blank\" rel=\"noopener\""}{/if}
        <div class="carousel-item{if $i eq 0} active{/if}">
            {if $r.image1 or $r.image2}
            {if $r.link and not $r.link_text}<a class="home-slide-img" {$attrs} aria-label="{$r.title1}">{else}<div class="home-slide-img">{/if}
                <picture>
                    {if $r.image2 and $r.image1}<source media="(max-width: 767.98px)" srcset="{$r.image2|escape:'url'|replace:'%2F':'/'}">{/if}
                    <img src="{if $r.image1}{$r.image1}{else}{$r.image2}{/if}" alt="{$r.title1}"{if $i gt 0} loading="lazy"{else} fetchpriority="high"{/if}>
                </picture>
            {if $r.link and not $r.link_text}</a>{else}</div>{/if}
            {/if}
            <div class="container home-slide-text">
                <div class="home-slide-inner">
                    <h2>{$r.title1}</h2>
                    {if $r.title2}<p class="home-slide-sub">{$r.title2}</p>{/if}
                    {if $r.has_body}<div class="home-slide-body">{$r.bodyhtml}</div>{/if}
                    {if $r.title3}<p class="home-slide-note">{$r.title3}</p>{/if}
                    {if $r.title4}<p class="home-slide-note">{$r.title4}</p>{/if}
                    {if $r.link and $r.link_text}<a class="btn btn-primary btn-lg" {$attrs}>{$r.link_text}</a>{/if}
                </div>
            </div>
        </div>
        {/foreach}
    </div>
    {if count($ITEMS) gt 1}
    <button class="carousel-control-prev" type="button" data-bs-target="#{$SLIDER_ID}" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">{$LANG->getModule('prev')}</span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#{$SLIDER_ID}" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">{$LANG->getModule('next')}</span></button>
    {/if}
</section>
