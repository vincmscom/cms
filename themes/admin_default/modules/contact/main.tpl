<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link{if $STATUS == -1} active{/if}" href="{$PAGE_URL}">{$LANG->getModule('all')}</a></li>
    {foreach [0, 1, 2] as $s}
    <li class="nav-item"><a class="nav-link{if $STATUS == $s} active{/if}" href="{$PAGE_URL}&amp;status={$s}">{$LANG->getModule("status_`$s`")}</a></li>
    {/foreach}
</ul>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('sender')}</th><th>{$LANG->getModule('topic')}</th><th>{$LANG->getModule('time')}</th><th>{$LANG->getModule('status')}</th><th></th></tr></thead>
            <tbody>
                {foreach $ROWS as $row}
                <tr{if $row.status == 0} class="fw-bold"{/if}>
                    <td><a href="{$PAGE_URL}&amp;id={$row.id}">{$row.sender_name}</a><div class="small text-body-secondary">{$row.sender_phone} · {$row.sender_email}</div></td>
                    <td>{$row.topic}</td>
                    <td class="text-nowrap">{$row.send_time|ddatetime}</td>
                    <td><span class="badge text-bg-{if $row.status == 0}danger{elseif $row.status == 1}secondary{else}success{/if}">{$LANG->getModule("status_`$row.status`")}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{$PAGE_URL}&amp;id={$row.id}">{$LANG->getModule('view')}</a></td>
                </tr>
                {foreachelse}
                <tr><td colspan="5" class="text-center py-4">{$LANG->getModule('empty')}</td></tr>
                {/foreach}
            </tbody>
        </table>
    </div>
    {if $PAGINATION}<div class="card-footer">{$PAGINATION}</div>{/if}
</div>
