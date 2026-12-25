<div class="row g-3" data-url="{$URL}&amp;op=groups" data-checkss="{$CHECKSS}" id="news-actions">
    <div class="col-lg-7">
        <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('num_articles')}</th><th>{$LANG->getModule('status')}</th><th class="text-end">{$LANG->getModule('actions')}</th></tr></thead>
            <tbody>
                {foreach from=$ITEMS item=g}
                <tr>
                    <td><a href="{$g.link}" target="_blank">{$g.title}</a></td><td>{$g.num}</td>
                    <td><span class="badge {if $g.status}text-bg-success{else}text-bg-secondary{/if}">{if $g.status}{$LANG->getModule('show')}{else}{$LANG->getModule('hide')}{/if}</span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-secondary" href="{$URL}&amp;op=groups&amp;gid={$g.gid}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-danger" data-news-action="delete" data-field="gid" data-id="{$g.gid}" data-confirm="{$LANG->getModule('confirm_delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                {foreachelse}
                <tr><td colspan="4" class="text-center py-4 text-secondary">{$LANG->getModule('no_data')}</td></tr>
                {/foreach}
            </tbody>
        </table></div></div>
    </div>
    <div class="col-lg-5">
        <form method="post" action="{$URL}&amp;op=groups" class="card ajax-submit" novalidate>
            <div class="card-header fw-medium">{if $DATA.gid}{$LANG->getModule('edit_group')}{else}{$LANG->getModule('add_group')}{/if}</div>
            <div class="card-body">
                <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="gid" value="{$DATA.gid}">
                <div class="mb-3"><label class="form-label" for="gtitle">{$LANG->getModule('title')}</label><input class="form-control" id="gtitle" name="title" value="{$DATA.title}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="galias">{$LANG->getModule('alias')}</label><input class="form-control" id="galias" name="alias" value="{$DATA.alias}" maxlength="250" placeholder="{$LANG->getModule('alias_auto')}"></div>
                <div class="mb-3"><label class="form-label" for="gdesc">{$LANG->getModule('seo_description')}</label><textarea class="form-control" id="gdesc" name="description" rows="3">{$DATA.description}</textarea></div>
                <div class="mb-3"><label class="form-label" for="gweight">{$LANG->getModule('weight')}</label><input type="number" class="form-control" id="gweight" name="weight" value="{$DATA.weight}" min="0"></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="gstatus"{if $DATA.status} checked{/if}><label class="form-check-label" for="gstatus">{$LANG->getModule('show')}</label></div>
                <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
                {if $DATA.gid}<a class="btn btn-link" href="{$URL}&amp;op=groups">{$LANG->getGlobal('cancel')}</a>{/if}
            </div>
        </form>
    </div>
</div>
