<div class="row mb-3">
    <label for="config_sort" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_source')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_sort" id="config_sort">
            <option value="featured">{$LANG->getModule('block_featured')}</option>
            <option value="latest"{if $CONFIG.sort eq 'latest'} selected{/if}>{$LANG->getModule('block_latest')}</option>
            <option value="popular"{if $CONFIG.sort eq 'popular'} selected{/if}>{$LANG->getModule('block_popular')}</option>
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_catid" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('category')}:</label>
    <div class="col-sm-5">
        <select class="form-select" name="config_catid" id="config_catid">
            <option value="0">{$LANG->getModule('all_categories')}</option>
            {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $CONFIG.catid} selected{/if}>{str_repeat('— ', $c.lev)}{$c.title}</option>{/foreach}
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_numrow')}:</label>
    <div class="col-sm-5"><input type="number" class="form-control" name="config_numrow" id="config_numrow" value="{$CONFIG.numrow}" min="1" max="20"></div>
</div>
<div class="row mb-3">
    <label for="config_showimage" class="col-sm-3 col-form-label text-sm-end fw-medium">{$LANG->getModule('block_showimage')}:</label>
    <div class="col-sm-5"><input class="form-check-input mt-2" type="checkbox" name="config_showimage" id="config_showimage" value="1"{if $CONFIG.showimage} checked{/if}></div>
</div>
