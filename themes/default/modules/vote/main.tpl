<div class="vv">
    <div class="vv-banner">
    <div>
        <h1>{$MCONFIG.banner_title}</h1>
        <p>{$MCONFIG.banner_intro}</p>
    </div>
    {if $ADD_URL}<a class="btn vv-btn" href="{$ADD_URL}"><i class="fa-solid fa-circle-plus"></i> {$LANG->getModule('create')}</a>{/if}
</div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <nav class="nav nav-pills">
            <a class="nav-link{if $TAB == ''} active{/if}" href="{$BASE_URL}">{$LANG->getModule('all')} ({$STATS.all})</a>
            <a class="nav-link{if $TAB == 'open'} active{/if}" href="{$BASE_URL}&amp;tab=open">{$LANG->getModule('open')} ({$STATS.open})</a>
            <a class="nav-link{if $TAB == 'ended'} active{/if}" href="{$BASE_URL}&amp;tab=ended">{$LANG->getModule('ended')} ({$STATS.ended})</a>
        </nav>
        <div class="d-flex flex-wrap gap-2">
            <input class="form-control w-auto" type="search" data-vv-q value="{$Q}" data-url="{$BASE_URL}" data-tab="{$TAB}" placeholder="{$LANG->getModule('search')}" aria-label="{$LANG->getModule('search')}" maxlength="100">
            <select class="form-select w-auto" data-vv-sort aria-label="{$LANG->getModule('sort_new')}">
                <option value="">{$LANG->getModule('sort_new')}</option>
                <option value="hot"{if $SORT == 'hot'} selected{/if}>{$LANG->getModule('sort_hot')}</option>
                <option value="ending"{if $SORT == 'ending'} selected{/if}>{$LANG->getModule('sort_ending')}</option>
            </select>
        </div>
    </div>

    {if $IS_HOME}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            {if $FEATURED}
            <div class="vv-card h-100">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div class="fw-bold text-uppercase">{$LANG->getModule('featured')} <span class="badge rounded-pill text-bg-success">{$LANG->getModule('open')}</span></div>
                    {if $FEATURED.end_text}<div class="vv-muted">{$LANG->getModule('deadline')}: {$FEATURED.end_text} • {$LANG->getModule('days_left', $FEATURED.days_left)}</div>{/if}
                </div>
                <h2 class="vv-question"><a href="{$FEATURED.url}">{$FEATURED.title}</a></h2>
                {$FEATURED_BOX}
            </div>
            {else}
            <div class="vv-card h-100 text-center vv-muted">{$LANG->getModule('empty')}</div>
            {/if}
        </div>
        <div class="col-lg-4 d-flex flex-column gap-3">
            <div class="vv-stats">
                <div class="fw-bold text-uppercase mb-3">{$LANG->getModule('stats')}</div>
                <div class="row text-center g-0">
                    <div class="col"><b>{$STATS.all}</b><small>{$LANG->getModule('stat_polls')}</small></div>
                    <div class="col"><b>{$STATS.votes|number_format:0:',':'.'}</b><small>{$LANG->getModule('stat_votes')}</small></div>
                    {if $MCONFIG.trust_value}<div class="col"><b>{$MCONFIG.trust_value}</b><small>{$MCONFIG.trust_label}</small></div>{/if}
                </div>
                {if $SECONDS}
                <div class="vv-countdown" data-vv-countdown="{$SECONDS}">
                    <div class="small fw-bold mb-1">{$LANG->getModule('countdown')}</div>
                    <div class="d-flex justify-content-center gap-3">
                        <div><b data-d>00</b><small>{$LANG->getModule('d')}</small></div>
                        <div><b data-h>00</b><small>{$LANG->getModule('h')}</small></div>
                        <div><b data-m>00</b><small>{$LANG->getModule('m')}</small></div>
                        <div><b data-s>00</b><small>{$LANG->getModule('s')}</small></div>
                    </div>
                </div>
                {/if}
            </div>
            {if $HOT}
            <div class="vv-card flex-grow-1">
                <div class="fw-bold text-uppercase mb-2">{$LANG->getModule('hot')}</div>
                {foreach $HOT as $i => $h}
                <a class="vv-hot" href="{$h.url}">
                    <span><strong>{$h.title}</strong><small class="vv-muted">• {$h.voters|number_format:0:',':'.'} {$LANG->getModule('turns')}</small></span>
                    <span class="vv-track"><span class="vv-bg{$i % 4}" style="width:{$h.width}%"></span></span>
                </a>
                {/foreach}
            </div>
            {/if}
        </div>
    </div>
    {/if}

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold text-uppercase mb-0">{$LANG->getModule('recent')}</h2>
        {if $IS_HOME}<a href="{$ALL_URL}">{$LANG->getModule('view_all')} <i class="fa-solid fa-arrow-right"></i></a>{/if}
    </div>
    <div class="row g-3">
        {foreach $LIST as $p}
        <div class="col-md-6 col-lg-4">
            <div class="vv-card h-100 d-flex flex-column">
                <div class="mb-2">{if $p.cat_title}<span class="badge rounded-pill vv-cat">{$p.cat_title}</span>{/if} <span class="badge rounded-pill {if $p.open}text-bg-success{else}text-bg-secondary{/if}">{if $p.open}{$LANG->getModule('open')}{else}{$LANG->getModule('ended')}{/if}</span></div>
                <h3 class="h6 fw-bold"><a href="{$p.url}">{$p.title}</a></h3>
                <div class="flex-grow-1 small">
                    {if $p.can_see}
                    {foreach $p.options as $i => $opt}
                    <div class="vv-mini"><span>{$opt.title}</span><span class="vv-track"><span class="vv-bg{$i % 4}" style="width:{$opt.percent}%"></span></span><strong>{$opt.percent}%</strong></div>
                    {/foreach}
                    {else}
                    <p class="vv-muted">{$LANG->getModule("result_hidden_`$MCONFIG.show_result`")}</p>
                    <a class="btn btn-sm btn-outline-primary" href="{$p.url}">{$LANG->getModule('detail')}</a>
                    {/if}
                </div>
                <div class="border-top pt-2 mt-3 small vv-muted">{$LANG->getModule('voters')}: <strong>{$p.voters|number_format:0:',':'.'}</strong>{if $p.end_text} • {if $p.open}{$LANG->getModule('deadline')}{else}{$LANG->getModule('end_at')}{/if}: {$p.end_text}{/if}</div>
            </div>
        </div>
        {foreachelse}
        <div class="col-12"><div class="vv-card text-center vv-muted">{$LANG->getModule('empty')}</div></div>
        {/foreach}
    </div>
    {if $PAGINATION}<div class="text-center mt-4">{$PAGINATION}</div>{/if}
</div>
