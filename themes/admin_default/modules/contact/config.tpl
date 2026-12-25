<form class="card ajax-submit" method="post" action="{$PAGE_URL}" novalidate>
    <div class="card-body pt-4">
        {foreach $FIELDS as $name => $type}
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end" for="{$name}">{$LANG->getModule("cfg_`$name`")}</label>
            <div class="col-md-8">
                {if $type == 'area'}
                <textarea class="form-control" name="{$name}" id="{$name}" rows="3">{$DATA[$name]}</textarea>
                {else}
                <input class="form-control" type="text" name="{$name}" id="{$name}" value="{$DATA[$name]}" maxlength="250">
                {/if}
            </div>
        </div>
        {/foreach}
        <div class="row">
            <div class="col-md-8 offset-md-3">
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="notify_mail" value="1" id="notify_mail"{if $DATA.notify_mail} checked{/if}><label class="form-check-label" for="notify_mail">{$LANG->getModule('notify_mail')}</label></div>
                <input type="hidden" name="save" value="1">
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <button type="submit" class="btn btn-primary">{$LANG->getModule('save')}</button>
            </div>
        </div>
    </div>
</form>
