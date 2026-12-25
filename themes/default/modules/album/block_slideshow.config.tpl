<div class="row mb-3"><div class="col-sm-9 offset-sm-3 text-muted small">{$LANG->getModule('frame_note')}</div></div>
<div class="row mb-3">
    <label for="config_album_id" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('album_id')}:</label>
    <div class="col-sm-5">
        <select class="form-select" id="config_album_id" name="config_album_id">
            <option value="0">{$LANG->getModule('album_newest')}</option>
            {foreach from=$ALBUMS item=album}
            <option value="{$album.id}"{if $CONFIG.album_id eq $album.id} selected{/if}>{$album.title} ({$album.num_images} {$LANG->getModule('images')})</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_numrow" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('numrow')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" id="config_numrow" name="config_numrow" value="{$CONFIG.numrow}" min="1" max="100">
    </div>
</div>
<div class="row mb-3">
    <label for="config_time" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('time')}:</label>
    <div class="col-sm-5">
        <input type="number" class="form-control" id="config_time" name="config_time" value="{$CONFIG.time}" min="1" max="60">
    </div>
</div>
<div class="row mb-3">
    <label for="config_effect" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('effect')}:</label>
    <div class="col-sm-5">
        <select class="form-select" id="config_effect" name="config_effect">
            <option value="slide"{if $CONFIG.effect eq 'slide'} selected{/if}>{$LANG->getModule('effect_slide')}</option>
            <option value="fade"{if $CONFIG.effect eq 'fade'} selected{/if}>{$LANG->getModule('effect_fade')}</option>
        </select>
    </div>
</div>
<div class="row mb-3">
    <label for="config_ratio" class="col-sm-3 col-form-label text-sm-end text-truncate fw-medium">{$LANG->getModule('ratio')}:</label>
    <div class="col-sm-5">
        <select class="form-select" id="config_ratio" name="config_ratio">
            <option value="16-9"{if $CONFIG.ratio eq '16-9'} selected{/if}>16:9</option>
            <option value="4-3"{if $CONFIG.ratio eq '4-3'} selected{/if}>4:3</option>
            <option value="1-1"{if $CONFIG.ratio eq '1-1'} selected{/if}>1:1</option>
            <option value="21-9"{if $CONFIG.ratio eq '21-9'} selected{/if}>21:9</option>
        </select>
    </div>
</div>
<div class="row mb-3">
    <div class="col-sm-5 offset-sm-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="config_show_title" name="config_show_title" value="1"{if not empty($CONFIG.show_title)} checked{/if}>
            <label class="form-check-label" for="config_show_title">{$LANG->getModule('show_title')}</label>
        </div>
    </div>
</div>
<div class="row mb-3">
    <div class="col-sm-5 offset-sm-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="config_thumbs" name="config_thumbs" value="1"{if not empty($CONFIG.thumbs)} checked{/if}>
            <label class="form-check-label" for="config_thumbs">{$LANG->getModule('thumbs')}</label>
        </div>
    </div>
</div>
