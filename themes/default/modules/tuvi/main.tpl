<div class="tuvi">
    {if $HTML_LASO}{$HTML_LASO}{/if}
    <div class="card mb-3">
        <div class="card-body">
            <h1 class="h4 mb-3">{$LANG->getModule('form_title')}</h1>
            {if $ERROR}
            <div class="alert alert-danger" role="alert">{$ERROR}</div>
            {/if}
            <form method="post" action="{$FORM_ACTION}" id="tuvi-form">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label" for="tv-fullname">{$LANG->getModule('fullname')} <span class="text-body-secondary small">({$LANG->getModule('fullname_note')})</span></label>
                        <input type="text" class="form-control" id="tv-fullname" name="fullname" maxlength="100" value="{$DATA.fullname}" autocomplete="off">
                    </div>
                    <fieldset class="col-md-5">
                        <legend class="form-label fs-6">{$LANG->getModule('gender')}</legend>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="tv-nam" value="1" required{if $DATA.gender eq 1} checked{/if}>
                            <label class="form-check-label" for="tv-nam">{$LANG->getModule('male')}</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="tv-nu" value="-1" required{if $DATA.gender eq -1} checked{/if}>
                            <label class="form-check-label" for="tv-nu">{$LANG->getModule('female')}</label>
                        </div>
                    </fieldset>
                    <fieldset class="col-md-7">
                        <legend class="form-label fs-6">{$LANG->getModule('birthday')}</legend>
                        <div class="tv-3cot">
                            <select class="form-select" name="bday" aria-label="{$LANG->getModule('day')}" required>
                                <option value="">{$LANG->getModule('day')}</option>
                                {for $i=1 to 31}<option value="{$i}"{if $DATA.bday eq $i} selected{/if}>{$i}</option>{/for}
                            </select>
                            <select class="form-select" name="bmonth" aria-label="{$LANG->getModule('month')}" required>
                                <option value="">{$LANG->getModule('month')}</option>
                                {for $i=1 to 12}<option value="{$i}"{if $DATA.bmonth eq $i} selected{/if}>{$i}</option>{/for}
                            </select>
                            <input type="number" class="form-control" name="byear" inputmode="numeric" min="{$NAM_MIN}" max="{$NAM_MAX}" placeholder="{$LANG->getModule('year')}" aria-label="{$LANG->getModule('year')}" value="{if $DATA.byear}{$DATA.byear}{/if}" required>
                        </div>
                    </fieldset>
                    <div class="col-md-5">
                        <label class="form-label" for="tv-lich">{$LANG->getModule('calendar')}</label>
                        <select class="form-select" id="tv-lich" name="is_lunar">
                            <option value="0">{$LANG->getModule('solar')}</option>
                            <option value="1"{if $DATA.is_lunar} selected{/if}>{$LANG->getModule('lunar')}</option>
                        </select>
                        <div class="form-check mt-2" id="tv-nhuan">
                            <input class="form-check-input" type="checkbox" name="is_leap" id="tv-leap" value="1"{if $DATA.is_leap} checked{/if}>
                            <label class="form-check-label" for="tv-leap">{$LANG->getModule('is_leap')}</label>
                        </div>
                    </div>
                    <fieldset class="col-md-7">
                        <legend class="form-label fs-6">{$LANG->getModule('birth_hour')}</legend>
                        <div class="tv-2cot">
                            <select class="form-select" name="bhour" aria-label="{$LANG->getModule('hour')}" required>
                                <option value="">{$LANG->getModule('hour')}</option>
                                {for $i=0 to 23}<option value="{$i}"{if $DATA.bhour eq $i} selected{/if}>{$i} {'giờ'|t:'tuvi'}</option>{/for}
                            </select>
                            <select class="form-select" name="bminute" aria-label="{$LANG->getModule('minute')}">
                                {for $i=0 to 59}<option value="{$i}"{if $DATA.bminute eq $i} selected{/if}>{$i} {'phút'|t:'tuvi'}</option>{/for}
                            </select>
                        </div>
                        <div class="form-text">{$LANG->getModule('hour_note')}</div>
                    </fieldset>
                    <div class="col-md-5">
                        <label class="form-label" for="tv-namxem">{$LANG->getModule('year_view')}</label>
                        <input type="number" class="form-control" id="tv-namxem" name="namxem" inputmode="numeric" min="1900" max="2150" value="{$NAM_XEM}">
                    </div>
                    <div class="col-12" id="tv-muigio">
                        <label class="form-label" for="tv-tz">{$LANG->getModule('timezone')}</label>
                        <select class="form-select" id="tv-tz" name="timezone">
                            {foreach from=[7,8,9] item=tz}<option value="{$tz}"{if $DATA.timezone eq $tz} selected{/if}>{$LANG->getModule("timezone_`$tz`")}</option>{/foreach}
                        </select>
                    </div>
                    {if $smarty.const.NV_IS_USER|default:false}
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="luu" id="tv-luu" value="1">
                            <label class="form-check-label" for="tv-luu">{$LANG->getModule('save_chart')}</label>
                        </div>
                    </div>
                    {/if}
                    <div class="col-12">
                        <input type="hidden" name="checkss" value="{$CHECKSS}">
                        <button type="submit" class="btn btn-primary">{$LANG->getModule('submit')}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {if $SAVED}
    <div class="card">
        <div class="card-body">
            <h2 class="h5 mb-3">{$LANG->getModule('my_charts')}</h2>
            <ul class="list-group list-group-flush">
                {foreach from=$SAVED item=row}
                <li class="list-group-item px-0 d-flex align-items-center gap-2">
                    <div class="flex-grow-1 text-break">
                        <a href="{$row.link}">{if $row.fullname}{$row.fullname}{else}{$LANG->getModule('no_name')}{/if}</a>
                        <div class="small text-body-secondary">{if $row.gender eq 1}{$LANG->getModule('male')}{else}{$LANG->getModule('female')}{/if}, {$row.bhour|string_format:"%02d"}:{$row.bminute|string_format:"%02d"} {$row.bday}/{$row.bmonth}/{$row.byear}{if $row.is_lunar} ({$LANG->getModule('lunar')}{if $row.is_leap}, {$LANG->getModule('is_leap')}{/if}){/if}</div>
                    </div>
                    <form method="post" action="{$FORM_ACTION}" data-tv-confirm="{$LANG->getModule('delete_confirm')}">
                        <input type="hidden" name="xoa" value="{$row.code}">
                        <input type="hidden" name="checkss" value="{$CHECKSS}">
                        <button type="submit" class="btn btn-sm btn-outline-danger">{$LANG->getModule('delete')}</button>
                    </form>
                </li>
                {/foreach}
            </ul>
        </div>
    </div>
    {/if}
</div>
