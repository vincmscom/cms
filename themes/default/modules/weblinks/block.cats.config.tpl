<div class="row mb-3">
    <label for="config_showcount" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showcount')}:</label>
    <div class="col-sm-5"><input class="form-check-input mt-2" type="checkbox" name="config_showcount" id="config_showcount" value="1"{if $CONFIG.showcount} checked{/if}></div>
</div>
<div class="row mb-3">
    <label for="config_showsub" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showsub')}:</label>
    <div class="col-sm-5"><input class="form-check-input mt-2" type="checkbox" name="config_showsub" id="config_showsub" value="1"{if $CONFIG.showsub} checked{/if}></div>
</div>
