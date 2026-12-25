<div class="vct">
    <h1 class="visually-hidden">{$CONFIG.form_title}</h1>
    <div class="row g-3 mb-4">
        {if $HOTLINE}
        <div class="col-sm-6 col-lg"><div class="vct-card vct-info">
            <span class="vct-icon vct-blue"><i class="fa-solid fa-phone"></i></span>
            <h2>{$LANG->getModule('card_hotline')}</h2>
            {foreach $HOTLINE as $item}<div><a href="tel:{$item.tel}">{$item.text}</a></div>{/foreach}
        </div></div>
        {/if}
        {if $EMAILS}
        <div class="col-sm-6 col-lg"><div class="vct-card vct-info">
            <span class="vct-icon vct-cyan"><i class="fa-regular fa-envelope"></i></span>
            <h2>{$LANG->getModule('card_email')}</h2>
            {foreach $EMAILS as $item}<div><a href="mailto:{$item}">{$item}</a></div>{/foreach}
        </div></div>
        {/if}
        {if $OFFICE}
        <div class="col-sm-6 col-lg"><div class="vct-card vct-info">
            <span class="vct-icon vct-green"><i class="fa-solid fa-location-dot"></i></span>
            <h2>{$LANG->getModule('card_office')}</h2>
            {foreach $OFFICE as $item}<div>{$item}</div>{/foreach}
        </div></div>
        {/if}
        {if $WORKTIME}
        <div class="col-sm-6 col-lg"><div class="vct-card vct-info">
            <span class="vct-icon vct-blue"><i class="fa-regular fa-clock"></i></span>
            <h2>{$LANG->getModule('card_time')}</h2>
            {foreach $WORKTIME as $item}<div>{$item}</div>{/foreach}
        </div></div>
        {/if}
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="vct-card vct-box">
                <h2 class="vct-title">{$CONFIG.form_title}</h2>
                <p class="vct-muted mb-4">{$CONFIG.form_intro}</p>
                <form method="post" action="{$ACTION}" data-toggle="ajax-form" data-precheck="nv_precheck_form" novalidate{$CAPTCHA_ATTRS}>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="fname">{$LANG->getModule('name')} *</label>
                            <input class="form-control" type="text" name="fname" id="fname" value="{$USER.name}" {if $smarty.const.NV_IS_USER}disabled{/if} data-valid data-error-type="feedback" maxlength="100" autocomplete="name" placeholder="{$LANG->getModule('name_ph')}">
                            <div class="invalid-feedback">{$LANG->getModule('error_name')}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fphone">{$LANG->getModule('phone')} *</label>
                            <input class="form-control" type="tel" name="fphone" id="fphone" value="{$USER.phone}" data-valid data-error-type="feedback" maxlength="20" autocomplete="tel" placeholder="{$LANG->getModule('phone_ph')}">
                            <div class="invalid-feedback">{$LANG->getModule('error_phone')}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="femail">{$LANG->getModule('email')} *</label>
                            <input class="form-control" type="email" name="femail" id="femail" value="{$USER.email}" {if $smarty.const.NV_IS_USER}disabled{/if} data-valid="email" data-error-type="feedback" maxlength="100" autocomplete="email" placeholder="{$LANG->getModule('email_ph')}">
                            <div class="invalid-feedback">{$LANG->getModule('error_email')}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fcat">{$LANG->getModule('topic')}</label>
                            <select class="form-select" name="fcat" id="fcat">
                                {foreach $TOPICS as $topic}<option value="{$topic.id}"{if $topic.id == $SELECTED} selected{/if}>{$topic.title}</option>{/foreach}
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="fcon">{$LANG->getModule('content')} *</label>
                            <textarea class="form-control" name="fcon" id="fcon" rows="4" maxlength="5000" data-valid data-error-type="feedback" placeholder="{$LANG->getModule('content_ph')}"></textarea>
                            <div class="invalid-feedback">{$LANG->getModule('error_content')}</div>
                        </div>
                    </div>
                    <div class="vct-trap" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                    <div class="form-check my-3">
                        <input class="form-check-input" type="checkbox" name="agree" value="1" id="agree" data-valid="checkbox" data-min="1" data-max="1" data-error-type="feedback">
                        <label class="form-check-label vct-muted small" for="agree">{$CONFIG.consent}</label>
                        <div class="invalid-feedback">{$LANG->getModule('error_agree')}</div>
                    </div>
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <button type="submit" class="btn vct-btn">{$LANG->getModule('send')} <i class="fa-regular fa-paper-plane ms-1"></i></button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="vct-card vct-box">
                <h2 class="vct-title">{$CONFIG.support_title}</h2>
                <p class="vct-muted">{$CONFIG.support_intro}</p>
                {foreach $BRANCHES as $branch}
                <p class="mb-2"><strong>{$branch.title}:</strong> {$branch.address}</p>
                {/foreach}
                {if $CONFIG.emergency}
                <p class="mb-2"><strong>{$LANG->getModule('emergency')}:</strong> {$CONFIG.emergency}</p>
                {/if}
                {if $SOCIALS}
                <div class="d-flex gap-2 my-3">
                    {foreach $SOCIALS as $social}
                    <a class="vct-social" href="{$social.url}" target="_blank" rel="noopener" aria-label="{$social.name}">{if $social.icon}<i class="fa-brands {$social.icon}"></i>{else}<b>Zalo</b>{/if}</a>
                    {/foreach}
                </div>
                {/if}
                {if $MAPS}
                {if count($MAPS) > 1}
                <div class="d-flex flex-wrap gap-2 mb-2" role="group" aria-label="{$LANG->getModule('map_title')}">
                    {foreach $MAPS as $i => $map}
                    <button type="button" class="btn btn-sm btn-outline-primary{if $i == 0} active{/if}" data-vct-map="{$map.map_url}">{$map.title}</button>
                    {/foreach}
                </div>
                {/if}
                <iframe class="vct-map" id="vct-map" src="{$MAPS[0].map_url}" title="{$LANG->getModule('map_title')}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                {/if}
            </div>
        </div>
    </div>
</div>
