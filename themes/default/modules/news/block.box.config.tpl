<div class="row mb-3">
    <label for="config_source" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_source')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_source" id="config_source">{foreach from=$SOURCES item=s}<option value="{$s}"{if $s eq $CONFIG.source} selected{/if}>{$LANG->getModule("source_`$s`")}</option>{/foreach}</select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_catid" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('category')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_catid" id="config_catid"><option value="0">—</option>{foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CONFIG.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}</select><div class="form-text">{$LANG->getModule('block_cat_note')}</div>
    </div>
</div>
<div class="row mb-3">
    <label for="config_gid" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_group')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_gid" id="config_gid"><option value="0">—</option>{foreach from=$GROUPS item=g}<option value="{$g.gid}"{if $g.gid eq $CONFIG.gid} selected{/if}>{$g.title}</option>{/foreach}</select><div class="form-text">{$LANG->getModule('block_group_note')}</div>
    </div>
</div>
<div class="row mb-3">
    <label for="config_days" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_days')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" name="config_days" id="config_days" value="{$CONFIG.days}" min="1" max="3650">
    </div>
</div>
<div class="row mb-3">
    <label for="config_style" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('style')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_style" id="config_style">{foreach from=$STYLES item=s}<option value="{$s}"{if $s eq $CONFIG.style} selected{/if}>{$LANG->getModule("box_`$s`")}</option>{/foreach}</select>
    </div>
</div>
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
