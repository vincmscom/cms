<form class="ajax-submit" method="post" action="{$PAGE_URL}" novalidate>
    <div class="row g-3">
        <div class="col-xl-8"><div class="card"><div class="card-body">
            <div class="mb-3"><label class="form-label" for="title">{$LANG->getModule('title')}</label><input class="form-control" type="text" name="title" id="title" value="{$POLL.title}" maxlength="250"></div><div class="mb-3"><label class="form-label" for="intro">{$LANG->getModule('intro')}</label><input class="form-control" type="text" name="intro" id="intro" value="{$POLL.intro}" maxlength="500"></div>
            <label class="form-label">{$LANG->getModule('option')}</label>
            <div id="vv-options">{foreach $OPTIONS as $opt}<div class="input-group mb-2" data-vv-row>
    <input type="hidden" name="option_id[]" value="{$opt.id}">
    <input class="form-control" type="text" name="option_title[]" value="{$opt.title}" maxlength="250" placeholder="{$LANG->getModule('option')}">
    <button type="button" class="btn btn-outline-danger" data-vv-remove aria-label="{$LANG->getModule('delete')}"><i class="fa-solid fa-xmark"></i></button>
</div>{/foreach}</div>
            <button type="button" class="btn btn-sm btn-outline-primary" data-vv-add><i class="fa-solid fa-plus"></i> {$LANG->getModule('add_option')}</button>
            <div class="form-text">{$LANG->getModule('options_note')}</div>
        </div></div></div>
        <div class="col-xl-4"><div class="card"><div class="card-body">
            <div class="mb-3"><label class="form-label" for="cat_id">{$LANG->getModule('cats')}</label><select class="form-select" name="cat_id" id="cat_id"><option value="0">{$LANG->getModule('no_cat')}</option>{foreach $CATS as $c}<option value="{$c.id}"{if $c.id == $POLL.cat_id} selected{/if}>{$c.title}</option>{/foreach}</select></div><div class="mb-3"><label class="form-label" for="start_time">{$LANG->getModule('start_time')}</label><input class="form-control" type="datetime-local" name="start_time" id="start_time" value="{$POLL.start_input}" ></div><div class="mb-3"><label class="form-label" for="end_time">{$LANG->getModule('end_time')}</label><input class="form-control" type="datetime-local" name="end_time" id="end_time" value="{$POLL.end_input}" ></div><div class="mb-3"><label class="form-label" for="max_choice">{$LANG->getModule('max_choice')}</label><input class="form-control" type="number" name="max_choice" id="max_choice" value="{$POLL.max_choice}" min="1" max="50"></div><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="member_only" value="1" id="member_only"{if $POLL.member_only} checked{/if}><label class="form-check-label" for="member_only">{$LANG->getModule('member_only')}</label></div><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="featured" value="1" id="featured"{if $POLL.featured} checked{/if}><label class="form-check-label" for="featured">{$LANG->getModule('is_featured')}</label></div><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="act" value="1" id="act"{if $POLL.act} checked{/if}><label class="form-check-label" for="act">{$LANG->getModule('act')}</label></div>
            <input type="hidden" name="id" value="{$POLL.id}">
            <input type="hidden" name="save" value="1">
            <input type="hidden" name="checkss" value="{$CHECKSS}">
            <button type="submit" class="btn btn-primary mt-2">{$LANG->getModule('save')}</button>
        </div></div></div>
    </div>
</form>
