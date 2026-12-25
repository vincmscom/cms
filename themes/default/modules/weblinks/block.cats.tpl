<ul class="wl-block wl-catlist">
    {foreach from=$CATS item=c}
    <li class="wl-catrow{if $c.lev} is-sub{/if}">
        <i class="fa-solid fa-{$c.icon} fa-fw" style="color:{$c.color}" aria-hidden="true"></i>
        <a class="stretched-link" href="{$c.link}">{$c.title}</a>
        {if not empty($BCONFIG.showcount)}<span class="wl-count">{$c.num}</span>{/if}
    </li>
    {/foreach}
</ul>
