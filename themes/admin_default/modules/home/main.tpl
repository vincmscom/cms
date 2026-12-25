{if empty($CATS)}
<div class="alert alert-info">{$LANG->getModule('need_category')} <a class="alert-link" href="{$URL}&amp;op=content&amp;type=cat">{$LANG->getModule('add_category')}</a></div>
{else}
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" action="{$ADMIN_SCRIPT}" class="d-flex gap-2">
        {foreach from=$SEARCH_HIDDEN key=k item=v}<input type="hidden" name="{$k}" value="{$v}">{/foreach}
        <select class="form-select" name="catid" aria-label="{$LANG->getModule('category')}">
            <option value="0">{$LANG->getModule('all_categories')}</option>
            {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CATID} selected{/if}>{$c.title1} ({$NUMS[$cid]|default:0})</option>{/foreach}
        </select>
        <button type="submit" class="btn btn-secondary text-nowrap">{$LANG->getModule('filter')}</button>
    </form>
    <a class="btn btn-primary" href="{$URL}&amp;op=content{if $CATID}&amp;catid={$CATID}{/if}"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_post')}</a>
</div>
<div class="vstack gap-3" data-home-list data-url="{$URL}" data-checkss="{$CHECKSS}">
    {foreach from=$CATS key=cid item=c}
    {if not $CATID or $CATID eq $cid}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <span class="fw-medium text-break">{$c.title1}{if not $c.status} <span class="badge text-bg-secondary">{$LANG->getModule('hide')}</span>{/if}</span>
            <a class="btn btn-sm btn-secondary text-nowrap" href="{$URL}&amp;op=content&amp;catid={$cid}"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_post')}</a>
        </div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th style="width:90px">{$LANG->getModule('weight')}</th><th style="width:100px">{$LANG->getModule('image1')}</th><th>{$LANG->getModule('title1')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
            <tbody>
                {foreach from=$GROUPS[$cid]|default:[] item=r}
                <tr>
                    <td><input type="number" class="form-control form-control-sm" min="1" value="{$r.weight}" data-home-weight="{$r.id}" aria-label="{$LANG->getModule('weight')}: {$r.title1}"></td>
                    <td>{if $r.image1}<img src="{$r.image1}" alt="" width="80" height="50" class="rounded object-fit-cover" loading="lazy">{else}<span class="small text-secondary">{$LANG->getModule('no_image')}</span>{/if}</td>
                    <td class="text-break"><a class="fw-medium" href="{$URL}&amp;op=content&amp;id={$r.id}">{$r.title1}</a>{if $r.title2}<div class="small text-secondary">{$r.title2}</div>{/if}{if $r.link}<div class="small"><i class="fa-solid fa-link" aria-hidden="true"></i> {$r.link}</div>{/if}</td>
                    <td><button type="button" class="btn btn-sm {if $r.status}btn-success{else}btn-secondary{/if}" data-home-action="toggle" data-id="{$r.id}">{if $r.status}{$LANG->getModule('show')}{else}{$LANG->getModule('hide')}{/if}</button></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=content&amp;id={$r.id}" title="{$LANG->getGlobal('edit')}" aria-label="{$LANG->getGlobal('edit')}: {$r.title1}"><i class="fa-solid fa-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-danger" data-home-action="delete" data-id="{$r.id}" data-confirm="{$LANG->getModule('confirm_delete')}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}: {$r.title1}"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="5" class="text-center py-4 text-secondary">{$LANG->getModule('no_data')}</td></tr>
                {/foreach}
            </tbody>
        </table></div>
    </div>
    {/if}
    {/foreach}
</div>
{/if}
