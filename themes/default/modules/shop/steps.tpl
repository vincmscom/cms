<ol class="vs-steps">
    <li class="done"><span><i class="fa-solid fa-check" aria-hidden="true"></i></span> 1. Giỏ hàng</li>
    <li class="{if $STEP gt 2}done{else}current{/if}"><span>{if $STEP gt 2}<i class="fa-solid fa-check" aria-hidden="true"></i>{else}02{/if}</span> 2. Thông tin &amp; Giao hàng</li>
    <li class="{if $STEP gt 3}done{elseif $STEP eq 3}current{/if}"><span>{if $STEP gt 3}<i class="fa-solid fa-check" aria-hidden="true"></i>{else}03{/if}</span> 3. Thanh toán{if $STEP_NOTE}<small>{$STEP_NOTE}</small>{/if}</li>
</ol>
