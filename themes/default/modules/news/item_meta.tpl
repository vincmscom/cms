{if $D.date or $D.views}
<div class="vn-meta">
    {if $D.date}<time>{$row.date}</time>{/if}
    {if $D.views}<span>{$row.views} {$LANG->getModule('views')|lower}</span>{/if}
</div>
{/if}
