<div class="gq" id="gq-draw" data-url="{$DRAW_URL}" data-que="{$QUE_URL}">
    <div class="gq-head"><h1>{$SET.title|escape}</h1></div>
    <p class="gq-lead">{$SET.description|escape|nl2br}</p>
    <form class="gq-stage" id="gq-form" method="post">
        <div class="gq-tube" aria-hidden="true">
            <div class="gq-sticks"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
            <div class="gq-pick"><b></b></div>
            <div class="gq-body"><span>籤</span></div>
        </div>
        <div class="gq-form">
            <label for="gq-question">{'Điều bạn đang nghĩ tới (không bắt buộc)'|t:'gieoque'}</label>
            <input type="text" class="form-control" id="gq-question" name="question" maxlength="300" autocomplete="off">
            <input type="hidden" name="setid" value="{$SET.id}">
            <input type="hidden" name="checkss" value="{$CHECKSS}">
            <button type="submit" name="gq_submit" value="1" class="gq-btn" disabled>{'Gieo quẻ'|t:'gieoque'}</button>
            <p class="gq-msg" role="status" aria-live="polite"></p>
        </div>
    </form>
    <div class="gq-lookup">
        <label for="gq-num">{'Đã có số quẻ? Xem ngay'|t:'gieoque'}</label>
        <select class="form-control" id="gq-num"><option value="">{'Chọn quẻ'|t:'gieoque'}</option>{foreach $NUMS as $num => $title}<option value="{$num}">{$num}. {$title|escape}</option>{/foreach}</select>
    </div>
    <p class="gq-note">{if $SET.source}Nguồn: {$SET.source|escape}. {/if}Nội dung quẻ mang tính tham khảo và giải trí.</p>
</div>
