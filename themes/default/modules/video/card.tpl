<article class="nvv-card">
    {include file='thumb.tpl' row=$row}
    <div class="nvv-card-body">
        <h3><a href="{$row.link}" title="{$row.title}">{$row.title}</a></h3>
        <a class="nvv-badge nvv-only-list" href="{$row.cat_link}">{$row.cat_title}</a>
        <div class="nvv-meta">
            {if $CONFIG.show_views}<span><i class="fa-regular fa-eye nvv-only-list" aria-hidden="true"></i> {$LANG->getModule('views', $row.views_short)}</span>{/if}
            <span>{$row.date}</span>
        </div>
        {if not empty($row.admin_edit)}
        <div class="nvv-admin">
            <a href="{$row.admin_edit}">{$LANG->getGlobal('edit')}</a>
            <a href="#" data-toggle="nvv-delete" data-id="{$row.id}" data-checkss="{$row.admin_checkss}" data-url="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}={$MODULE_NAME}">{$LANG->getGlobal('delete')}</a>
        </div>
        {/if}
    </div>
    <a class="nvv-btn nvv-only-list" href="{$row.link}">{$LANG->getModule('detail')}</a>
</article>
