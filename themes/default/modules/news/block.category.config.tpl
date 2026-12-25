<div class="row mb-3">
    <label for="config_title_length" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_title_length')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" name="config_title_length" id="config_title_length" value="{$CONFIG.title_length}" min="0" max="250">
    </div>
</div>
<div class="row mb-3">
    <label for="config_showcount" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showcount')}:</label>
    <div class="col-sm-5">
        <input class="form-check-input mt-2" type="checkbox" name="config_showcount" id="config_showcount" value="1"{if $CONFIG.showcount} checked{/if}>
    </div>
</div>
