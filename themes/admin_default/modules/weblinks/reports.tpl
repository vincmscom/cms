<div class="card" data-url="{$URL}&amp;op=reports" data-checkss="{$CHECKSS}" id="wl-actions">
    <div class="list-group list-group-flush">
        {foreach from=$ITEMS key=id item=row}
        <div class="list-group-item py-3">
            <div class="d-flex flex-wrap gap-2 align-items-start">
                <div class="me-auto">
                    <a class="fw-medium" href="{$URL}&amp;op=content&amp;id={$id}">{$row.title}</a>
                    <span class="badge text-bg-danger">{$LANG->getModule('num_reports')}: {$row.num}</span>
                    <div class="small text-secondary text-break">{$row.url}</div>
                </div>
                <button type="button" class="btn btn-sm btn-secondary" data-wl-action="dismiss" data-id="{$id}">{$LANG->getModule('dismiss')}</button>
                <button type="button" class="btn btn-sm btn-danger" data-wl-action="hide" data-id="{$id}" data-confirm="{$LANG->getModule('confirm_hide')}">{$LANG->getModule('hide_link')}</button>
            </div>
            <ul class="small mb-0 mt-2">
                {foreach from=$row.details item=d}<li>{$d.date} · {$d.ip} · <strong>{$d.reason}</strong>{if $d.note}: {$d.note}{/if}</li>{/foreach}
            </ul>
        </div>
        {foreachelse}
        <div class="list-group-item text-center py-4 text-secondary">{$LANG->getModule('no_reports')}</div>
        {/foreach}
    </div>
    {if not empty($GENERATE_PAGE)}<div class="card-footer d-flex justify-content-center">{$GENERATE_PAGE}</div>{/if}
</div>
