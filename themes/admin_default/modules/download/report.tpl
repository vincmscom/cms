<div id="dl-actions" data-url="{$URL}&amp;op=report" data-checkss="{$CHECKSS}">
    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link{if not $STATUS} active{/if}" href="{$URL}&amp;op=report">{$LANG->getModule('report_new')}</a></li>
        <li class="nav-item"><a class="nav-link{if $STATUS} active{/if}" href="{$URL}&amp;op=report&amp;status=1">{$LANG->getModule('report_done')}</a></li>
    </ul>
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>{$LANG->getModule('report_file')}</th><th>{$LANG->getModule('report_reason')}</th><th>IP</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
        <tbody>
            {foreach from=$ITEMS item=r}
            <tr>
                <td><a href="{$URL}&amp;op=content&amp;id={$r.id}" class="fw-medium">{$r.item_title}</a><div class="small">{$r.file_title}</div><div class="small text-secondary">{$r.date}</div></td>
                <td>{$r.reason_text}{if not empty($r.note)}<div class="small text-secondary">{$r.note}</div>{/if}</td>
                <td class="small">{$r.ip}</td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=content&amp;id={$r.id}"><i class="fa-solid fa-wrench"></i> {$LANG->getModule('fix_file')}</a>
                    {if not $STATUS}<button type="button" class="btn btn-sm btn-success" data-dl-action="done" data-field="rid" data-id="{$r.rid}"><i class="fa-solid fa-check"></i> {$LANG->getModule('mark_done')}</button>{/if}
                    <button type="button" class="btn btn-sm btn-danger" data-dl-action="delete" data-field="rid" data-id="{$r.rid}" data-confirm="{$LANG->getModule('confirm_delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
            {foreachelse}
            <tr><td colspan="4" class="text-center py-4 text-secondary">{$LANG->getModule('no_data')}</td></tr>
            {/foreach}
        </tbody>
    </table></div></div>
    {if not empty($GENERATE_PAGE)}<div class="d-flex justify-content-center mt-3">{$GENERATE_PAGE}</div>{/if}
</div>
