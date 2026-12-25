{* Khung có tiêu đề của block. Giao diện đã vẽ tiêu đề thì chỉ hiện phần nội dung *}
<section class="nvv nvv-box{if not $BLOCK.framed} is-bare{/if}">
    {if $BLOCK.framed}<h2 class="nvv-box-title">{$BLOCK.title|default:$NAME}</h2>{/if}
