<ul class="list-unstyled mb-0">
    {foreach from=$ITEMS item=cat}
    <li class="py-1" style="padding-left:{$cat.lev}rem"><a href="{$cat.link}">{$cat.title}</a></li>
    {/foreach}
</ul>
