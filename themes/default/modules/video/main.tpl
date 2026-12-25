<div class="nvv">
    <div class="nvv-panel">
        <div class="nvv-tabbar">
            <nav class="nvv-tabs" aria-label="{$LANG->getModule('view_mode')}">
                <a href="{$TABS.cat}"{if $SHOW eq 'cat'} class="active" aria-current="page"{/if}>{$LANG->getModule('tab_cat')}</a>
                <a href="{$TABS.all}"{if $SHOW eq 'all'} class="active" aria-current="page"{/if}>{$LANG->getModule('all_videos')}</a>
            </nav>
            {include file='view.tpl'}
        </div>
        <div class="nvv-panel-body">
            {* Nhóm tin nổi bật *}
            {if not empty($FEATURED)}
            <section class="nvv-section">
                <div class="nvv-head">
                    <h2><a href="{$FEATURED.link}">{$FEATURED.title}</a></h2>
                    <a class="nvv-more" href="{$FEATURED.link}">{$LANG->getModule('view_all')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="nvv-featured{if count($FEATURED.items) eq 1} is-single{/if}">
                    {include file='card.tpl' row=$FEATURED.items[0]}
                    {if not empty($FEATURED.others)}{include file='mini.tpl' items=$FEATURED.others}{/if}
                </div>
            </section>
            {/if}
            {if $SHOW eq 'all'}
            {* Hiện toàn bộ video *}
            <section class="nvv-section">
            {if not empty($LIST.items)}
            {include file='grid.tpl' items=$LIST.items}
            {else}
            <p class="nvv-empty">{$LANG->getModule('no_video')}</p>
            {/if}
            {if $LIST.pages}<div class="nvv-pages">{$LIST.pages}</div>{/if}
            </section>
            {else}
            {* Hiện theo chuyên mục *}
            {foreach from=$SECTIONS item=cat}
            <section class="nvv-section">
                <div class="nvv-head">
                    <h2><a href="{$cat.link}">{$cat.title}</a></h2>
                    {if not empty($cat.subs)}
                    <div class="nvv-subs">{foreach from=$cat.subs item=sub}<a href="{$sub.link}">{$sub.title}</a>{/foreach}</div>
                    {/if}
                    <a class="nvv-more" href="{$cat.link}">{$LANG->getModule('view_all')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
                {include file='grid.tpl' items=$cat.items}
            </section>
            {foreachelse}
            <p class="nvv-empty">{$LANG->getModule('no_video')}</p>
            {/foreach}
            {/if}
        </div>
    </div>
</div>
