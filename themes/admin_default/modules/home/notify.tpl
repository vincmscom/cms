{if $MESSAGE neq ''}
<div class="alert alert-{if $IS_ERROR}danger{else}success{/if}">{$MESSAGE}</div>
{/if}
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header fs-5 fw-medium">{$LANG->getModule('zalo_title')}</div>
            <div class="card-body">
                <form method="post" action="{$FORM_ACTION}" autocomplete="off">
                    <input type="hidden" name="checkss" value="{$CHECKSS}">
                    <input type="hidden" name="action" value="save">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="tb_active" name="active" value="1"{if $DATA.active} checked{/if}>
                        <label class="form-check-label" for="tb_active">{$LANG->getModule('active')}</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tb_token">{$LANG->getModule('token')}</label>
                        <input type="password" class="form-control" id="tb_token" name="token" value="" autocomplete="new-password">
                        <div class="form-text">{if $HAS_TOKEN}{$LANG->getModule('token_saved')}{else}{$LANG->getModule('token_note')}{/if}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tb_recipients">{$LANG->getModule('recipients')}</label>
                        <textarea class="form-control" id="tb_recipients" name="recipients" rows="4">{$RECIPIENTS|escape}</textarea>
                        <div class="form-text">{$LANG->getModule('recipients_note')}</div>
                    </div>
                    <div class="mb-3">
                        <div class="form-label">{$LANG->getModule('modules')}</div>
                        {foreach from=$MODULES key=name item=mod}
                        <div class="form-check">
                            <input type="hidden" name="all_modules[]" value="{$name}">
                            <input class="form-check-input" type="checkbox" id="tb_m_{$name}" name="modules[]" value="{$name}"{if $mod.on} checked{/if}>
                            <label class="form-check-label" for="tb_m_{$name}">{$mod.title|escape}</label>
                        </div>
                        {/foreach}
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="tb_link" name="send_link" value="1"{if $DATA.send_link} checked{/if}>
                        <label class="form-check-label" for="tb_link">{$LANG->getModule('send_link')}</label>
                    </div>
                    <button type="submit" class="btn btn-primary">{$LANG->getModule('save')}</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header fs-5 fw-medium">{$LANG->getModule('zalo_status')}</div>
            <div class="card-body">
                {if $PROBLEMS}
                <div class="alert alert-warning">{foreach from=$PROBLEMS item=why}<div>{$LANG->getModule($why)}</div>{/foreach}</div>
                {/if}
                <p class="mb-1">{$LANG->getModule('pending')}: <strong>{$PENDING}</strong></p>
                <p class="mb-1">{$LANG->getModule('last_run')}: <strong>{if $LAST_RUN}{$LAST_RUN}{else}{$LANG->getModule('none')}{/if}</strong></p>
                <p class="mb-1">{$LANG->getModule('last_sent')}: <strong>{if $LAST_SENT}{$LAST_SENT}{else}{$LANG->getModule('none')}{/if}</strong></p>
                {if $LAST_ERROR neq ''}<p class="text-danger mb-1">{$LANG->getModule('last_error')}: {$LAST_ERROR}</p>{/if}
                <div class="d-flex flex-wrap gap-2 mt-3">
                    {foreach from=['find', 'test', 'push'] item=act}
                    <form method="post" action="{$FORM_ACTION}">
                        <input type="hidden" name="checkss" value="{$CHECKSS}">
                        <input type="hidden" name="action" value="{$act}">
                        <button type="submit" class="btn btn-outline-primary">{$LANG->getModule($act)}</button>
                    </form>
                    {/foreach}
                </div>
            </div>
        </div>
    </div>
</div>
