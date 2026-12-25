<div id="dl-actions" data-url="{$URL}" data-checkss="{$CHECKSS}">
    <div class="d-flex flex-wrap gap-2 mb-3 justify-content-between">
        <form method="get" action="{$ADMIN_INDEX}" class="d-flex flex-wrap gap-2">
            {foreach from=$MODULE_HIDDEN key=k item=v}<input type="hidden" name="{$k}" value="{$v}">{/foreach}
            <input type="search" class="form-control w-auto" name="q" value="{$Q}" placeholder="{$LANG->getModule('search_title')}">
            <select class="form-select w-auto" name="catid"><option value="0">{$LANG->getModule('all_categories')}</option>{foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CATID} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}</select>
            <select class="form-select w-auto" name="status"><option value="-1">{$LANG->getModule('all_status')}</option><option value="1"{if $STATUS eq 1} selected{/if}>{$LANG->getModule('published')}</option><option value="0"{if $STATUS eq 0} selected{/if}>{$LANG->getModule('draft')}</option></select>
            <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> {$LANG->getModule('search')}</button>
        </form>
        <a class="btn btn-primary" href="{$URL}&amp;op=content"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_item')}</a>
    </div>
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('category')}</th><th>{$LANG->getModule('num_files')}</th><th>{$LANG->getModule('downloads')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
        <tbody>
            {foreach from=$ITEMS item=r}
            <tr>
                <td><a href="{$URL}&amp;op=content&amp;id={$r.id}" class="fw-medium">{$r.title}</a><div class="small text-secondary">{$r.date}</div></td>
                <td>{$r.cat_title}</td><td>{$r.numfile}</td><td>{$r.hitsdown}</td>
                <td><button type="button" class="btn btn-sm {if $r.status}btn-success{else}btn-secondary{/if}" data-dl-action="toggle" data-id="{$r.id}">{if $r.status}{$LANG->getModule('published')}{else}{$LANG->getModule('draft')}{/if}</button></td>
                <td class="text-end text-nowrap">
                    {if not empty($r.view)}<a class="btn btn-sm btn-secondary" href="{$r.view}" target="_blank" aria-label="{$LANG->getModule('view')}"><i class="fa-solid fa-eye"></i></a>{/if}
                    <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=content&amp;id={$r.id}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pencil"></i></a>
                    <button type="button" class="btn btn-sm btn-danger" data-dl-action="delete" data-id="{$r.id}" data-confirm="{$LANG->getModule('confirm_delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
            {foreachelse}
            <tr><td colspan="6" class="text-center py-4 text-secondary">{$LANG->getModule('no_items')}</td></tr>
            {/foreach}
        </tbody>
    </table></div></div>
    {if not empty($GENERATE_PAGE)}<div class="d-flex justify-content-center mt-3">{$GENERATE_PAGE}</div>{/if}
</div>
