<div class="card">
    <div class="card-body">
        <div class="table-responsive" data-album-list data-url="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}" data-checkss="{$CHECKSS}">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-nowrap">{$LANG->getModule('weight')}</th>
                        <th class="text-nowrap">{$LANG->getModule('title')}</th>
                        <th class="text-nowrap text-center">{$LANG->getModule('num_albums')}</th>
                        <th class="text-nowrap text-center">{$LANG->getModule('status')}</th>
                        <th class="text-nowrap">{$LANG->getModule('functions')}</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$ROWS item=row}
                    <tr>
                        <td><select class="form-select form-select-sm" style="width: 75px" data-album-act="weight" data-id="{$row.catid}" aria-label="{$LANG->getModule('weight')}">
                                {for $i=1 to $row.siblings}<option value="{$i}"{if $i eq $row.weight} selected{/if}>{$i}</option>{/for}
                            </select></td>
                        <td style="min-width: 200px">{for $i=1 to $row.lev}<span class="ps-4"></span>{/for}<a href="{$BASE_URL}&amp;catid={$row.catid}">{$row.title}</a></td>
                        <td class="text-center">{$row.num}</td>
                        <td class="text-center"><div class="form-check form-switch d-inline-block mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" data-album-act="status" data-id="{$row.catid}" aria-label="{$LANG->getModule('status')}"{if $row.status} checked{/if}>
                            </div></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-secondary" href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}&amp;id={$row.catid}"><i class="fa-solid fa-pen"></i> {$LANG->getGlobal('edit')}</a>
                            <button type="button" class="btn btn-sm btn-danger" data-album-act="delete" data-id="{$row.catid}" data-confirm="{$LANG->getModule('confirm_delete_cat')}"><i class="fa-solid fa-trash"></i> {$LANG->getGlobal('delete')}</button>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="5" class="text-center text-muted py-4">{$LANG->getModule('no_data')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
</div>
<form method="post" action="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}" class="ajax-submit card mt-4" novalidate>
    <div class="card-header fs-5 fw-medium">{if $DATA.catid}{$LANG->getModule('cat_edit')}{else}{$LANG->getModule('cat_add')}{/if}</div>
    <div class="card-body">
        <div class="row mb-3">
            <label for="album_title" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('title')} <span class="text-danger">(*)</span></label>
            <div class="col-sm-8 col-lg-6">
                <input type="text" class="form-control required" id="album_title" name="title" value="{$DATA.title}" maxlength="250">
                <div class="invalid-feedback">{$LANG->getModule('error_title')}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="album_alias" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('alias')}</label>
            <div class="col-sm-8 col-lg-6">{include file='alias_field.tpl' ALIAS_TYPE='cat' ALIAS_ID=$DATA.catid}</div>
        </div>
        <div class="row mb-3">
            <label for="album_parentid" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('cat_parent')}</label>
            <div class="col-sm-8 col-lg-6">
                <select class="form-select" id="album_parentid" name="parentid">
                    <option value="0">{$LANG->getModule('cat_main')}</option>
                    {foreach from=$PARENTS item=cat}
                    <option value="{$cat.catid}"{if $DATA.parentid eq $cat.catid} selected{/if}>{$cat.xtitle}</option>
                    {/foreach}
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="album_icon" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('cat_icon')}</label>
            <div class="col-sm-8 col-lg-6">
                <input type="text" class="form-control" id="album_icon" name="icon" value="{$DATA.icon}" maxlength="60" placeholder="fa-solid fa-folder-open">
                <div class="form-text">{$LANG->getModule('cat_icon_note')}</div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="album_layout" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('cat_layout')}</label>
            <div class="col-sm-8 col-lg-6">
                <select class="form-select" id="album_layout" name="layout">
                    <option value="">{$LANG->getModule('layout_default')}</option>
                    <option value="grid"{if $DATA.layout eq 'grid'} selected{/if}>{$LANG->getModule('view_grid')}</option>
                    <option value="list"{if $DATA.layout eq 'list'} selected{/if}>{$LANG->getModule('view_list')}</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="album_description" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('description')}</label>
            <div class="col-sm-8 col-lg-6"><textarea class="form-control" id="album_description" name="description" rows="3">{$DATA.description}</textarea></div>
        </div>
        <div class="row mb-3">
            <label for="album_keywords" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('keywords')}</label>
            <div class="col-sm-8 col-lg-6"><input type="text" class="form-control" id="album_keywords" name="keywords" value="{$DATA.keywords}" maxlength="250"></div>
        </div>
        <div class="row">
            <div class="col-sm-8 offset-sm-3">
                <input type="hidden" name="id" value="{$DATA.catid}">
                <input type="hidden" name="save" value="1">
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
                {if $DATA.catid}<a class="btn btn-secondary" href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}">{$LANG->getGlobal('cancel')}</a>{/if}
            </div>
        </div>
    </div>
</form>
