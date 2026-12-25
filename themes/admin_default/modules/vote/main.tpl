<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="{$PAGE_URL}&amp;op=content"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_poll')}</a></div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('status')}</th><th>{$LANG->getModule('votes')}</th><th></th></tr></thead>
            <tbody>
                {foreach $ROWS as $row}
                <tr>
                    <td>
                        {if $row.featured}<i class="fa-solid fa-star text-warning"></i>{/if} <strong>{$row.title}</strong>
                        <div class="small text-body-secondary">{$row.cat_title}</div>
                        <details class="small"><summary>{$LANG->getModule('result_title')}</summary>{foreach $row.options as $opt}<div>{$opt.title}: <b>{$opt.votes}</b> ({$opt.percent}%)</div>{/foreach}</details>
                    </td>
                    <td><span class="badge text-bg-{if $row.state == 'open'}success{elseif $row.state == 'wait'}warning{else}secondary{/if}">{$LANG->getModule($row.state)}</span></td>
                    <td>{$row.voters}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="{$PAGE_URL}&amp;export={$row.id}">{$LANG->getModule('export')}</a>
                        <a class="btn btn-sm btn-outline-primary" href="{$PAGE_URL}&amp;op=content&amp;id={$row.id}">{$LANG->getModule('edit')}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-vv-del="{$row.id}" data-url="{$PAGE_URL}" data-checkss="{$CHECKSS}" data-confirm="{$LANG->getModule('delete_confirm')}">{$LANG->getModule('delete')}</button>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="4" class="text-center py-4">{$LANG->getModule('empty')}</td></tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {if $PAGINATION}<div class="card-footer">{$PAGINATION}</div>{/if}
</div>
