<div class="card mb-4">
    <div class="card-body">
        <div class="table-responsive-lg table-card" data-area="nvv-table" data-url="{$LINK}groups" data-checkss="{$CHECKSS}">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-nowrap" style="width: 10%;">{$LANG->getModule('weight')}</th>
                        <th class="text-nowrap" style="width: 45%;">{$LANG->getModule('groups')}</th>
                        <th class="text-nowrap text-center" style="width: 10%;">{$LANG->getModule('num_video')}</th>
                        <th class="text-nowrap text-center" style="width: 15%;">{$LANG->getModule('adddefault')}</th>
                        <th style="width: 20%;"></th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$GROUPS item=group}
                    <tr>
                        <td>
                            <select class="form-select form-select-sm w-auto" data-toggle="nvv-field" data-action="weight" data-reload="1" data-id="{$group.bid}" aria-label="{$LANG->getModule('weight')}">
                                {for $i=1 to count($GROUPS)}<option value="{$i}"{if $i eq $group.weight} selected{/if}>{$i}</option>{/for}
                            </select>
                        </td>
                        <td><a href="{$LINK}group-videos&amp;bid={$group.bid}" class="fw-medium">{$group.title}</a></td>
                        <td class="text-center">{$group.num}</td>
                        <td class="text-center">
                            <div class="form-check form-switch d-inline-block mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" data-toggle="nvv-field" data-action="adddefault" data-id="{$group.bid}"{if $group.adddefault} checked{/if} aria-label="{$LANG->getModule('adddefault')}">
                            </div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{$LINK}group-videos&amp;bid={$group.bid}" class="btn btn-sm btn-success"><i class="fa-solid fa-list-ol"></i> {$LANG->getModule('sort_videos')}</a>
                            <a href="{$LINK}groups&amp;bid={$group.bid}#nvv-form" class="btn btn-sm btn-secondary" title="{$LANG->getGlobal('edit')}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pen"></i></a>
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="nvv-del-item" data-id="{$group.bid}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="5" class="text-center text-muted py-4">{$LANG->getModule('no_group')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
</div>
<form id="nvv-form" method="post" action="{$LINK}groups{if $ITEM.bid}&amp;bid={$ITEM.bid}{/if}" class="ajax-submit" novalidate data-checkss="{$CHECKSS}" data-id="{$ITEM.bid}">
    <div class="card">
        <div class="card-header fw-medium fs-5">{if $ITEM.bid}{$LANG->getModule('group_edit')}: {$ITEM.title}{else}{$LANG->getModule('group_add')}{/if}</div>
        <div class="card-body pt-4">
            <div class="row mb-3">
                <label for="idtitle" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('group_title')} <span class="text-danger">(*)</span></label>
                <div class="col-sm-8 col-xxl-6">
                    <input type="text" class="form-control" id="idtitle" name="title" value="{$ITEM.title}" maxlength="250">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="row mb-3">
                <label for="idalias" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('alias')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <div class="input-group">
                        <input type="text" class="form-control" id="idalias" name="alias" value="{$ITEM.alias}" maxlength="230">
                        <button type="button" class="btn btn-secondary" data-toggle="nvv-alias" data-type="block_cat" aria-label="{$LANG->getModule('alias')}"><i class="fa-solid fa-rotate"></i></button>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <label for="description" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('description')}</label>
                <div class="col-sm-8 col-xxl-6"><textarea class="form-control" name="description" id="description" rows="3">{$ITEM.description}</textarea></div>
            </div>
            <div class="row mb-3">
                <label for="keywords" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('keywords')}</label>
                <div class="col-sm-8 col-xxl-6"><input type="text" class="form-control" name="keywords" id="keywords" value="{$ITEM.keywords}" maxlength="250"></div>
            </div>
            <div class="row mb-3">
                <label for="image" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('image')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <div class="input-group">
                        <input type="text" class="form-control" id="image" name="image" value="{$ITEM.image}">
                        <button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="image" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-8 col-xxl-6 offset-sm-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="adddefault" id="adddefault" value="1"{if $ITEM.adddefault} checked{/if}>
                        <label class="form-check-label" for="adddefault">{$LANG->getModule('adddefault_note')}</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-8 offset-sm-3">
                    <input type="hidden" name="save" value="1">
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> {$LANG->getGlobal('save')}</button>
                    {if $ITEM.bid}<a href="{$LINK}groups" class="btn btn-secondary">{$LANG->getModule('group_add')}</a>{/if}
                </div>
            </div>
        </div>
    </div>
</form>
