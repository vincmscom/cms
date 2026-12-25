{* Dùng chung cho danh mục và bài viết *}
<form method="post" action="{$URL}&amp;op=content{if $IS_CAT}&amp;type=cat{/if}{if $ID}&amp;id={$ID}{/if}" class="ajax-submit" novalidate>
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="row g-3">
        <div class="col-lg-8 col-xxl-9">
            <div class="card"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="title1">{$LANG->getModule('title1')} <span class="text-danger">(*)</span></label><input type="text" class="form-control" id="title1" name="title1" value="{$DATA.title1}" maxlength="250"><div class="form-text">{$LANG->getModule('title1_note')}</div></div>
                <div class="mb-3"><label class="form-label" for="title2">{$LANG->getModule('title2')}</label><input type="text" class="form-control" id="title2" name="title2" value="{$DATA.title2}" maxlength="250"><div class="form-text">{$LANG->getModule('title2_note')}</div></div>
                <div class="mb-3"><label class="form-label" for="title3">{$LANG->getModule('title3')}</label><input type="text" class="form-control" id="title3" name="title3" value="{$DATA.title3}" maxlength="250"><div class="form-text">{if $IS_CAT}{$LANG->getModule('title3_cat_note')}{else}{$LANG->getModule('title3_note')}{/if}</div></div>
                <div class="mb-3"><label class="form-label" for="title4">{$LANG->getModule('title4')}</label><input type="text" class="form-control" id="title4" name="title4" value="{$DATA.title4}" maxlength="250"><div class="form-text">{if $IS_CAT}{$LANG->getModule('title3_note')}{else}{$LANG->getModule('title4_note')}{/if}</div></div>
                <div><label class="form-label">{$LANG->getModule('content')}</label>{$EDITOR}</div>
            </div></div>
        </div>
        <div class="col-lg-4 col-xxl-3">
            
            <div class="card mb-3"><div class="card-body vstack gap-3">
                {foreach from=['image1', 'image2'] item=f}
                <div><label class="form-label" for="{$f}">{$LANG->getModule($f)}</label>
                    <div class="input-group"><input type="text" class="form-control" id="{$f}" name="{$f}" value="{$DATA[$f]}" data-home-image><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="{$f}" data-path="{$UPLOADS}" data-type="image" title="{$LANG->getGlobal('browse_image')}" aria-label="{$LANG->getGlobal('browse_image')}"><i class="fa-solid fa-file-image"></i></button></div>
                    <img class="img-fluid rounded mt-2 d-none" style="max-height:140px" alt="" data-home-preview="{$f}">
                    <div class="form-text">{if $IS_CAT}{$LANG->getModule("`$f`_cat_note")}{else}{$LANG->getModule("`$f`_note")}{/if}</div>
                </div>
                {/foreach}
            </div></div>
            <div class="card"><div class="card-body">
                <div class="mb-3"><label class="form-label" for="link">{$LANG->getModule('link')}</label><input type="text" class="form-control" id="link" name="link" value="{$DATA.link}" maxlength="500"><div class="form-text">{$LANG->getModule('link_note')}</div></div>
                <div class="mb-3"><label class="form-label" for="button_text">{$LANG->getModule('link_text')}</label><input type="text" class="form-control" id="button_text" name="button_text" value="{$DATA.link_text}" maxlength="250"><div class="form-text">{$LANG->getModule('link_text_note')}</div></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="newtab" value="1" id="newtab"{if $DATA.newtab} checked{/if}><label class="form-check-label" for="newtab">{$LANG->getModule('newtab')}</label></div>
            </div></div>

            <div class="card mb-3"><div class="card-body">
                {if not $IS_CAT}
                <div class="mb-3"><label class="form-label" for="catid">{$LANG->getModule('category')} <span class="text-danger">(*)</span></label>
                    <select class="form-select" id="catid" name="catid">
                        <option value="0">{$LANG->getModule('choose_category')}</option>
                        {foreach from=$CATS key=cid item=c}<option value="{$cid}"{if $cid eq $DATA.catid} selected{/if}>{$c.title1}</option>{/foreach}
                    </select>
                    {if empty($CATS)}<div class="form-text">{$LANG->getModule('need_category')} <a href="{$URL}&amp;op=content&amp;type=cat">{$LANG->getModule('add_category')}</a></div>{/if}
                </div>
                {/if}
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="status"{if $DATA.status} checked{/if}><label class="form-check-label" for="status">{$LANG->getModule('show')}</label><div class="form-text">{$LANG->getModule('show_note')}</div></div>
                <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
                <a class="btn btn-link" href="{$BACK}">{$LANG->getModule('back')}</a>
            </div></div>
        </div>
    </div>
</form>
