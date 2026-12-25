<form method="post" action="{$URL}&amp;op=config" class="card ajax-submit" novalidate id="news-config" data-url="{$URL}&amp;op=config" data-checkss="{$CHECKSS}">
    <div class="card-body" style="max-width:720px">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        {if not $CURL}<div class="alert alert-danger">{$LANG->getModule('no_curl')}</div>{/if}
        <h5>{$LANG->getModule('home_config')}</h5>
        <div class="mb-3"><label class="form-label" for="home_view">{$LANG->getModule('home_view')}</label>
            <select class="form-select" id="home_view" name="home_view">
                <option value="list"{if $DATA.home_view eq 'list'} selected{/if}>{$LANG->getModule('view_list')}</option>
                <option value="grid"{if $DATA.home_view eq 'grid'} selected{/if}>{$LANG->getModule('view_grid')}</option>
                <option value="cat"{if $DATA.home_view eq 'cat'} selected{/if}>{$LANG->getModule('view_cat')}</option>
            </select>
        </div>
        <div class="mb-3"><label class="form-label" for="home_cat_num">{$LANG->getModule('home_cat_num')}</label><input type="number" class="form-control" id="home_cat_num" name="home_cat_num" value="{$DATA.home_cat_num}" min="1" max="12"><div class="form-text">{$LANG->getModule('home_cat_num_note')}</div></div>
        <div class="mb-3"><label class="form-label" for="per_page">{$LANG->getModule('per_page')}</label><input type="number" class="form-control" id="per_page" name="per_page" value="{$DATA.per_page}" min="1" max="100"></div>
        <h5 class="mt-4">{$LANG->getModule('ai_title')}</h5>
        <div class="mb-3">
            <label class="form-label" for="ai_key">{$LANG->getModule('ai_key')}</label>
            <input type="password" class="form-control" id="ai_key" name="ai_key" autocomplete="new-password" placeholder="{if $DATA.has_key}{$LANG->getModule('ai_key_saved')}{/if}">
            <div class="form-text">{$LANG->getModule('ai_key_note')}</div>
            {if $DATA.has_key}<div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="delete_key" value="1" id="delete_key"><label class="form-check-label" for="delete_key">{$LANG->getModule('ai_key_delete')}</label></div>{/if}
        </div>
        <div class="mb-3">
            <label class="form-label" for="ai_model">{$LANG->getModule('ai_model')}</label>
            <div class="input-group"><input class="form-control" id="ai_model" name="ai_model" value="{$DATA.ai_model}" list="ai-models" maxlength="80"><button type="button" class="btn btn-secondary" id="ai-load-models"{if not $DATA.has_key} disabled{/if}>{$LANG->getModule('ai_load_models')}</button></div>
            <datalist id="ai-models"></datalist>
            <div class="form-text" id="ai-models-note">{$LANG->getModule('ai_model_note')}</div>
        </div>
        <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
    </div>
</form>
