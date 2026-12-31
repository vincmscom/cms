<div class="vin-card">

  {if not empty($BLOCK.title)}
        {assign var="openTag" value='<div class="vin-card__head"><h2 class="vin-card__title">'}
        {assign var="closeTag" value="</div></h2>"}
        {if not empty($BLOCK.heading)}
        {assign var="openTag" value="<h`$BLOCK.heading` class=\"card__title\">"}
        {assign var="closeTag" value="</h`$BLOCK.heading`>"}
        {/if}
        {$openTag}{if not empty($BLOCK.link)}<h2 class="vin-card__title"><a href="{$BLOCK.link}" class="link-body-emphasis">{$BLOCK.title}</a></h2>{else}{$BLOCK.title}{/if}{$closeTag}
        {/if}




{$CONTENT}
</div>




