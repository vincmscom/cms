{assign var='icons' value=['company_name' => 'fa-building', 'address' => 'fa-location-dot', 'tax_code' => 'fa-file-lines', 'map' => 'fa-map-location-dot', 'email' => 'fa-envelope', 'phone' => 'fa-phone', 'link' => 'fa-link', 'text' => 'fa-circle-info', 'textarea' => 'fa-circle-info']}
<ul class="home-company home-company-{$BCONFIG.style}">
    {foreach from=$ITEMS key=code item=r}
    <li class="home-company-{$r.datatype}{if $code eq 'company_name'} home-company-name{/if}">
        {if $r.datatype eq 'image'}
        <img src="{$r.content}" alt="{$r.title}" loading="lazy">
        {else}
        {if $code neq 'company_name'}<i class="fa-solid {if isset($icons[$code])}{$icons[$code]}{else}{$icons[$r.datatype]}{/if} fa-fw" aria-hidden="true"></i>{/if}
        <span>{if $r.datatype eq 'link'}<a href="{$r.content}"{if $r.content|substr:0:4 eq 'http'} target="_blank" rel="noopener"{/if}>{$r.title}</a>{else}{if $BCONFIG.showlabel and $code neq 'company_name'}{$r.title}: {/if}{if $r.datatype eq 'email'}<a href="mailto:{$r.content}">{$r.content}</a>{elseif $r.datatype eq 'phone'}<a href="tel:{$r.tel}">{$r.content}</a>{else}{$r.content}{/if}{/if}</span>
        {/if}
    </li>
    {/foreach}
</ul>
