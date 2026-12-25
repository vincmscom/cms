<a class="nvv-thumb{if $row.ratio eq '9x16'} is-vertical{/if}" href="{$row.link}" tabindex="-1" aria-hidden="true">
    {if $row.thumb}<img src="{$row.thumb}" alt="" loading="lazy" decoding="async">{/if}
    <span class="nvv-play"></span>
    {if $row.duration_text}<span class="nvv-time">{$row.duration_text}</span>{/if}
</a>
