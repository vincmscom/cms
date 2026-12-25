<form method="post" action="{$FORM_ACTION}" class="ajax-submit" novalidate>
    <div class="card">
        <div class="card-header fw-medium fs-5">{$LANG->getModule('setting_home')}</div>
        <div class="card-body pt-4">
            <div class="row mb-3">
                <div class="col-sm-4 col-form-label text-sm-end pt-0">{$LANG->getModule('home_type')}</div>
                <div class="col-sm-8 col-xxl-6">
                    {foreach from=['cat', 'all'] item=type}
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="home_type" value="{$type}" id="home_type_{$type}"{if $DATA.home_type eq $type} checked{/if}>
                        <label class="form-check-label" for="home_type_{$type}">{$LANG->getModule("home_type_`$type`")}</label>
                        <div class="form-text mt-0">{$LANG->getModule("home_type_`$type`_note")}</div>
                    </div>
                    {/foreach}
                </div>
            </div>
            <div class="row">
                <label for="home_group" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('home_group')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <select class="form-select w-auto mw-100" name="home_group" id="home_group">
                        <option value="0">{$LANG->getModule('home_group_none')}</option>
                        {foreach from=$GROUPS key=bid item=title}<option value="{$bid}"{if $bid eq $DATA.home_group} selected{/if}>{$title}</option>{/foreach}
                    </select>
                    <div class="form-text">{$LANG->getModule('home_group_note')}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-header fw-medium fs-5">{$LANG->getModule('setting_view')}</div>
        <div class="card-body pt-4">
            {foreach from=['per_page' => 60, 'per_line' => 4, 'related_num' => 30] key=name item=max}
            <div class="row mb-3">
                <label for="c_{$name}" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule($name)}</label>
                <div class="col-sm-8 col-xxl-6"><input type="number" class="form-control w-auto" name="{$name}" id="c_{$name}" min="{if $name eq 'per_line'}2{elseif $name eq 'per_page'}1{else}0{/if}" max="{$max}" value="{$DATA.$name}"></div>
            </div>
            {/foreach}
            <div class="row mb-3">
                <label for="default_view" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('default_view')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <select class="form-select w-auto" name="default_view" id="default_view">
                        {foreach from=['grid', 'list'] item=view}<option value="{$view}"{if $DATA.default_view eq $view} selected{/if}>{$LANG->getModule("view_`$view`")}</option>{/foreach}
                    </select>
                </div>
            </div>
            {foreach from=['autoplay', 'show_views', 'socialbutton', 'alias_lower'] item=name}
            <div class="row mb-3">
                <div class="col-sm-8 offset-sm-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="{$name}" id="c_{$name}" value="1"{if $DATA.$name} checked{/if}>
                        <label class="form-check-label" for="c_{$name}">{$LANG->getModule($name)}</label>
                    </div>
                </div>
            </div>
            {/foreach}
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-header fw-medium fs-5">{$LANG->getModule('setting_user')}</div>
        <div class="card-body pt-4">
            {foreach from=['show_interact', 'allow_download', 'show_channel'] item=name}
            <div class="row mb-3">
                <div class="col-sm-8 offset-sm-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="{$name}" id="c_{$name}" value="1"{if $DATA.$name} checked{/if}>
                        <label class="form-check-label" for="c_{$name}">{$LANG->getModule($name)}</label>
                    </div>
                </div>
            </div>
            {/foreach}
            <div class="row mb-3">
                <label for="channel_name" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('channel_name')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <input type="text" class="form-control" name="channel_name" id="channel_name" value="{$DATA.channel_name}" maxlength="100">
                    <div class="form-text">{$LANG->getModule('channel_name_note', $NUM_SUB)}</div>
                </div>
            </div>
            <div class="row mb-3">
                <label for="channel_image" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('channel_image')}</label>
                <div class="col-sm-8 col-xxl-6">
                    <div class="input-group">
                        <input type="text" class="form-control" id="channel_image" name="channel_image" value="{$DATA.channel_image}">
                        <button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="channel_image" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-8 offset-sm-4">
                    <input type="hidden" name="save" value="1">
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> {$LANG->getGlobal('save')}</button>
                </div>
            </div>
        </div>
    </div>
</form>
