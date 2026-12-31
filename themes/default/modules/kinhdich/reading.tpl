<div class="kd">
    <header class="kd-head">
        <h1>{$CHART.main.fullname|escape}{if $CHART.changed} biến {$CHART.changed.fullname|escape}{/if}</h1>
        {if $DRAFT.question}<p class="kd-asked">{$DRAFT.question|escape}</p>{/if}
        <p class="kd-small">{$TOPIC}{if $READING}. {$READING.method}, {$READING.time}{/if}</p>
    </header>
    <div class="kd-cards">
        {foreach $CARDS as $card}
        <a href="{$card.link}">
            <small>{$card.label}</small>
            {include file='hex.tpl' bits=$card.hex.bits moving=$card.moving size='lg'}
            <strong>{$card.hex.fullname|escape} <span lang="zh">{$card.hex.han|escape}</span></strong>
            <small>{$card.hint}</small>
        </a>
        {/foreach}
    </div>
    <section class="kd-panel">
        <p class="kd-note">{$CHART.focus.text}</p>
        <h2>Quẻ chủ: {$CHART.main.fullname|escape}</h2>
        <p class="kd-han" lang="zh-Hant">{$CHART.main.han_text|escape}</p>
        <p>{$CHART.main.summary|escape}</p>
        <p>{$CHART.main.advice|escape}</p>
        {if $CHART.moving}
        <h2>{'Hào động'|t:'kinhdich'}</h2>
        <dl class="kd-lines">{foreach $CHART.moving as $i}<dt>Hào {$i}</dt><dd><span class="kd-han" lang="zh-Hant">{$CHART.main.han_lines[$i-1]|escape}</span>{$CHART.main.lines[$i-1]|escape}</dd>{/foreach}</dl>
        <h2>Quẻ biến: {$CHART.changed.fullname|escape}</h2>
        <p class="kd-han" lang="zh-Hant">{$CHART.changed.han_text|escape}</p>
        <p>{$CHART.changed.summary|escape}</p>
        <p>{$CHART.changed.advice|escape}</p>
        {if $CHART.focus.changed}<dl class="kd-lines">{foreach $CHART.focus.changed as $i}<dt>Hào {$i}</dt><dd><span class="kd-han" lang="zh-Hant">{$CHART.changed.han_lines[$i-1]|escape}</span>{$CHART.changed.lines[$i-1]|escape}</dd>{/foreach}</dl>{/if}
        {/if}
    </section>

    {if $AI or $ANSWERS}
    <section class="kd-panel" id="luan-giai">
        <h2>{'AI luận giải theo câu hỏi của bạn'|t:'kinhdich'}</h2>
        {foreach $ANSWERS as $a}
        <article class="kd-answer">
            <p class="kd-asked">{$a.question|escape}</p>
            {if $a.status eq 1}{$a.html}<small>{$a.time}, {$a.fee}</small>
            {elseif $a.status eq 0}<p class="kd-wait" data-check="{$AI_URL|escape}&amp;check={$a.id}">{'Đang luận giải, thường mất dưới một phút. Bạn có thể rời trang và quay lại sau.'|t:'kinhdich'}</p>
            {else}<p class="kd-small">Chưa luận giải được{if $a.paid}, {$a.fee} đã hoàn vào ví{else}, bạn không mất phí{/if}.</p>{/if}
        </article>
        {/foreach}

        {if !$AI}
        {elseif !$IS_USER}
        <p>AI đọc quẻ và trả lời đúng câu hỏi của bạn.{if $FREE_COUNT} Miễn phí {$FREE_COUNT} câu, sau đó {$PRICE_FIRST} mỗi quẻ.{else} Giá {$PRICE_FIRST} mỗi quẻ.{/if}</p>
        <a class="kd-btn" href="{$LOGIN_URL}" rel="nofollow">{'Đăng nhập để luận giải'|t:'kinhdich'}</a>
        {elseif !$READING}
        <form method="post" action="{$SELF}">
            <input type="hidden" name="keep" value="1"><input type="hidden" name="checkss" value="{$CHECKSS}">
            <button type="submit" class="kd-btn">{'Lưu quẻ và luận giải'|t:'kinhdich'}</button>
        </form>
        {elseif $PENDING}
        {elseif $FULL}
        <p>{'Quẻ này đã đủ số câu hỏi.'|t:'kinhdich'} <a href="{$CAST_URL}">{'Gieo quẻ mới'|t:'kinhdich'}</a></p>
        {else}
        <form method="post" action="{$AI_URL|escape}" id="kd-ask">
            <label class="kd-label" for="kd-q">{if $QUOTE.first}Câu hỏi{else}Hỏi tiếp trên quẻ này{/if}</label>
            <textarea id="kd-q" name="question" rows="3" maxlength="500" required>{if $QUOTE.first}{$DRAFT.question|escape}{/if}</textarea>
            <input type="hidden" name="reading" value="{$READING.id}">
            <input type="hidden" name="price" value="{$QUOTE.price}">
            <input type="hidden" name="nonce" value="{$NONCE}">
            <input type="hidden" name="checkss" value="{$CHECKSS}">
            <div class="kd-note kd-error" id="kd-ask-error" role="alert" hidden><span></span> <a href="{$WALLET_URL}" target="_blank" hidden>{'Nạp tiền vào ví'|t:'kinhdich'}</a></div>
            <button type="submit" class="kd-btn">{if $QUOTE.price}Luận giải, trừ {$QUOTE.text}{else}Luận giải miễn phí{/if}</button>
            <p class="kd-small">{if $QUOTE.price}{if $BALANCE}Số dư ví: {$BALANCE}. {/if}AI không trả lời được thì tiền tự hoàn vào ví. {/if}Câu hỏi được gửi tới dịch vụ AI, đừng ghi thông tin nhạy cảm.</p>
        </form>
        {/if}
    </section>
    {/if}
    <p class="kd-links"><a href="{$CAST_URL}">{'Gieo quẻ mới'|t:'kinhdich'}</a></p>
    <p class="kd-small">{'Nội dung để tham khảo và suy ngẫm, không thay cho ý kiến của bác sĩ, luật sư hay chuyên gia tài chính.'|t:'kinhdich'}</p>
</div>
