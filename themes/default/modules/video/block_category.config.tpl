<div class="row mb-3"><div class="col-sm-9 offset-sm-3 text-muted small">{$LANG->getModule('block_frame_note')}</div></div>
<div class="row mb-3">
    <div class="col-sm-9 offset-sm-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="config_show_num" id="config_show_num" value="1"{if $CONFIG.show_num|default:1} checked{/if}>
            <label class="form-check-label" for="config_show_num">{$LANG->getModule('block_show_num')}</label>
        </div>
    </div>
</div>
