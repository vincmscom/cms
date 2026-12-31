<div class="gq">
    <article class="gq-slip gq-{$QUE.tone}">
        <header>
            <p>{$SET.title|escape}</p>
            <h1><span>Quẻ số {$QUE.num}</span>{$QUE.title|escape}</h1>
            {if $QUE.level}<strong class="gq-level">{$QUE.level|escape}</strong>{/if}
        </header>
        {if $QUE.poem}<blockquote>{$QUE.poem|escape|nl2br}</blockquote>{/if}
        {if $CAST && $CAST.question}<p class="gq-asked">Điều bạn nghĩ tới: {$CAST.question|escape}</p>{/if}
        {if $QUE.meaning}<div class="gq-meaning">{$QUE.meaning|escape|nl2br}</div>{/if}
        {if $QUE.advice_list}<dl>{foreach $QUE.advice_list as $a}<div><dt>{$a.label}</dt><dd>{$a.text|escape|nl2br}</dd></div>{/foreach}</dl>{/if}
    </article>
    <div class="gq-actions">
        <a class="gq-btn gq-btn-line" href="{$SET_URL}">{if $OWNER}Gieo lại{else}Gieo quẻ của bạn{/if}</a>
        <button type="button" class="gq-btn gq-btn-line" id="gq-share">{'Chia sẻ'|t:'gieoque'}</button>
    </div>
    {if $OWNER and ($AI.ready or $AI.list)}
    <section class="gq-ai" id="gq-ai" data-url="{$AI.ask_url}" data-price="{$AI.price}" data-price-text="{$AI.price_text}">
        <h2>{'Hỏi AI về quẻ này'|t:'gieoque'}</h2>
        <div class="gq-chat">
            {foreach $AI.list as $row}
            <div class="gq-q">{$row.question|escape|nl2br}</div>
            <div class="gq-a">{if $row.status == 1}{$row.answer|escape|nl2br}{elseif $row.status == 0}Đang trả lời, bạn tải lại trang sau ít phút nhé.{else}Câu này AI bị lỗi, {if $row.price}tiền đã hoàn vào ví{else}lượt miễn phí đã được trả lại{/if}.{/if}</div>
            {/foreach}
        </div>
        {if !$AI.ready}
        <p>{'Chức năng hỏi AI đang tạm tắt.'|t:'gieoque'}</p>
        {elseif $AI.login_url}
        <p>{if $AI.free}Mỗi thành viên được hỏi miễn phí {$AI.free} câu. {/if}Đăng nhập để hỏi, quẻ này vẫn được giữ lại.</p>
        <a class="gq-btn" href="{$AI.login_url}">{'Đăng nhập để hỏi'|t:'gieoque'}</a>
        {elseif $AI.price and !$AI.wallet}
        <p>{'Bạn đã dùng hết câu hỏi miễn phí.'|t:'gieoque'}</p>
        {elseif $AI.price and $AI.balance < $AI.price}
        <p>Mỗi câu hỏi {$AI.price_text}. Số dư ví của bạn: {$AI.balance_text}.</p>
        <a class="gq-btn" href="{$AI.wallet_url}">{'Nạp tiền vào ví'|t:'gieoque'}</a>
        {else}
        <form id="gq-ask" method="post">
            <label for="gq-aiq">{'Câu hỏi của bạn'|t:'gieoque'}</label>
            <textarea class="form-control" id="gq-aiq" name="question" rows="3" minlength="5" maxlength="500" required placeholder="{'Ví dụ: Tôi có nên đổi việc trong năm tới không?'|t:'gieoque'|escape}"></textarea>
            <input type="hidden" name="code" value="{$CAST.code}"><input type="hidden" name="nonce" value="{$AI.nonce}"><input type="hidden" name="price" value="{$AI.price}"><input type="hidden" name="checkss" value="{$CHECKSS}">
            <button type="submit" name="gq_submit" value="1" class="gq-btn" disabled>{if $AI.price}Hỏi AI · {$AI.price_text}{else}Hỏi miễn phí{/if}</button>
            {if $AI.price}<span class="gq-balance">Số dư ví: {$AI.balance_text}</span>{/if}
            <p class="gq-msg" role="status" aria-live="polite"></p>
        </form>
        {/if}
        <p class="gq-note">{'AI có thể sai. Đừng dùng thay cho lời khuyên y tế, pháp lý hay tài chính.'|t:'gieoque'}</p>
    </section>
    {/if}
    <p class="gq-note">{'Nội dung quẻ mang tính tham khảo và giải trí.'|t:'gieoque'}</p>
</div>
