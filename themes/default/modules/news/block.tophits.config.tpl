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
    <label for="config_days" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_days')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" name="config_days" id="config_days" value="{$CONFIG.days}" min="1" max="3650">
    </div>
</div>
