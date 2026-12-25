<div class="row g-3" data-url="{$URL}&amp;op=cat" data-checkss="{$CHECKSS}" id="news-actions">
    <div class="col-lg-7">
        <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('weight')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
            <tbody>
                {foreach from=$CATS key=cid item=c}
                <tr>
                    <td>{str_repeat('— ', $c.lev)}{$c.title}</td><td>{$c.weight}</td>
                    <td><span class="badge {if $c.status}text-bg-success{else}text-bg-secondary{/if}">{if $c.status}{$LANG->getModule('show')}{else}{$LANG->getModule('hide')}{/if}</span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=cat&amp;catid={$cid}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-danger" data-news-action="delete" data-field="catid" data-id="{$cid}" data-confirm="{$LANG->getModule('confirm_delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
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
                <div class="mb-3"><label class="form-label" for="ctitle">{$LANG->getModule('title')}</label><input class="form-control" id="ctitle" name="title" value="{$DATA.title}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="calias">{$LANG->getModule('alias')}</label><input class="form-control" id="calias" name="alias" value="{$DATA.alias}" maxlength="250" placeholder="{$LANG->getModule('alias_auto')}"></div>
                <div class="mb-3"><label class="form-label" for="parentid">{$LANG->getModule('parent')}</label>
                    <select class="form-select" id="parentid" name="parentid"><option value="0">—</option>{foreach from=$CATS key=cid item=c}{if $cid neq $DATA.catid}<option value="{$cid}"{if $cid eq $DATA.parentid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/if}{/foreach}</select>
                </div>
                <div class="mb-3"><label class="form-label" for="view_type">{$LANG->getModule('cat_view')}</label>
                    <select class="form-select" id="view_type" name="view_type">
                        <option value="0"{if $DATA.view_type eq 0 or $DATA.view_type eq 2} selected{/if}>{$LANG->getModule('view_as_list')}</option>
                        <option value="1"{if $DATA.view_type eq 1} selected{/if}>{$LANG->getModule('view_as_grid')}</option>
                        <option value="3"{if $DATA.view_type eq 3} selected{/if}>{$LANG->getModule('view_sub')}</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label" for="cdesc">{$LANG->getModule('seo_description')}</label><textarea class="form-control" id="cdesc" name="description" rows="3">{$DATA.description}</textarea></div>
                <div class="mb-3"><label class="form-label" for="ckey">{$LANG->getModule('keywords')}</label><input class="form-control" id="ckey" name="keywords" value="{$DATA.keywords}"></div>
                <div class="mb-3"><label class="form-label" for="weight">{$LANG->getModule('weight')}</label><input type="number" class="form-control" id="weight" name="weight" value="{$DATA.weight}" min="0"></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="cstatus"{if $DATA.status} checked{/if}><label class="form-check-label" for="cstatus">{$LANG->getModule('show')}</label></div>
                <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
                {if $DATA.catid}<a class="btn btn-link" href="{$URL}&amp;op=cat">{$LANG->getGlobal('cancel')}</a>{/if}
            </div>
        </form>
    </div>
</div>
