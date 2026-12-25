<div class="row mb-3">
    <label for="config_catid" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('category')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_catid" id="config_catid">
        {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CONFIG.catid} selected{/if}>{$c.title1}</option>{foreachelse}<option value="0">{$LANG->getModule('need_category')}</option>{/foreach}
    </select></div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-7"><input type="number" class="form-control" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}" min="1" max="50"></div>
</div>
<div class="row mb-3">
    <label for="config_cols" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_left_cols')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_cols" id="config_cols"><option value="1"{if $CONFIG.cols neq 2} selected{/if}>1</option><option value="2"{if $CONFIG.cols eq 2} selected{/if}>2</option></select></div>
</div>
<div class="row mb-3">
    <label for="config_bg" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_bg')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_bg" id="config_bg"><option value="none"{if $CONFIG.bg eq 'none'} selected{/if}>{$LANG->getModule('block_bg_none')}</option><option value="light"{if $CONFIG.bg eq 'light'} selected{/if}>{$LANG->getModule('block_bg_light')}</option></select></div>
</div>
