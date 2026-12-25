<div class="vu-auth{if not empty($NV_HEADER)} vu-compact{/if}">
    {if empty($NV_HEADER)}
    <aside class="vu-hero">
        <a class="vu-hero-site" href="{$smarty.const.NV_BASE_SITEURL}">{$GCONFIG.site_name}</a>
        <div>
            <span class="vu-hero-icon"><i class="fa-solid fa-right-to-bracket"></i></span>
            <h2>{$LANG->getModule('vu_hello_login')}</h2>
            <ul>
                <li><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('vu_point1')}</li>
                <li><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('vu_point2')}</li>
                <li><i class="fa-solid fa-circle-check"></i> {$LANG->getModule('vu_point3')}</li>
            </ul>
        </div>
    </aside>
    {/if}
    <div class="vu-body">
        {if not empty($NV_HEADER)}
        {* Hiển thị logo tại login box *}
        <div class="text-center mb-3">
            <a title="{$GCONFIG.site_name}" href="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}">
                <img class="img-fluid" src="{$smarty.const.NV_STATIC_URL}{$GCONFIG.site_logo}" alt="{$GCONFIG.site_name}">
            </a>
        </div>
        {else}
        {* Icon đăng nhập *}
        <div class="mb-2 d-flex justify-content-center">
            <div class="d-flex fw-40 fh-40 align-items-center rounded-circle justify-content-center bg-primary-subtle text-primary-emphasis">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </div>
        </div>
        {/if}
        <h1 class="h2 text-center mb-3">{$LANG->getModule('login')}</h1>
        {include file='login_form.tpl'}
        {if not empty($NAVS)}
        <div class="fw-300 mx-auto mt-4 text-center" data-area="other-form">
            <ul class="list-inline mb-0">
                {foreach from=$NAVS item=nav}
                <li class="list-inline-item text-nowrap">
                    <a href="{$nav.href}">
                        <i class="fa-solid fa-caret-right"></i>&nbsp;{$nav.title}
                    </a>
                </li>
                {/foreach}
            </ul>
        </div>
        {/if}
    </div>
</div>
