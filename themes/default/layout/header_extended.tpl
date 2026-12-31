<noscript>
    <div class="alert alert-danger" role="alert">{$LANG->getGlobal('nojs')}</div>
</noscript>
{assign var="VS_HOME" value="`$smarty.const.NV_BASE_SITEURL`index.php?`$smarty.const.NV_LANG_VARIABLE`=`$smarty.const.NV_LANG_DATA`"}
{assign var="VS_MOD" value="`$VS_HOME`&amp;`$smarty.const.NV_NAME_VARIABLE`="}
    <div class="vin-scope">
    <div class="vin-topbar">
        <div class="vin-container">
            <div class="vin-topbar__inner">
                <div class="vin-topbar__left">
                    <span class="vin-topbar__item" id="vinCurrentDate">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                       {'Email:'|t} <strong>{$GCONFIG.home_info.email}</strong>
                    </span>
                    <span class="vin-topbar__item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        {'Hotline:'|t} <strong>{$GCONFIG.home_info.hotline}</strong>
                    </span>
                </div>
               
                
                {if !empty($LANG_SWITCH)}
                <div class="vin-lang-switch" role="navigation" aria-label="Language">
                    {foreach from=$LANG_SWITCH item=lng}
                    <a href="{$lng.url|escape}" hreflang="{$lng.lang}" lang="{$lng.lang}" class="vin-lang-switch__link{if $lng.current} is-active{/if}"{if $lng.current} aria-current="true"{/if}>{$lng.lang|upper}</a>
                    {/foreach}
                </div>
                {/if}
                [THONGBAO]
            </div>
        </div>
    </div>
    </div>
    <header class="vin-header vin-scope" id="vinHeader">
        <div class="vin-overlay" id="vinOverlay" aria-hidden="true"></div>
        <div class="vin-container">
            <div class="vin-header__inner">
                <a href="{$VS_HOME}" class="vin-logo" aria-label="VINCMS">
                    <svg viewBox="0 0 360 88" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="VINCMS Turbo Management System">
                        <defs>
                            <linearGradient id="vinGradV1" x1="0" y1="18" x2="65" y2="82" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#0052CC"/>
                                <stop offset="100%" stop-color="#00A8C6"/>
                            </linearGradient>
                            <linearGradient id="vinGradV2" x1="40" y1="78" x2="92" y2="22" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#0077CC"/>
                                <stop offset="100%" stop-color="#00B8B0"/>
                            </linearGradient>
                            <linearGradient id="vinGradCMS" x1="180" y1="45" x2="345" y2="45" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#0088EE"/>
                                <stop offset="55%" stop-color="#00B09B"/>
                                <stop offset="100%" stop-color="#00C46B"/>
                            </linearGradient>
                        </defs>
                        <rect x="64" y="16" width="12" height="10" rx="1.5" fill="#00A89E"/>
                        <rect x="76" y="8" width="12" height="10" rx="1.5" fill="#00B489"/>
                        <rect x="88" y="0" width="12" height="10" rx="1.5" fill="#00C46B"/>
                        <path d="M4 20H28C33 20 37 23 39 28L55 68L42 82L4 20Z" fill="url(#vinGradV1)"/>
                        <path d="M55 68L82 28H102L60 82H42L55 68Z" fill="url(#vinGradV2)"/>
                        <text x="110" y="64" font-family="Be Vietnam Pro, sans-serif" font-weight="800" font-size="50" fill="#0A2240" letter-spacing="-1">IN</text>
                        <text x="172" y="64" font-family="Be Vietnam Pro, sans-serif" font-weight="800" font-size="50" fill="url(#vinGradCMS)" letter-spacing="-1">CMS</text>
                        <text x="112" y="83" font-family="Be Vietnam Pro, sans-serif" font-weight="700" font-size="11.2" fill="#0A2240" letter-spacing="1.6">TURBO MANAGEMENT SYSTEM</text>
                    </svg>
                </a>

                [MAIN_NAV]


                <div class="vin-header__actions">
                    <button type="button" class="vin-icon-btn" id="vinSearchToggle" aria-label="{'Tìm kiếm'|t:'theme'|escape}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                    <div class="vin-user">
                        [USER_BUTTON]
                    </div>
                    <button type="button" class="vin-burger" id="vinOpenNav" aria-label="{'Mở menu'|t:'theme'|escape}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="vin-search-bar" id="vinSearchBar">
            <div class="vin-container">
                <form class="vin-search-bar__form" id="vinSearchForm" method="get" action="{$VS_SEEK}">
                    {if not $GCONFIG.rewrite_enable}
                    <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
                    <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="seek">
                    {/if}
                    <input type="search" class="vin-search-bar__input" id="vinSearchInput" name="q" minlength="{$smarty.const.NV_MIN_SEARCH_LENGTH}" maxlength="{$smarty.const.NV_MAX_SEARCH_LENGTH}" placeholder="{'Nhập từ khóa tin tức, tài liệu, sự kiện...'|t:'theme'|escape}" required>
                    <button type="submit" class="vin-btn vin-btn--primary vin-btn--sm">{'Tìm kiếm'|t:'theme'}</button>
                </form>
            </div>
        </div>
    </header>
{include file='breadcrumbs.tpl'}
