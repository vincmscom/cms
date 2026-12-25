<div class="nvv-view" role="group" aria-label="{$LANG->getModule('view_mode')}">
    {foreach from=['grid' => 'fa-solid fa-table-cells-large', 'list' => 'fa-solid fa-list'] key=mode item=icon}
    <button type="button" data-nvv-view="{$mode}" aria-pressed="{if $VIEW eq $mode}true{else}false{/if}" aria-label="{$LANG->getModule("view_`$mode`")}"><i class="{$icon}" aria-hidden="true"></i> <span>{$LANG->getModule("view_`$mode`")}</span></button>
    {/foreach}
</div>
