{assign var='intro' value=$BCONFIG.showcat}
<section class="home-section{if $BCONFIG.bg eq 'light'} home-section-light{/if}{if $intro and $CAT.image2} home-section-image{/if}">
    {if $intro and $CAT.image2}<img class="home-section-bg" src="{$CAT.image2}" alt="" loading="lazy">{/if}
    <div class="container home-inner">
        {if $intro}
        {assign var='attrs' value="href=\"`$CAT.link`\""}
        {if $CAT.newtab}{assign var='attrs' value="`$attrs` target=\"_blank\" rel=\"noopener\""}{/if}
        <div class="home-intro{if $CAT.image1} home-intro-media{/if}">
            <div>
                {if $CAT.title3}<p class="home-intro-top">{$CAT.title3}</p>{/if}
                <h2>{if $CAT.link}<a {$attrs}>{$CAT.title1}</a>{else}{$CAT.title1}{/if}</h2>
                {if $CAT.title2}<p class="home-intro-sub">{$CAT.title2}</p>{/if}
                {if $CAT.has_body}<div class="home-body">{$CAT.bodyhtml}</div>{/if}
                {if $CAT.title4}<p class="home-intro-note">{$CAT.title4}</p>{/if}
                {if $CAT.link and $CAT.link_text}<a class="btn btn-primary" {$attrs}>{$CAT.link_text}</a>{/if}
            </div>
            {if $CAT.image1}<img src="{$CAT.image1}" alt="{$CAT.title1}" loading="lazy">{/if}
        </div>
        {/if}
        {if not empty($ITEMS)}
        <div class="home-list home-{$BCONFIG.style}" style="--home-cols:{$BCONFIG.cols}">
            {foreach from=$ITEMS item=r}
            {assign var='attrs' value="href=\"`$r.link`\""}
            {if $r.newtab}{assign var='attrs' value="`$attrs` target=\"_blank\" rel=\"noopener\""}{/if}
            {if $BCONFIG.style eq 'logos'}
            <div class="home-item">
                {if $r.link}<a {$attrs} title="{$r.title1}">{/if}
                {if $r.image1}<img src="{$r.image1}" alt="{$r.title1}" loading="lazy">{else}<span>{$r.title1}</span>{/if}
                {if $r.link}</a>{/if}
            </div>
            {else}
            <article class="home-item">
                {if $r.image1}
                <div class="home-item-img">
                    {if $r.link}<a {$attrs} tabindex="-1" aria-hidden="true">{/if}
                    <img src="{$r.image1}" alt="{$r.title1}" loading="lazy">
                    {if $r.image2}<img class="home-item-img2" src="{$r.image2}" alt="" loading="lazy">{/if}
                    {if $r.link}</a>{/if}
                </div>
                {/if}
                <div class="home-item-text">
                    <h3>{if $r.link}<a {$attrs}>{$r.title1}</a>{else}{$r.title1}{/if}</h3>
                    {if $r.title2}<p class="home-item-sub">{$r.title2}</p>{/if}
                    {if $r.has_body}<div class="home-body">{$r.bodyhtml}</div>{/if}
                    {if $r.title3}<p class="home-item-note">{$r.title3}</p>{/if}
                    {if $r.title4}<p class="home-item-note">{$r.title4}</p>{/if}
                    {if $r.link and $r.link_text}<a class="btn btn-primary" {$attrs}>{$r.link_text}</a>{/if}
                </div>
            </article>
            {/if}
            {/foreach}
        </div>
        {/if}
    </div>
</section>
