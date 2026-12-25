<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}" min="1" max="20">
    </div>
</div>
<div class="row mb-3">
    <label for="config_days" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_days')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" name="config_days" id="config_days" value="{$CONFIG.days}" min="1" max="3650">
    </div>
</div>
<div class="row mb-3">
    <label for="config_gid" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('tab_hot_group')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_gid" id="config_gid"><option value="0">—</option>{foreach from=$GROUPS item=g}<option value="{$g.gid}"{if $g.gid eq $CONFIG.gid} selected{/if}>{$g.title}</option>{/foreach}</select>
    </div>
</div>
