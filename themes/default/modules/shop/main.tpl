<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}">
    {$NAV}
    {include file='flash.tpl'}
    <header class="vs-head">
        {if not empty($CAT)}
        <h1>{$CAT.title}</h1>
        {if $CAT.description}<p>{$CAT.description|strip_tags|truncate:220}</p>{/if}
        {elseif not empty($GROUP)}
        <h1>{$GROUP.title}</h1>
        {if $GROUP.description}<p>{$GROUP.description}</p>{/if}
        {elseif $FILTER.promo}
        <h1>Chương trình ưu đãi</h1>
        <p>Các sản phẩm đang giảm giá tại {$CONFIG.shop_name}.</p>
        {elseif $VIEW eq 'cat'}
        <h1>{if $CONFIG.shop_title}{$CONFIG.shop_title}{else}Hệ thống mua sắm — {$CONFIG.shop_name}{/if}</h1>
        {if $CONFIG.shop_desc}<p>{$CONFIG.shop_desc}</p>{/if}
        {else}
        <h1>{if $FILTER.q neq ''}Kết quả tìm kiếm: “{$FILTER.q}”{else}Danh sách tất cả sản phẩm — {$CONFIG.shop_name}{/if}</h1>
        {if $CONFIG.shop_desc}<p>{$CONFIG.shop_desc}</p>{/if}
        {/if}
        {if $MEMBER_PCT}<p class="vs-member-note"><i class="fa-solid fa-badge-percent" aria-hidden="true"></i> {$MEMBER_LABEL}: giảm {$MEMBER_PCT}% cho tài khoản của bạn, đã tính trong giá hiển thị.</p>{/if}
    </header>

    <form class="vs-searchbar{if $VIEW eq 'cat'} vs-searchbar-3{/if}" method="get" action="{$FORM.url}" role="search">
        {foreach from=$FORM.hidden key=name item=value}<input type="hidden" name="{$name}" value="{$value}">{/foreach}
        {if $VIEW neq 'cat'}<input type="hidden" name="view" value="{$VIEW}">{/if}
        <label class="vs-field vs-field-q">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <span class="vs-field-label">Từ khóa</span>
            <input type="search" name="q" value="{$FILTER.q}" placeholder="Nhập tên sản phẩm, mã hàng..." autocomplete="off" data-vs-suggest="{$SEARCH_URL}">
        </label>
        {if empty($CAT)}
        <label class="vs-field">
            <i class="fa-regular fa-folder" aria-hidden="true"></i>
            <span class="vs-field-label">Chuyên mục</span>
            <select name="cat">
                <option value="">Tất cả chuyên mục</option>
                {foreach from=$CATS item=c}{if $c.status}<option value="{$c.id}"{if count($FILTER.cat) eq 1 and $FILTER.cat[0] eq $c.id} selected{/if}>{if $c.level}{'— '|str_repeat:$c.level}{/if}{$c.title}</option>{/if}{/foreach}
            </select>
        </label>
        {/if}
        {if $VIEW neq 'cat' and not empty($BRANDS)}
        <label class="vs-field">
            <i class="fa-solid fa-tag" aria-hidden="true"></i>
            <span class="vs-field-label">Thương hiệu</span>
            <select name="brand">
                <option value="">Tất cả thương hiệu</option>
                {foreach from=$BRANDS item=b}<option value="{$b.id}"{if count($FILTER.brand) eq 1 and $FILTER.brand[0] eq $b.id} selected{/if}>{$b.title}</option>{/foreach}
            </select>
        </label>
        {/if}
        <label class="vs-field">
            <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
            <span class="vs-field-label">Mức giá</span>
            <select name="price">
                <option value="">Tất cả mức giá</option>
                {foreach from=$RANGES key=k item=r}<option value="{$k}"{if count($FILTER.price) eq 1 and $FILTER.price[0] eq $k} selected{/if}>{$r[2]}</option>{/foreach}
            </select>
        </label>
        <button type="submit" class="vs-btn vs-btn-lg">Tìm kiếm <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
    </form>

    {if $VIEW eq 'cat'}
    <div class="vs-catchips">
        <span>Danh mục sản phẩm:</span>
        <a href="{$VIEW_LINKS.cat}" class="active">Tất cả</a>
        {foreach from=$TOP_CATS item=c}<a href="#vs-sec-{$c.id}">{$c.title}</a>{/foreach}
    </div>
    {foreach from=$SECTIONS item=sec}
    <section class="vs-section" id="vs-sec-{$sec.cat.id}">
        <div class="vs-section-head">
            <h2>{$sec.cat.title} <span class="vs-count">{$sec.cat.total} sản phẩm</span></h2>
            <a href="{$sec.cat.link}">Xem tất cả <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="vs-grid-mini">
            {foreach from=$sec.products item=p}{include file='card_mini.tpl' p=$p}{/foreach}
        </div>
    </section>
    {foreachelse}
    <div class="vs-empty"><i class="fa-solid fa-box-open" aria-hidden="true"></i><p>Cửa hàng chưa có sản phẩm.</p></div>
    {/foreach}
    {else}
    <div class="vs-toolbar">
        <div class="vs-toolbar-left">
            <span>Hiển thị: <strong>{if $HAS_FILTER}Kết quả lọc{else}Tất cả sản phẩm{/if}</strong> ({$TOTAL} sản phẩm)</span>
            <label class="vs-sort">Sắp xếp:
                <select name="sort" form="vs-filter" data-vs-autosubmit>
                    {foreach from=$SORTS item=s}<option value="{$s}"{if $FILTER.sort eq $s} selected{/if}>{$LANG->getModule("sort_{$s}")}</option>{/foreach}
                </select>
            </label>
        </div>
        <div class="vs-views">
            <span class="d-none d-md-inline">Chế độ hiển thị:</span>
            <a href="{$VIEW_LINKS.grid}" class="{if $VIEW eq 'grid'}active{/if}"><i class="fa-solid fa-table-cells-large" aria-hidden="true"></i> Dạng lưới</a>
            <a href="{$VIEW_LINKS.list}" class="{if $VIEW eq 'list'}active{/if}"><i class="fa-solid fa-list" aria-hidden="true"></i> Dạng danh sách</a>
            <a href="{$VIEW_LINKS.cat}"><i class="fa-regular fa-folder" aria-hidden="true"></i> Theo chuyên mục</a>
        </div>
    </div>

    <div class="vs-layout">
        <aside class="vs-aside">
            <button class="vs-btn vs-btn-light w-100 d-lg-none mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#vs-filter" aria-expanded="false" aria-controls="vs-filter"><i class="fa-solid fa-sliders" aria-hidden="true"></i> Bộ lọc</button>
            <form id="vs-filter" class="vs-box vs-filter collapse d-lg-block" method="get" action="{$FORM.url}" data-vs-filter>
                {foreach from=$FORM.hidden key=name item=value}<input type="hidden" name="{$name}" value="{$value}">{/foreach}
                <input type="hidden" name="view" value="{$VIEW}">
                {if $FILTER.q neq ''}<input type="hidden" name="q" value="{$FILTER.q}">{/if}
                {if $FILTER.promo}<input type="hidden" name="promo" value="1">{/if}
                {if $FILTER.group neq ''}<input type="hidden" name="group" value="{$FILTER.group}">{/if}
                <div class="vs-filter-head"><h2>Bộ lọc tìm kiếm</h2>{if $HAS_FILTER}<a href="{$CLEAR_LINK}">Xóa lọc</a>{/if}</div>
                <fieldset>
                    <legend>Chuyên mục</legend>
                    {foreach from=$CATS item=c}{if $c.status and $c.level lt 2}
                    <div class="form-check{if $c.level} ms-3{/if}">
                        <input class="form-check-input" type="checkbox" name="cat[]" value="{$c.id}" id="vs-c{$c.id}"{if in_array($c.id, $FILTER.cat)} checked{/if}{if not empty($CAT) and $CAT.id eq $c.id} disabled{/if}>
                        <label class="form-check-label" for="vs-c{$c.id}">{$c.title} <span>({$c.total})</span></label>
                    </div>
                    {/if}{/foreach}
                </fieldset>
                {if not empty($BRANDS)}
                <fieldset>
                    <legend>Thương hiệu</legend>
                    {foreach from=$BRANDS item=b}
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="brand[]" value="{$b.id}" id="vs-b{$b.id}"{if in_array($b.id, $FILTER.brand)} checked{/if}>
                        <label class="form-check-label" for="vs-b{$b.id}">{$b.title} <span>({$b.num})</span></label>
                    </div>
                    {/foreach}
                </fieldset>
                {/if}
                <fieldset>
                    <legend>Khoảng giá</legend>
                    {foreach from=$RANGES key=k item=r}
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="price[]" value="{$k}" id="vs-p{$k}"{if in_array($k, $FILTER.price)} checked{/if}>
                        <label class="form-check-label" for="vs-p{$k}">{$r[2]}</label>
                    </div>
                    {/foreach}
                </fieldset>
                <fieldset>
                    <legend>Đánh giá</legend>
                    {foreach from=[5,4,3] item=r}
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="rate[]" value="{$r}" id="vs-r{$r}"{if in_array($r, $FILTER.rate)} checked{/if}>
                        <label class="form-check-label vs-stars" for="vs-r{$r}">{for $i=1 to $r}<i class="fa-solid fa-star" aria-hidden="true"></i>{/for} <span>({$r} sao{if $r lt 5} trở lên{/if})</span></label>
                    </div>
                    {/foreach}
                </fieldset>
                <button type="submit" class="vs-btn w-100" data-vs-apply>Áp dụng</button>
            </form>
        </aside>
        <div class="vs-main">
            {if empty($PRODUCTS)}
            <div class="vs-empty"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><p>Không có sản phẩm phù hợp.</p>{if $HAS_FILTER}<a class="vs-btn vs-btn-light" href="{$CLEAR_LINK}">Xóa bộ lọc</a>{/if}</div>
            {elseif $VIEW eq 'list'}
            <div class="vs-list">{foreach from=$PRODUCTS item=p}{include file='card_list.tpl' p=$p}{/foreach}</div>
            {else}
            <div class="vs-grid">{foreach from=$PRODUCTS item=p}{include file='card_grid.tpl' p=$p}{/foreach}</div>
            {/if}
            {if $PAGES}<div class="vs-pages">{$PAGES}</div>{/if}
        </div>
    </div>
    {/if}
    {$FOOTER}
</div>
