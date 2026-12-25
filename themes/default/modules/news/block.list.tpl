<ul class="list-unstyled vstack gap-3 mb-0">
    {foreach from=$ITEMS item=row}
    <li class="d-flex gap-2">
        {if not empty($BCONFIG.showimage) and not empty($row.image)}
        <a href="{$row.link}" class="flex-shrink-0" tabindex="-1"><img class="rounded object-fit-cover" src="{$row.image}" alt="{$row.imagealt}" width="80" height="56" loading="lazy"></a>
        {/if}
        <div>
            <a class="d-block fw-medium" href="{$row.link}">{$row.title}</a>
            <span class="small text-secondary">{$row.date}</span>
        </div>
    </li>
    {/foreach}
</ul>
