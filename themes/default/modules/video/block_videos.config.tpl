<div class="row mb-3"><div class="col-sm-9 offset-sm-3 text-muted small">{$LANG->getModule('block_frame_note')}</div></div>
<div class="row mb-3">
    <label for="config_type" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_type')}:</label>
    <div class="col-sm-9">
        <select name="config_type" id="config_type" class="form-select w-auto mw-100">
            {foreach from=$TYPES item=type}
            <option value="{$type}"{if $CONFIG.type eq $type} selected{/if}>{$LANG->getModule("block_type_`$type`")}</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_group_id" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('groups')}:</label>
    <div class="col-sm-9">
        <select name="config_group_id" id="config_group_id" class="form-select w-auto mw-100">
            <option value="0">--</option>
            {foreach from=$GROUPS item=row}
            <option value="{$row.bid}"{if $CONFIG.group_id|default:0 eq $row.bid} selected{/if}>{$row.title}</option>
            {/foreach}
        </select>
        <div class="form-text">{$LANG->getModule('block_bid_note')}</div>
    </div>
</div>
<div class="row mb-3">
    <label for="config_catid" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('category')}:</label>
    <div class="col-sm-9">
        <select name="config_catid" id="config_catid" class="form-select w-auto mw-100">
            <option value="0">{$LANG->getModule('all_cats')}</option>
            {foreach from=$CATS item=row}
            <option value="{$row.catid}"{if $CONFIG.catid eq $row.catid} selected{/if}>{for $i=1 to $row.lev}&nbsp;&nbsp;&nbsp;{/for}{$row.title}</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-9"><input type="number" min="1" max="50" class="form-control w-auto" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}"></div>
</div>
<div class="row mb-3">
    <label for="config_columns" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_columns')}:</label>
    <div class="col-sm-9">
        <select name="config_columns" id="config_columns" class="form-select w-auto">
            {for $i=1 to 6}
            <option value="{$i}"{if $CONFIG.columns eq $i} selected{/if}>{$i}</option>
            {/for}
        </select>
        <div class="form-text">{$LANG->getModule('block_columns_note')}</div>
    </div>
</div>
