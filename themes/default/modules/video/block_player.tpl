{include file='box_open.tpl' NAME=$LANG->getModule('watch')}
{assign var="first" value=$ITEMS[0]}
<div data-nvv-player>
    <div class="nvv-stage"><div class="nvv-screen">
        <a class="nvv-cover" href="{$first.link}" data-nvv-play aria-label="{$LANG->getModule('play')}: {$first.title}">
            {if $first.poster}<img src="{$first.poster}" alt="" loading="lazy">{/if}
            <span class="nvv-play is-big"></span>
            {if $first.duration_text}<span class="nvv-track" aria-hidden="true"><span>0:00</span><i></i><span>{$first.duration_text}</span></span>{/if}
        </a>
    </div></div>
    <h3 class="nvv-now"><a href="{$first.link}">{$first.title}</a></h3>
    <ol class="nvv-playlist{if $BLOCK.style eq 'scroll'} is-scroll{/if}{if count($ITEMS) eq 1} d-none{/if}">
        {foreach from=$ITEMS item=row name=list}
        <li{if $smarty.foreach.list.first} class="active"{/if}><a href="{$row.link}" data-type="{if $row.source eq 'upload'}file{else}embed{/if}" data-src="{$row.play_url}" data-ratio="{$row.ratio}"><span>{$row.title}</span>{if $row.duration_text}<time>{$row.duration_text}</time>{/if}</a></li>
        {/foreach}
    </ol>
</div>
{include file='box_close.tpl'}
