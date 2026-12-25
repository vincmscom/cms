<div class="row g-3">
    <div class="col-lg-7"><div class="card"><table class="table align-middle mb-0">
        <thead><tr><th>{$LANG->getModule('weight')}</th><th>{$LANG->getModule('cat_name')}</th><th></th></tr></thead>
        <tbody>
            {foreach $ROWS as $row}
            <tr><td>{$row.weight}</td><td>{$row.title}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{$PAGE_URL}&amp;id={$row.id}">{$LANG->getModule('edit')}</a> <button type="button" class="btn btn-sm btn-outline-danger" data-vv-del="{$row.id}" data-url="{$PAGE_URL}" data-checkss="{$CHECKSS}" data-confirm="{$LANG->getModule('delete_confirm')}">{$LANG->getModule('delete')}</button></td></tr>
            {/foreach}
        </tbody>
    </table></div></div>
    <div class="col-lg-5"><form class="card ajax-submit" method="post" action="{$PAGE_URL}" novalidate><div class="card-body">
        <div class="mb-3"><label class="form-label" for="title">{$LANG->getModule('cat_name')}</label><input class="form-control" type="text" name="title" id="title" value="{$EDIT.title}" maxlength="190"></div><div class="mb-3"><label class="form-label" for="weight">{$LANG->getModule('weight')}</label><input class="form-control" type="number" name="weight" id="weight" value="{$EDIT.weight}" min="0"></div>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="{$EDIT.id}">
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <button type="submit" class="btn btn-primary">{$LANG->getModule('save')}</button>
    </div></form></div>
</div>
