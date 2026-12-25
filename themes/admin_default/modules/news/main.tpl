<div class="card mb-3">
    <div class="card-body">
        <form method="get" action="{$ADMIN_SCRIPT}" class="row g-2">
            {foreach from=$SEARCH_HIDDEN key=k item=v}<input type="hidden" name="{$k}" value="{$v}">{/foreach}
            <div class="col-md-4"><input type="search" class="form-control" name="q" value="{$SEARCH.q}" placeholder="{$LANG->getModule('search_title')}" aria-label="{$LANG->getModule('search_title')}"></div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="catid" aria-label="{$LANG->getModule('category')}">
                    <option value="0">{$LANG->getModule('all_categories')}</option>
                    {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $SEARCH.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select" name="status" aria-label="{$LANG->getModule('status')}">
                    <option value="-1">{$LANG->getModule('all_status')}</option>
                    <option value="1"{if $SEARCH.status eq 1} selected{/if}>{$LANG->getModule('published')}</option>
                    <option value="0"{if $SEARCH.status eq 0} selected{/if}>{$LANG->getModule('draft')}</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary">{$LANG->getGlobal('search')}</button>
                <a class="btn btn-primary ms-auto" href="{$URL}&amp;op=content"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_article')}</a>
            </div>
        </form>
    </div>
</div>
<div class="card" data-url="{$URL}" data-checkss="{$CHECKSS}" id="news-actions">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('category')}</th><th>{$LANG->getModule('publtime')}</th><th>{$LANG->getModule('views')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
            <tbody>
                {foreach from=$ITEMS item=row}
                <tr>
                    <td style="min-width:260px"><a class="fw-medium" href="{$URL}&amp;op=content&amp;id={$row.id}">{$row.title}</a></td>
                    <td>{$row.cat}</td>
                    <td class="text-nowrap">{$row.date}</td>
                    <td>{$row.hitstotal}</td>
                    <td>
                        {if $row.scheduled}<span class="badge text-bg-info">{$LANG->getModule('scheduled')}</span>
                        {elseif $row.status eq 1}<span class="badge text-bg-success">{$LANG->getModule('published')}</span>
                        {else}<span class="badge text-bg-warning">{$LANG->getModule('draft')}</span>{/if}
                    </td>
                    <td class="text-end text-nowrap">
                        {if not empty($row.link)}<a class="btn btn-sm btn-secondary" href="{$row.link}" target="_blank" title="{$LANG->getModule('view')}" aria-label="{$LANG->getModule('view')}"><i class="fa-solid fa-eye"></i></a>{/if}
                        <button type="button" class="btn btn-sm btn-secondary" data-news-action="toggle" data-id="{$row.id}" title="{if $row.status eq 1}{$LANG->getModule('unpublish')}{else}{$LANG->getModule('publish')}{/if}" aria-label="{if $row.status eq 1}{$LANG->getModule('unpublish')}{else}{$LANG->getModule('publish')}{/if}"><i class="fa-solid {if $row.status eq 1}fa-toggle-on{else}fa-toggle-off{/if}"></i></button>
                        <button type="button" class="btn btn-sm btn-danger" data-news-action="delete" data-id="{$row.id}" data-confirm="{$LANG->getModule('confirm_delete')}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="6" class="text-center py-4 text-secondary">{$LANG->getModule('no_articles')}</td></tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {if not empty($GENERATE_PAGE)}<div class="card-footer d-flex justify-content-center">{$GENERATE_PAGE}</div>{/if}
</div>
