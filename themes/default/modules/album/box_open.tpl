{* Khung có tiêu đề của block. Giao diện đã vẽ tiêu đề thì chỉ hiện phần nội dung *}
{if $CONFIG.framed}
<section class="nva-box{if not empty($CONFIG.compact)} is-compact{/if}">
    <div class="nva-box-head">
        {if empty($CONFIG.compact)}<i class="{$ICON}" aria-hidden="true"></i>{/if}
        <h2>{$CONFIG.title|default:$NAME}</h2>
        {if not empty($LINK) and empty($CONFIG.compact)}<a href="{$LINK}">{$LINK_TEXT} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>{/if}
        {if not empty($BADGE) and empty($CONFIG.compact)}<span class="nva-auto">{$BADGE}</span>{/if}
    </div>
    <div class="nva-box-body">
{else}
<div class="nva-box is-bare"><div class="nva-box-body">
{/if}
