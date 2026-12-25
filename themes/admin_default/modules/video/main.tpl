<div id="nvv-list" data-url="{$LINK}main" data-checkss="{$CHECKSS}">
    <form method="get" action="{$smarty.const.NV_BASE_ADMINURL}index.php" class="card mb-3">
        <div class="card-body">
            <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
            <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="{$MODULE_NAME}">
            <div class="row g-2 align-items-end">
                <div class="col-sm-6 col-xl-2">
                    <label for="f_q" class="form-label">{$LANG->getModule('keyword')}</label>
                    <input type="text" class="form-control" id="f_q" name="q" value="{$SEARCH.q}" maxlength="100">
                </div>
                <div class="col-sm-6 col-xl-3">
                    <label for="f_catid" class="form-label">{$LANG->getModule('category')}</label>
                    <select class="form-select" id="f_catid" name="catid">
                        <option value="0">{$LANG->getModule('all_cats')}</option>
                        {foreach from=$CATS key=catid item=cat}
                        <option value="{$catid}"{if $catid eq $SEARCH.catid} selected{/if}>{$cat.xtitle}</option>
                        {/foreach}
                    </select>
                </div>
                <div class="col-6 col-xl-2">
                    <label for="f_source" class="form-label">{$LANG->getModule('source')}</label>
                    <select class="form-select" id="f_source" name="source">
                        <option value="">{$LANG->getModule('all')}</option>
                        {foreach from=$SOURCES key=key item=name}
                        <option value="{$key}"{if $key eq $SEARCH.source} selected{/if}>{$name}</option>
                        {/foreach}
                    </select>
                </div>
                <div class="col-6 col-xl-2">
                    <label for="f_status" class="form-label">{$LANG->getGlobal('status')}</label>
                    <select class="form-select" id="f_status" name="status">
                        <option value="-1">{$LANG->getModule('all')}</option>
                        {for $i=0 to 2}
                        <option value="{$i}"{if $SEARCH.status eq $i} selected{/if}>{$LANG->getModule("status_`$i`")}</option>
                        {/for}
                    </select>
                </div>
                <div class="col-xl-3 hstack gap-2">
                    <button type="submit" class="btn btn-primary text-nowrap"><i class="fa-solid fa-magnifying-glass"></i> {$LANG->getGlobal('search')}</button>
                    <a href="{$LINK}content" class="btn btn-success text-nowrap"><i class="fa-solid fa-plus"></i> {$LANG->getGlobal('add')}</a>
                </div>
            </div>
        </div>
    </form>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive-lg table-card">
                <table class="table table-striped align-middle table-sticky mb-0">
                    <thead>
                        <tr>
                            <th style="width: 1%;"><input type="checkbox" class="form-check-input" data-toggle="checkAll" aria-label="{$LANG->getModule('all')}"></th>
                            <th class="text-nowrap" style="width: 45%;">{$LANG->getModule('title')}</th>
                            <th class="text-nowrap" style="width: 15%;">{$LANG->getModule('category')}</th>
                            <th class="text-nowrap" style="width: 14%;">{$LANG->getModule('publtime')}</th>
                            <th class="text-nowrap text-center" style="width: 8%;">{$LANG->getModule('hits')}</th>
                            <th class="text-nowrap text-center" style="width: 5%;">{$LANG->getModule('active')}</th>
                            <th style="width: 12%;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$ROWS item=row}
                        <tr>
                            <td><input type="checkbox" class="form-check-input" data-toggle="checkSingle" value="{$row.id}" aria-label="{$row.title}"></td>
                            <td>
                                <div class="hstack gap-3">
                                    <a href="{$row.link}" target="_blank" class="flex-shrink-0 rounded overflow-hidden bg-dark d-block" style="width: 96px; height: 54px;">
                                        {if $row.thumb}<img src="{$row.thumb}" alt="" class="w-100 h-100 object-fit-cover">{/if}
                                    </a>
                                    <div>
                                        <a href="{$LINK}content&amp;id={$row.id}" class="fw-medium">{$row.title}</a>
                                        <div class="small text-muted">{$row.source_name}{if $row.duration_text} · {$row.duration_text}{/if}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{$row.cat_title}</td>
                            <td class="text-nowrap">
                                {$row.date}
                                {if $row.is_waiting}<div class="small text-warning-emphasis">{$LANG->getModule('status_2')}</div>{/if}
                            </td>
                            <td class="text-center">{$row.views}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" data-toggle="nvv-status" data-id="{$row.id}"{if $row.status} checked{/if} aria-label="{$LANG->getModule('active')}">
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{$LINK}content&amp;id={$row.id}" class="btn btn-sm btn-secondary" title="{$LANG->getGlobal('edit')}" aria-label="{$LANG->getGlobal('edit')}"><i class="fa-solid fa-pen"></i></a>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="nvv-del" data-id="{$row.id}" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        {foreachelse}
                        <tr><td colspan="7" class="text-center text-muted py-4">{$LANG->getModule('no_video')}</td></tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
        {if not empty($ROWS)}
        <div class="card-footer d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <div class="d-flex flex-wrap gap-2">
                <select class="form-select w-auto" id="nvv-bulk" aria-label="{$LANG->getGlobal('actions')}">
                    <option value="publish">{$LANG->getModule('do_publish')}</option>
                    <option value="stop">{$LANG->getModule('do_stop')}</option>
                    <option value="move">{$LANG->getModule('do_move')}</option>
                    {if not empty($GROUPS)}<option value="addgroup">{$LANG->getModule('do_addgroup')}</option>{/if}
                    <option value="delete">{$LANG->getGlobal('delete')}</option>
                </select>
                <select class="form-select w-auto d-none" data-target-for="move" aria-label="{$LANG->getModule('category')}">
                    {foreach from=$CATS key=catid item=cat}<option value="{$catid}">{$cat.xtitle}</option>{/foreach}
                </select>
                <select class="form-select w-auto d-none" data-target-for="addgroup" aria-label="{$LANG->getModule('groups')}">
                    {foreach from=$GROUPS key=bid item=title}<option value="{$bid}">{$title}</option>{/foreach}
                </select>
                <button type="button" class="btn btn-primary" data-toggle="nvv-bulk" data-empty="{$LANG->getModule('error_no_select')}">{$LANG->getModule('do_run')}</button>
            </div>
            <div class="text-muted">{$LANG->getModule('total', $NUM_ITEMS)}</div>
            <div class="pagination-wrap">{$GENERATE_PAGE}</div>
        </div>
        {/if}
    </div>
</div>
