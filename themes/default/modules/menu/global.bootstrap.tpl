{function writeTrees menus=[] lev=1}
{foreach from=$menus item=menu}
  {* Không hiển thị vượt quá 3 cấp *}
        {if $lev <= 3}

            {assign var="hasSub" value=false}

            {if $lev < 3 and !empty($menu.sub)}
                {assign var="hasSub" value=true}
            {/if}
 <li class="{if $lev == 1}vin-nav__item{else}vin-submenu__item{/if}{if $menu.is_active} is-active{/if}{if !empty($menu.css)} {$menu.css}{/if} {if not empty($menu.sub)} has-sub{/if} ">

                <a href="{$menu.link}"
                   class="{if $lev == 1}vin-nav__link{else}vin-submenu__link{/if}{if $menu.is_active} is-active{/if}"
                   {$menu.target}
                   title="{$menu.note}"
                   aria-label="{$menu.note}"
                   {if $hasSub}data-sub-toggle aria-expanded="false"{/if}>
                                <span>{$menu.title_trim}</span>
                                 {if not empty($menu.sub)}
                                <svg class="vin-nav__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>{/if}
                            </a>
                             {if not empty($menu.sub)}
                            <ul class="vin-submenu">
                             
                        {call name=writeTrees
                            menus=$menu.sub
                            lev=$lev+1
                        }

                                   
                                
                            </ul>{/if}
                        </li>
                      
    {/if}

    {/foreach}

{/function}

                <nav class="vin-nav" id="vinNav" aria-label="Điều hướng chính">
                    <div class="vin-nav__mobile-head">
                        <a href="{$VS_HOME}" class="vin-logo" aria-label="VINCMS">
                            <svg viewBox="0 0 360 88" fill="none" xmlns="http://www.w3.org/2000/svg" style="height:34px; width:auto;">
                                <rect x="64" y="16" width="12" height="10" rx="1.5" fill="#00A89E"/>
                                <rect x="76" y="8" width="12" height="10" rx="1.5" fill="#00B489"/>
                                <rect x="88" y="0" width="12" height="10" rx="1.5" fill="#00C46B"/>
                                <path d="M4 20H28C33 20 37 23 39 28L55 68L42 82L4 20Z" fill="#0052CC"/>
                                <path d="M55 68L82 28H102L60 82H42L55 68Z" fill="#00B8B0"/>
                                <text x="110" y="64" font-family="Be Vietnam Pro, sans-serif" font-weight="800" font-size="50" fill="#0A2240" letter-spacing="-1">IN</text>
                                <text x="172" y="64" font-family="Be Vietnam Pro, sans-serif" font-weight="800" font-size="50" fill="#00A8C6" letter-spacing="-1">CMS</text>
                                <text x="112" y="83" font-family="Be Vietnam Pro, sans-serif" font-weight="700" font-size="11.2" fill="#0A2240" letter-spacing="1.6">TURBO MANAGEMENT SYSTEM</text>
                            </svg>
                        </a>
                        <button type="button" class="vin-icon-btn" id="vinCloseNav" aria-label="Đóng menu">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <ul class="vin-nav__list">
                        <li class="vin-nav__item"><a href="{$VS_HOME}" class="vin-nav__link{if $HOME} is-active{/if}">Trang chủ</a></li>
                       {writeTrees menus=$MENUS lev=1}
                      
                    </ul>
                </nav>