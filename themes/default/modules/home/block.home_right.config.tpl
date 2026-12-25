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
