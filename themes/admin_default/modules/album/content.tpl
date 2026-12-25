{if empty($CATS)}
<div class="alert alert-warning">{$LANG->getModule('no_cat')} <a class="alert-link" href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}=cat">{$LANG->getModule('cat_add')}</a></div>
{else}
<script src="{$smarty.const.ASSETS_STATIC_URL}/js/jquery-ui/jquery-ui.min.js"></script>
<form id="album-form" method="post" action="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}" class="ajax-submit" novalidate
    data-upload-url="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}=upload" data-max-size="{$MAX_SIZE}" data-quality="{$QUALITY}" data-max-bytes="{$MAX_BYTES}"
    data-confirm="{$LANG->getModule('confirm_delete_image')}" data-wait="{$LANG->getModule('upload_wait')}" data-done="{$LANG->getModule('upload_done')}" data-error-type="{$LANG->getModule('error_type')}" data-error-bytes="{$LANG->getModule('error_max_bytes')}" data-error-network="{$LANG->getModule('error_network')}">
    <div class="row g-3">
        <div class="col-lg-8 col-xxl-9">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="album_title" class="form-label">{$LANG->getModule('album_title')} <span class="text-danger">(*)</span></label>
                        <input type="text" class="form-control required" id="album_title" name="title" value="{$DATA.title}" maxlength="250">
                        <div class="invalid-feedback">{$LANG->getModule('error_title')}</div>
                    </div>
                    <div class="mb-3">
                        <label for="album_alias" class="form-label">{$LANG->getModule('alias')}</label>
                        {include file='alias_field.tpl' ALIAS_TYPE='album' ALIAS_ID=$DATA.id}
                    </div>
                    <div class="mb-3">
                        <label for="album_catid" class="form-label">{$LANG->getModule('cat')} <span class="text-danger">(*)</span></label>
                        <select class="form-select" id="album_catid" name="catid">
                            {foreach from=$CATS item=cat}
                            <option value="{$cat.catid}"{if $DATA.catid eq $cat.catid} selected{/if}>{$cat.xtitle}</option>
                            {/foreach}
                        </select>
                    </div>
                    <div>
                        <label for="album_description" class="form-label">{$LANG->getModule('description')}</label>
                        <textarea class="form-control" id="album_description" name="description" rows="3">{$DATA.description}</textarea>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header fs-5 fw-medium">{$LANG->getModule('images')} (<span id="album-count">{count($IMAGES)}</span>)</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="album_section" class="form-label">{$LANG->getModule('image_section_new')}</label>
                        <input type="text" class="form-control" id="album_section" maxlength="100" list="album-sections">
                        <div class="form-text">{$LANG->getModule('image_section_note')}</div>
                        <datalist id="album-sections">{foreach from=$SECTIONS item=section}<option value="{$section}"></option>{/foreach}</datalist>
                    </div>
                    <label class="nva-drop" id="album-drop">
                        <input type="file" id="album-files" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                        <i class="fa-solid fa-cloud-arrow-up fa-2x" aria-hidden="true"></i>
                        <strong>{$LANG->getModule('drop_here')}</strong>
                        <span>{$LANG->getModule('drop_note')}</span>
                    </label>
                    <div id="album-progress" class="mt-3 d-none">
                        <div class="progress"><div class="progress-bar" style="width: 0"></div></div>
                        <div class="mt-1 small" role="status"></div>
                    </div>
                    <ul id="album-errors" class="text-danger small mt-2 mb-0"></ul>
                    <ul class="nva-items" id="album-images">
                        {foreach from=$IMAGES item=image}
                        {include file='content_image.tpl'}
                        {/foreach}
                    </ul>
                    <p class="text-muted small mb-0">{$LANG->getModule('images_note')}</p>
                    <template id="album-image-tpl">{include file='content_image.tpl' image=['id' => '', 'thumb' => 'data:,', 'title' => '', 'section' => '', 'description' => '']}</template>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-xxl-3">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="album_status" name="status" value="1"{if $DATA.status} checked{/if}>
                        <label class="form-check-label" for="album_status">{$LANG->getModule('status')}</label>
                    </div>
                    <div class="mb-3">
                        <label for="album_display" class="form-label">{$LANG->getModule('display')}</label>
                        <select class="form-select" id="album_display" name="display">
                            <option value="">{$LANG->getModule('display_default')}</option>
                            <option value="grid"{if $DATA.display eq 'grid'} selected{/if}>{$LANG->getModule('display_grid')}</option>
                            <option value="slideshow"{if $DATA.display eq 'slideshow'} selected{/if}>{$LANG->getModule('display_slideshow')}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="album_author" class="form-label">{$LANG->getModule('author')}</label>
                        <input type="text" class="form-control" id="album_author" name="author" value="{$DATA.author}" maxlength="150">
                    </div>
                    <div class="mb-3">
                        <label for="album_audio" class="form-label">{$LANG->getModule('audio')}</label>
                        <input type="text" class="form-control" id="album_audio" name="audio" value="{$DATA.audio}" maxlength="255" placeholder="/uploads/album/nhac-nen.mp3">
                        <div class="form-text">{$LANG->getModule('audio_note')}</div>
                    </div>
                    <div>
                        <label for="album_keywords" class="form-label">{$LANG->getModule('keywords')}</label>
                        <input type="text" class="form-control" id="album_keywords" name="keywords" value="{$DATA.keywords}" maxlength="250">
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header fs-5 fw-medium">{$LANG->getModule('groups')}</div>
                <div class="card-body">
                    {foreach from=$GROUPS item=group}
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" id="album_group_{$group.bid}" name="groups[]" value="{$group.bid}"{if in_array($group.bid, $ROW_GROUPS)} checked{/if}>
                        <label class="form-check-label" for="album_group_{$group.bid}">{$group.title}</label>
                    </div>
                    {foreachelse}
                    <a href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}=groups">{$LANG->getModule('group_add')}</a>
                    {/foreach}
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="id" value="{$DATA.id}">
    <input type="hidden" name="image_ids" value="">
    <input type="hidden" name="cover_id" value="{$DATA.cover_id}">
    <input type="hidden" name="save" value="1">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="text-center"><button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button></div>
</form>
{/if}
