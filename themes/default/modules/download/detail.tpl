<div class="dl-wrap">
<div class="dl-layout dl-right{if empty($SIDEBAR)} dl-full{/if}">
<article class="dl-main">
    {if $DATA.draft}<div class="alert alert-warning">{$LANG->getModule('draft_preview')}</div>{/if}
    <header class="dl-box dl-head">
        <div class="dl-head-top">
            {if not empty($DATA.image)}<img class="dl-cover" src="{$DATA.image}" alt="{$DATA.imagealt}" fetchpriority="high">{else}<span class="dl-ficon dl-lg dl-f-{$DATA.fmt}" aria-hidden="true"><b>{if empty($DATA.ext)}LINK{else}{$DATA.ext|upper}{/if}</b></span>{/if}
            <div class="dl-info">
                <h1>{$DATA.title}</h1>
                <div class="dl-badges"><a href="{$DATA.cat_link}">{$DATA.cat_title}</a>{if not empty($DATA.version)}<span class="dl-b2">{$DATA.version}</span>{/if}<span class="dl-b3">{$LANG->getModule('free')}</span></div>
                <dl class="dl-facts">
                    {if not empty($DATA.size_text)}<div><dt>{$LANG->getModule('size_label')}</dt><dd>{$DATA.size_text}</dd></div>{/if}
                    {if not empty($DATA.ext)}<div><dt>{$LANG->getModule('format')}</dt><dd>{$DATA.ext|upper}</dd></div>{/if}
                    <div><dt>{$LANG->getModule('updated')}</dt><dd>{$DATA.date}</dd></div>
                    <div><dt>{$LANG->getModule('downloads')}</dt><dd>{$DATA.hits_text}</dd></div>
                    <div><dt>{$LANG->getModule('views')}</dt><dd>{$DATA.hitsview}</dd></div>
                    {if not empty($DATA.language)}<div><dt>{$LANG->getModule('language')}</dt><dd>{$DATA.language}</dd></div>{/if}
                    {if not empty($DATA.author)}<div><dt>{$LANG->getModule('author')}</dt><dd>{$DATA.author}</dd></div>{/if}
                    {if not empty($DATA.requirements)}<div><dt>{$LANG->getModule('requirements')}</dt><dd>{$DATA.requirements}</dd></div>{/if}
                </dl>
            </div>
        </div>
        <div class="dl-rate" data-url="{$REPORT.action}" data-checkss="{$REPORT.checkss}" data-id="{$REPORT.id}" data-error="{$LANG->getModule('report_error')}">
            <span>{$LANG->getModule('rating')}:</span>
            <span class="dl-stars">{for $i=1 to 5}<button type="button" data-score="{$i}" class="{if $i <= $DATA.stars}on{/if}" aria-label="{$i}/5"><i class="fa-solid fa-star"></i></button>{/for}</span>
            <span><b class="dl-score">{$DATA.score}</b> (<span class="dl-num">{$DATA.rating_num}</span>)</span>
            <span class="dl-rate-mess" role="status"></span>
        </div>
        <div class="dl-actions">
            {if not empty($FILES)}
                {if not $CAN_DOWNLOAD}
                    {if $IS_USER}<span class="text-danger">{$LANG->getModule('no_permission')}</span>{else}<a class="btn dl-gradient dl-big" href="{$LOGIN_URL}" rel="nofollow">{$LANG->getModule('login_to_download')}</a>{/if}
                {elseif count($FILES) eq 1}
                    <a class="btn dl-gradient dl-big" href="{$FILES[0].link}" rel="nofollow">{$LANG->getModule('download_now')}{if not empty($DATA.size_text)} ({$DATA.size_text}){/if} <i class="fa-solid fa-download"></i></a>
                    {if not empty($FILES[0].preview)}<a class="btn dl-outline" href="{$FILES[0].preview}" target="_blank" rel="nofollow noopener"><i class="fa-regular fa-eye"></i> {$LANG->getModule('preview')}</a>{/if}
                {else}
                    <a class="btn dl-gradient dl-big" href="#download-files">{$LANG->getModule('download_now')} <i class="fa-solid fa-download"></i></a>
                {/if}
            {/if}
            <button type="button" class="btn dl-outline dl-share" data-url="{$SHARE_URL}" data-title="{$DATA.title}" data-copied="{$LANG->getModule('share_copied')}"><i class="fa-solid fa-share-nodes"></i> <span>{$LANG->getModule('share')}</span></button>
            {if not empty($FILES)}<button type="button" class="btn dl-outline dl-report-open"><i class="fa-solid fa-triangle-exclamation"></i> {$LANG->getModule('report')}</button>{/if}
            {if not empty($DATA.edit_link)}<a class="btn btn-link btn-sm" href="{$DATA.edit_link}">{$LANG->getGlobal('edit')}</a>{/if}
        </div>
    </header>

    {if count($FILES) > 1}
    <section class="dl-box" id="download-files">
        <h2 class="dl-box-title">{$LANG->getModule('files')}</h2>
        <ul class="dl-list-mini">
            {foreach from=$FILES item=f}
            <li>
                <span class="dl-ficon dl-sm dl-f-{$f.fmt}" aria-hidden="true"><b>{if empty($f.ext)}LINK{else}{$f.ext|upper}{/if}</b></span>
                <div><span class="text-break">{$f.title}</span><small>{if not empty($f.size_text)}{$f.size_text} • {/if}{$LANG->getModule('downloads')}: {$f.hits}</small></div>
                {if not empty($f.preview)}<a class="dl-round" href="{$f.preview}" target="_blank" rel="nofollow noopener" aria-label="{$LANG->getModule('preview')}"><i class="fa-regular fa-eye"></i></a>{/if}
                {if $CAN_DOWNLOAD}<a class="dl-round" href="{$f.link}" rel="nofollow" aria-label="{$LANG->getModule('download')}: {$f.title}"><i class="fa-solid fa-download"></i></a>{/if}
            </li>
            {/foreach}
        </ul>
    </section>
    {/if}
    {if not empty($FILES)}
    <details class="dl-report dl-box">
        <summary class="text-danger"><i class="fa-solid fa-triangle-exclamation"></i> {$LANG->getModule('report')}</summary>
        <form method="post" action="{$REPORT.action}" class="card card-body mt-2 dl-report-form" data-error="{$LANG->getModule('report_error')}">
            <input type="hidden" name="checkss" value="{$REPORT.checkss}">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="dl-fid">{$LANG->getModule('report_file')}</label><select class="form-select" id="dl-fid" name="fid">{foreach from=$FILES item=f}<option value="{$f.fid}">{$f.title}</option>{/foreach}</select></div>
                <div class="col-md-6"><label class="form-label" for="dl-reason">{$LANG->getModule('report_reason')}</label><select class="form-select" id="dl-reason" name="reason">{foreach from=$REPORT.reasons item=r}<option value="{$r}">{$LANG->getModule("report_reason_`$r`")}</option>{/foreach}</select></div>
                <div class="col-12"><label class="form-label" for="dl-note">{$LANG->getModule('report_note')}</label><textarea class="form-control" id="dl-note" name="note" rows="2" maxlength="500"></textarea></div>
                <div class="col-12 d-flex flex-wrap align-items-center gap-2">
                    <img class="dl-captcha" src="{$REPORT.captcha}" alt="{$LANG->getModule('report_captcha')}" loading="lazy" role="button">
                    <input type="text" class="form-control w-auto" name="fcode" maxlength="{$REPORT.length}" size="8" required autocomplete="off" aria-label="{$LANG->getModule('report_captcha')}" placeholder="{$LANG->getModule('report_captcha')}">
                    <button type="submit" class="btn btn-danger">{$LANG->getModule('report_send')}</button>
                </div>
                <div class="col-12 dl-report-result d-none" role="status"></div>
            </div>
        </form>
    </details>
    {/if}

    <section class="dl-box">
        <h2 class="dl-tab">{$LANG->getModule('description')}</h2>
        {if not empty($DATA.hometext)}<p class="fw-semibold">{$DATA.hometext}</p>{/if}
        {if not empty($DATA.bodyhtml)}<div class="clearfix">{$DATA.bodyhtml}</div>{/if}
        {if not empty($DATA.changelog)}<div class="dl-changelog"><strong>{$LANG->getModule('changelog')}</strong><div>{$DATA.changelog}</div></div>{/if}
        {if not empty($GROUPS)}<div class="dl-tags mt-3">{foreach from=$GROUPS item=g}<a href="{$g.link}">{$g.title}</a>{/foreach}</div>{/if}
    </section>

    {if not empty($RELATED)}
    <section>
        <h2 class="dl-box-title">{$LANG->getModule('related')}</h2>
        <div class="dl-related">
            {foreach from=$RELATED item=r}
            <a href="{$r.link}"><span class="dl-ficon dl-sm dl-f-{$r.fmt}" aria-hidden="true"><b>{if empty($r.ext)}LINK{else}{$r.ext|upper}{/if}</b></span><span><strong>{$r.title}</strong><small>{$r.size_text}{if not empty($r.size_text)} • {/if}<i class="fa-solid fa-download"></i> {$r.hits_text}</small></span></a>
            {/foreach}
        </div>
    </section>
    {/if}
</article>
{if not empty($SIDEBAR)}<aside class="dl-side">{$SIDEBAR}</aside>{/if}
</div>
</div>
