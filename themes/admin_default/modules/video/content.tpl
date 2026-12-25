<script src="{$smarty.const.ASSETS_STATIC_URL}/js/flatpickr/flatpickr.min.js"></script>
<script src="{$smarty.const.ASSETS_STATIC_URL}/js/language/flatpickr-{$smarty.const.NV_LANG_INTERFACE}.js"></script>
{assign var="isUpload" value=($DATA.source eq 'upload')}
<form id="nvv-content" method="post" action="{$FORM_ACTION}" class="ajax-submit" novalidate data-checkss="{$CHECKSS}" data-id="{$DATA.id}">
    <div class="row g-3">
        <div class="col-lg-8 col-xxl-9">
            <div class="card mb-3">
                <div class="card-header fw-medium fs-5">{$LANG->getModule('source')}</div>
                <div class="card-body">
                    <div class="btn-group mb-3" role="group">
                        <input type="radio" class="btn-check" name="source_type" id="src_upload" value="upload"{if $isUpload} checked{/if}>
                        <label class="btn btn-outline-primary" for="src_upload"><i class="fa-solid fa-upload"></i> {$LANG->getModule('source_upload')}</label>
                        <input type="radio" class="btn-check" name="source_type" id="src_link" value="link"{if not $isUpload} checked{/if}>
                        <label class="btn btn-outline-primary" for="src_link"><i class="fa-solid fa-link"></i> YouTube, TikTok, Facebook</label>
                    </div>
                    <div data-source="upload"{if not $isUpload} class="d-none"{/if}>
                        <div class="position-relative">
                            <div class="input-group">
                                <input type="text" class="form-control" name="filepath" id="filepath" value="{$DATA.filepath}" aria-label="{$LANG->getModule('source_upload')}">
                                <button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="filepath" data-path="{$UPLOAD_DIR}" data-currentpath="{$UPLOAD_DIR}/files" data-type="file"><i class="fa-solid fa-folder-open"></i> {$LANG->getModule('choose_file')}</button>
                            </div>
                            <div class="invalid-tooltip"></div>
                        </div>
                        <div class="form-text">{$LANG->getModule('source_upload_note', $FILE_TYPES)}</div>
                        <div id="nvv-preview" class="d-none mt-3">
                            <video controls playsinline preload="auto" class="rounded bg-black mw-100" style="max-height: 320px;"></video>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-secondary" data-toggle="nvv-capture" data-done="{$LANG->getModule('captured')}"><i class="fa-solid fa-camera"></i> {$LANG->getModule('capture')}</button>
                                <span class="form-text ms-2">{$LANG->getModule('capture_note')}</span>
                            </div>
                        </div>
                    </div>
                    <div data-source="link"{if $isUpload} class="d-none"{/if}>
                        <div class="position-relative">
                            <div class="input-group">
                                <input type="text" class="form-control" name="source_url" id="source_url" value="{$DATA.source_url}" placeholder="https://" aria-label="{$LANG->getModule('source_url')}">
                                <button type="button" class="btn btn-secondary" data-toggle="nvv-fetch"><i class="fa-solid fa-wand-magic-sparkles"></i> {$LANG->getModule('fetch')}</button>
                            </div>
                            <div class="invalid-tooltip"></div>
                        </div>
                        <div class="form-text" id="nvv-fetch-note">{$LANG->getModule('source_url_note')}</div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="idtitle" class="form-label">{$LANG->getModule('title')} <span class="text-danger">(*)</span></label>
                        <div class="position-relative">
                            <input type="text" class="form-control" id="idtitle" name="title" value="{$DATA.title}" maxlength="250">
                            <div class="invalid-tooltip"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="idalias" class="form-label">{$LANG->getModule('alias')}</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="idalias" name="alias" value="{$DATA.alias}" maxlength="250">
                            <button type="button" class="btn btn-secondary" data-toggle="nvv-alias" data-type="rows" aria-label="{$LANG->getModule('alias')}"><i class="fa-solid fa-rotate"></i></button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">{$LANG->getModule('image')}</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="image" name="image" value="{$DATA.image}">
                            <button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="image" data-path="{$UPLOAD_DIR}" data-type="image"><i class="fa-solid fa-file-image"></i> {$LANG->getGlobal('browse_image')}</button>
                        </div>
                        <div class="form-text">{$LANG->getModule('image_note')}</div>
                        <img id="nvv-image" src="{$DATA.image}" alt="" class="rounded mt-2{if not $DATA.image} d-none{/if}" style="max-height: 140px; max-width: 100%;">
                        <input type="hidden" name="frame_data" value="">
                    </div>
                    <div class="mb-3">
                        <label for="hometext" class="form-label">{$LANG->getModule('hometext')}</label>
                        <textarea class="form-control" id="hometext" name="hometext" rows="4">{$DATA.hometext}</textarea>
                    </div>
                    <div>
                        <label class="form-label">{$LANG->getModule('bodyhtml')}</label>
                        {$DATA.bodyhtml}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-xxl-3">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="catid" class="form-label">{$LANG->getModule('category')} <span class="text-danger">(*)</span></label>
                        <div class="position-relative">
                            <select class="form-select" name="catid" id="catid">
                                {foreach from=$CATS key=catid item=cat}
                                <option value="{$catid}"{if $catid eq $DATA.catid} selected{/if}>{$cat.xtitle}</option>
                                {/foreach}
                            </select>
                            <div class="invalid-tooltip"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="ratio" class="form-label">{$LANG->getModule('ratio')}</label>
                        <select class="form-select" name="ratio" id="ratio">
                            {foreach from=$RATIOS item=ratio}
                            <option value="{$ratio}"{if $ratio eq $DATA.ratio} selected{/if}>{$LANG->getModule("ratio_`$ratio`")}</option>
                            {/foreach}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="duration" class="form-label">{$LANG->getModule('duration')}</label>
                        <input type="number" min="0" class="form-control" name="duration" id="duration" value="{$DATA.duration}">
                    </div>
                    <div class="mb-3">
                        <label for="publtime" class="form-label">{$LANG->getModule('publtime')}</label>
                        <input type="text" class="form-control" name="publtime" id="publtime" value="{$DATA.publtime}" autocomplete="off">
                        <div class="form-text">{$LANG->getModule('publtime_note')}</div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="status" id="status" value="1"{if $DATA.status} checked{/if}>
                        <label class="form-check-label" for="status">{$LANG->getModule('active')}</label>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header fw-medium fs-5">{$LANG->getModule('groups')}</div>
                <div class="card-body">
                    {foreach from=$GROUPS key=bid item=group}
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="groups[]" value="{$bid}" id="group_{$bid}"{if in_array($bid, $GROUPS_CHECKED)} checked{/if}>
                        <label class="form-check-label" for="group_{$bid}">{$group.title}</label>
                    </div>
                    {foreachelse}
                    <span class="text-muted">{$LANG->getModule('no_group')}</span>
                    {/foreach}
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header fw-medium fs-5">{$LANG->getModule('keywords')}</div>
                <div class="card-body"><input type="text" class="form-control" name="keywords" value="{$DATA.keywords}" maxlength="250" aria-label="{$LANG->getModule('keywords')}"></div>
            </div>
            <div class="card">
                <div class="card-header fw-medium fs-5">{$LANG->getModule('allowed_comm')}</div>
                <div class="card-body">
                    {foreach from=$GROUPS_LIST key=key item=name}
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" name="allowed_comm[]" value="{$key}" id="comm_{$key}"{if in_array($key, $DATA.allowed_comm)} checked{/if}>
                        <label class="form-check-label" for="comm_{$key}">{$name}</label>
                    </div>
                    {/foreach}
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="save" value="1">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="text-center mt-3"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> {$LANG->getModule('save_video')}</button></div>
</form>
