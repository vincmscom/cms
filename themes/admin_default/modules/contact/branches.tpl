<div class="row g-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>{$LANG->getModule('weight')}</th><th>{$LANG->getModule('title')}</th><th>{$LANG->getModule('address')}</th><th>{$LANG->getModule('act')}</th><th></th></tr></thead>
                    <tbody>
                        {foreach $ROWS as $row}
                        <tr>
                            <td>{$row.weight}</td>
                            <td>{$row.title}</td>
                            <td class="text-break">{$row.address}{if $row.map_url} <i class="fa-solid fa-map-location-dot text-primary"></i>{/if}</td>
                            <td>{if $row.act}<i class="fa-solid fa-check text-success"></i>{/if}</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{$PAGE_URL}&amp;id={$row.id}">{$LANG->getModule('edit')}</a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-vct-del="{$row.id}" data-url="{$PAGE_URL}" data-checkss="{$CHECKSS}" data-confirm="{$LANG->getModule('delete_confirm')}">{$LANG->getModule('delete')}</button>
                            </td>
                        </tr>
                        {foreachelse}
                        <tr><td colspan="5" class="text-center py-4">{$LANG->getModule('empty')}</td></tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <form class="card ajax-submit" method="post" action="{$PAGE_URL}" novalidate>
            <div class="card-header d-flex justify-content-between">
                <span>{if $EDIT.id}{$LANG->getModule('edit')}{else}{$LANG->getModule('add')}{/if}</span>
                {if $EDIT.id}<a href="{$PAGE_URL}">{$LANG->getModule('add')}</a>{/if}
            </div>
            <div class="card-body">
                <div class="mb-3"><label class="form-label" for="title">{$LANG->getModule('title')}</label><input class="form-control" type="text" name="title" id="title" value="{$EDIT.title}" maxlength="190"></div>
                <div class="mb-3"><label class="form-label" for="address">{$LANG->getModule('address')}</label><input class="form-control" type="text" name="address" id="address" value="{$EDIT.address}" maxlength="250"></div>
                <div class="mb-3"><label class="form-label" for="map_url">{$LANG->getModule('map')}</label><textarea class="form-control" name="map_url" id="map_url" rows="4">{$EDIT.map_url}</textarea><div class="form-text">{$LANG->getModule('map_help')}</div></div>
                <div class="mb-3"><label class="form-label" for="weight">{$LANG->getModule('weight')}</label><input class="form-control" type="number" min="0" name="weight" id="weight" value="{$EDIT.weight}"></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="act" value="1" id="act"{if $EDIT.act} checked{/if}><label class="form-check-label" for="act">{$LANG->getModule('act')}</label></div>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="{$EDIT.id}">
                <input type="hidden" name="checkss" value="{$CHECKSS}">
                <button type="submit" class="btn btn-primary">{$LANG->getModule('save')}</button>
            </div>
        </form>
    </div>
</div>
