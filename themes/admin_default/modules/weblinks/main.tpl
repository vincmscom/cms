<div class="card mb-3">
    <div class="card-body">
        <form method="get" action="{$ADMIN_SCRIPT}" class="row g-2">
            {foreach from=$SEARCH_HIDDEN key=k item=v}<input type="hidden" name="{$k}" value="{$v}">{/foreach}
            <div class="col-md-3"><input type="search" class="form-control" name="q" value="{$SEARCH.q}" placeholder="{$LANG->getModule('search_title')}" aria-label="{$LANG->getModule('search_title')}"></div>
            <div class="col-6 col-md-2">
                <select class="form-select" name="catid" aria-label="{$LANG->getModule('category')}">
                    <option value="0">{$LANG->getModule('all_categories')}</option>
                    {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $SEARCH.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select" name="filter" aria-label="{$LANG->getModule('status')}">
                    <option value="">{$LANG->getModule('all_status')}</option>
                    <option value="on"{if $SEARCH.filter eq 'on'} selected{/if}>{$LANG->getModule('show')}</option>
                    <option value="off"{if $SEARCH.filter eq 'off'} selected{/if}>{$LANG->getModule('hide')}</option>
                    <option value="broken"{if $SEARCH.filter eq 'broken'} selected{/if}>{$LANG->getModule('filter_broken')}</option>
                    <option value="reported"{if $SEARCH.filter eq 'reported'} selected{/if}>{$LANG->getModule('filter_reported')}</option>
                </select>
            </div>
            <div class="col-md-5 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-secondary">{$LANG->getGlobal('search')}</button>
                <button type="button" class="btn btn-secondary ms-auto" id="wl-check-all" data-left="{$LANG->getModule('check_left')}"><i class="fa-solid fa-stethoscope"></i> <span>{$LANG->getModule('check_all')}</span></button>
                <a class="btn btn-primary" href="{$URL}&amp;op=content"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_link')}</a>
            </div>
        </form>
    </div>
</div>
<div class="card" data-url="{$URL}" data-checkss="{$CHECKSS}" id="wl-actions">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('category')}</th><th>{$LANG->getModule('clicks')}</th><th>{$LANG->getModule('check_state')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
            <tbody>
                {foreach from=$ITEMS item=row}
                <tr>
                    <td style="min-width:260px"><a class="fw-medium" href="{$URL}&amp;op=content&amp;id={$row.id}">{$row.title}</a>{if $row.featured} <i class="fa-solid fa-star text-warning" title="{$LANG->getModule('featured_short')}"></i>{/if}<div class="small text-secondary text-break">{$row.url}</div></td>
                    <td>{$row.cat}</td>
                    <td>{$row.hitstotal}</td>
                    <td>
                        {if $row.state}<span class="badge {if $row.state eq 'ok'}text-bg-success{elseif $row.state eq 'broken'}text-bg-danger{elseif $row.state eq 'suspect'}text-bg-warning{else}text-bg-secondary{/if}">{$LANG->getModule("check_`$row.state`")}</span><div class="small text-secondary text-nowrap">{if $row.check_code}HTTP {$row.check_code} · {/if}{$row.checked}</div>{else}—{/if}
                        {if $row.reports}<div><a class="badge text-bg-danger" href="{$URL}&amp;op=reports">{$LANG->getModule('num_reports')}: {$row.reports}</a></div>{/if}
                    </td>
                    <td><span class="badge {if $row.status}text-bg-success{else}text-bg-secondary{/if}">{if $row.status}{$LANG->getModule('show')}{else}{$LANG->getModule('hide')}{/if}</span></td>
                    <td class="text-end text-nowrap">
                        {if not empty($row.link)}<a class="btn btn-sm btn-secondary" href="{$row.link}" target="_blank" title="{$LANG->getModule('view')}" aria-label="{$LANG->getModule('view')}"><i class="fa-solid fa-eye"></i></a>{/if}
                        <button type="button" class="btn btn-sm btn-secondary" data-wl-action="check" data-id="{$row.id}" title="{$LANG->getModule('check_one')}" aria-label="{$LANG->getModule('check_one')}"><i class="fa-solid fa-stethoscope"></i></button>
                        <button type="button" class="btn btn-sm btn-secondary" data-wl-action="toggle" data-id="{$row.id}" title="{if $row.status}{$LANG->getModule('hide')}{else}{$LANG->getModule('show')}{/if}" aria-label="{if $row.status}{$LANG->getModule('hide')}{else}{$LANG->getModule('show')}{/if}"><i class="fa-solid {if $row.status}fa-toggle-on{else}fa-toggle-off{/if}"></i></button>
                        <button type="button" class="btn btn-sm btn-danger" data-wl-action="delete" data-id="{$row.id}" data-confirm="{$LANG->getModule('confirm_delete')}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="6" class="text-center py-4 text-secondary">{$LANG->getModule('no_links')}</td></tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {if not empty($GENERATE_PAGE)}<div class="card-footer d-flex justify-content-center">{$GENERATE_PAGE}</div>{/if}
</div>
