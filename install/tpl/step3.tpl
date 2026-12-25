<div class="alert alert-info">{$LANG->getModule('ui_read_license')}</div>
<div id="license" class="install-license">
    {$CONTENT_LICENSE}
</div>
<label class="vi-agree">
    <input class="form-check-input" type="checkbox" data-toggle="agreeLicense">
    <span>{$LANG->getModule('ui_agree')}</span>
</label>
<div class="install-nav">
    <a class="btn btn-outline-secondary back_step" href="{$STEP_URL}2"><i class="fa-solid fa-arrow-left"></i> {$LANG->getModule('previous')}</a>
    <span class="next_step"><a class="btn btn-primary" href="{$STEP_URL}4">{$LANG->getModule('next_step')} <i class="fa-solid fa-arrow-right"></i></a></span>
</div>
