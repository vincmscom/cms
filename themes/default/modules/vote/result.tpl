<div class="vv-result">
    <span class="vv-tag vv-tag-result"><i class="fa-solid fa-chart-column"></i> {$LANG->getModule('result_title')}</span>
    <div class="vv-question">{$POLL.title}</div>
    <p class="vv-muted small">{$LANG->getModule('realtime')}{if $POLL.end_text} • {$LANG->getModule('end_at')}: {$POLL.end_text}{/if}</p>
    {foreach $POLL.options as $i => $opt}
<div class="vv-bar">
    <div class="d-flex justify-content-between gap-2"><span>{$opt.title}</span><strong class="vv-c{$i % 4}">{$opt.percent}%</strong></div>
    <div class="d-flex align-items-center gap-2">
        <div class="vv-track" role="progressbar" aria-label="{$opt.title}" aria-valuenow="{$opt.percent}" aria-valuemin="0" aria-valuemax="100"><span class="vv-bg{$i % 4}" style="width:{$opt.percent}%"></span></div>
        <small class="vv-muted text-nowrap">{$opt.votes|number_format:0:',':'.'} {$LANG->getModule('ballots')}</small>
    </div>
</div>
{/foreach}
    <div class="border-top pt-2 mt-3">{$LANG->getModule('total')}: <strong>{$POLL.voters|number_format:0:',':'.'} {$LANG->getModule('turns')}</strong></div>
    {if $BACK}<button type="button" class="btn btn-sm btn-light mt-2" data-vv-back><i class="fa-solid fa-arrow-left"></i> {$LANG->getModule('back_vote')}</button>{/if}
</div>
