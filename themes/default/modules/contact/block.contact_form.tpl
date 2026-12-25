<form method="post" action="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}={$CONFIG.module}" data-toggle="ajax-form" data-precheck="nv_precheck_form" novalidate{$CAPTCHA_ATTRS}>
    <div class="fs-5 fw-medium mb-2">{$LANG->getModule('requestform_title')}</div>
    <p>{$LANG->getModule('requestform_help')}</p>
    <div class="mb-2"><input class="form-control" type="text" name="fname" maxlength="100" data-valid placeholder="{$LANG->getModule('name')}" aria-label="{$LANG->getModule('name')}"></div>
    <div class="mb-3"><input class="form-control" type="email" name="femail" maxlength="100" data-valid="email" placeholder="{$LANG->getModule('email')}" aria-label="{$LANG->getModule('email')}"></div>
    <div class="vct-trap" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <button type="submit" class="btn vct-btn w-100">{$LANG->getModule('send')}</button>
</form>
