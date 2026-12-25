{if $CAN_AI}
<details class="card mb-3" id="news-ai" data-url="{$URL}&amp;op=ai" data-checkss="{$AI_CHECKSS}" data-editor="{$EDITOR_ID}" data-confirm="{$LANG->getModule('ai_overwrite')}"{if empty($ID)} open{/if}>
    <summary class="card-header fw-medium" style="cursor:pointer"><i class="fa-solid fa-wand-magic-sparkles"></i> {$LANG->getModule('ai_title')}</summary>
    <div class="card-body">
        {if not $AI_READY}
        <div class="alert alert-warning mb-0">{$LANG->getModule('ai_no_key')} <a href="{$URL}&amp;op=config">{$LANG->getModule('config')}</a></div>
        {else}
        <div class="row g-3">
            <div class="col-12"><label class="form-label" for="ai-topic">{$LANG->getModule('ai_topic')}</label><input type="text" class="form-control" id="ai-topic" maxlength="500"></div>
            <div class="col-md-6"><label class="form-label" for="ai-keywords">{$LANG->getModule('keywords')}</label><input type="text" class="form-control" id="ai-keywords" maxlength="250"></div>
            <div class="col-md-4"><label class="form-label" for="ai-tone">{$LANG->getModule('ai_tone')}</label><input type="text" class="form-control" id="ai-tone" value="{$LANG->getModule('ai_tone_default')}" maxlength="100"></div>
            <div class="col-md-2"><label class="form-label" for="ai-words">{$LANG->getModule('ai_words')}</label><input type="number" class="form-control" id="ai-words" value="600" min="150" max="2000" step="50"></div>
            <div class="col-12"><label class="form-label" for="ai-source">{$LANG->getModule('ai_source')}</label><textarea class="form-control" id="ai-source" rows="4"></textarea></div>
            <div class="col-12 d-flex flex-wrap align-items-center gap-3">
                <button type="button" class="btn btn-primary" id="ai-run"><i class="fa-solid fa-wand-magic-sparkles"></i> {$LANG->getModule('ai_run')}</button>
                <span class="text-secondary small">{$LANG->getModule('ai_note')}</span>
            </div>
        </div>
        {/if}
    </div>
</details>
{/if}
<form method="post" action="{$URL}&amp;op=content{if not empty($ID)}&amp;id={$ID}{/if}" class="ajax-submit" novalidate>
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="row g-3">
        <div class="col-lg-8 col-xxl-9">
            <div class="card"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="title">{$LANG->getModule('title')} <span class="text-danger">(*)</span></label><input type="text" class="form-control" id="title" name="title" value="{$DATA.title}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="alias">{$LANG->getModule('alias')}</label><input type="text" class="form-control" id="alias" name="alias" value="{$DATA.alias}" maxlength="250" placeholder="{$LANG->getModule('alias_auto')}"></div>
                <div class="mb-3"><label class="form-label" for="hometext">{$LANG->getModule('hometext')}</label><textarea class="form-control" id="hometext" name="hometext" rows="3">{$DATA.hometext}</textarea></div>
                <div><label class="form-label">{$LANG->getModule('bodyhtml')} <span class="text-danger">(*)</span></label>{$EDITOR}</div>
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
                {if not empty($GROUPS)}
                <fieldset class="mb-3"><legend class="form-label fs-6">{$LANG->getModule('groups')}</legend>
                    {foreach from=$GROUPS item=g}
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="groups[]" value="{$g.gid}" id="g{$g.gid}"{if in_array($g.gid, $ROW_GROUPS)} checked{/if}><label class="form-check-label" for="g{$g.gid}">{$g.title}</label></div>
                    {/foreach}
                </fieldset>
                {/if}
                <div class="mb-3"><label class="form-label" for="publtime">{$LANG->getModule('publtime')}</label><input type="datetime-local" class="form-control" id="publtime" name="publtime" value="{$DATA.publtime}"><div class="form-text">{$LANG->getModule('publtime_note')}</div></div>
                <div class="d-flex gap-2 vin-publish">
                    <button type="submit" class="btn btn-primary" name="save_publish" value="1">{$LANG->getModule('publish')}</button>
                    <button type="submit" class="btn btn-secondary" name="save_draft" value="1" id="save-draft">{$LANG->getModule('save_draft')}</button>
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
