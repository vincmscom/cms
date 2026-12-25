{if empty($ALBUMS)}
<p class="nva-empty">{$LANG->getModule('site_no_result')}</p>
{else}
{include file='albums.tpl'}
{/if}
