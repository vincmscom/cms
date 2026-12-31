<div class="kd">
    <header class="kd-head">
        <h1>{'Gieo quẻ Kinh Dịch'|t:'kinhdich'}</h1>
        <p>{'Nghĩ về một việc cụ thể, viết câu hỏi rồi gieo quẻ. Xem quẻ và lời hào hoàn toàn miễn phí.'|t:'kinhdich'}</p>
        <p class="kd-links"><a href="{$QUE_URL}">{'Tra cứu 64 quẻ'|t:'kinhdich'}</a>{if $HISTORY_URL} <a href="{$HISTORY_URL}">{'Quẻ đã gieo'|t:'kinhdich'}</a>{/if}</p>
    </header>
    {if $ERROR}<div class="kd-note kd-error" role="alert">{$ERROR|escape}</div>{/if}
    <form method="post" action="{$ACTION}" class="kd-panel" id="kd-cast">
        <label class="kd-label" for="kd-question">{'Điều bạn muốn hỏi'|t:'kinhdich'}</label>
        <textarea id="kd-question" name="question" maxlength="500" rows="3" placeholder="{'Ví dụ: Ba tháng tới tôi có nên đổi việc không?'|t:'kinhdich'|escape}">{$POST.question|escape}</textarea>
        <fieldset class="kd-topics">
            <legend class="kd-label">{'Chủ đề'|t:'kinhdich'}</legend>
            {foreach $TOPICS as $key => $name}<label><input type="radio" name="topic" value="{$key}"{if $key eq $POST.topic} checked{/if}><span>{$name}</span></label>{/foreach}
        </fieldset>
        <fieldset class="kd-topics">
            <legend class="kd-label">{'Cách lập quẻ'|t:'kinhdich'}</legend>
            <label><input type="radio" name="method" value="coins" checked><span>{'Gieo 3 đồng xu'|t:'kinhdich'}</span></label>
            <label><input type="radio" name="method" value="time"><span>{'Theo giờ hiện tại'|t:'kinhdich'}</span></label>
            <label><input type="radio" name="method" value="manual"><span>{'Nhập tay'|t:'kinhdich'}</span></label>
        </fieldset>
        <div data-method="coins" class="kd-toss">
            <div class="kd-coins" aria-hidden="true"><b></b><b></b><b></b></div>
            <div class="kd-build" id="kd-build"></div>
            <p id="kd-status" aria-live="polite">{'Gieo 6 lần, mỗi lần được một hào, tính từ dưới lên.'|t:'kinhdich'}</p>
        </div>
        <div data-method="time" hidden><p>{$NOW}. Quẻ lập theo Mai Hoa Dịch Số tại lúc bấm nút.</p></div>
        <div data-method="manual" class="kd-manual" hidden>
            {for $i=6 to 1 step -1}
            <label>Hào {$i}{if $i eq 1} (dưới cùng){elseif $i eq 6} (trên cùng){/if}
                <select name="hao[{$i-1}]" data-order="{$i}"><option value="7">{'Dương, tĩnh'|t:'kinhdich'}</option><option value="8">{'Âm, tĩnh'|t:'kinhdich'}</option><option value="9">{'Dương, động'|t:'kinhdich'}</option><option value="6">{'Âm, động'|t:'kinhdich'}</option></select>
            </label>
            {/for}
        </div>
        <input type="hidden" name="yao" value="">
        <input type="hidden" name="cast" value="1">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <button type="submit" class="kd-btn" id="kd-submit">{'Gieo quẻ'|t:'kinhdich'}</button>
    </form>
    <p class="kd-small">{'Nội dung để tham khảo và suy ngẫm, không thay cho ý kiến của bác sĩ, luật sư hay chuyên gia tài chính.'|t:'kinhdich'}</p>
</div>
