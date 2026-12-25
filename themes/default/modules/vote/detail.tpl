<div class="vv">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="vv-card">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                    <div>{assign var="p" value=$POLL}{if $p.cat_title}<span class="badge rounded-pill vv-cat">{$p.cat_title}</span>{/if} <span class="badge rounded-pill {if $p.open}text-bg-success{else}text-bg-secondary{/if}">{if $p.open}{$LANG->getModule('open')}{else}{$LANG->getModule('ended')}{/if}</span></div>
                    {if $POLL.end_text}<div class="vv-muted">{$LANG->getModule('deadline')}: {$POLL.end_text}{if $POLL.days_left} • {$LANG->getModule('days_left', $POLL.days_left)}{/if}</div>{/if}
                </div>
                <h1 class="vv-question">{$POLL.title}</h1>
                {if $POLL.intro}<p class="vv-muted">{$POLL.intro}</p>{/if}
                {$BOX}
            </div>
            <p class="mt-3"><a href="{$BASE_URL}"><i class="fa-solid fa-arrow-left"></i> {$LANG->getModule('view_all')}</a></p>
        </div>
    </div>
</div>
