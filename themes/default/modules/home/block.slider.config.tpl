<div class="row mb-3">
    <label for="config_catid" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('category')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_catid" id="config_catid">
        {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CONFIG.catid} selected{/if}>{$c.title1}</option>{foreachelse}<option value="0">{$LANG->getModule('need_category')}</option>{/foreach}
    </select></div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-7"><input type="number" class="form-control" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}" min="1" max="30"></div>
</div>
<div class="row mb-3">
    <label for="config_interval" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_interval')}:</label>
    <div class="col-sm-7"><input type="number" class="form-control" name="config_interval" id="config_interval" value="{$CONFIG.interval}" min="0" max="60"><div class="form-text">{$LANG->getModule('block_interval_note')}</div></div>
</div>
<div class="row mb-3">
    <label for="config_imgmode" class="col-sm-4 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_imgmode')}:</label>
    <div class="col-sm-7"><select class="form-select" name="config_imgmode" id="config_imgmode"><option value="cover"{if $CONFIG.imgmode eq 'cover'} selected{/if}>{$LANG->getModule('block_imgmode_cover')}</option><option value="full"{if $CONFIG.imgmode eq 'full'} selected{/if}>{$LANG->getModule('block_imgmode_full')}</option></select></div>
</div>
