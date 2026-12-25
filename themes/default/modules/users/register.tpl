<div class="vu-auth vu-wide">
    <aside class="vu-hero">
        <a class="vu-hero-site" href="{$smarty.const.NV_BASE_SITEURL}">{$GCONFIG.site_name}</a>
        <div>
            <span class="vu-hero-icon"><i class="fa-solid fa-user-plus"></i></span>
            <h2>{$LANG->getModule('vu_hello_register')}</h2>
            <ul>
                <li><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('vu_point1')}</li>
                <li><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('vu_point2')}</li>
                <li><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('vu_point3')}</li>
            </ul>
        </div>
    </aside>
    <div class="vu-body">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="d-flex fw-40 fh-40 flex-shrink-0 align-items-center rounded-circle justify-content-center bg-primary-subtle text-primary-emphasis">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 class="h3 mb-0">{$LANG->getModule('register')}</h1>
        </div>
        <hr class="mb-4">
        {include file='register_form.tpl'}
        {if not empty($NAVS)}
        <div class="d-flex justify-content-center mt-4">
            <ul class="list-inline mb-0">
                {foreach from=$NAVS item=nav}
                <li class="list-inline-item text-nowrap">
                    <a href="{$nav.href}"><i class="fa-solid fa-caret-right"></i> {$nav.title}</a>
                </li>
                {/foreach}
            </ul>
        </div>
        {/if}
    </div>
</div>
{if $DATEPICKER}
<link rel="stylesheet" href="{$smarty.const.ASSETS_STATIC_URL}/js/jquery-ui/jquery-ui.min.css">
<script src="{$smarty.const.ASSETS_STATIC_URL}/js/jquery-ui/jquery-ui.min.js"></script>
<script src="{$smarty.const.ASSETS_LANG_STATIC_URL}/js/language/jquery.ui.datepicker-{$smarty.const.NV_LANG_INTERFACE}.js"></script>
{/if}
