<div class="wl-items is-{$LAYOUT}" data-wl-items>
    <div class="wl-head" aria-hidden="true">
        <span>{$LANG->getModule('name')}</span><span>{$LANG->getModule('category')}</span><span>{$LANG->getModule('clicks')}</span><span>{$LANG->getModule('status')}</span><span></span>
    </div>
    {foreach from=$ITEMS item=row}
    <article class="wl-item">
        {include file='logo.tpl'}
        <a class="wl-badge" href="{$row.cat_link}" style="--wl-color:{$row.color}">{$row.cat_title}</a>
        <div class="wl-main">
            <h3 class="wl-title"><a href="{$row.link}">{$row.title}</a></h3>
            <div class="wl-domain">{$row.domain}</div>
            <p class="wl-desc">{$row.hometext}</p>
        </div>
        <span class="wl-hits"><i class="fa-solid fa-arrow-pointer" aria-hidden="true"></i> {$row.hits} {$LANG->getModule('clicks_short')}</span>
        <span class="wl-state is-{$row.state|default:'none'}">{$LANG->getModule("state_`$row.state`")}</span>
        <div class="wl-actions">
            <a class="btn btn-sm btn-outline-secondary wl-info" href="{$row.link}">{$LANG->getModule('info')}</a>
            <a class="btn btn-sm btn-outline-primary" href="{$row.go}" target="_blank" rel="{$row.rel}">{$LANG->getModule('open')} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
        </div>
    </article>
    {/foreach}
</div>
