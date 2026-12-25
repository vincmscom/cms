<div class="nvv">
    <div class="nvv-panel">
        <header class="nvv-title"><h1>{$LANG->getModule('groups')}</h1></header>
        <div class="nvv-panel-body">
            {foreach from=$GROUPS item=group}
            <section class="nvv-section">
                <div class="nvv-head">
                    <h2><a href="{$group.link}">{$group.title}</a></h2>
                    <a class="nvv-more" href="{$group.link}">{$LANG->getModule('view_all')} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
                {include file='grid.tpl' items=$group.items}
            </section>
            {foreachelse}
            <p class="nvv-empty">{$LANG->getModule('no_video')}</p>
            {/foreach}
        </div>
    </div>
</div>
