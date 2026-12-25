{include file='header.tpl'}
<div class="vin-app{if not empty($TCONFIG.collapsed_left_sidebar)} is-collapsed{/if}" id="vin-app">
{function name=vinItem item=[]}
<div class="vin-row">
    {if empty($item.subs)}
    <a class="vin-item{if $item.active} active{/if}" href="{$item.link}"><i class="{$item.icon} fa-fw"></i><span>{$item.title}</span></a>
    {else}
    <details class="vin-group{if $item.active} active{/if}"{if $item.active} open{/if}>
        <summary class="vin-item"><i class="{$item.icon} fa-fw"></i><span>{$item.title}</span><i class="fa-solid fa-chevron-right vin-caret"></i></summary>
        <div class="vin-sub">
            <a href="{$item.link}">{$LANG->getGlobal('vin_overview')}</a>
            {call name=vinSubs subs=$item.subs}
        </div>
    </details>
    {/if}
    <button type="button" class="vin-pin{if $item.pinned} on{/if}" data-pin="{$item.name}" aria-pressed="{if $item.pinned}true{else}false{/if}" aria-label="{$LANG->getGlobal('vin_pin')}: {$item.title}" title="{if $item.pinned}{$LANG->getGlobal('vin_unpin')}{else}{$LANG->getGlobal('vin_pin')}{/if}"><i class="fa-{if $item.pinned}solid{else}regular{/if} fa-star"></i></button>
</div>
{/function}
{function name=vinSubs subs=[]}
{foreach from=$subs item=sub}
{if $sub.link eq '#'}<div class="vin-sub-title">{$sub.title}</div>{else}<a href="{$sub.link}"{if $sub.active} class="active"{/if}>{$sub.title}</a>{/if}
{foreach from=$sub.subs item=sub2}
<a class="vin-sub2{if $sub2.active} active{/if}" href="{$sub2.link}">{$sub2.title}</a>
{/foreach}
{/foreach}
{/function}
{assign var=sysCurrent value=''}
{foreach from=$NAV_SYSTEM item=sys}{if $sys.active and not ($sys.name eq 'siteinfo' and ($OP eq 'main' or empty($OP)))}{assign var=sysCurrent value=$sys.name}{/if}{/foreach}
<aside class="vin-side" id="vin-side">
    <div class="vin-rail">
        <a class="vin-mark" href="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}"><img src="{$smarty.const.ASSETS_STATIC_URL}/images/logo-xs.svg" alt="{$GCONFIG.site_name}"></a>
        <div class="vin-rail-list">
            <button type="button" class="vin-ico{if empty($sysCurrent)} active{/if}" data-panel="modules" title="Module" aria-label="Module"><i class="fa-solid fa-table-cells-large"></i></button>
            <hr>
            {foreach from=$NAV_SYSTEM item=sys}
            {if empty($sys.subs)}
            <a class="vin-ico{if $sysCurrent eq $sys.name} active{/if}" href="{$sys.link}" title="{$sys.title}" aria-label="{$sys.title}"><i class="{$sys.icon}"></i></a>
            {else}
            <button type="button" class="vin-ico{if $sysCurrent eq $sys.name} active{/if}" data-panel="{$sys.name}" title="{$sys.title}" aria-label="{$sys.title}"><i class="{$sys.icon}"></i></button>
            {/if}
            {/foreach}
        </div>
        <a class="vin-ico" href="https://vincms.com" target="_blank" rel="noopener" title="VinCMS" aria-label="VinCMS"><i class="fa-regular fa-circle-question"></i></a>
        <a class="vin-ico" href="#" data-toggle="admin-logout" title="{$LANG->getGlobal('admin_logout_title')}" aria-label="{$LANG->getGlobal('admin_logout_title')}"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>
    </div>
    <div class="vin-panel">
        <a class="vin-brand" href="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}">
            <img class="vin-logo-light" src="{$smarty.const.ASSETS_STATIC_URL}/images/logo.svg" alt="{$GCONFIG.site_name}">
            <img class="vin-logo-dark" src="{$smarty.const.ASSETS_STATIC_URL}/images/bg-dark.logo.svg" alt="{$GCONFIG.site_name}">
        </a>
        <nav class="vin-nav" data-name="modules"{if not empty($sysCurrent)} hidden{/if}>
            <div class="vin-section">{$LANG->getGlobal('vin_pinned')}</div>
            <div class="vin-row"><a class="vin-item{if $MODULE_NAME eq 'siteinfo' and ($OP eq 'main' or empty($OP))} active{/if}" href="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}"><i class="fa-solid fa-gauge-high fa-fw"></i><span>{$LANG->getGlobal('vin_overview')}</span></a></div>
            {foreach from=$SELECT_OPTIONS|default:[] key=seloptlink item=selopttitle}
            <div class="vin-row"><a class="vin-item" href="{$seloptlink}"><i class="fa-solid fa-hand-pointer fa-fw"></i><span>{$selopttitle}</span></a></div>
            {/foreach}
            {foreach from=$NAV_PINNED item=item}{call name=vinItem item=$item}{/foreach}
            {foreach from=$NAV_SECTIONS item=section}
            <div class="vin-section">{$section.title}</div>
            {foreach from=$section.items item=item}{call name=vinItem item=$item}{/foreach}
            {/foreach}
        </nav>
        {foreach from=$NAV_SYSTEM item=sys}
        {if not empty($sys.subs)}
        <nav class="vin-nav" data-name="{$sys.name}"{if $sysCurrent neq $sys.name} hidden{/if}>
            <div class="vin-section">{$sys.title}</div>
            <div class="vin-sub vin-flat">
                <a href="{$sys.link}">{$LANG->getGlobal('vin_overview')}</a>
                {call name=vinSubs subs=$sys.subs}
            </div>
        </nav>
        {/if}
        {/foreach}
    </div>
</aside>
<div class="vin-overlay" data-vin="close"></div>
<div class="vin-main">
<header class="vin-top">
    <button type="button" class="vin-btn" data-vin="menu" title="{$LANG->getGlobal('toggle_left_sidebar')}" aria-label="{$LANG->getGlobal('toggle_left_sidebar')}"><i class="fa-solid fa-bars"></i></button>
    <button type="button" class="vin-search" data-vin="search"><i class="fa-solid fa-magnifying-glass"></i><span>{$LANG->getGlobal('vin_search')}</span><kbd>Ctrl K</kbd></button>
    <div class="header-right vin-actions">
        <a class="vin-btn" title="{$LANG->getGlobal('go_clientsector')}" aria-label="{$LANG->getGlobal('go_clientsector')}" href="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={if empty($SITE_MODS)}{$smarty.const.NV_LANG_DATA}{else}{$GCONFIG.site_lang}{/if}"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        <button type="button" class="vin-btn" data-vin="dark" title="{$LANG->getGlobal('vin_dark_toggle')}" aria-label="{$LANG->getGlobal('vin_dark_toggle')}"><i class="fa-solid fa-moon vin-moon"></i><i class="fa-solid fa-sun vin-sun"></i></button>
        <nav class="main-icons"><ul class="d-flex list-unstyled m-0">
                        {if not empty($GCONFIG.notification_active) and !($MODULE_NAME eq 'siteinfo' and $OP eq 'notification')}
                        <li class="dropdown-center site-noti" id="main-notifications" data-enable="true">
                            <a title="{$LANG->getGlobal('site_info')}" aria-label="{$LANG->getGlobal('site_info')}" href="#" class="fs-3" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" data-bs-offset="0,11"><i class="fas fa-bell ico-vc"></i><span class="indicator"></span></a>
                            <div class="dropdown-menu dropdown-menu-end pb-0">
                                <div class="noti-heading text-center border-bottom pb-2 fw-medium">
                                    {$LANG->getGlobal('inform_unread')} <span class="badge rounded-pill text-bg-info" data-count="0">..</span>
                                </div>
                                <div class="noti-body site-notis position-relative">
                                    <div class="position-relative noti-lists">
                                        <div class="noti-lists-inner">
                                        </div>
                                    </div>
                                    <div class="loader position-absolute bottom-0 start-50 translate-middle-x d-none"><i class="fa-solid fa-spinner fa-spin-pulse"></i></div>
                                </div>
                                <div class="noti-footer border-top d-flex flex-nowrap">
                                    <a class="w-50 fw-medium border-end text-center text-truncate p-2" href="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=siteinfo&amp;{$smarty.const.NV_OP_VARIABLE}=notification">{$LANG->getGlobal('view_all')}</a>
                                    <a class="w-50 fw-medium text-center text-truncate p-2 markall" href="#">{$LANG->getGlobal('mark_read_all')}</a>
                                </div>
                            </div>
                        </li>
                        {/if}
                        <li><a class="vin-btn" title="{$LANG->getGlobal('theme_settings')}" aria-label="{$LANG->getGlobal('theme_settings')}" href="#" data-toggle="right-sidebar"><i class="fa-solid fa-sliders"></i></a></li>
        </ul></nav>
                <div class="admin-info">
                    <a title="{$LANG->getGlobal('admin_account')}" aria-label="{$LANG->getGlobal('admin_account')}" href="#" class="admin-icon" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" data-bs-display="static">
                        <span>
                            {if not empty($ADMIN_INFO.avata)}
                            <img alt="{$ADMIN_INFO.full_name}" src="{$ADMIN_INFO.avata}">
                            {elseif not empty($ADMIN_INFO.avatar_letters)}
                            <span class="avatar-letters" style="background-color:{$ADMIN_INFO.avatar_color}" aria-hidden="true">{$ADMIN_INFO.avatar_letters}</span>
                            {else}
                            <i class="fa-solid fa-circle-user ico-vc"></i>
                            {/if}
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <li class="px-2">
                            <div class="fw-medium fs-3 mb-2">{$ADMIN_INFO.full_name}</div>
                            <img alt="{$ADMIN_INFO.username}" src="{$smarty.const.NV_BASE_SITEURL}themes/{$smarty.const.NV_DEFAULT_ADMIN_THEME}/images/admin{$ADMIN_INFO.level}.png"> {$ADMIN_INFO.username}
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2">
                            <i class="fa fa-caret-right fa-fw"></i> {$LANG->getGlobal('hello_admin2', datetime_format($ADMIN_INFO.current_login, 1), $ADMIN_INFO.current_ip)}
                        </li>
                        {if not empty($GCONFIG.admin_login_duration)}
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2">
                            <i class="fa fa-globe fa-spin fa-fw"></i> {$LANG->getGlobal('login_session_expire')} <span id="countdown" data-duration="{($ADMIN_INFO.current_login + $GCONFIG.admin_login_duration - $smarty.const.NV_CURRENTTIME) * 1000}"></span>
                        </li>
                        {/if}
                        {if not empty($ADMIN_INFO.last_login)}
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2">
                            <i class="fa fa-caret-right fa-fw"></i> {$LANG->getGlobal('hello_admin1', datetime_format($ADMIN_INFO.last_login, 1), $ADMIN_INFO.last_ip)}
                        </li>
                        {/if}
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2">
                            <a href="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=users">
                                <i class="fa fa-arrow-circle-right fa-fw"></i> {$LANG->getGlobal('account_settings')}
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2">
                            <a href="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}=authors&amp;id={$ADMIN_INFO.admin_id}">
                                <i class="fa fa-arrow-circle-right fa-fw"></i> {$LANG->getGlobal('your_admin_account')}
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-2">
                            <a href="#" data-toggle="admin-logout">
                                <i class="fa fa-power-off text-danger"></i> {$LANG->getGlobal('admin_logout_title')}
                            </a>
                        </li>
                    </div>
    </div>
</header>
<section class="main-content">
        <div class="breadcrumb-wrap vin-crumbs d-flex align-items-center justify-content-between">
            {if empty($BREADCRUMBS)}
            <h1 class="h3 page-title mb-0 text-truncate" title="{$PAGE_TITLE}">{$PAGE_TITLE}</h1>
            {else}
            <nav aria-label="breadcrumb" class="site-breadcrumb pe-1" id="breadcrumb">
                <ol class="breadcrumb flex-nowrap mb-0">
                    {foreach from=$BREADCRUMBS item=brcrb}
                    <li class="breadcrumb-item fw-medium{if not empty($brcrb.active)}" aria-current="page"{else}"{/if}>
                        {if not empty($brcrb.link)}
                        <a href="{$brcrb.link}">{$brcrb.title}</a>
                        {else}
                        {$brcrb.title}
                        {/if}
                    </li>
                    {/foreach}
                    <li class="breadcrumb-dropdown d-none ps-2">
                        <a href="#" data-toggle="popover" data-bs-content="&nbsp;" data-bs-custom-class="breadcrumb-popover" data-bs-html="true"><i class="fa-solid fa-circle-chevron-down"></i></a>
                    </li>
                </ol>
            </nav>
            {/if}
            <div class="go-clients d-flex align-items-center" id="go-clients">
                {if isset($HELP_URLS[$OP])}
                <div class="ms-3">
                    <a href="{$HELP_URLS[$OP]}" title="{$LANG->getGlobal('go_instrucion')}" target="_blank" data-bs-toggle="tooltip"><i class="fa-solid fa-book fa-lg"></i></a>
                </div>
                {/if}
                {if isset($SITE_MODS[$MODULE_NAME]) and not empty($SITE_MODS[$MODULE_NAME].main_file)}
                <div class="ms-3">
                    <a href="{$smarty.const.NV_BASE_SITEURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}={$MODULE_NAME}" title="{$LANG->getGlobal('go_clientmod')}" target="_blank" data-bs-toggle="tooltip"><i class="fa-solid fa-globe fa-lg"></i></a>
                </div>
                {/if}
            </div>
        </div>
        <div class="vin-content">
            {if not empty($VIN_HOME)}
            <div class="vin-hero">
                <div>
                    <h2>{$LANG->getGlobal('vin_welcome')} {$VIN_HOME.name}</h2>
                    <p>{$GCONFIG.site_name}</p>
                </div>
                <div class="vin-hero-art" aria-hidden="true"><i class="fa-solid fa-newspaper"></i><i class="fa-solid fa-chart-column"></i><i class="fa-solid fa-users"></i></div>
                <div class="vin-hero-btns">
                    {foreach from=$VIN_HOME.quick item=q name=hero}{if $smarty.foreach.hero.index < 2}
                    <a href="{$q.link}"><i class="{$q.icon}"></i> {$q.title}</a>
                    {/if}{/foreach}
                </div>
            </div>
            {/if}
            {$MODULE_CONTENT}
            {if not empty($VIN_HOME)}
            <div class="vin-quick">
                {foreach from=$VIN_HOME.quick item=q}
                <a class="vin-tone-{$q.tone}" href="{$q.link}"><i class="{$q.icon}"></i><strong>{$q.title}</strong><span>{$q.note}</span></a>
                {/foreach}
            </div>
            {if not empty($VIN_HOME.recent)}
            <div class="card vin-recent">
                <div class="vin-recent-head"><h5><i class="fa-regular fa-clock"></i> {$LANG->getGlobal('vin_recent')}</h5><a href="{$VIN_HOME.logs_link}">{$LANG->getGlobal('view_all')}</a></div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>{$LANG->getGlobal('vin_col_module')}</th><th>{$LANG->getGlobal('vin_col_action')}</th><th>{$LANG->getGlobal('vin_col_user')}</th><th>{$LANG->getGlobal('vin_col_time')}</th></tr></thead>
                        <tbody>
                            {foreach from=$VIN_HOME.recent item=r}
                            <tr><td class="fw-medium">{$r.module}</td><td>{$r.action}</td><td>{$r.user}</td><td class="text-nowrap">{$r.time}</td></tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>
            </div>
            {/if}
            {/if}
        </div>
</section>
<footer class="site-footer border-top px-4 d-flex align-items-center justify-content-between">
    <div class="site-copyright text-truncate me-3">
        {if $smarty.const.NV_IS_SPADMIN and $ADMIN_INFO.level eq 1}
        <div class="memory-time-usage text-truncate" title="[MEMORY_TIME_USAGE]">[MEMORY_TIME_USAGE]</div>
        {/if}
        <div class="fw-medium text-truncate" title="{$LANG->getGlobal('copyright', $GCONFIG.site_name)}">{$LANG->getGlobal('copyright', $GCONFIG.site_name)}</div>
    </div>
    <div class="img-stat">
        <a title="VinCMS" href="https://vincms.com" target="_blank" rel="noopener"><img alt="VinCMS" src="{$smarty.const.NV_BASE_SITEURL}{$smarty.const.NV_ASSETS_DIR}/images/vincms_88x15.png" width="88" height="15" class="imgstatnkv"></a>
    </div>
</footer>
</div>
</div>
<aside class="right-sidebar border-start" id="right-sidebar">
    <div class="right-sidebar-inner">
        <div class="px-3">
            {if not empty($LANG_ADMIN)}
            <div class="mb-4">
                <div class="fw-medium border-bottom pb-2 mb-2">{$LANG->getGlobal('langinterface')}</div>
                {foreach from=$LANG_ADMIN key=lang item=langname}
                <div class="form-check mb-1">
                    <input class="form-check-input" type="radio" id="langinterface-{$lang}" value="{$lang}" name="gsitelanginterface"{if $lang eq $smarty.const.NV_LANG_INTERFACE} checked="checked"{/if}>
                    <label class="form-check-label" for="langinterface-{$lang}">{$langname}</label>
                </div>
                {/foreach}
            </div>
            <div class="mb-4">
                <div class="fw-medium border-bottom pb-2 mb-3">{$LANG->getGlobal('langdata')}</div>
                {foreach from=$LANG_ADMIN key=lang item=langname}
                <div class="form-check mb-1">
                    <input class="form-check-input" type="radio" id="langdata-{$lang}" value="{$lang}" name="gsitelangdata"{if $lang eq $smarty.const.NV_LANG_DATA} checked="checked"{/if}>
                    <label class="form-check-label" for="langdata-{$lang}">{$langname}</label>
                </div>
                {/foreach}
            </div>
            {/if}
            <div class="mb-4 color-mode" id="site-color-mode" data-busy="0">
                <div class="fw-medium border-bottom pb-2 mb-3">{$LANG->getGlobal('color_mode')}</div>
                <div class="mb-2">
                    <a href="#" class="d-block{if $TCONFIG.color_mode eq 'light'} active{/if}" data-mode="light"><i class="fa-solid fa-sun fa-fw" data-icon="fa-sun"></i> {$LANG->getGlobal('color_mode_light')}</a>
                </div>
                <div class="mb-2">
                    <a href="#" class="d-block{if $TCONFIG.color_mode eq 'dark'} active{/if}" data-mode="dark"><i class="fa-solid fa-moon fa-fw" data-icon="fa-moon"></i> {$LANG->getGlobal('color_mode_dark')}</a>
                </div>
                <div class="mb-2">
                    <a href="#" class="d-block{if $TCONFIG.color_mode eq 'auto'} active{/if}" data-mode="auto"><i class="fa-solid fa-circle-half-stroke fa-fw" data-icon="fa-circle-half-stroke"></i> {$LANG->getGlobal('color_mode_auto')}</a>
                </div>
            </div>
            <div class="mb-4 color-mode" id="site-text-direction" data-busy="0">
                <div class="fw-medium border-bottom pb-2 mb-3">{$LANG->getGlobal('text_direction')}</div>
                <div class="mb-2">
                    <div class="row">
                        <div class="col-6">
                            <input type="radio" name="g_themedir" value="ltr" class="btn-check" id="theme-dir-ltr" autocomplete="off"{if $TCONFIG.dir eq 'ltr'} checked="checked"{/if}>
                            <label class="btn btn-outline-primary d-block" for="theme-dir-ltr"><i class="fa-solid fa-align-left" data-icon="fa-align-left"></i> {$LANG->getGlobal('text_direction_ltr')}</label>
                        </div>
                        <div class="col-6">
                            <input type="radio" name="g_themedir" value="rtl" class="btn-check" id="theme-dir-rtl" autocomplete="off"{if $TCONFIG.dir eq 'rtl'} checked="checked"{/if}>
                            <label class="btn btn-outline-primary d-block" for="theme-dir-rtl"><i class="fa-solid fa-align-right" data-icon="fa-align-right"></i> {$LANG->getGlobal('text_direction_rtl')}</label>
                        </div>
                    </div>
                </div>
            </div>
            {if not empty($MENU_GROUPS_URL)}
            <div class="mb-4">
                <div class="fw-medium border-bottom pb-2 mb-3">{$LANG->getGlobal('menu_groups')}</div>
                <div class="d-grid gap-2">
                    <a href="{$MENU_GROUPS_URL}" class="btn btn-secondary"><i class="fa-solid fa-layer-group"></i> {$LANG->getGlobal('menu_groups_customize')}</a>
                    {if $MENU_GROUPS_PERSONAL}
                    <button type="button" class="btn btn-outline-danger" data-toggle="resetMenuGroups" data-url="{$MENU_GROUPS_URL}" data-checkss="{$MENU_GROUPS_CHECKSS}" data-confirm="{$LANG->getGlobal('menu_groups_reset_confirm')}"><i class="fa-solid fa-rotate-left"></i> {$LANG->getGlobal('menu_groups_reset')}</button>
                    {/if}
                </div>
            </div>
            {/if}
        </div>
    </div>
</aside>
<div class="vin-palette" id="vin-palette" hidden role="dialog" aria-modal="true" aria-label="{$LANG->getGlobal('vin_search')}">
    <div class="vin-palette-box">
        <input type="search" id="vin-q" autocomplete="off" placeholder="{$LANG->getGlobal('vin_search_hint')}">
        <div class="vin-results" id="vin-results">
            {foreach from=$NAV_SEARCH item=row}
            <a href="{$row.link}"><span>{$row.title}</span><small>{$row.group}</small></a>
            {/foreach}
        </div>
        <div class="vin-empty" id="vin-empty" hidden>{$LANG->getGlobal('vin_search_empty')}</div>
    </div>
</div>
<div id="admin-session-timeout" class="nv-offcanvas text-bg-warning p-3">
    {$LANG->getGlobal('timeoutsess_nouser')}, <a data-toggle="cancel" href="#">{$LANG->getGlobal('timeoutsess_click')}</a>. {$LANG->getGlobal('timeoutsess_timeout')}: <span data-toggle="sec"> 60 </span> {$LANG->getGlobal('sec')}
</div>
{include file='footer.tpl'}
