<div class="vv-box{if $QUICK} vv-card vv-quick{/if}" data-vv-box="{$POLL.id}" data-url="{$ACTION}">
    <div class="vv-form-view">
        {if $QUICK}
        <span class="vv-tag"><i class="fa-solid fa-square-poll-vertical"></i> {$LANG->getModule('quick')}</span>
        <div class="vv-question"><a href="{$POLL.url}">{$POLL.title}</a></div>
        <p class="vv-muted small">{if $POLL.max_choice > 1}{$LANG->getModule('hint_many', $POLL.max_choice)}{else}{$LANG->getModule('hint_one')}{/if} {$LANG->getModule('period')}: {$POLL.start_text}{if $POLL.end_text} - {$POLL.end_text}{/if}</p>
        {/if}
        <form method="post" action="{$ACTION}" data-toggle="ajax-form" data-callback="vvDone" novalidate{$CAPTCHA_ATTRS}>
            {foreach $POLL.options as $opt}
            <label class="vv-option"><input class="form-check-input" type="{if $POLL.max_choice > 1}checkbox{else}radio{/if}" name="choice[]" value="{$opt.id}"{if !$POLL.open or $POLL.voted} disabled{/if}> <span>{$opt.title}</span></label>
            {/foreach}
            <input type="hidden" name="action" value="vote">
            <input type="hidden" name="id" value="{$POLL.id}">
            <input type="hidden" name="checkss" value="{$CHECKSS}">
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                {if !$POLL.open}
                <span class="vv-muted">{$LANG->getModule('closed_note')}</span>
                {elseif $POLL.voted}
                <span class="text-success">{$LANG->getModule('voted')}</span>
                {elseif $POLL.member_only and !$smarty.const.NV_IS_USER}
                <button type="button" class="btn vv-btn" data-toggle="loginForm">{$LANG->getModule('login_to_vote')}</button>
                {else}
                <button type="submit" class="btn vv-btn">{if $QUICK}{$LANG->getModule('vote_send')}{else}{$LANG->getModule('vote_now')} <i class="fa-solid fa-arrow-right"></i>{/if}</button>
                {/if}
                {if $POLL.can_see}<button type="button" class="btn {if $QUICK}btn-link{else}btn-outline-secondary{/if}" data-vv-result>{$LANG->getModule('view_result')}</button>{/if}
            </div>
        </form>
        <p class="vv-muted small mt-2 mb-0">{if $QUICK}{$LANG->getModule('total_now', $POLL.voters)}{else}{$LANG->getModule('voters')}: <strong>{$POLL.voters|number_format:0:',':'.'}</strong> • {if $POLL.member_only}{$LANG->getModule('once_member')}{else}{$LANG->getModule('once_guest')}{/if}{/if}</p>
    </div>
    <div class="vv-result-view" hidden></div>
</div>
