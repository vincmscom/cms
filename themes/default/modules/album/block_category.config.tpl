<div class="row mb-3"><div class="col-sm-9 offset-sm-3 text-muted small">{$LANG->getModule('frame_note')}</div></div>
<div class="row mb-3">
    <label for="config_catid" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('catid')}:</label>
    <div class="col-sm-5">
        <select class="form-select" id="config_catid" name="config_catid">
            <option value="0">{$LANG->getModule('cat_all')}</option>
            {foreach from=$CATS item=cat}
            <option value="{$cat.catid}"{if $CONFIG.catid eq $cat.catid} selected{/if}>{for $i=1 to $cat.lev}&nbsp;&nbsp;&nbsp;&nbsp;{/for}{$cat.title}</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('numrow')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" id="config_numrow" name="config_numrow" value="{$CONFIG.numrow|default:0}" min="0" max="100">
    </div>
</div>
<div class="row mb-3">
    <div class="col-sm-5 offset-sm-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="config_show_num" name="config_show_num" value="1"{if not empty($CONFIG.show_num)} checked{/if}>
            <label class="form-check-label" for="config_show_num">{$LANG->getModule('show_num')}</label>
        </div>
    </div>
</div>
