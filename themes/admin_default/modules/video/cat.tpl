<div class="card mb-4">
    <div class="card-body">
        <div class="table-responsive-lg table-card" data-area="nvv-table" data-url="{$LINK}cat" data-checkss="{$CHECKSS}">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-nowrap" style="width: 8%;">{$LANG->getModule('weight')}</th>
                        <th class="text-nowrap" style="width: 42%;">{$LANG->getModule('category')}</th>
                        <th class="text-nowrap text-center" style="width: 10%;">{$LANG->getModule('num_video')}</th>
                        <th class="text-nowrap text-center" style="width: 12%;">{$LANG->getModule('inhome')}</th>
                        <th class="text-nowrap text-center" style="width: 10%;">{$LANG->getModule('active')}</th>
                        <th style="width: 18%;"></th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$CATS item=cat}
                    <tr>
                        <td>
                            <select class="form-select form-select-sm w-auto" data-toggle="nvv-field" data-action="weight" data-reload="1" data-id="{$cat.catid}" aria-label="{$LANG->getModule('weight')}">
                                {for $i=1 to $cat.max}<option value="{$i}"{if $i eq $cat.weight} selected{/if}>{$i}</option>{/for}
                            </select>
                        </td>
                        <td>
                            <span class="d-inline-block" style="padding-left: {$cat.lev * 1.5}rem">
                                <a href="{$cat.link}" target="_blank" class="fw-medium">{$cat.title}</a>
                            </span>
                        </td>
                        <td class="text-center"><a href="{$LINK}main&amp;catid={$cat.catid}">{$cat.num}</a></td>
                        {foreach from=['inhome', 'status'] item=field}
                        <td class="text-center">
                            <div class="form-check form-switch d-inline-block mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" data-toggle="nvv-field" data-action="{$field}" data-id="{$cat.catid}"{if $cat.$field} checked{/if} aria-label="{$field}">
                            </div>
                        </td>
                        {/foreach}
                        <td class="text-end text-nowrap">
                            <a href="{$LINK}content&amp;catid={$cat.catid}" class="btn btn-sm btn-success" title="{$LANG->getModule('content_add')}" aria-label="{$LANG->getModule('content_add')}"><i class="fa-solid fa-plus"></i></a>
                            <a href="{$LINK}cat&amp;catid={$cat.catid}#nvv-form" class="btn btn-sm btn-secondary" title="{$LANG->getGlobal('edit')}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pen"></i></a>
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="nvv-del-item" data-id="{$cat.catid}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="6" class="text-center text-muted py-4">{$LANG->getModule('no_cat')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
</div>
<form id="nvv-form" method="post" action="{$LINK}cat{if $ITEM.catid}&amp;catid={$ITEM.catid}{/if}" class="ajax-submit" novalidate data-checkss="{$CHECKSS}" data-id="{$ITEM.catid}">
    <div class="card">
        <div class="card-header fw-medium fs-5">{if $ITEM.catid}{$LANG->getModule('cat_edit')}: {$ITEM.title}{else}{$LANG->getModule('cat_add')}{/if}</div>
        <div class="card-body pt-4">
            <div class="row mb-3">
                <label for="idtitle" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('cat_title')} <span class="text-danger">(*)</span></label>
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
                        <button type="button" class="btn btn-secondary" data-toggle="nvv-alias" data-type="cat" aria-label="{$LANG->getModule('alias')}"><i class="fa-solid fa-rotate"></i></button>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <label for="parentid" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('cat_parent')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <select class="form-select" name="parentid" id="parentid">
                        <option value="0">{$LANG->getModule('cat_root')}</option>
                        {foreach from=$CATS item=cat}
                        {if not in_array($cat.catid, $DISABLED)}
                        <option value="{$cat.catid}"{if $cat.catid eq $ITEM.parentid} selected{/if}>{$cat.xtitle}</option>
                        {/if}
                        {/foreach}
                    </select>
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
                <label for="numlinks" class="col-sm-3 col-form-label text-sm-end">{$LANG->getModule('numlinks')}</label>
                <div class="col-sm-8 col-xxl-6"><input type="number" min="1" max="30" class="form-control w-auto" name="numlinks" id="numlinks" value="{$ITEM.numlinks}"></div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-8 col-xxl-6 offset-sm-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="inhome" id="inhome" value="1"{if $ITEM.inhome} checked{/if}>
                        <label class="form-check-label" for="inhome">{$LANG->getModule('inhome_note')}</label>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 col-form-label text-sm-end pt-0">{$LANG->getModule('groups_view')}</div>
                <div class="col-sm-8 col-xxl-6">
                    {foreach from=$GROUPS_LIST key=key item=name}
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="groups_view[]" value="{$key}" id="gv_{$key}"{if in_array($key, $ITEM.groups_view)} checked{/if}>
                        <label class="form-check-label" for="gv_{$key}">{$name}</label>
                    </div>
                    {/foreach}
                </div>
            </div>
            <div class="row">
                <div class="col-sm-8 offset-sm-3">
                    <input type="hidden" name="save" value="1">
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> {$LANG->getGlobal('save')}</button>
                    {if $ITEM.catid}<a href="{$LINK}cat" class="btn btn-secondary">{$LANG->getModule('cat_add')}</a>{/if}
                </div>
            </div>
        </div>
    </div>
</form>
