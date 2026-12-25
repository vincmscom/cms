<ul class="d-flex flex-column flex-lg-row align-items-lg-center gap-lg-3 list-unstyled mb-0">
    {foreach $ITEMS as $item}
    <li class="d-flex align-items-center gap-1"><i class="fa-solid {$item.icon}" aria-hidden="true"></i> <a href="{$item.link}">{$item.text}</a></li>
    {/foreach}
</ul>
