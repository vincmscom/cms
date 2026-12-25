<ul class="wl-block">
    {foreach from=$ITEMS item=row}
    <li class="wl-feature">
        {if not empty($BCONFIG.showimage)}{include file='logo.tpl'}{/if}
        <div class="wl-feature-text">
            <a class="wl-feature-title stretched-link" href="{$row.link}">{$row.title}</a>
            <span class="wl-feature-meta"><span class="wl-badge" style="--wl-color:{$row.color}">{$row.cat_title}</span><span class="wl-hits"><i class="fa-solid fa-arrow-pointer" aria-hidden="true"></i> {$row.hits} {$LANG->getModule('clicks_short')}</span></span>
        </div>
        <i class="fa-solid fa-chevron-right wl-chevron" aria-hidden="true"></i>
    </li>
    {/foreach}
</ul>
