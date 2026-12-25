<div class="row g-3" data-url="{$URL}&amp;op=cat" data-checkss="{$CHECKSS}" id="wl-actions">
    <div class="col-lg-7">
        <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('category')}</th><th>{$LANG->getModule('weight')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
            <tbody>
                {foreach from=$CATS key=cid item=c}
                <tr>
                    <td>{str_repeat('— ', $c.lev)}<i class="fa-solid fa-{$c.icon} fa-fw" style="color:{$c.color}"></i> {$c.title}</td><td>{$c.weight}</td>
                    <td><span class="badge {if $c.status}text-bg-success{else}text-bg-secondary{/if}">{if $c.status}{$LANG->getModule('show')}{else}{$LANG->getModule('hide')}{/if}</span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=cat&amp;catid={$cid}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-danger" data-wl-action="delete" data-field="catid" data-id="{$cid}" data-confirm="{$LANG->getModule('confirm_delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="4" class="text-center py-4 text-secondary">{$LANG->getModule('no_data')}</td></tr>
                {/foreach}
            </tbody>
        </table></div></div>
    </div>
    <div class="col-lg-5">
        <form method="post" action="{$URL}&amp;op=cat" class="card ajax-submit" novalidate>
            <div class="card-header fw-medium">{if $DATA.catid}{$LANG->getModule('edit_category')}{else}{$LANG->getModule('add_category')}{/if}</div>
            <div class="card-body">
                <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="catid" value="{$DATA.catid}">
                <div class="mb-3"><label class="form-label" for="ctitle">{$LANG->getModule('category')}</label><input class="form-control" id="ctitle" name="title" value="{$DATA.title}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="calias">{$LANG->getModule('alias')}</label><input class="form-control" id="calias" name="alias" value="{$DATA.alias}" maxlength="180" placeholder="{$LANG->getModule('alias_auto')}"></div>
                <div class="mb-3"><label class="form-label" for="parentid">{$LANG->getModule('parent')}</label>
                    <select class="form-select" id="parentid" name="parentid"><option value="0">—</option>{foreach from=$CATS key=cid item=c}{if $cid neq $DATA.catid}<option value="{$cid}"{if $cid eq $DATA.parentid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/if}{/foreach}</select>
                </div>
                <div class="mb-3"><label class="form-label" for="cdesc">{$LANG->getModule('seo_description')}</label><textarea class="form-control" id="cdesc" name="description" rows="3">{$DATA.description}</textarea></div>
                <div class="mb-3"><label class="form-label" for="ckey">{$LANG->getModule('keywords')}</label><input class="form-control" id="ckey" name="keywords" value="{$DATA.keywords}"></div>
                <div class="mb-3"><label class="form-label" for="image">{$LANG->getModule('image')}</label><div class="input-group"><input type="text" class="form-control" id="image" name="image" value="{$DATA.image}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="image" data-path="{$UPLOADS}" data-type="image" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button></div></div>
                <div class="row g-2 mb-3">
                    <div class="col-8"><label class="form-label" for="cicon">{$LANG->getModule('icon')}</label><select class="form-select" id="cicon" name="icon">{foreach from=$ICONS item=i}<option value="{$i}"{if $i eq $DATA.icon} selected{/if}>{$i}</option>{/foreach}</select></div>
                    <div class="col-4"><label class="form-label" for="ccolor">{$LANG->getModule('color')}</label><input type="color" class="form-control form-control-color w-100" id="ccolor" name="color" value="{$DATA.color}"></div>
                </div>
                <div class="mb-3"><label class="form-label" for="weight">{$LANG->getModule('weight')}</label><input type="number" class="form-control" id="weight" name="weight" value="{$DATA.weight}" min="0"></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="cstatus"{if $DATA.status} checked{/if}><label class="form-check-label" for="cstatus">{$LANG->getModule('show')}</label></div>
                <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
                {if $DATA.catid}<a class="btn btn-link" href="{$URL}&amp;op=cat">{$LANG->getGlobal('cancel')}</a>{/if}
            </div>
        </form>
    </div>
</div>
