<article class="wl wl-detail">
    {if $DATA.hidden}<div class="alert alert-warning mb-0">{$LANG->getModule('hidden_preview')}</div>{/if}
    <header class="wl-hero">
        {include file='logo.tpl' row=$DATA}
        <div class="wl-hero-text">
            <h1 class="fs-3 fw-semibold mb-1">{$DATA.title}</h1>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <a class="wl-badge" href="{$CAT.link}" style="--wl-color:{$DATA.color}">{$DATA.cat_title}</a>
                <span class="wl-state is-{$DATA.state|default:'none'}">{$LANG->getModule("state_`$DATA.state`")}</span>
                <span class="wl-domain">{$DATA.domain}</span>
                {if not empty($DATA.edit_link)}<a class="small" href="{$DATA.edit_link}">{$LANG->getGlobal('edit')}</a>{/if}
            </div>
            {if not empty($DATA.hometext)}<p class="mb-0">{$DATA.hometext}</p>{/if}
        </div>
        <div class="wl-hero-actions">
            <a class="btn wl-cta" href="{$DATA.go}" target="_blank" rel="{$DATA.rel}">{$LANG->getModule('visit')} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
            <button type="button" class="btn btn-outline-secondary" data-wl-copy="{$DATA.url}" data-done="{$LANG->getModule('copied')}"><i class="fa-regular fa-copy" aria-hidden="true"></i> <span>{$LANG->getModule('copy_url')}</span></button>
            {if not empty($REPORT)}
            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#wl-report" aria-expanded="false" aria-controls="wl-report"><i class="fa-solid fa-triangle-exclamation text-danger" aria-hidden="true"></i> {$LANG->getModule('report_short')}</button>
            {/if}
        </div>
    </header>

    {if $DATA.warning}<div class="alert alert-warning mb-0">{$LANG->getModule('warning')}</div>{/if}

    {if not empty($REPORT)}
    <div class="collapse" id="wl-report">
        <form class="wl-box" method="post" action="{$REPORT.action}" data-toggle="ajax-form" data-precheck="nv_precheck_form" novalidate{$REPORT.attrs}>
            <h2 class="wl-box-title">{$LANG->getModule('report')}</h2>
            <input type="hidden" name="checkss" value="{$REPORT.checkss}">
            <input type="hidden" name="id" value="{$DATA.id}">
            <div class="mb-3">
                <label class="form-label" for="wl-reason">{$LANG->getModule('reason')}</label>
                <select class="form-select" name="reason" id="wl-reason">
                    {foreach from=$REPORT.reasons item=r}<option value="{$r}">{$LANG->getModule("reason_`$r`")}</option>{/foreach}
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="wl-note">{$LANG->getModule('note')}</label>
                <textarea class="form-control" name="note" id="wl-note" rows="3" maxlength="500"></textarea>
            </div>
            <button type="submit" class="btn btn-secondary">{$LANG->getModule('send_report')}</button>
        </form>
    </div>
    {/if}

    <div class="wl-columns">
        <div class="wl-col-main">
            <div class="wl-tiles">
                <div class="wl-box"><span><i class="fa-solid fa-arrow-pointer" aria-hidden="true"></i> {$LANG->getModule('total_clicks')}</span><strong>{$DATA.hitsfull}</strong></div>
                <div class="wl-box"><span><i class="fa-solid fa-signal" aria-hidden="true"></i> {$LANG->getModule('link_state')}</span><strong>{$LANG->getModule("state_`$DATA.state`")}</strong></div>
                <div class="wl-box"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {$LANG->getModule('updated')}</span><strong><time>{$DATA.date}</time></strong></div>
            </div>
            {if not empty($DATA.bodyhtml)}<div class="wl-box wl-body clearfix">{$DATA.bodyhtml}</div>{/if}
        </div>
        <aside class="wl-col-side">
            {if not empty($RELATED)}
            <section class="wl-box">
                <h2 class="wl-box-title">{$LANG->getModule('related')}</h2>
                <ul class="wl-mini">
                    {foreach from=$RELATED item=r}<li>{include file='logo.tpl' row=$r}<a href="{$r.link}">{$r.title}</a></li>{/foreach}
                </ul>
            </section>
            {/if}
            <section class="wl-box">
                <h2 class="wl-box-title">{$LANG->getModule('stats')}</h2>
                <dl class="wl-stats">
                    <div><dt>{$LANG->getModule('today')}</dt><dd>{$STATS.today}</dd></div>
                    <div><dt>{$LANG->getModule('days7')}</dt><dd>{$STATS.week}</dd></div>
                    <div><dt>{$LANG->getModule('days30')}</dt><dd>{$STATS.month}</dd></div>
                </dl>
            </section>
        </aside>
    </div>
</article>
