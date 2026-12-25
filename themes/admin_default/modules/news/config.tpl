<form method="post" action="{$URL}&amp;op=config" class="card ajax-submit" novalidate id="news-config" data-url="{$URL}&amp;op=config" data-checkss="{$CHECKSS}">
    <div class="card-body" style="max-width:860px">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        {if not $CURL}<div class="alert alert-danger">{$LANG->getModule('no_curl')}</div>{/if}
        <h5>{$LANG->getModule('home_config')}</h5>
        <div class="mb-3"><label class="form-label" for="home_view">{$LANG->getModule('home_view')}</label>
            <select class="form-select" id="home_view" name="home_view">
                <option value="list"{if $DATA.home_view eq 'list'} selected{/if}>{$LANG->getModule('view_list')}</option>
                <option value="grid"{if $DATA.home_view eq 'grid'} selected{/if}>{$LANG->getModule('view_grid')}</option>
                <option value="cat"{if $DATA.home_view eq 'cat'} selected{/if}>{$LANG->getModule('view_cat')}</option>
            </select>
        </div>
        <div class="mb-3"><label class="form-label" for="home_cat_num">{$LANG->getModule('home_cat_num')}</label><input type="number" class="form-control" id="home_cat_num" name="home_cat_num" value="{$DATA.home_cat_num}" min="1" max="12"><div class="form-text">{$LANG->getModule('home_cat_num_note')}</div></div>
        <div class="mb-3"><label class="form-label" for="per_page">{$LANG->getModule('per_page')}</label><input type="number" class="form-control" id="per_page" name="per_page" value="{$DATA.per_page}" min="1" max="100"></div>
        <h5 class="mt-4">{$LANG->getModule('home_cats')}</h5>
        <div class="form-text mb-2">{$LANG->getModule('home_cats_note')}</div>
        <div class="table-responsive mb-3">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>{$LANG->getModule('show')}</th><th>{$LANG->getModule('category')}</th><th>{$LANG->getModule('style')}</th><th>{$LANG->getModule('num_articles')}</th><th class="text-end">{$LANG->getModule('weight')}</th></tr></thead>
                <tbody id="news-home-cats">
                    {foreach from=$HOME_CATS key=cid item=c}
                    <tr>
                        <td><input class="form-check-input" type="checkbox" name="home[{$cid}][show]" value="1" aria-label="{$LANG->getModule('show')} {$c.title}"{if $c.home_show} checked{/if}></td>
                        <td>{$c.title}</td>
                        <td>
                            <select class="form-select form-select-sm" name="home[{$cid}][style]" aria-label="{$LANG->getModule('style')}">
                                <option value="0">{$LANG->getModule('style_auto')}</option>
                                {foreach from=$STYLES item=s}<option value="{$s}"{if $c.home_style eq $s} selected{/if}>{$LANG->getModule("style_`$s`")}</option>{/foreach}
                            </select>
                        </td>
                        <td><input type="number" class="form-control form-control-sm" style="width:80px" name="home[{$cid}][num]" value="{$c.home_num}" min="0" max="12" aria-label="{$LANG->getModule('num_articles')}"></td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-secondary" data-news-move="up" aria-label="{$LANG->getModule('move_up')}"><i class="fa-solid fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-sm btn-secondary" data-news-move="down" aria-label="{$LANG->getModule('move_down')}"><i class="fa-solid fa-arrow-down"></i></button>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="5" class="text-center text-secondary">{$LANG->getModule('no_data')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
        <h5 class="mt-4">{$LANG->getModule('display_config')}</h5>
        <div class="row g-3 mb-3">
            <div class="col-sm-4"><label class="form-label" for="color">{$LANG->getModule('color')}</label>
                <select class="form-select" id="color" name="color">
                    <option value="green"{if $D.color eq 'green'} selected{/if}>{$LANG->getModule('color_green')}</option>
                    <option value="blue"{if $D.color eq 'blue'} selected{/if}>{$LANG->getModule('color_blue')}</option>
                </select>
            </div>
            <div class="col-sm-4"><label class="form-label" for="columns">{$LANG->getModule('columns')}</label>
                <select class="form-select" id="columns" name="columns">{foreach from=[2,3,4] item=n}<option value="{$n}"{if $D.columns eq $n} selected{/if}>{$n}</option>{/foreach}</select>
            </div>
            <div class="col-sm-4"><label class="form-label" for="ratio">{$LANG->getModule('ratio')}</label>
                <select class="form-select" id="ratio" name="ratio">{foreach from=$RATIOS item=r}<option value="{$r}"{if $D.ratio eq $r} selected{/if}>{$r|replace:'x':':'}</option>{/foreach}</select>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-4 mb-3">
            {foreach from=['date','views','summary','cat','author'] item=k}
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="show_{$k}" name="show_{$k}" value="1"{if $D[$k]} checked{/if}><label class="form-check-label" for="show_{$k}">{$LANG->getModule("show_`$k`")}</label></div>
            {/foreach}
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="rating" name="rating" value="1"{if $RATING} checked{/if}><label class="form-check-label" for="rating">{$LANG->getModule('rating')}</label></div>
        </div>
        <h5 class="mt-4">{$LANG->getModule('ai_title')}</h5>
        <div class="mb-3">
            <label class="form-label" for="ai_key">{$LANG->getModule('ai_key')}</label>
            <input type="password" class="form-control" id="ai_key" name="ai_key" autocomplete="new-password" placeholder="{if $DATA.has_key}{$LANG->getModule('ai_key_saved')}{/if}">
            <div class="form-text">{$LANG->getModule('ai_key_note')}</div>
            {if $DATA.has_key}<div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="delete_key" value="1" id="delete_key"><label class="form-check-label" for="delete_key">{$LANG->getModule('ai_key_delete')}</label></div>{/if}
        </div>
        <div class="mb-3">
            <label class="form-label" for="ai_model">{$LANG->getModule('ai_model')}</label>
            <div class="input-group"><input class="form-control" id="ai_model" name="ai_model" value="{$DATA.ai_model}" list="ai-models" maxlength="80"><button type="button" class="btn btn-secondary" id="ai-load-models"{if not $DATA.has_key} disabled{/if}>{$LANG->getModule('ai_load_models')}</button></div>
            <datalist id="ai-models"></datalist>
            <div class="form-text" id="ai-models-note">{$LANG->getModule('ai_model_note')}</div>
        </div>
        <button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button>
    </div>
</form>
