<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}" min="1" max="20">
    </div>
</div>
<div class="row mb-3">
    <label for="config_showimage" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showimage')}:</label>
    <div class="col-sm-5">
        <input class="form-check-input mt-2" type="checkbox" name="config_showimage" id="config_showimage" value="1"{if $CONFIG.showimage} checked{/if}>
    </div>
</div>
<div class="row mb-3">
    <label for="config_gid" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_group')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_gid" id="config_gid">
            {foreach from=$GROUPS item=g}<option value="{$g.gid}"{if $g.gid eq $CONFIG.gid} selected{/if}>{$g.title}</option>{/foreach}
        </select>
    </div>
</div>
