{if $FINISH eq 1}
<div class="vi-success">
    <span class="vi-check"><i class="fa-solid fa-check"></i></span>
    <h1 class="install_succesfull">{$LANG->getModule('success')}</h1>
    <p>{$LANG->getModule('congratulations')}</p>
</div>
<div class="alert alert-info">
    <p>{$LANG->getModule('noteuploads')}</p>
    <p class="mb-0">{$LANG->getModule('notesupport')}</p>
</div>
<div class="vi-finish">
    <a class="home" href="{$smarty.const.NV_BASE_SITEURL}index.php"><i class="fa-solid fa-house"></i><span><strong>{$LANG->getModule('gohome')}</strong><small>{$LANG->getModule('ui_home_sub')}</small></span><i class="fa-solid fa-arrow-right"></i></a>
    <a class="okay" href="{$smarty.const.NV_BASE_SITEURL}{$smarty.const.NV_ADMINDIR}/index.php"><i class="fa-solid fa-key"></i><span><strong>{$LANG->getModule('goadmin')}</strong><small>{$LANG->getModule('ui_admin_sub')}</small></span><i class="fa-solid fa-arrow-right"></i></a>
</div>
{else}
<div class="alert alert-warning">{$LANG->getModule('movefileconfig')}</div>
<div class="install-nav">
    <a class="btn btn-primary okay ms-auto" href="{$STEP_URL}7"><i class="fa-solid fa-rotate"></i> {$LANG->getModule('checkfileconfig')}</a>
</div>
{/if}
