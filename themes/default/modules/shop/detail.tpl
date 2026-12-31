<div class="vs" data-vs-root data-checkss="{$CHECKSS}" data-cart="{$CART_URL}">
    {if $SCHEMA}<script type="application/ld+json">{$SCHEMA}</script>{/if}
    {$NAV}
    {include file='flash.tpl'}
    <div class="vs-detail">
        <div class="vs-detail-media">
            <div class="vs-box vs-gallery">
                <div class="vs-gallery-main">
                    {if $P.pct}<span class="vs-badge-pill"><b>-{$P.pct}%</b> Giảm giá</span>{elseif $PCT}<span class="vs-badge-pill"><b>-{$PCT}%</b> {$PCT_LABEL}</span>{/if}
                    <img src="{$P.images[0]|default:$P.image_url}" alt="{$P.title}" data-vs-main-img>
                </div>
                {if count($P.images) gt 1}
                <div class="vs-thumbs">
                    {foreach from=$P.images item=img name=g}<button type="button" class="{if $smarty.foreach.g.first}active{/if}" data-vs-thumb="{$img}" aria-label="Ảnh {$smarty.foreach.g.iteration}"><img src="{$img}" alt="" loading="lazy"></button>{/foreach}
                </div>
                {/if}
            </div>
            <div class="vs-box vs-tabs-box">
                <ul class="nav vs-tabs" role="tablist">
                    <li><button class="active" type="button" data-bs-toggle="tab" data-bs-target="#vs-tab-desc" role="tab">Mô tả sản phẩm</button></li>
                    {if not empty($P.spec_list)}<li><button type="button" data-bs-toggle="tab" data-bs-target="#vs-tab-spec" role="tab">Thông số kỹ thuật</button></li>{/if}
                    {if $P.warranty}<li><button type="button" data-bs-toggle="tab" data-bs-target="#vs-tab-warranty" role="tab">Chính sách bảo hành</button></li>{/if}
                    <li><button type="button" data-bs-toggle="tab" data-bs-target="#vs-tab-reviews" role="tab">Đánh giá ({$P.rating_count})</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active vs-content" id="vs-tab-desc" role="tabpanel">{if $P.bodyhtml}{$P.bodyhtml}{else}<p class="vs-muted">Chưa có mô tả.</p>{/if}</div>
                    {if not empty($P.spec_list)}
                    <div class="tab-pane fade" id="vs-tab-spec" role="tabpanel">
                        <table class="table vs-spec"><tbody>{foreach from=$P.spec_list item=s}<tr><th>{$s.name}</th><td>{$s.value}</td></tr>{/foreach}</tbody></table>
                    </div>
                    {/if}
                    {if $P.warranty}<div class="tab-pane fade vs-content" id="vs-tab-warranty" role="tabpanel">{$P.warranty}</div>{/if}
                    <div class="tab-pane fade" id="vs-tab-reviews" role="tabpanel">
                        <div class="vs-review-sum">
                            <div class="vs-review-avg"><strong>{$P.rating|default:0}</strong><span class="vs-stars">{for $i=1 to 5}<i class="fa-{if $i le $P.rating}solid{else}regular{/if} fa-star" aria-hidden="true"></i>{/for}</span><small>{$P.rating_count} đánh giá</small></div>
                            <div class="vs-review-bars">
                                {for $s=5 to 1 step -1}<div><span>{$s} <i class="fa-solid fa-star" aria-hidden="true"></i></span><div class="vs-bar"><i style="width:{if $P.rating_count}{($DIST[$s]*100/$P.rating_count)|round}{else}0{/if}%"></i></div><span>{$DIST[$s]}</span></div>{/for}
                            </div>
                        </div>
                        {foreach from=$REVIEWS item=r}
                        <div class="vs-review">
                            <div class="vs-review-head"><strong>{$r.name}</strong> <span class="vs-stars">{for $i=1 to 5}<i class="fa-{if $i le $r.rating}solid{else}regular{/if} fa-star" aria-hidden="true"></i>{/for}</span> <small>{$r.add_time|vsdate:'d/m/Y'}</small>{if $r.order_id}<span class="vs-verified"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Đã mua hàng</span>{/if}</div>
                            <p>{$r.content}</p>
                            {if $r.reply}<div class="vs-review-reply"><strong>{$CONFIG.shop_name} trả lời:</strong> {$r.reply}</div>{/if}
                        </div>
                        {foreachelse}
                        <p class="vs-muted">Chưa có đánh giá nào.</p>
                        {/foreach}
                        {if $CAN_REVIEW}
                        <form class="vs-review-form" method="post" action="{$REVIEW_ACTION}">
                            <input type="hidden" name="action" value="review">
                            <input type="hidden" name="checkss" value="{$CHECKSS}">
                            <h3>Viết đánh giá</h3>
                            <div class="vs-rate-pick">{for $s=5 to 1 step -1}<input type="radio" name="rating" value="{$s}" id="vs-rate-{$s}"{if $s eq 5} checked{/if}><label for="vs-rate-{$s}" title="{$s} sao"><i class="fa-solid fa-star" aria-hidden="true"></i></label>{/for}</div>
                            <textarea class="form-control" name="content" rows="3" maxlength="2000" required placeholder="Chia sẻ cảm nhận của bạn về sản phẩm"></textarea>
                            <button type="submit" class="vs-btn mt-2">Gửi đánh giá</button>
                        </form>
                        {elseif not $IS_USER}
                        <p class="vs-muted mt-3"><a href="{$LOGIN_LINK}">Đăng nhập</a> để đánh giá sản phẩm{if $CONFIG.reviews_buyer_only} đã mua{/if}.</p>
                        {elseif $CONFIG.reviews_buyer_only}
                        <p class="vs-muted mt-3">Bạn có thể đánh giá sau khi nhận được sản phẩm này.</p>
                        {/if}
                    </div>
                </div>
            </div>
        </div>

        <div class="vs-detail-info">
            <h1>{$P.title}</h1>
            <div class="vs-detail-meta">
                {if $P.rating_count}<span class="vs-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> {$P.rating} <span>({$P.rating_count} đánh giá)</span></span>{/if}
                <span>SKU: <b data-vs-sku>{if $SEL.sku}{$SEL.sku}{else}{$P.sku}{/if}</b></span>
                {if $P.brand_title}<span>Thương hiệu: {$P.brand_title}</span>{/if}
                <span>Tình trạng: <b class="{if $P.in_stock}vs-green{else}vs-red{/if}" data-vs-stock-text>{if $P.in_stock}Còn hàng{else}Hết hàng{/if}</b></span>
            </div>

            <form class="vs-box vs-buy" method="post" action="{$ADD_ACTION}" data-vs-buy='{$JS_DATA}'>
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <input type="hidden" name="product_id" value="{$P.id}">
                <input type="hidden" name="variant_id" value="{$DEFAULT_VARIANT}" data-vs-variant>
                {if not empty($OPT1)}
                <div class="vs-opt">
                    <div class="vs-opt-label">{$P.opt1_name|default:'Phiên bản'}:</div>
                    <div class="vs-opt-list">
                        {foreach from=$OPT1 item=o name=o1}
                        <input type="radio" class="btn-check" name="opt1" value="{$o.value}" id="vs-o1-{$smarty.foreach.o1.index}"{if $SEL.opt1 eq $o.value} checked{/if} data-vs-axis="1">
                        <label for="vs-o1-{$smarty.foreach.o1.index}"><i class="fa-solid fa-check" aria-hidden="true"></i> {$o.value}{if $o.add gt 0} (+{$o.add|money}){/if}</label>
                        {/foreach}
                    </div>
                </div>
                {/if}
                {if not empty($OPT2)}
                <div class="vs-opt">
                    <div class="vs-opt-label">{$P.opt2_name|default:'Màu sắc'}:</div>
                    <div class="vs-opt-list">
                        {foreach from=$OPT2 item=o name=o2}
                        <input type="radio" class="btn-check" name="opt2" value="{$o.value}" id="vs-o2-{$smarty.foreach.o2.index}"{if $SEL.opt2 eq $o.value} checked{/if} data-vs-axis="2">
                        <label for="vs-o2-{$smarty.foreach.o2.index}"><i class="fa-solid fa-check" aria-hidden="true"></i> {$o.value}</label>
                        {/foreach}
                    </div>
                </div>
                {/if}
                {foreach from=$P.addon_groups item=g}
                <div class="vs-opt">
                    <div class="vs-opt-label">{$g.name}:</div>
                    <div class="vs-opt-list">
                        {foreach from=$g.items item=a}
                        <input type="radio" class="btn-check" name="addon[{$g.key}]" value="{$a.id}" id="vs-a{$a.id}"{if $a.is_default} checked{/if} data-vs-addon>
                        <label for="vs-a{$a.id}"><i class="fa-solid fa-check" aria-hidden="true"></i> {$a.title}{if $a.price gt 0} (+{$a.price|money}){elseif $a.is_default and count($g.items) gt 1} (Mặc định){/if}</label>
                        {/foreach}
                    </div>
                </div>
                {/foreach}
                <div class="vs-opt">
                    <div class="vs-opt-label">Số lượng:</div>
                    <div class="vs-qty" data-vs-qty>
                        <button type="button" data-vs-step="-1" aria-label="Giảm">−</button>
                        <input type="number" name="qty" value="{$P.min_qty|default:1}" min="{$P.min_qty|default:1}" max="{$CONFIG.max_qty}" inputmode="numeric" aria-label="Số lượng">
                        <button type="button" data-vs-step="1" aria-label="Tăng">+</button>
                    </div>
                    <small class="vs-muted ms-2" data-vs-stock-left>{if $P.track_stock and $SEL}{if $SEL.stock gt 0 and $SEL.stock le $CONFIG.low_stock}Chỉ còn {$SEL.stock} sản phẩm{/if}{/if}</small>
                </div>

                <div class="vs-calc">
                    <div><span>Đơn giá:</span><b data-vs-unit>{$UNIT|money}</b></div>
                    {if $PCT}<div class="vs-red"><span>{$PCT_LABEL} (-{$PCT}%):</span><b data-vs-discount>-{$DISCOUNT|money}</b></div>{/if}
                    <div class="vs-calc-total"><span>Tạm tính:</span><b data-vs-total>{$START_TOTAL|money}</b></div>
                    {if $CONFIG.vat_note}<div class="vs-ok-note"><i class="fa-solid fa-check" aria-hidden="true"></i> Giá {$CONFIG.vat_note|lower} VAT</div>{/if}
                </div>
                <div class="vs-buy-actions">
                    <button type="submit" name="action" value="buy" class="vs-btn vs-btn-lg"{if not $P.in_stock} disabled{/if} data-vs-buy-btn><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Mua ngay</button>
                    <button type="submit" name="action" value="add" class="vs-btn vs-btn-lg vs-btn-outline"{if not $P.in_stock} disabled{/if} data-vs-add-btn>Thêm vào giỏ hàng</button>
                </div>
                <div class="vs-trust">
                    <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Bảo hành chính hãng{if $P.brand_title} {$P.brand_title}{/if}</span>
                    <span><i class="fa-solid fa-truck" aria-hidden="true"></i> Giao hàng toàn quốc</span>
                    <span><i class="fa-solid fa-lock" aria-hidden="true"></i> Thanh toán bảo mật</span>
                </div>
            </form>
            <div class="vs-detail-actions">{include file='wish_btn.tpl' p=$P wmode='big'}</div>
            {if $P.hometext}<p class="vs-muted mt-3">{$P.hometext}</p>{/if}
        </div>
    </div>

    {if not empty($RELATED)}
    <section class="vs-section">
        <div class="vs-section-head"><h2>Sản phẩm cùng chuyên mục</h2>{if not empty($P.cat)}<a href="{$P.cat.link}">Xem tất cả <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>{/if}</div>
        <div class="vs-grid">{foreach from=$RELATED item=p}{include file='card_grid.tpl' p=$p}{/foreach}</div>
    </section>
    {/if}
    {$FOOTER}
</div>
