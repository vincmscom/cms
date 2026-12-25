<div class="row mb-3"><div class="col-sm-9 offset-sm-3 text-muted small">{$LANG->getModule('frame_note')}</div></div>
<div class="row mb-3">
    <label for="config_group_id" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('group_id')}:</label>
    <div class="col-sm-5">
        <select class="form-select" id="config_group_id" name="config_group_id">
            {foreach from=$GROUPS item=group}
            <option value="{$group.bid}"{if $CONFIG.group_id eq $group.bid} selected{/if}>{$group.title}</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('numrow')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" id="config_numrow" name="config_numrow" value="{$CONFIG.numrow}" min="1" max="50">
    </div>
</div>
<div class="row mb-3">
    <label for="config_style" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('style')}:</label>
    <div class="col-sm-5">
        <select class="form-select" id="config_style" name="config_style">
            <option value="list">{$LANG->getModule('style_list')}</option>
            <option value="grid"{if ($CONFIG.style|default:'list') eq 'grid'} selected{/if}>{$LANG->getModule('style_grid')}</option>
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_cols" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('cols')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" id="config_cols" name="config_cols" value="{$CONFIG.cols}" min="1" max="6">
    </div>
</div>
