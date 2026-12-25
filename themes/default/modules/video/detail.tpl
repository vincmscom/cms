{$cover = ($DATA.embed_url and $DATA.poster and not $CONFIG.autoplay)}
<div class="nvv">
    {if not $DATA.is_public}<div class="alert alert-warning">{$LANG->getModule('not_public')}</div>{/if}
    <div class="nvv-detail{if empty($RELATED) and empty($POPULAR)} is-single{/if}" data-nvv-detail{if $NEAR.next} data-next="{$NEAR.next.link}"{/if}>
        <div class="nvv-stage">
            {if $DATA.poster}<img class="nvv-ambient" src="{$DATA.poster}" alt="">{/if}
            <div class="nvv-screen nvv-r{$DATA.ratio}">
                {if $cover}
                <a class="nvv-cover" href="{$DATA.source_url|escape:'html'}" target="_blank" rel="noopener nofollow" data-toggle="nvv-embed" data-src="{$DATA.play_url}" data-title="{$DATA.title}" aria-label="{$LANG->getModule('play')}">
                    <img src="{$DATA.poster}" alt="">
                    <span class="nvv-play is-big"></span>
                    <span class="nvv-track"><span>{$DATA.source_name}</span>{if $DATA.duration_text}<i></i><span>{$DATA.duration_text}</span>{/if}</span>
                </a>
                {elseif $DATA.embed_url}
                <iframe src="{$DATA.embed_url}" title="{$DATA.title}" allow="autoplay; fullscreen; encrypted-media; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                {elseif $DATA.file_url}
                <video controls playsinline preload="metadata"{if $DATA.poster} poster="{$DATA.poster}"{/if}{if $CONFIG.autoplay} autoplay muted{/if}>
                    <source src="{$DATA.file_url}" type="{$DATA.file_mime}">
                </video>
                {if not $CONFIG.autoplay}<button type="button" class="nvv-play is-big" data-toggle="nvv-start" aria-label="{$LANG->getModule('play')}"></button>{/if}
                {else}
                <p class="nvv-missing">{$LANG->getModule('file_missing')}</p>
                {/if}
            </div>
        </div>
        <div class="nvv-watch">
            <section class="nvv-box nvv-info">
                <a class="nvv-badge" href="{$DATA.cat_link}">{$DATA.cat_title}</a>
                <h1>{$DATA.title}</h1>
                <div class="nvv-meta">
                    {if $CONFIG.show_views}<span><i class="fa-regular fa-eye" aria-hidden="true"></i> {$LANG->getModule('views', $DATA.views)}</span>{/if}
                    <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {$DATA.date}</span>
                    {if $DATA.duration_text}<span><i class="fa-regular fa-clock" aria-hidden="true"></i> {$DATA.duration_text}</span>{/if}
                    {if $COMMENT}<a href="#nvv-comment"><i class="fa-regular fa-comment" aria-hidden="true"></i> {$LANG->getModule('num_comments', $COMMENT_NUM)}</a>{/if}
                </div>
                <div class="nvv-actions" data-nvv-user data-url="{$USER.action|escape:'html'}" data-id="{$DATA.id}" data-checkss="{$USER.checkss}" data-login="{$USER.login}">
                    {if $CONFIG.show_interact}
                    <button type="button" data-nvv-action="like" aria-pressed="{if $USER.like}true{else}false{/if}"><i class="fa-regular fa-thumbs-up" aria-hidden="true"></i> {$LANG->getModule('like')} <b data-num>{if $DATA.likes}{$DATA.likes_text}{/if}</b></button>
                    <button type="button" data-nvv-action="save" aria-pressed="{if $USER.save}true{else}false{/if}"><i class="fa-regular fa-bookmark" aria-hidden="true"></i> {$LANG->getModule('save_label')}</button>
                    {/if}
                    {if $CONFIG.socialbutton}
                    <details class="nvv-share">
                        <summary><i class="fa-solid fa-share" aria-hidden="true"></i> {$LANG->getModule('share')}</summary>
                        <div>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={$DATA.share_url|escape:'url'}" target="_blank" rel="noopener nofollow"><i class="fa-brands fa-facebook" aria-hidden="true"></i> Facebook</a>
                            <a href="https://x.com/intent/post?url={$DATA.share_url|escape:'url'}" target="_blank" rel="noopener nofollow"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i> X</a>
                            <button type="button" data-toggle="nvv-copy" data-url="{$DATA.share_url}" data-done="{$LANG->getModule('copied')}"><i class="fa-solid fa-link" aria-hidden="true"></i> <span>{$LANG->getModule('copy_link')}</span></button>
                        </div>
                    </details>
                    {/if}
                    {if $CONFIG.allow_download and $DATA.file_url}<a href="{$DATA.file_url}" download><i class="fa-solid fa-download" aria-hidden="true"></i> {$LANG->getModule('download')}</a>{/if}
                    <button type="button" class="nvv-wide" data-toggle="nvv-wide" aria-pressed="false"><i class="fa-solid fa-expand" aria-hidden="true"></i> {$LANG->getModule('wide')}</button>
                </div>
                {if not empty($CHANNEL)}
                <div class="nvv-channel" data-nvv-user data-url="{$USER.action|escape:'html'}" data-id="0" data-checkss="{$USER.checkss}" data-login="{$USER.login}">
                    <span class="nvv-avatar">{if $CHANNEL.image}<img src="{$CHANNEL.image}" alt="">{else}<i class="fa-solid fa-play" aria-hidden="true"></i>{/if}</span>
                    <div>
                        <a href="{$HOME_LINK}"><strong>{$CHANNEL.name}</strong></a>
                        <div class="nvv-meta"><span data-sub-num data-text="{$LANG->getModule('subscribers', '#')}">{$LANG->getModule('subscribers', $CHANNEL.num)}</span><span>{$LANG->getModule('num_videos', $CHANNEL.videos)}</span></div>
                    </div>
                    <button type="button" class="nvv-sub" data-nvv-action="sub" data-on="{$LANG->getModule('subscribed')}" data-off="{$LANG->getModule('subscribe')}" aria-pressed="{if $USER.sub}true{else}false{/if}">{if $USER.sub}{$LANG->getModule('subscribed')}{else}{$LANG->getModule('subscribe')}{/if}</button>
                </div>
                {/if}
            </section>

            <section class="nvv-box">
                <h2 class="nvv-box-title">{$LANG->getModule('desc')}</h2>
                {if not empty($DATA.hometext) or not empty($DATA.bodyhtml)}
                <div class="nvv-text" data-nvv-text>
                    {if not empty($DATA.hometext)}<p>{$DATA.hometext}</p>{/if}
                    {$DATA.bodyhtml}
                </div>
                <button type="button" class="nvv-btn nvv-toggle" data-toggle="nvv-text" data-on="{$LANG->getModule('show_less')}" data-off="{$LANG->getModule('show_more')}" aria-expanded="false" hidden>{$LANG->getModule('show_more')}</button>
                {/if}
                <dl class="nvv-facts">
                    <div><dt>{$LANG->getModule('category')}</dt><dd><a href="{$DATA.cat_link}">{$DATA.cat_title}</a></dd></div>
                    <div><dt>{$LANG->getModule('date_label')}</dt><dd>{$DATA.date}</dd></div>
                    {if $DATA.duration_text}<div><dt>{$LANG->getModule('time')}</dt><dd>{$DATA.duration_text}</dd></div>{/if}
                    {if $DATA.source_url}<div><dt>{$LANG->getModule('source_label')}</dt><dd><a href="{$DATA.source_url|escape:'html'}" target="_blank" rel="noopener nofollow">{$DATA.source_name} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></dd></div>{/if}
                </dl>
                {if not empty($GROUPS)}
                <div class="nvv-labels"><span>{$LANG->getModule('groups')}</span><nav class="nvv-chips" aria-label="{$LANG->getModule('groups')}">{foreach from=$GROUPS item=group}<a href="{$group.link}">{$group.title}</a>{/foreach}</nav></div>
                {/if}
                {if not empty($TAGS)}
                <div class="nvv-labels"><span>{$LANG->getModule('tags')}</span><nav class="nvv-chips" aria-label="{$LANG->getModule('tags')}">{foreach from=$TAGS item=tag}<a href="{$tag.link}" rel="nofollow">#{$tag.title}</a>{/foreach}</nav></div>
                {/if}
                {if not empty($DATA.admin_edit)}
                <div class="nvv-admin">
                    <a href="{$DATA.admin_edit}"><i class="fa-solid fa-pen" aria-hidden="true"></i> {$LANG->getGlobal('edit')}</a>
                    <a href="#" data-toggle="nvv-delete" data-id="{$DATA.id}" data-checkss="{$DATA.admin_checkss}" data-redirect="{$DATA.cat_link}" data-url="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}={$MODULE_NAME}"><i class="fa-solid fa-trash" aria-hidden="true"></i> {$LANG->getGlobal('delete')}</a>
                </div>
                {/if}
            </section>

            {if $NEAR.prev or $NEAR.next}
            <nav class="nvv-near">
                {foreach from=$NEAR key=dir item=row}{if $row}
                <a class="is-{$dir}" href="{$row.link}" rel="{$dir}">
                    <span class="nvv-near-img">{if $row.thumb}<img src="{$row.thumb}" alt="" loading="lazy">{/if}</span>
                    <span><small>{$LANG->getModule("video_`$dir`")}</small><strong>{$row.title}</strong></span>
                    <i class="fa-solid fa-chevron-{if $dir eq 'prev'}left{else}right{/if}" aria-hidden="true"></i>
                </a>
                {/if}{/foreach}
            </nav>
            {/if}
        </div>

        {if not empty($RELATED) or not empty($POPULAR)}
        <aside class="nvv-aside">
            {if not empty($RELATED)}
            <section class="nvv-box">
                <h2 class="nvv-box-title">{$LANG->getModule('related')} <a class="nvv-more" href="{$DATA.cat_link}">{$LANG->getModule('view_all')}</a></h2>
                {if $DATA.file_url and $NEAR.next}
                <label class="nvv-switch"><span>{$LANG->getModule('auto_next')}</span><input type="checkbox" role="switch" data-nvv-next></label>
                {/if}
                {include file='mini.tpl' items=$RELATED}
            </section>
            {/if}
            {if not empty($POPULAR)}
            <section class="nvv-box">
                <h2 class="nvv-box-title">{$LANG->getModule('popular')}</h2>
                {include file='mini.tpl' items=$POPULAR}
            </section>
            {/if}
        </aside>
        {/if}

        {if $COMMENT}<section class="nvv-box nvv-comment" id="nvv-comment" style="--nvv-num: {$COMMENT_NUM}">{$COMMENT}</section>{/if}
    </div>
    {if not empty($SUGGEST)}
    <section class="nvv-suggest">
        <h2 class="nvv-box-title">{$LANG->getModule('suggest')} <a class="nvv-more" href="{$HOME_LINK}">{$LANG->getModule('all_videos')}</a></h2>
        <div class="nvv-grid" style="--nvv-cols: 4">{foreach from=$SUGGEST item=row}{include file='card.tpl' row=$row}{/foreach}</div>
    </section>
    {/if}
</div>
