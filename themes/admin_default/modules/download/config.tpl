<form method="post" action="{$URL}&amp;op=config" class="card ajax-submit" novalidate>
    <div class="card-body">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="home_view">{$LANG->getModule('home_view')}</label><div class="col-sm-8 col-lg-6">
            <select class="form-select" id="home_view" name="home_view">{foreach from=['list', 'grid', 'cat'] item=v}<option value="{$v}"{if $v eq $DATA.home_view} selected{/if}>{$LANG->getModule("view_`$v`")}</option>{/foreach}</select>
        </div></div>
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="per_page">{$LANG->getModule('per_page')}</label><div class="col-sm-8 col-lg-6"><input type="number" class="form-control" id="per_page" name="per_page" value="{$DATA.per_page}" min="1" max="100"></div></div>
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="home_cat_num">{$LANG->getModule('home_cat_num')}</label><div class="col-sm-8 col-lg-6"><input type="number" class="form-control" id="home_cat_num" name="home_cat_num" value="{$DATA.home_cat_num}" min="1" max="12"></div></div>
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="max_size">{$LANG->getModule('max_size')}</label><div class="col-sm-8 col-lg-6"><input type="number" class="form-control" id="max_size" name="max_size" value="{$DATA.max_size}" min="1" max="10240"></div></div>
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="file_ext">{$LANG->getModule('file_ext')}</label><div class="col-sm-8 col-lg-6"><textarea class="form-control" id="file_ext" name="file_ext" rows="3">{$DATA.file_ext}</textarea><div class="form-text">{$LANG->getModule('file_ext_note')}</div></div></div>
        <div class="row mb-3"><div class="col-sm-8 col-lg-6 offset-sm-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="side_show" name="side_show" value="1"{if $DATA.side_show} checked{/if}><label class="form-check-label" for="side_show">{$LANG->getModule('side_show')}</label></div></div></div>
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="hotline">{$LANG->getModule('hotline')}</label><div class="col-sm-8 col-lg-6"><input type="text" class="form-control" id="hotline" name="hotline" value="{$DATA.hotline}" maxlength="50"></div></div>
        <div class="row mb-3"><label class="col-sm-3 col-form-label text-sm-end" for="support_email">{$LANG->getModule('support_email')}</label><div class="col-sm-8 col-lg-6"><input type="email" class="form-control" id="support_email" name="support_email" value="{$DATA.support_email}" maxlength="100"></div></div>
        <div class="row"><div class="col-sm-8 offset-sm-3"><button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button></div></div>
    </div>
</form>
<div id="dl-actions" data-url="{$URL}&amp;op=config" data-checkss="{$CHECKSS}" class="card mt-3">
    <div class="card-body">
        <h5 class="card-title">{$LANG->getModule('sample_title')}</h5>
        <p class="text-muted">{$LANG->getModule('sample_note')}</p>
        {if $HAS_SAMPLE}
        <button type="button" class="btn btn-outline-danger" data-dl-action="sample_del" data-id="0" data-confirm="{$LANG->getModule('sample_del_confirm')}">{$LANG->getModule('sample_del')}</button>
        {else}
        <button type="button" class="btn btn-success" data-dl-action="sample_add" data-id="0">{$LANG->getModule('sample_add')}</button>
        {/if}
    </div>
</div>
