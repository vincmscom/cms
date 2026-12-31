{if $MESSAGE neq ''}
<div class="alert alert-{if $IS_ERROR}danger{else}success{/if}" role="alert">{$MESSAGE}</div>
{/if}
<div class="card mb-3">
    <div class="card-body">
        <p>{$LANG->getModule('addons_intro')}</p>
        {if $UPLOAD_BLOCK neq ''}
        <div class="small text-secondary"><i class="fa-solid fa-circle-info"></i> {$UPLOAD_BLOCK}</div>
        {else}
        <form method="post" action="{$URL}&amp;op=addons" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="checkss" value="{$CHECKSS}">
            <input type="hidden" name="action" value="upload">
            <input type="file" class="form-control w-auto" name="addon" accept=".zip" required aria-label="{$LANG->getModule('addon_upload')}">
            <button type="submit" class="btn btn-primary">{$LANG->getModule('addon_upload')}</button>
            <span class="small text-secondary">{$LANG->getModule('addon_upload_note')}</span>
        </form>
        {/if}
    </div>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>{$LANG->getModule('addon')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
    <tbody>
        {foreach from=$ITEMS key=code item=r}
        <tr>
            <td>
                <span class="fw-medium">{$r.name}</span> <span class="small text-secondary">{$code} {$r.version}</span>
                {if $r.paid}<span class="badge text-bg-warning">{$LANG->getModule('addon_paid')}</span>{else}<span class="badge text-bg-success">{$LANG->getModule('addon_free')}</span>{/if}
                <div class="small text-secondary">{$r.description}</div>
                {if not $r.fit}<div class="small text-danger">{$LANG->getModule('addon_error_api')}</div>{/if}
            </td>
            <td class="text-nowrap">{if $r.on}<span class="text-success"><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('addon_is_on')}</span>{else}<span class="text-secondary">{$LANG->getModule('addon_is_off')}</span>{/if}</td>
            <td>
                <div class="d-flex gap-2 justify-content-end">
                    {if $r.on and $r.fit and $r.link}<a class="btn btn-sm btn-primary text-nowrap" href="{$r.link}">{$LANG->getModule('addon_open')}</a>{/if}
                    <form method="post" action="{$URL}&amp;op=addons">
                        <input type="hidden" name="checkss" value="{$CHECKSS}">
                        <input type="hidden" name="name" value="{$code}">
                        <button type="submit" name="action" value="{if $r.on}off{else}on{/if}" class="btn btn-sm text-nowrap {if $r.on}btn-secondary{else}btn-success{/if}"{if not $r.on and not $r.fit} disabled{/if}>{if $r.on}{$LANG->getModule('addon_off')}{else}{$LANG->getModule('addon_on')}{/if}</button>
                    </form>
                    {if $CAN_DELETE and not $r.on}
                    <form method="post" action="{$URL}&amp;op=addons" data-home-confirm="{$LANG->getModule('addon_confirm_delete')}">
                        <input type="hidden" name="checkss" value="{$CHECKSS}">
                        <input type="hidden" name="name" value="{$code}">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn btn-sm btn-danger" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}: {$r.name}"><i class="fa-solid fa-trash"></i></button>
                    </form>
                    {/if}
                </div>
            </td>
        </tr>
        {foreachelse}
        <tr><td colspan="3" class="text-center py-4 text-secondary">{$LANG->getModule('addon_empty')}</td></tr>
        {/foreach}
    </tbody>
</table></div></div>
