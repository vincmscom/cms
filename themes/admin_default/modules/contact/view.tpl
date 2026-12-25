<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="{$PAGE_URL}">{$LANG->getModule('back')}</a>
        <button type="button" class="btn btn-sm btn-outline-danger" data-vct-del="{$ROW.id}" data-url="{$PAGE_URL}" data-checkss="{$CHECKSS}" data-confirm="{$LANG->getModule('delete_confirm')}">{$LANG->getModule('delete')}</button>
    </div>
    <div class="card-body">
        <h2 class="fs-5">{$ROW.topic}</h2>
        <p class="mb-1"><strong>{$ROW.sender_name}</strong> · {$ROW.send_time|ddatetime}</p>
        <p><a href="tel:{$ROW.sender_phone}">{$ROW.sender_phone}</a> · <a href="mailto:{$ROW.sender_email}">{$ROW.sender_email}</a> · IP {$ROW.sender_ip}</p>
        <hr>
        <div class="text-break">{$ROW.content}</div>
    </div>
</div>
{foreach $REPLIES as $reply}
<div class="card mb-3 border-success"><div class="card-body"><div class="small text-body-secondary mb-2">{$reply.reply_time|ddatetime}</div>{$reply.reply_content}</div></div>
{/foreach}
<form class="card ajax-submit" method="post" action="{$PAGE_URL}" novalidate>
    <div class="card-body">
        <label class="form-label fw-semibold" for="content">{$LANG->getModule('reply')}</label>
        <textarea class="form-control mb-3" name="content" id="content" rows="6"></textarea>
        <input type="hidden" name="action" value="reply">
        <input type="hidden" name="id" value="{$ROW.id}">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <button type="submit" class="btn btn-primary">{$LANG->getModule('reply')}</button>
    </div>
</form>
