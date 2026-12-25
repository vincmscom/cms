<article class="nva">
    {include file='detail_head.tpl' MODE='grid'}
    {if not empty($ALBUM.description)}<div class="nva-desc">{$ALBUM.description}</div>{/if}
    <div data-nva-photos data-showing="{$LANG->getModule('site_showing')}" data-unit="{$LANG->getModule('site_photo_unit')}" data-t-prev="{$LANG->getModule('page_prev')}" data-t-next="{$LANG->getModule('page_next')}">
        {if $TOTAL > 1}
        <div class="nva-toolbar is-plain">
            <div class="nva-pills" role="group" aria-label="{$LANG->getModule('site_section')}">
                {if not empty($SECTIONS)}
                <button type="button" data-key="0" aria-pressed="true">{$LANG->getModule('site_all')} ({$TOTAL})</button>
                {foreach from=$SECTIONS item=section}
                <button type="button" data-key="{$section.key}" aria-pressed="false">{$section.title} ({$section.num})</button>
                {/foreach}
                {/if}
            </div>
            <div class="nva-filter">
                <label class="nva-search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="form-control" data-nva-q placeholder="{$LANG->getModule('site_search_image')}" aria-label="{$LANG->getModule('site_search_image')}">
                </label>
                <select class="form-select" data-nva-sort aria-label="{$LANG->getModule('sort')}">
                    <option value="first">{$LANG->getModule('sort_first')}</option>
                    <option value="last">{$LANG->getModule('sort_last')}</option>
                    <option value="title">{$LANG->getModule('sort_title')}</option>
                </select>
            </div>
        </div>
        {/if}
        {include file='photos.tpl'}
        <p class="nva-empty" data-nva-none hidden>{$LANG->getModule('site_no_result')}</p>
        <div class="nva-foot">
            <nav data-nva-pages aria-label="{$LANG->getModule('page_nav')}"></nav>
            <span class="nva-muted" data-nva-count role="status"></span>
        </div>
    </div>
    {include file='detail_foot.tpl'}
</article>
