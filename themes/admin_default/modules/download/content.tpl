<form method="post" action="{$URL}&amp;op=content{if not empty($ID)}&amp;id={$ID}{/if}" class="ajax-submit" novalidate>
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="row g-3">
        <div class="col-lg-8 col-xxl-9">
            <div class="card mb-3"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="title">{$LANG->getModule('title')} <span class="text-danger">(*)</span></label><input type="text" class="form-control" id="title" name="title" value="{$DATA.title}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="alias">{$LANG->getModule('alias')}</label><input type="text" class="form-control" id="alias" name="alias" value="{$DATA.alias}" maxlength="250" placeholder="{$LANG->getModule('alias_auto')}"></div>
                <div class="row g-3 mb-3">
                    <div class="col-md-3"><label class="form-label" for="version">{$LANG->getModule('version')}</label><input type="text" class="form-control" id="version" name="version" value="{$DATA.version}" maxlength="50"></div>
                    <div class="col-md-4"><label class="form-label" for="author">{$LANG->getModule('author')}</label><input type="text" class="form-control" id="author" name="author" value="{$DATA.author}" maxlength="150"></div>
                    <div class="col-md-5"><label class="form-label" for="requirements">{$LANG->getModule('requirements')}</label><input type="text" class="form-control" id="requirements" name="requirements" value="{$DATA.requirements}" maxlength="250"></div>
                </div>
                <div class="mb-3"><label class="form-label" for="language_name">{$LANG->getModule('language')}</label><input type="text" class="form-control" id="language_name" name="language_name" value="{$DATA.language}" maxlength="50"></div>
                <div class="mb-3"><label class="form-label" for="changelog">{$LANG->getModule('changelog')}</label><textarea class="form-control" id="changelog" name="changelog" rows="3">{$DATA.changelog}</textarea><div class="form-text">{$LANG->getModule('changelog_note')}</div></div>
                <div class="mb-3"><label class="form-label" for="hometext">{$LANG->getModule('hometext')}</label><textarea class="form-control" id="hometext" name="hometext" rows="3">{$DATA.hometext}</textarea></div>
                <div><label class="form-label">{$LANG->getModule('bodyhtml')}</label>{$EDITOR}</div>
            </div></div>

            <div class="card" id="dl-files" data-url="{$URL}&amp;op=upload" data-checkss="{$UPLOAD_CHECKSS}" data-chunk="{$CHUNK_SIZE}" data-max="{$MAX_SIZE}" data-ext="{$FILE_EXT}"
                data-error-ext="{$LANG->getModule('error_ext')}" data-error-size="{$LANG->getModule('error_size')}" data-error-upload="{$LANG->getModule('error_upload')}" data-wait="{$LANG->getModule('upload_wait')}" data-done="{$LANG->getModule('upload_done')}" data-replaced="{$LANG->getModule('upload_replaced')}">
                <div class="card-header fw-medium">{$LANG->getModule('files')}</div>
                <div class="card-body">
                    <label class="d-block border border-2 rounded text-center p-4 mb-2" style="border-style:dashed!important;cursor:pointer" id="dl-drop" for="dl-input">
                        <i class="fa-solid fa-cloud-arrow-up fa-2x d-block mb-2"></i>{$LANG->getModule('upload_drop')}
                    </label>
                    <input type="file" class="visually-hidden" id="dl-input" multiple>
                    <input type="file" class="visually-hidden" id="dl-replace">
                    <div class="small text-secondary mb-3">{$LANG->getModule('upload_note')} {$FILE_EXT|replace:',':', '}. {$LANG->getModule('upload_max')} {$MAX_SIZE}</div>
                    <ul class="list-group mb-3" id="dl-list">
                        {foreach from=$FILES item=f}
                        <li class="list-group-item" data-fid="{$f.fid}">
                            <div class="row g-2 align-items-center">
                                <input type="hidden" name="f_fid[]" value="{$f.fid}">
                                <div class="col-md"><input type="text" class="form-control" name="f_title[]" value="{$f.title}" maxlength="250" aria-label="{$LANG->getModule('file_name')}"></div>
                                {if $f.is_link}
                                <div class="col-md"><input type="url" class="form-control" value="{$f.url}" readonly aria-label="{$LANG->getModule('file_url')}"><input type="hidden" name="f_url[]" value=""></div>
                                {else}
                                <input type="hidden" name="f_url[]" value="">
                                {/if}
                                <div class="col-auto small text-secondary"><span class="dl-size">{$f.size_text}</span> · <i class="fa-solid fa-download"></i> {$f.hits}</div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-sm btn-secondary dl-replace"><i class="fa-solid fa-rotate"></i> {$LANG->getModule('replace_file')}</button>
                                    <button type="button" class="btn btn-sm btn-secondary dl-up" aria-label="{$LANG->getModule('move_up')}"><i class="fa-solid fa-arrow-up"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger dl-remove" aria-label="{$LANG->getModule('remove')}"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                                {if $f.missing}<div class="col-12 text-danger small">{$LANG->getModule('file_missing')}</div>{/if}
                            </div>
                        </li>
                        {/foreach}
                    </ul>
                    <button type="button" class="btn btn-secondary" id="dl-add-link"><i class="fa-solid fa-link"></i> {$LANG->getModule('add_link')}</button>
                    <template id="dl-row">
                        <li class="list-group-item">
                            <div class="row g-2 align-items-center">
                                <input type="hidden" name="f_fid[]" value="0">
                                <div class="col-md"><input type="text" class="form-control" name="f_title[]" maxlength="250" placeholder="{$LANG->getModule('file_name')}"></div>
                                <div class="col-md dl-url"><input type="url" class="form-control" name="f_url[]" maxlength="500" placeholder="{$LANG->getModule('file_url')}"></div>
                                <div class="col-auto small text-secondary"><span class="dl-size"></span></div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-sm btn-secondary dl-up" aria-label="{$LANG->getModule('move_up')}"><i class="fa-solid fa-arrow-up"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger dl-remove" aria-label="{$LANG->getModule('remove')}"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                                <div class="col-12 dl-progress d-none">
                                    <div class="progress"><div class="progress-bar" role="progressbar" style="width:0%">0%</div></div>
                                </div>
                                <div class="col-12 dl-error text-danger small d-none"></div>
                            </div>
                        </li>
                    </template>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-xxl-3">
            <div class="card mb-3"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="catid">{$LANG->getModule('category')} <span class="text-danger">(*)</span></label>
                    <select class="form-select" id="catid" name="catid">
                        <option value="0">{$LANG->getModule('choose_category')}</option>
                        {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $DATA.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}
                    </select>
                </div>
                {if not empty($GROUPS)}
                <fieldset class="mb-3"><legend class="form-label fs-6">{$LANG->getModule('groups')}</legend>
                    {foreach from=$GROUPS item=g}
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="groups[]" value="{$g.gid}" id="g{$g.gid}"{if in_array($g.gid, $ROW_GROUPS)} checked{/if}><label class="form-check-label" for="g{$g.gid}">{$g.title}</label></div>
                    {/foreach}
                </fieldset>
                {/if}
                <fieldset class="mb-3"><legend class="form-label fs-6">{$LANG->getModule('who_download')}</legend>
                    <div style="max-height:180px;overflow:auto">
                    {foreach from=$USER_GROUPS key=k item=v}
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="groups_download[]" value="{$k}" id="u{$k}"{if in_array($k, $VIEW_GROUPS)} checked{/if}><label class="form-check-label" for="u{$k}">{$v}</label></div>
                    {/foreach}
                    </div>
                </fieldset>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" name="save_publish" value="1">{$LANG->getModule('publish')}</button>
                    <button type="submit" class="btn btn-secondary" name="save_draft" value="1">{$LANG->getModule('save_draft')}</button>
                </div>
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="image">{$LANG->getModule('image')}</label>
                    <div class="input-group"><input type="text" class="form-control" id="image" name="image" value="{$DATA.image}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="image" data-path="{$UPLOADS}" data-type="image" data-alt="imagealt" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button></div>
                </div>
                <div><label class="form-label" for="imagealt">{$LANG->getModule('imagealt')}</label><input type="text" class="form-control" id="imagealt" name="imagealt" value="{$DATA.imagealt}" maxlength="250"></div>
            </div></div>
            <div class="card"><div class="card-header fw-medium">SEO</div><div class="card-body">
                <div class="mb-3"><label class="form-label" for="description">{$LANG->getModule('seo_description')}</label><textarea class="form-control" id="description" name="description" rows="3" maxlength="300">{$DATA.description}</textarea></div>
                <div><label class="form-label" for="keywords">{$LANG->getModule('keywords')}</label><input type="text" class="form-control" id="keywords" name="keywords" value="{$DATA.keywords}" maxlength="250"></div>
            </div></div>
        </div>
    </div>
</form>
