<div class="row mb-3">
    <label for="config_style" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_style')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_style" id="config_style"><option value="list"{if $CONFIG.style eq 'list'} selected{/if}>{$LANG->getModule('block_company_list')}</option><option value="inline"{if $CONFIG.style eq 'inline'} selected{/if}>{$LANG->getModule('block_company_inline')}</option></select></div>
</div>
<div class="row mb-3">
    <label for="config_showlabel" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showlabel')}:</label>
    <div class="col-sm-7"><input class="form-check-input mt-2" type="checkbox" name="config_showlabel" id="config_showlabel" value="1"{if $CONFIG.showlabel} checked{/if}></div>
</div>
<div class="row mb-3" role="group" aria-labelledby="config_codes_label">
    <div id="config_codes_label" class="col-sm-4 text-sm-end fw-medium">{$LANG->getModule('block_codes')}:</div>
    <div class="col-sm-7">
        {foreach from=$ROWS key=code item=r}
        <div class="form-check"><input class="form-check-input" type="checkbox" name="config_codes[]" value="{$code}" id="config_code_{$code}"{if in_array($code, $CONFIG.codes)} checked{/if}><label class="form-check-label" for="config_code_{$code}">{$r.title}</label></div>
        {/foreach}
        <div class="form-text">{$LANG->getModule('block_codes_note')}</div>
    </div>
</div>
