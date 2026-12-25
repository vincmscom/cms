<div class="text-end mb-3"><a class="btn btn-primary" href="{$URL}&amp;op=content&amp;type=cat"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_category')}</a></div>
<div class="card" data-home-list data-url="{$URL}&amp;op=cat" data-checkss="{$CHECKSS}"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th style="width:90px">{$LANG->getModule('weight')}</th><th style="width:100px">{$LANG->getModule('image1')}</th><th>{$LANG->getModule('title1')}</th><th>{$LANG->getModule('num_posts')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
    <tbody>
        {foreach from=$ITEMS item=r}
        <tr>
            <td><input type="number" class="form-control form-control-sm" min="1" value="{$r.weight}" data-home-weight="{$r.id}" aria-label="{$LANG->getModule('weight')}: {$r.title1}"></td>
            <td>{if $r.image1}<img src="{$r.image1}" alt="" width="80" height="50" class="rounded object-fit-cover" loading="lazy">{else}<span class="small text-secondary">{$LANG->getModule('no_image')}</span>{/if}</td>
            <td class="text-break"><a class="fw-medium" href="{$URL}&amp;op=content&amp;type=cat&amp;id={$r.id}">{$r.title1}</a>{if $r.title2}<div class="small text-secondary">{$r.title2}</div>{/if}</td>
            <td><a href="{$URL}&amp;catid={$r.id}" title="{$LANG->getModule('view_posts')}">{$r.num}</a></td>
            <td><button type="button" class="btn btn-sm {if $r.status}btn-success{else}btn-secondary{/if}" data-home-action="toggle" data-id="{$r.id}">{if $r.status}{$LANG->getModule('show')}{else}{$LANG->getModule('hide')}{/if}</button></td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=content&amp;catid={$r.id}" title="{$LANG->getModule('add_post')}" aria-label="{$LANG->getModule('add_post')}: {$r.title1}"><i class="fa-solid fa-plus"></i><span class="d-none d-md-inline"> {$LANG->getModule('add_post')}</span></a>
                <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=content&amp;type=cat&amp;id={$r.id}" title="{$LANG->getGlobal('edit')}" aria-label="{$LANG->getGlobal('edit')}: {$r.title1}"><i class="fa-solid fa-pencil"></i></a>
                <button type="button" class="btn btn-sm btn-danger" data-home-action="delete" data-id="{$r.id}" data-confirm="{$LANG->getModule('confirm_delete')}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}: {$r.title1}"><i class="fa-solid fa-trash"></i></button>
            </td>
        </tr>
        {foreachelse}
        <tr><td colspan="6" class="text-center py-4 text-secondary">{$LANG->getModule('no_data')}</td></tr>
        {/foreach}
    </tbody>
</table></div></div>
