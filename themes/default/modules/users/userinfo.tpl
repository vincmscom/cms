{if not empty($CHANGEPASS_INFO)}
<div class="alert alert-danger">
    {$CHANGEPASS_INFO}
</div>
{/if}
{if not empty($CHANGEEMAIL_INFO)}
<div class="alert alert-danger">
    {$CHANGEEMAIL_INFO}
</div>
{/if}
{assign var="vu_icons" value=['editinfo' => 'fa-user-pen', 'avatar' => 'fa-image', 'logout' => 'fa-right-from-bracket', 'groups' => 'fa-users', 'memberlist' => 'fa-address-book', 'privacy' => 'fa-shield-halved', 'security-privacy' => 'fa-user-shield', 'r2s' => 'fa-key', 'datadeletion' => 'fa-trash-can']}
<div class="row g-3 mb-3 vu-account">
    <div class="col-md-4 col-lg-3">
        <div class="vu-side">
            <div class="vu-profile">
                <div class="vu-avatar">
                    {if $IMG.src}
                    <img src="{$IMG.src}" alt="{$USER.username}" width="72" height="72">
                    {else}
                    <span class="vu-letters" style="background-color:{$USER.avatar_color}" aria-hidden="true">{$USER.avatar_letters}</span>
                    {/if}
                    <a href="#" data-toggle="changeAvatar" data-url="{$URL_AVATAR}" data-action="upd" data-title="{$LANG->getModule('change_avatar')}" title="{$LANG->getModule('change_avatar')}" aria-label="{$LANG->getModule('change_avatar')}"><i class="fa-solid fa-camera"></i></a>
                </div>
                <h1>{$USER.full_name}</h1>
                <span>{$USER.email}</span>
                <span class="badge text-bg-secondary rounded-pill">{$USER.username}</span>
            </div>
            {if not empty($NAVBARS)}
            <nav class="nav flex-column nav-pills gap-1">
                {foreach from=$NAVBARS key=func item=nav}
                <a class="nav-link" href="{$nav.href}"><i class="fa-solid fa-fw {$vu_icons[$func]|default:'fa-angle-right'}"></i> {$nav.title}</a>
                {/foreach}
            </nav>
            {/if}
        </div>
    </div>
    <div class="col-md-8 col-lg-9">
<div class="card mb-3 vu-status">
        <div class="row g-0 align-items-center">
            <div class="col-lg-4">
                <div class="p-2 p-lg-3">
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <i class="fa-solid fa-shield-halved fa-lg text-muted flex-shrink-0"></i>
                        <div class="flex-fill">
                            <div class="text-muted small text-uppercase">{$LANG->getModule('current_mode')}:</div>
                            <div class="text-break">
                                {$USER.current_mode}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 border-lg-start">
                <div class="p-2 p-lg-3">
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <i class="fa-regular fa-clock fa-lg text-muted flex-shrink-0"></i>
                        <div class="flex-fill">
                            <div class="text-muted small text-uppercase">{$LANG->getModule('current_login')}:</div>
                            <div class="text-break">
                                {$USER.current_login}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 border-lg-start">
                <div class="p-2 p-lg-3">
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <i class="fa-solid fa-map-location-dot fa-lg text-muted flex-shrink-0"></i>
                        <div class="flex-fill">
                            <div class="text-muted small text-uppercase">{$LANG->getModule('ip')}:</div>
                            <div class="text-break">
                                {$USER.current_ip}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
{if $SHOW_CHANGE_LOGIN_NOTE}
<div class="alert alert-danger">
    <i class="fa-solid fa-triangle-exclamation"></i> {$USER.change_name_info}
</div>
{/if}
{if $SHOW_PASS_EMPTY}
<div class="alert alert-danger">
    <i class="fa-solid fa-triangle-exclamation"></i> {$USER.pass_empty_note}
</div>
{/if}
{if $SHOW_QUESTION_EMPTY}
<div class="alert alert-danger">
    <i class="fa-solid fa-triangle-exclamation"></i> {$USER.question_empty_note}
</div>
{/if}
<div class="card mb-3 ">
    <div class="card-body">
        <div class="h5 border-bottom mb-3 pb-3">
            {$LANG->getModule('editcensor_info_basic')}
        </div>
        <div class="row g-2 g-lg-3">
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('regdate')}:</div>
                <div class="fw-medium">{$USER.regdate}</div>
            </div>
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('gender')}:</div>
                <div class="fw-medium">{$USER.gender}</div>
            </div>
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('showmail')}:</div>
                <div class="fw-medium">{$USER.view_mail}</div>
            </div>
            {if $SHOW_LANGINTERFACE}
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getGlobal('langinterface')}:</div>
                <div class="fw-medium">{$USER.langinterface}</div>
            </div>
            {/if}
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('birthday')}:</div>
                <div class="fw-medium">{$USER.birthday}</div>
            </div>
            {if $SHOW_GROUP_MANAGE}
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('group_manage_count')}:</div>
                <div class="fw-medium">
                    <a href="{$URL_GROUPS}" title="{$LANG->getModule('group_manage_list')}">{$USER.group_manage}</a>
                </div>
            </div>
            {/if}
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('st_login2')}:</div>
                <div class="fw-medium">{$USER.st_login}</div>
            </div>
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('login_name')}:</div>
                <div class="fw-medium">{$USER.login_name}</div>
            </div>
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('2step_status')}:</div>
                <div class="fw-medium">{$USER.active2step} (<a href="{$URL_2STEP}">{$LANG->getModule('2step_link')}</a>)</div>
            </div>
            <div class="col-lg-6">
                <div class="text-muted">{$LANG->getModule('last_login')}:</div>
                <div class="fw-medium">{$USER.last_login}</div>
            </div>
        </div>
    </div>
</div>
{if not empty($CUSTOM_FIELDS)}
<div class="card mb-3">
    <div class="card-body">
        <div class="h5 border-bottom mb-3 pb-3">
            {$LANG->getModule('editcensor_info_custom')}
        </div>
        <div class="row g-2 g-lg-3">
            {foreach from=$CUSTOM_FIELDS item=field}
            <div class="col-lg-6">
                <div class="text-muted">{$field.title}:</div>
                <div class="fw-medium">{$field.value}</div>
            </div>
            {/foreach}
        </div>
    </div>
</div>
{/if}
    </div>
</div>
