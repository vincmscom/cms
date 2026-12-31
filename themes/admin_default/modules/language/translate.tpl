<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link{if $TAB eq 'content' or $TAB eq 'items' or $TAB eq 'edit'} active{/if}" href="{$BASE_URL}&amp;tab=content">{$LANG->getModule('i18n_tab_content')}</a></li>
    <li class="nav-item"><a class="nav-link{if $TAB eq 'ui'} active{/if}" href="{$BASE_URL}&amp;tab=ui">{$LANG->getModule('i18n_tab_ui')}</a></li>
    {if $IS_GODADMIN}<li class="nav-item"><a class="nav-link{if $TAB eq 'settings'} active{/if}" href="{$BASE_URL}&amp;tab=settings">{$LANG->getModule('i18n_tab_settings')}</a></li>{/if}
</ul>

{if not $IS_SHARED and $TAB neq 'settings'}
<div class="alert alert-info">{$LANG->getModule('i18n_not_enabled')}</div>
{/if}

{if $TAB eq 'settings'}
<form method="post" class="ajax-submit" action="{$BASE_URL}" novalidate>
    <input type="hidden" name="action" value="settings">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="card border-primary border-3 border-bottom-0 border-start-0 border-end-0 mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('i18n_mode')}</div>
        <div class="card-body">
            <p class="text-muted">{$LANG->getModule('i18n_mode_note')}</p>
            {if empty($GCONFIG.lang_multi)}<div class="alert alert-warning">{$LANG->getModule('i18n_need_lang_multi')}</div>{/if}
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" name="i18n_shared" value="1" id="i18n_shared"{if $IS_SHARED} checked{/if}>
                <label class="form-check-label" for="i18n_shared">{$LANG->getModule('i18n_shared')}</label>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="i18n_source">{$LANG->getModule('i18n_source')}</label>
                <div class="col-sm-6">
                    <select class="form-select" name="i18n_source" id="i18n_source">
                        {foreach from=$GCONFIG.setup_langs item=l}
                        <option value="{$l}"{if $l eq $SOURCE_LANG} selected{/if}>{$LANGUAGE_ARRAY[$l].name|default:$l} ({$l})</option>
                        {/foreach}
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-3 col-form-label">{$LANG->getModule('i18n_langs')}</div>
                <div class="col-sm-9">
                    <div class="form-text mb-2">{$LANG->getModule('i18n_langs_note')}</div>
                    <div class="border rounded p-2" style="max-height: 260px; overflow: auto;">
                        <div class="row">
                            {foreach from=$LANG_OPTIONS item=o}
                            {if $o.key neq $SOURCE_LANG}
                            <div class="col-sm-6 col-lg-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="i18n_langs[]" value="{$o.key}" id="il_{$o.key}"{if $o.checked} checked{/if}>
                                    <label class="form-check-label" for="il_{$o.key}">{$o.name} ({$o.key}){if not $o.has_ui} <span class="badge text-bg-warning">{$LANG->getModule('i18n_no_ui')}</span>{/if}{if $o.is_setup} <span class="badge text-bg-secondary">{$LANG->getModule('i18n_is_setup')}</span>{/if}</label>
                                </div>
                            </div>
                            {/if}
                            {/foreach}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-primary border-3 border-bottom-0 border-start-0 border-end-0 mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('i18n_ai')}</div>
        <div class="card-body">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="provider">{$LANG->getModule('i18n_provider')}</label>
                <div class="col-sm-6">
                    <select class="form-select" name="provider" id="provider">
                        {foreach from=$PROVIDERS item=p}
                        <option value="{$p}"{if $p eq $CFG.provider} selected{/if}>{$LANG->getModule("i18n_provider_`$p`")}</option>
                        {/foreach}
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="api_key">{$LANG->getModule('i18n_api_key')}</label>
                <div class="col-sm-6">
                    <input type="password" class="form-control" name="api_key" id="api_key" value="" autocomplete="new-password" placeholder="{if $CFG.has_key}{$LANG->getModule('i18n_api_key_saved')}{/if}">
                    <div class="form-text">{$LANG->getModule('i18n_api_key_note')}</div>
                    {if $CFG.has_key}
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="api_key_delete" value="1" id="api_key_delete">
                        <label class="form-check-label" for="api_key_delete">{$LANG->getModule('i18n_api_key_delete')}</label>
                    </div>
                    {/if}
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="model">{$LANG->getModule('i18n_model')}</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="model" id="model" value="{$CFG.model}" placeholder="claude-opus-5-6">
                    <div class="form-text">{$LANG->getModule('i18n_model_note')}</div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="effort">{$LANG->getModule('i18n_effort')}</label>
                <div class="col-sm-6">
                    <select class="form-select" name="effort" id="effort">
                        {foreach from=['low', 'medium', 'high', 'xhigh', 'max'] item=e}
                        <option value="{$e}"{if $e eq $CFG.effort} selected{/if}>{$e}</option>
                        {/foreach}
                    </select>
                    <div class="form-text">{$LANG->getModule('i18n_effort_note')}</div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="api_url">{$LANG->getModule('i18n_api_url')}</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="api_url" id="api_url" value="{$CFG.api_url}">
                    <div class="invalid-feedback"></div>
                    <div class="form-text">{$LANG->getModule('i18n_api_url_note')}</div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="tone">{$LANG->getModule('i18n_tone')}</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="tone" id="tone" value="{$CFG.tone}" placeholder="{$LANG->getModule('i18n_tone_ph')}">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="glossary">{$LANG->getModule('i18n_glossary')}</label>
                <div class="col-sm-6">
                    <textarea class="form-control" name="glossary" id="glossary" rows="5" placeholder="Tử vi = Tu Vi astrology&#10;VinCMS">{$CFG.glossary}</textarea>
                    <div class="form-text">{$LANG->getModule('i18n_glossary_note')}</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-6 offset-sm-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="auto" value="1" id="auto"{if $CFG.auto} checked{/if}>
                        <label class="form-check-label" for="auto">{$LANG->getModule('i18n_auto')}</label>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="batch_seconds">{$LANG->getModule('i18n_batch_seconds')}</label>
                <div class="col-sm-3">
                    <input type="number" class="form-control" name="batch_seconds" id="batch_seconds" value="{$CFG.batch_seconds}" min="5" max="60">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
                </div>
            </div>
        </div>
    </div>
</form>
<form method="post" class="ajax-submit" action="{$BASE_URL}" novalidate>
    <input type="hidden" name="action" value="test">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <button type="submit" class="btn btn-secondary">{$LANG->getModule('i18n_test')}</button>
</form>
{/if}

{if $TAB eq 'content'}
<div class="d-flex flex-wrap gap-2 mb-3">
    <form method="post" class="ajax-submit" action="{$BASE_URL}" novalidate>
        <input type="hidden" name="action" value="process">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <button type="submit" class="btn btn-primary"{if not $IS_SHARED} disabled{/if}>{$LANG->getModule('i18n_process')}</button>
    </form>
    <form method="post" class="ajax-submit" action="{$BASE_URL}" novalidate>
        <input type="hidden" name="action" value="scan">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <button type="submit" class="btn btn-secondary"{if not $IS_SHARED} disabled{/if}>{$LANG->getModule('i18n_scan')}</button>
    </form>
</div>
<div class="card mb-4">
    <div class="card-header fs-5 fw-medium">{$LANG->getModule('i18n_types')}</div>
    <div class="card-body">
        <div class="table-responsive table-card">
            <table class="table table-striped align-middle mb-0">
                <thead class="text-muted">
                    <tr>
                        <th>{$LANG->getModule('i18n_type')}</th>
                        <th>{$LANG->getModule('i18n_fields')}</th>
                        {foreach from=$VLANGS item=l}<th class="text-center">{$l}</th>{/foreach}
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$ROWS item=row}
                    <tr>
                        <td><strong>{$row.module}</strong> / {$row.label} <span class="text-muted small">({$row.type})</span></td>
                        <td class="small text-muted">{$row.fields}</td>
                        {foreach from=$VLANGS item=l}
                        <td class="text-center text-nowrap small">
                            <span class="badge text-bg-success" title="{$LANG->getModule('i18n_state_1')}">{$row.stats[$l][1]|default:0}</span>
                            <span class="badge text-bg-warning" title="{$LANG->getModule('i18n_state_0')}">{$row.stats[$l][0]|default:0}</span>
                            {if !empty($row.stats[$l][2])}<span class="badge text-bg-danger" title="{$LANG->getModule('i18n_state_2')}">{$row.stats[$l][2]}</span>{/if}
                        </td>
                        {/foreach}
                        <td class="text-nowrap text-end">
                            {if $IS_SHARED and !empty($VLANGS)}
                            <a class="btn btn-sm btn-secondary" href="{$BASE_URL}&amp;tab=items&amp;module={$row.module|escape:'url'}&amp;type={$row.type}">{$LANG->getModule('i18n_view_items')}</a>
                            {if $row.type neq '_str'}
                            <form method="post" class="ajax-submit d-inline" action="{$BASE_URL}" novalidate>
                                <input type="hidden" name="action" value="requeue">
                                <input type="hidden" name="checkss" value="{$CHECKSS}">
                                <input type="hidden" name="module" value="{$row.module}">
                                <input type="hidden" name="type" value="{$row.type}">
                                <input type="hidden" name="force" value="1">
                                <button type="submit" class="btn btn-sm btn-secondary">{$LANG->getModule('i18n_requeue')}</button>
                            </form>
                            {/if}
                            {/if}
                        </td>
                    </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
        <div class="form-text mt-2">{$LANG->getModule('i18n_types_note')}</div>
    </div>
</div>
{if !empty($ERRORS)}
<div class="card mb-4">
    <div class="card-header fs-6 fw-medium text-danger">{$LANG->getModule('i18n_errors')}</div>
    <div class="card-body">
        <ul class="mb-0 small">
            {foreach from=$ERRORS item=e}
            <li>{$e.module}/{$e.item_type} #{$e.item_id} ({$e.lang}): {$e.error|escape}</li>
            {/foreach}
        </ul>
    </div>
</div>
{/if}
{if !empty($USAGE)}
<div class="card">
    <div class="card-header fs-6 fw-medium">{$LANG->getModule('i18n_usage')}</div>
    <div class="card-body">
        <table class="table table-sm mb-0">
            <thead><tr><th>{$LANG->getModule('i18n_day')}</th><th>{$LANG->getModule('i18n_model')}</th><th class="text-end">{$LANG->getModule('i18n_requests')}</th><th class="text-end">{$LANG->getModule('i18n_chars')}</th></tr></thead>
            <tbody>
                {foreach from=$USAGE item=u}
                <tr><td>{$u.day}</td><td>{$u.provider} {$u.model}</td><td class="text-end">{$u.requests}</td><td class="text-end">{$u.chars}</td></tr>
                {/foreach}
            </tbody>
        </table>
    </div>
</div>
{/if}
{/if}

{if $TAB eq 'items'}
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center">
        <span class="fs-5 fw-medium me-auto">{$ITEMS_MODULE} / {$ITEMS_LABEL}</span>
        <form method="get" action="{$smarty.const.NV_BASE_ADMINURL}index.php" class="d-flex gap-2">
            <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
            <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="{$MODULE_NAME}">
            <input type="hidden" name="{$smarty.const.NV_OP_VARIABLE}" value="{$OP}">
            <input type="hidden" name="tab" value="items">
            <input type="hidden" name="module" value="{$ITEMS_MODULE}">
            <input type="hidden" name="type" value="{$ITEMS_TYPE}">
            <select name="lang" class="form-select form-select-sm">
                {foreach from=$VLANGS item=l}<option value="{$l}"{if $l eq $ITEMS_LANG} selected{/if}>{$LANGUAGE_ARRAY[$l].name|default:$l}</option>{/foreach}
            </select>
            <input type="text" name="q" value="{$ITEMS_Q}" class="form-control form-control-sm" placeholder="{$LANG->getGlobal('search')}">
            <button type="submit" class="btn btn-sm btn-primary">{$LANG->getGlobal('search')}</button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card">
            <table class="table table-striped align-middle mb-0">
                <thead class="text-muted">
                    <tr>
                        <th style="width: 10%">ID</th>
                        <th style="width: 40%">{$SOURCE_LANG}</th>
                        <th style="width: 40%">{$ITEMS_LANG}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$ITEMS item=it}
                    <tr>
                        <td class="small text-muted">{$it.id|truncate:12:'…'}</td>
                        <td>{$it.source}</td>
                        <td>
                            {if $it.tr neq ''}{$it.tr}{else}<span class="text-muted">{$LANG->getModule('i18n_no_translation')}</span>{/if}
                            {if $it.manual} <span class="badge text-bg-info">{$LANG->getModule('i18n_locked')}</span>{/if}
                            {if $it.state eq '2'} <span class="badge text-bg-danger">{$LANG->getModule('i18n_state_2')}</span>{elseif $it.state eq '0'} <span class="badge text-bg-warning">{$LANG->getModule('i18n_state_0')}</span>{/if}
                        </td>
                        <td class="text-end"><a class="btn btn-sm btn-secondary" href="{$BASE_URL}&amp;tab=edit&amp;module={$it.module|escape:'url'}&amp;type={$ITEMS_TYPE}&amp;id={$it.id|escape:'url'}&amp;lang={$ITEMS_LANG}">{$LANG->getGlobal('edit')}</a></td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="4" class="text-muted">{$LANG->getModule('i18n_empty')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
        {if !empty($GENERATE_PAGE)}<div class="mt-3">{$GENERATE_PAGE}</div>{/if}
    </div>
</div>
{/if}

{if $TAB eq 'edit'}
<form method="post" class="ajax-submit" action="{$BASE_URL}" novalidate>
    <input type="hidden" name="action" value="save_item">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <input type="hidden" name="module" value="{$EDIT.module}">
    <input type="hidden" name="type" value="{$EDIT.type}">
    <input type="hidden" name="id" value="{$EDIT.id}">
    <input type="hidden" name="lang" value="{$EDIT.lang}">
    <div class="card">
        <div class="card-header fs-5 fw-medium">{$EDIT.module} / {$EDIT.label} #{$EDIT.id|truncate:12:'…'} → {$LANGUAGE_ARRAY[$EDIT.lang].name|default:$EDIT.lang}</div>
        <div class="card-body">
            <p class="form-text">{$LANG->getModule('i18n_edit_note')}</p>
            {foreach from=$FIELDS item=f}
            <div class="row mb-4">
                <div class="col-12 fw-medium mb-1">{$f.name} <span class="text-muted small">({$f.type})</span></div>
                <div class="col-md-6">
                    <div class="border rounded p-2 bg-body-tertiary small" style="max-height: 300px; overflow: auto; white-space: pre-wrap;">{$f.source|escape}</div>
                </div>
                <div class="col-md-6">
                    {if $f.type eq 'html'}
                    <textarea class="form-control font-monospace small" name="tr[{$f.name}]" rows="10">{$f.value|escape}</textarea>
                    {else}
                    <textarea class="form-control" name="tr[{$f.name}]" rows="{if $f.type eq 'alias'}1{else}2{/if}">{$f.value|escape}</textarea>
                    {/if}
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="lock[{$f.name}]" value="1" id="lock_{$f.name}"{if $f.locked} checked{/if}>
                        <label class="form-check-label" for="lock_{$f.name}">{$LANG->getModule('i18n_lock')}</label>
                    </div>
                </div>
            </div>
            {/foreach}
            <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
            <a class="btn btn-secondary" href="{$BASE_URL}&amp;tab=items&amp;module={$EDIT.module|escape:'url'}&amp;type={$EDIT.type}&amp;lang={$EDIT.lang}">{$LANG->getGlobal('back')}</a>
        </div>
    </div>
</form>
{/if}

{if $TAB eq 'ui'}
<div class="card">
    <div class="card-header fs-5 fw-medium">{$LANG->getModule('i18n_tab_ui')}</div>
    <div class="card-body">
        <p class="form-text">{$LANG->getModule('i18n_ui_note')}</p>
        {if empty($UI_LANGS)}
        <div class="alert alert-info">{$LANG->getModule('i18n_ui_no_langs')}</div>
        {else}
        <div class="table-responsive table-card">
            <table class="table table-striped align-middle mb-0">
                <thead class="text-muted">
                    <tr><th>{$LANG->getModule('i18n_file')}</th>{foreach from=$UI_LANGS item=l}<th class="text-center">{$l}</th>{/foreach}</tr>
                </thead>
                <tbody>
                    {foreach from=$UI item=row}
                    <tr>
                        <td class="small">{$row.label}</td>
                        {foreach from=$row.langs key=l item=st}
                        <td class="text-center text-nowrap">
                            {if $st.missing eq 0}
                            <span class="badge text-bg-success">{$LANG->getModule('i18n_ui_full')}</span>
                            {else}
                            <form method="post" class="ajax-submit d-inline" action="{$BASE_URL}&amp;tab=ui" novalidate>
                                <input type="hidden" name="action" value="ui">
                                <input type="hidden" name="checkss" value="{$CHECKSS}">
                                <input type="hidden" name="file" value="{$row.key}">
                                <input type="hidden" name="lang" value="{$l}">
                                <button type="submit" class="btn btn-sm btn-{if $st.exists}secondary{else}primary{/if}"{if not $IS_GODADMIN} disabled{/if}>{$LANG->getModule('i18n_ui_translate', $st.missing)}</button>
                            </form>
                            {/if}
                        </td>
                        {/foreach}
                    </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
        {/if}
    </div>
</div>
{/if}
