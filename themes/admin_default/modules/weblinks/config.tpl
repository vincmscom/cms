<form method="post" action="{$URL}&amp;op=config" class="card ajax-submit" novalidate>
    <div class="card-body" style="max-width:720px">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        {if not $CURL}<div class="alert alert-danger">{$LANG->getModule('no_curl')}</div>{/if}
        <h5>{$LANG->getModule('home_config')}</h5>
        <div class="mb-3"><label class="form-label" for="home_view">{$LANG->getModule('home_view')}</label>
            <select class="form-select" id="home_view" name="home_view">
                <option value="all">{$LANG->getModule('view_all')}</option>
                <option value="cat"{if $DATA.home_view eq 'cat'} selected{/if}>{$LANG->getModule('view_cat')}</option>
            </select>
        </div>
        <div class="mb-3"><label class="form-label" for="home_layout">{$LANG->getModule('home_layout')}</label>
            <select class="form-select" id="home_layout" name="home_layout">
                <option value="list">{$LANG->getModule('layout_list')}</option>
                <option value="grid"{if $DATA.home_layout eq 'grid'} selected{/if}>{$LANG->getModule('layout_grid')}</option>
            </select>
        </div>
        <fieldset class="mb-3"><legend class="form-label fs-6">{$LANG->getModule('home_cats')}</legend>
            {foreach from=$CATS key=cid item=c}
            <div class="form-check"><input class="form-check-input" type="checkbox" name="home_cats[]" value="{$cid}" id="hc{$cid}"{if in_array($cid, $DATA.home_cats)} checked{/if}><label class="form-check-label" for="hc{$cid}">{str_repeat('— ', $c.lev)}{$c.title}</label></div>
            {/foreach}
            <div class="form-text">{$LANG->getModule('home_cats_note')}</div>
        </fieldset>
        <div class="mb-3"><label class="form-label" for="home_cat_num">{$LANG->getModule('home_cat_num')}</label><input type="number" class="form-control" id="home_cat_num" name="home_cat_num" value="{$DATA.home_cat_num}" min="1" max="30"></div>
        <div class="mb-3"><label class="form-label" for="per_page">{$LANG->getModule('per_page')}</label><input type="number" class="form-control" id="per_page" name="per_page" value="{$DATA.per_page}" min="1" max="100"></div>
        <h5 class="mt-4">{$LANG->getModule('report_config')}</h5>
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="report_on" value="1" id="report_on"{if $DATA.report_on} checked{/if}><label class="form-check-label" for="report_on">{$LANG->getModule('report_on')}</label></div>
        <div class="mb-3"><label class="form-label" for="captcha_type">{$LANG->getModule('captcha_type')}</label>
            <select class="form-select" id="captcha_type" name="captcha_type">
                <option value="">{$LANG->getModule('captcha_none')}</option>
                <option value="captcha"{if $DATA.captcha_type eq 'captcha'} selected{/if}>Captcha</option>
                <option value="recaptcha"{if $DATA.captcha_type eq 'recaptcha'} selected{/if}>reCaptcha</option>
                <option value="turnstile"{if $DATA.captcha_type eq 'turnstile'} selected{/if}>Turnstile</option>
            </select>
        </div>
        <div class="mb-3"><label class="form-label" for="report_limit">{$LANG->getModule('report_limit')}</label><input type="number" class="form-control" id="report_limit" name="report_limit" value="{$DATA.report_limit}" min="1" max="100"></div>
        <div class="mb-3"><label class="form-label" for="report_warn">{$LANG->getModule('report_warn')}</label><input type="number" class="form-control" id="report_warn" name="report_warn" value="{$DATA.report_warn}" min="1" max="100"></div>
        <h5 class="mt-4">{$LANG->getModule('check_config')}</h5>
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="check_auto" value="1" id="check_auto"{if $DATA.check_auto} checked{/if}><label class="form-check-label" for="check_auto">{$LANG->getModule('check_auto')}</label></div>
        <div class="mb-3"><label class="form-label" for="check_days">{$LANG->getModule('check_days')}</label><input type="number" class="form-control" id="check_days" name="check_days" value="{$DATA.check_days}" min="1" max="90"></div>
        <div class="mb-3"><label class="form-label" for="cron_url">{$LANG->getModule('cron_url')}</label><input type="text" class="form-control" id="cron_url" value="{$CRON_URL}" readonly><div class="form-text">{$LANG->getModule('cron_note')}</div></div>
        <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
    </div>
</form>
