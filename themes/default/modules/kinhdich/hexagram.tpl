<div class="kd">
    <article class="kd-panel">
        <div class="kd-title">
            {include file='hex.tpl' bits=$HEX.bits size='lg'}
            <div>
                <h1>Quẻ {$HEX.id}: {$HEX.fullname|escape} <span lang="zh">{$HEX.han|escape}</span></h1>
                <p>Trên {$HEX.upper.1} ({$HEX.upper.2}), dưới {$HEX.lower.1} ({$HEX.lower.2})</p>
            </div>
        </div>
        <h2>{'Lời quẻ'|t:'kinhdich'}</h2>
        <p class="kd-han" lang="zh-Hant">{$HEX.han_text|escape}</p>
        <h2>{'Ý nghĩa'|t:'kinhdich'}</h2>
        <p>{$HEX.summary|escape|nl2br}</p>
        <h2>{'Lời khuyên'|t:'kinhdich'}</h2>
        <p>{$HEX.advice|escape|nl2br}</p>
        <h2>{'Lời sáu hào'|t:'kinhdich'}</h2>
        <dl class="kd-lines">{foreach $HEX.lines as $i => $line}<dt>Hào {$i+1}</dt><dd><span class="kd-han" lang="zh-Hant">{$HEX.han_lines[$i]|escape}</span>{$line|escape}</dd>{/foreach}</dl>
        <a class="kd-btn" href="{$CAST_URL}">{'Gieo quẻ của bạn'|t:'kinhdich'}</a>
    </article>
    <nav class="kd-near" aria-label="{'Quẻ liền kề'|t:'kinhdich'|escape}">
        {if $NEAR.prev}<a href="{$NEAR.prev.link}" rel="prev">{$NEAR.prev.title|escape}</a>{else}<span></span>{/if}
        <a href="{$LIST_URL}">{'64 quẻ'|t:'kinhdich'}</a>
        {if $NEAR.next}<a href="{$NEAR.next.link}" rel="next">{$NEAR.next.title|escape}</a>{else}<span></span>{/if}
    </nav>
</div>
