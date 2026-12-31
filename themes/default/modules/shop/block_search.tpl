<div class="vsb" data-vs-root data-cart="{$CART_URL}" data-checkss="{$CHECKSS}">
    {if $BLOCK.title}<div class="vsb-head">{$BLOCK.title}</div>{/if}
    <form class="vsb-search" method="get" action="{$ACTION}" role="search">
        {foreach from=$HIDDEN key=name item=value}<input type="hidden" name="{$name}" value="{$value}">{/foreach}
        <div class="vsb-q"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" name="q" placeholder="Nhập tên sản phẩm, thương hiệu, mã hàng..." aria-label="Từ khóa" autocomplete="off" data-vs-suggest="{$SEARCH_URL}"></div>
        <select name="cat" aria-label="Chuyên mục"><option value="">Chọn chuyên mục</option>{foreach from=$CATS item=c}<option value="{$c.id}">{if $c.level}{'— '|str_repeat:$c.level}{/if}{$c.title}</option>{/foreach}</select>
        <select name="price" aria-label="Mức giá"><option value="">Mức giá</option>{foreach from=$RANGES key=k item=r}<option value="{$k}">{$r[2]}</option>{/foreach}</select>
        <select name="brand" aria-label="Thương hiệu"><option value="">Thương hiệu</option>{foreach from=$BRANDS item=b}<option value="{$b.id}">{$b.title}</option>{/foreach}</select>
        <button type="submit" class="vs-btn">Tìm kiếm <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
    </form>
</div>
