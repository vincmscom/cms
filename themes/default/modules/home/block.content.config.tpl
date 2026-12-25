<div class="row mb-3">
    <label for="config_catid" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('category')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_catid" id="config_catid">
        {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CONFIG.catid} selected{/if}>{$c.title1}</option>{foreachelse}<option value="0">{$LANG->getModule('need_category')}</option>{/foreach}
    </select></div>
</div>
<div class="row mb-3">
    <label for="config_style" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_style')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_style" id="config_style"><option value="cards"{if $CONFIG.style eq 'cards'} selected{/if}>{$LANG->getModule('block_style_cards')}</option><option value="media"{if $CONFIG.style eq 'media'} selected{/if}>{$LANG->getModule('block_style_media')}</option><option value="logos"{if $CONFIG.style eq 'logos'} selected{/if}>{$LANG->getModule('block_style_logos')}</option></select></div>
</div>
<div class="row mb-3">
    <label for="config_cols" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_cols')}:</label>
    <div class="col-sm-7"><input type="number" class="form-control" name="config_cols" id="config_cols" value="{$CONFIG.cols}" min="1" max="6"></div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-7"><input type="number" class="form-control" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}" min="1" max="50"></div>
</div>
<div class="row mb-3">
    <label for="config_showcat" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showcat')}:</label>
    <div class="col-sm-7"><input class="form-check-input mt-2" type="checkbox" name="config_showcat" id="config_showcat" value="1"{if $CONFIG.showcat} checked{/if}></div>
</div>
<div class="row mb-3">
    <label for="config_bg" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_bg')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_bg" id="config_bg"><option value="none"{if $CONFIG.bg eq 'none'} selected{/if}>{$LANG->getModule('block_bg_none')}</option><option value="light"{if $CONFIG.bg eq 'light'} selected{/if}>{$LANG->getModule('block_bg_light')}</option></select></div>
</div>
