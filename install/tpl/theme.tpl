<!DOCTYPE html>
<html lang="{$LANG_CODE}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{$MAIN_TITLE} - {$SITE_TITLE}</title>
    <link rel="shortcut icon" href="{$smarty.const.NV_BASE_SITEURL}favicon.ico">
    <link rel="stylesheet" href="{$smarty.const.NV_BASE_SITEURL}install/css/install.css">
    <link rel="stylesheet" href="{$smarty.const.NV_BASE_SITEURL}install/css/wizard.css?v={$YEAR}{$smarty.const.VINCMS_VERSION}">
    <script src="{$smarty.const.ASSETS_STATIC_URL}/js/jquery/jquery.min.js"></script>
    <script src="{$smarty.const.NV_BASE_SITEURL}themes/admin_default/js/bootstrap.bundle.min.js"></script>
    <script src="{$smarty.const.NV_BASE_SITEURL}install/js/install.js"></script>
    {foreach from=$SCRIPTS item=script}
    <script src="{$script}"></script>
    {/foreach}
</head>
<body class="vi-wizard" data-base-siteurl="{$smarty.const.NV_BASE_SITEURL}">
    <div class="vi-window">
        <header class="vi-top">
            <div class="vi-brand">
                <img src="{$smarty.const.ASSETS_STATIC_URL}/images/logo.svg" alt="VinCMS">
                <span class="vi-ver">{$VERSION}</span>
            </div>
            <div class="vi-progress">
                <div class="vi-progress-text">{$LANG->getModule('ui_step')} <span data-num>{$CURRENT_NUM}</span>/{$STEPS|count} &bull; <span data-percent>{$PROGRESS}</span>% {$LANG->getModule('ui_complete')}</div>
                <div class="vi-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{$PROGRESS}">
                    <span style="width: {$PROGRESS}%"></span>
                </div>
            </div>
            <div class="vi-actions">
            <a class="btn vi-btn-light vi-guide" href="https://vincms.com/" target="_blank" rel="noopener"><i class="fa-solid fa-book-open"></i> {$LANG->getModule('ui_guide')}</a>
            <div class="dropdown vi-lang-menu">
                <button class="btn btn-sm vi-btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-globe"></i> {$LANGS[$LANG_CODE].name}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    {foreach from=$LANGS key=lang item=row}
                    <li><a class="dropdown-item{if $lang eq $LANG_CODE} active{/if}" href="{$row.url}">{$row.name}</a></li>
                    {/foreach}
                </ul>
            </div>
            </div>
        </header>
        <main class="vi-grid">
            <aside class="vi-side">
                <h2><i class="fa-solid fa-gear"></i> {$LANG->getModule('ui_process')}</h2>
                <ol class="vi-steps" data-current-text="{$LANG->getModule('ui_current')|escape}" data-done-text="{$LANG->getModule('ui_done')|escape}" data-next-text="{$LANG->getModule('ui_next')|escape}" data-wait-text="{$LANG->getModule('ui_wait')|escape}">
                    {foreach from=$STEPS item=row}
                    <li class="{$row.status}" data-key="{$row.key}" data-num="{$row.num}"{if $row.status eq 'current'} aria-current="step"{/if}>
                        <span class="vi-num">{if $row.status eq 'passed'}<i class="fa-solid fa-check"></i>{else}{$row.num}{/if}</span>
                        <span class="vi-step">
                            <span class="vi-name">{$row.name}</span>
                            <span class="vi-state">{if $row.status eq 'passed'}{$LANG->getModule('ui_done')}{elseif $row.status eq 'current' and $row.key eq '8'}{$LANG->getModule('ui_done')}{elseif $row.status eq 'current'}{$LANG->getModule('ui_current')}{elseif $row.num eq $CURRENT_NUM + 1}{$LANG->getModule('ui_next')}{else}{$LANG->getModule('ui_wait')}{/if}</span>
                        </span>
                    </li>
                    {/foreach}
                </ol>
                <div class="vi-env">PHP {$smarty.const.PHP_MAJOR_VERSION}.{$smarty.const.PHP_MINOR_VERSION} &bull; VinCMS {$VERSION}</div>
            </aside>
            <section class="vi-panel install-card">
                <div class="vi-scroll">
                    {if $CURRENT_KEY neq '8'}
                    <div class="vi-head">
                        <span class="vi-icon" aria-hidden="true"><i class="fa-solid {$ICON}" data-head-icon></i></span>
                        <div>
                            {if $BADGE}<span class="vi-badge" data-head-badge>{$BADGE}</span>{/if}
                            <h1 data-head-title>{$MAIN_TITLE}</h1>
                        </div>
                    </div>
                    {/if}
                    <div class="card-body vi-body">
                        {$MAIN_CONTENT}
                    </div>
                </div>
            </section>
        </main>
    </div>
    <footer class="vi-credit">
        <a href="https://vincms.com/" target="_blank" rel="noopener">VinCMS</a> &middot; NukeViet &copy; 2010 - {$YEAR} <a href="https://vinades.vn/" target="_blank" rel="noopener">VINADES.,JSC</a> &middot; {$LANG->getModule('publish')} <a href="https://www.gnu.org/licenses/gpl-2.0.html" target="_blank" rel="noopener">GNU/GPL v2.0</a>
    </footer>
    <div class="modal fade" id="install-modal" tabindex="-1" aria-hidden="true" data-title-error="{$MODAL_TITLE|escape}" data-title-confirm="{$LANG->getGlobal('confirm')|escape}">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{$LANG->getGlobal('close')|escape}"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer d-none">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{$LANG->getGlobal('cancel')}</button>
                    <button type="button" class="btn btn-primary" data-toggle="modalConfirm">{$LANG->getGlobal('ok')}</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
