<div class="nvv">
    {if not $DATA.is_public}<div class="alert alert-warning">{$LANG->getModule('not_public')}</div>{/if}
    <div class="nvv-detail{if empty($RELATED)} is-single{/if}">
        <div class="nvv-watch">
            <div class="nvv-stage"><div class="nvv-screen nvv-r{$DATA.ratio}">
                {if $DATA.embed_url}
                <iframe src="{$DATA.embed_url}" title="{$DATA.title}" allow="autoplay; fullscreen; encrypted-media; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                {elseif $DATA.file_url}
                <video controls playsinline preload="metadata"{if $DATA.poster} poster="{$DATA.poster}"{/if}{if $CONFIG.autoplay} autoplay muted{/if}>
                    <source src="{$DATA.file_url}" type="{$DATA.file_mime}">
                </video>
                {if not $CONFIG.autoplay}<button type="button" class="nvv-play is-big" data-toggle="nvv-start" aria-label="{$LANG->getModule('play')}"></button>{/if}
                {else}
                <p class="nvv-missing">{$LANG->getModule('file_missing')}</p>
                {/if}
            </div></div>
            <h1>{$DATA.title}</h1>
            <div class="nvv-bar">
                <div class="nvv-meta">
                    {if $CONFIG.show_views}<span>{$LANG->getModule('views', $DATA.views)}</span>{/if}
                    <span>{$DATA.date}</span>
                    <a href="{$DATA.cat_link}">{$DATA.cat_title}</a>
                    {if $DATA.source_url}<a href="{$DATA.source_url|escape:'html'}" target="_blank" rel="noopener nofollow">{$LANG->getModule('view_on', $DATA.source_name)}</a>{/if}
                </div>
                <div class="nvv-actions" data-nvv-user data-url="{$USER.action|escape:'html'}" data-id="{$DATA.id}" data-checkss="{$USER.checkss}" data-login="{$USER.login}">
                    {if $CONFIG.show_interact}<button type="button" data-nvv-action="like" aria-pressed="{if $USER.like}true{else}false{/if}"><i class="fa-regular fa-thumbs-up" aria-hidden="true"></i> {$LANG->getModule('like')} <b data-num>{if $DATA.likes}{$DATA.likes_text}{/if}</b></button>{/if}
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
                    {if $CONFIG.show_interact}<button type="button" data-nvv-action="save" aria-pressed="{if $USER.save}true{else}false{/if}"><i class="fa-regular fa-bookmark" aria-hidden="true"></i> {$LANG->getModule('save_label')}</button>{/if}
                </div>
            </div>
            {if not empty($CHANNEL)}
            <div class="nvv-channel" data-nvv-user data-url="{$USER.action|escape:'html'}" data-id="0" data-checkss="{$USER.checkss}" data-login="{$USER.login}">
                <span class="nvv-avatar">{if $CHANNEL.image}<img src="{$CHANNEL.image}" alt="">{else}<i class="fa-solid fa-play" aria-hidden="true"></i>{/if}</span>
                <div><strong>{$CHANNEL.name}</strong><span class="nvv-meta" data-sub-num data-text="{$LANG->getModule('subscribers', '#')}">{$LANG->getModule('subscribers', $CHANNEL.num)}</span></div>
                <button type="button" class="nvv-sub" data-nvv-action="sub" data-on="{$LANG->getModule('subscribed')}" data-off="{$LANG->getModule('subscribe')}" aria-pressed="{if $USER.sub}true{else}false{/if}">{if $USER.sub}{$LANG->getModule('subscribed')}{else}{$LANG->getModule('subscribe')}{/if}</button>
            </div>
            {/if}
            {if not empty($DATA.hometext) or not empty($DATA.bodyhtml)}
            <div class="nvv-text">
                {if not empty($DATA.hometext)}<p>{$DATA.hometext}</p>{/if}
                {$DATA.bodyhtml}
            </div>
            {/if}
            {if not empty($GROUPS)}
            <nav class="nvv-chips" aria-label="{$LANG->getModule('groups')}">{foreach from=$GROUPS item=group}<a href="{$group.link}">{$group.title}</a>{/foreach}</nav>
            {/if}
            {if not empty($DATA.admin_edit)}
            <div class="nvv-admin">
                <a href="{$DATA.admin_edit}">{$LANG->getGlobal('edit')}</a>
                <a href="#" data-toggle="nvv-delete" data-id="{$DATA.id}" data-checkss="{$DATA.admin_checkss}" data-redirect="{$DATA.cat_link}" data-url="{$smarty.const.NV_BASE_ADMINURL}index.php?{$smarty.const.NV_LANG_VARIABLE}={$smarty.const.NV_LANG_DATA}&amp;{$smarty.const.NV_NAME_VARIABLE}={$MODULE_NAME}">{$LANG->getGlobal('delete')}</a>
            </div>
            {/if}
            <div class="nvv-comment">{$COMMENT}</div>
        </div>
        {if not empty($RELATED)}
        <aside class="nvv-box">
            <h2 class="nvv-box-title">{$LANG->getModule('related')}</h2>
            {include file='mini.tpl' items=$RELATED}
        </aside>
        {/if}
    </div>
</div>
