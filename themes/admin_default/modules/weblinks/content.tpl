<form method="post" action="{$URL}&amp;op=content{if not empty($ID)}&amp;id={$ID}{/if}" class="ajax-submit" novalidate id="wl-content" data-checkss="{$CHECKSS}">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="row g-3">
        <div class="col-lg-8 col-xxl-9">
            <div class="card"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="url">{$LANG->getModule('url')} <span class="text-danger">(*)</span></label>
                    <div class="input-group"><input type="url" class="form-control" id="url" name="url" value="{$DATA.url}" maxlength="700" placeholder="https://"><button type="button" class="btn btn-secondary" id="wl-fetch"><i class="fa-solid fa-wand-magic-sparkles"></i> {$LANG->getModule('fetch')}</button></div>
                    <div class="form-text">{$LANG->getModule('fetch_note')}</div>
                </div>
                <div class="mb-3"><label class="form-label" for="title">{$LANG->getModule('title')} <span class="text-danger">(*)</span></label><input type="text" class="form-control" id="title" name="title" value="{$DATA.title}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="alias">{$LANG->getModule('alias')}</label><input type="text" class="form-control" id="alias" name="alias" value="{$DATA.alias}" maxlength="180" placeholder="{$LANG->getModule('alias_auto')}"></div>
                <div class="mb-3"><label class="form-label" for="hometext">{$LANG->getModule('hometext')}</label><textarea class="form-control" id="hometext" name="hometext" rows="3">{$DATA.hometext}</textarea></div>
                <div><label class="form-label">{$LANG->getModule('bodyhtml')}</label>{$EDITOR}</div>
            </div></div>
        </div>
        <div class="col-lg-4 col-xxl-3">
            <div class="card mb-3"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="catid">{$LANG->getModule('category')} <span class="text-danger">(*)</span></label>
                    <select class="form-select" id="catid" name="catid">
                        <option value="0">{$LANG->getModule('choose_category')}</option>
                        {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $DATA.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}
                    </select>
                </div>
                <div class="mb-3"><label class="form-label" for="rel">{$LANG->getModule('rel')}</label>
                    <select class="form-select" id="rel" name="rel">
                        <option value="nofollow">{$LANG->getModule('rel_nofollow')}</option>
                        <option value="sponsored"{if $DATA.rel eq 'sponsored'} selected{/if}>{$LANG->getModule('rel_sponsored')}</option>
                        <option value="follow"{if $DATA.rel eq 'follow'} selected{/if}>{$LANG->getModule('rel_follow')}</option>
                    </select>
                </div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="status"{if $DATA.status} checked{/if}><label class="form-check-label" for="status">{$LANG->getModule('show')}</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="featured" value="1" id="featured"{if $DATA.featured} checked{/if}><label class="form-check-label" for="featured">{$LANG->getModule('featured')}</label></div>
                <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <label class="form-label" for="image">{$LANG->getModule('image')}</label>
                <div class="input-group"><input type="text" class="form-control" id="image" name="image" value="{$DATA.image}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="image" data-path="{$UPLOADS}" data-type="image" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button></div>
            </div></div>
            <div class="card"><div class="card-header fw-medium">SEO</div><div class="card-body">
                <div class="mb-3"><label class="form-label" for="description">{$LANG->getModule('seo_description')}</label><textarea class="form-control" id="description" name="description" rows="3" maxlength="300">{$DATA.description}</textarea></div>
                <div><label class="form-label" for="keywords">{$LANG->getModule('keywords')}</label><input type="text" class="form-control" id="keywords" name="keywords" value="{$DATA.keywords}" maxlength="250"></div>
            </div></div>
        </div>
    </div>
</form>
