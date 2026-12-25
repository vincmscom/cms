<div class="vnews vnb vn-{$D.color}">
    {function name=vntree nodes=[]}
    <ul class="vn-tree">
        {foreach from=$nodes item=node}
        <li>
            {if empty($node.children)}
            <div class="vn-node{if $node.active} active{/if}"><a href="{$node.link}">{$node.title}</a>{if $SHOWCOUNT}<span>{$node.num}</span>{/if}</div>
            {else}
            <details{if $node.open} open{/if}>
                <summary class="vn-node{if $node.active} active{/if}"><a href="{$node.link}">{$node.title}</a>{if $SHOWCOUNT}<span>{$node.num}</span>{/if}</summary>
                {call name=vntree nodes=$node.children}
            </details>
            {/if}
        </li>
        {/foreach}
    </ul>
    {/function}
    {call name=vntree nodes=$ITEMS}
</div>
