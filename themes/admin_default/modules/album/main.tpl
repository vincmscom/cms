<div class="card">
    <div class="card-body">
        <form method="get" action="{$smarty.const.NV_BASE_ADMINURL}index.php" class="row g-2 mb-3">
            <input type="hidden" name="{$smarty.const.NV_LANG_VARIABLE}" value="{$smarty.const.NV_LANG_DATA}">
            <input type="hidden" name="{$smarty.const.NV_NAME_VARIABLE}" value="{$MODULE_NAME}">
            <div class="col-sm-5 col-lg-4">
                <input type="search" class="form-control" name="q" value="{$SEARCH.q}" maxlength="100" placeholder="{$LANG->getModule('search_title')}" aria-label="{$LANG->getModule('search_title')}">
            </div>
            <div class="col-sm-4 col-lg-3">
                <select class="form-select" name="catid" aria-label="{$LANG->getModule('cat')}">
                    <option value="0">{$LANG->getModule('cat_all')}</option>
                    {foreach from=$CATS item=cat}
                    <option value="{$cat.catid}"{if $SEARCH.catid eq $cat.catid} selected{/if}>{$cat.xtitle}</option>
                    {/foreach}
                </select>
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> {$LANG->getModule('search')}</button></div>
            <div class="col-auto ms-sm-auto"><a class="btn btn-primary" href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}=content"><i class="fa-solid fa-plus"></i> {$LANG->getModule('album_add')}</a></div>
        </form>
        <div class="table-responsive" data-album-list data-url="{$BASE_URL}" data-checkss="{$CHECKSS}">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 1%"><input class="form-check-input" type="checkbox" data-album-all aria-label="{$LANG->getModule('select_all')}"></th>
                        <th style="width: 1%"></th>
                        <th>{$LANG->getModule('album_title')}</th>
                        <th class="text-nowrap">{$LANG->getModule('cat')}</th>
                        <th class="text-nowrap text-center">{$LANG->getModule('num_images')}</th>
                        <th class="text-nowrap text-center">{$LANG->getModule('views')}</th>
                        <th class="text-nowrap">{$LANG->getModule('add_time')}</th>
                        <th class="text-nowrap text-center">{$LANG->getModule('status')}</th>
                        <th class="text-nowrap">{$LANG->getModule('functions')}</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$ROWS item=row}
                    <tr>
                        <td><input class="form-check-input" type="checkbox" value="{$row.id}" data-album-check aria-label="{$row.title}"></td>
                        <td>{if $row.thumb neq ''}<img class="nva-list-thumb" src="{$row.thumb}" alt="" loading="lazy">{/if}</td>
                        <td style="min-width: 180px">{if $row.link neq ''}<a href="{$row.link}" target="_blank">{$row.title}</a>{else}{$row.title}{/if}</td>
                        <td>{$row.cat_title}</td>
                        <td class="text-center">{$row.num_images|dnumber}</td>
                        <td class="text-center">{$row.hitstotal|dnumber}</td>
                        <td class="text-nowrap">{$row.add_time|ddate}</td>
                        <td class="text-center">
                            <div class="form-check form-switch d-inline-block mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" data-album-act="status" data-id="{$row.id}" aria-label="{$LANG->getModule('status')}"{if $row.status} checked{/if}>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-secondary" href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}=content&amp;id={$row.id}"><i class="fa-solid fa-pen"></i> {$LANG->getGlobal('edit')}</a>
                            <button type="button" class="btn btn-sm btn-danger" data-album-act="delete" data-id="{$row.id}" data-confirm="{$LANG->getModule('confirm_delete_album')}"><i class="fa-solid fa-trash"></i> {$LANG->getGlobal('delete')}</button>
                        </td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="9" class="text-center text-muted py-4">{$LANG->getModule('no_data')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
            {if not empty($ROWS)}
            <button type="button" class="btn btn-sm btn-danger mt-3" data-album-act="delete" data-selected="1" data-confirm="{$LANG->getModule('confirm_delete_album')}" disabled><i class="fa-solid fa-trash"></i> {$LANG->getModule('delete_selected')}</button>
            {/if}
        </div>
        {if not empty($PAGES)}<div class="d-flex justify-content-center mt-3">{$PAGES}</div>{/if}
    </div>
</div>
