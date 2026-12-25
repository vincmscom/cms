{function name=info_row}
<div class="card" data-info-row>
    <input type="hidden" name="rows[{$key}][id]" value="{$row.id}">
    <div class="card-body row g-2 align-items-start">
        <div class="col-md-6 col-xl-2"><label class="form-label small" for="info-title-{$key}">{$LANG->getModule('info_title')}</label><input type="text" class="form-control" id="info-title-{$key}" name="rows[{$key}][title]" value="{$row.title}" maxlength="250"></div>
        <div class="col-md-6 col-xl-2"><label class="form-label small" for="info-type-{$key}">{$LANG->getModule('info_type')}</label>
            <select class="form-select" id="info-type-{$key}" name="rows[{$key}][datatype]" data-info-type>
                {foreach from=$TYPES item=t}<option value="{$t}"{if $t eq $row.datatype} selected{/if}>{$LANG->getModule("type_`$t`")}</option>{/foreach}
            </select>
        </div>
        <div class="col-md-6 col-xl-4"><label class="form-label small" for="info-value-{$key}">{$LANG->getModule('info_value')}</label>
            <div class="input-group">
                <input type="text" class="form-control{if $row.datatype eq 'textarea'} d-none{/if}" id="info-value-{$key}" name="rows[{$key}][content]" value="{if $row.datatype neq 'textarea'}{$row.content}{/if}" data-info-input data-home-image>
                <textarea class="form-control{if $row.datatype neq 'textarea'} d-none{/if}" name="rows[{$key}][content_area]" rows="3" aria-label="{$LANG->getModule('info_value')}" data-info-area>{if $row.datatype eq 'textarea'}{$row.content}{/if}</textarea>
                <button type="button" class="btn btn-secondary{if $row.datatype neq 'image'} d-none{/if}" data-info-browse data-toggle="selectfile" data-target="info-value-{$key}" data-path="{$UPLOADS}" data-type="image" title="{$LANG->getGlobal('browse_image')}" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button>
            </div>
            <img class="img-fluid rounded mt-2 d-none" style="max-height:70px" alt="" data-home-preview="info-value-{$key}">
        </div>
        <div class="col-md-6 col-xl-2"><label class="form-label small" for="info-code-{$key}">{$LANG->getModule('info_code')}</label><input type="text" class="form-control" id="info-code-{$key}" name="rows[{$key}][code]" value="{$row.code}" maxlength="45" placeholder="{$LANG->getModule('info_code_auto')}"></div>
        <div class="col-12 col-xl-2 text-end">
            <div class="form-check form-switch d-inline-block mb-2"><input class="form-check-input" type="checkbox" role="switch" name="rows[{$key}][status]" value="1" id="info-status-{$key}"{if $row.status} checked{/if}><label class="form-check-label small" for="info-status-{$key}">{$LANG->getModule('show')}</label></div>
            <div class="text-nowrap">
                <button type="button" class="btn btn-sm btn-secondary" data-info-move="up" title="{$LANG->getModule('move_up')}" aria-label="{$LANG->getModule('move_up')}"><i class="fa-solid fa-arrow-up"></i></button>
                <button type="button" class="btn btn-sm btn-secondary" data-info-move="down" title="{$LANG->getModule('move_down')}" aria-label="{$LANG->getModule('move_down')}"><i class="fa-solid fa-arrow-down"></i></button>
                <button type="button" class="btn btn-sm btn-danger" data-info-delete="{$row.id}" data-confirm="{$LANG->getModule('confirm_delete_row')}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
            </div>
        </div>
    </div>
</div>
{/function}
<p class="mb-1">{$LANG->getModule('info_intro')}</p>
<p class="text-secondary small">{$LANG->getModule('info_code_help')} <code>{literal}{$GCONFIG.home_info.hotline}{/literal}</code></p>
<form method="post" action="{$URL}&amp;op=info" class="ajax-submit" id="home-info" novalidate>
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="vstack gap-2" id="info-rows">
        {foreach from=$ITEMS key=i item=r}{info_row key=$i row=$r}{/foreach}
    </div>
    <div class="d-flex gap-2 mt-3">
        <button type="button" class="btn btn-secondary" id="info-add"><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_row')}</button>
        <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
    </div>
</form>
<template id="info-template">{info_row key='__KEY__' row=$NEW_ROW}</template>
