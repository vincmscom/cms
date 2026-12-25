<div class="mb-3 hstack gap-2">
    <a href="{$LINK}groups" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> {$LANG->getModule('groups')}</a>
    <a href="{$LINK}main" class="btn btn-success"><i class="fa-solid fa-plus"></i> {$LANG->getModule('do_addgroup')}</a>
    <span class="text-muted">{$LANG->getModule('group_add_note')}</span>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive-lg table-card" data-area="nvv-table" data-url="{$LINK}group-videos&amp;bid={$GROUP.bid}" data-checkss="{$CHECKSS}">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-nowrap" style="width: 10%;">{$LANG->getModule('weight')}</th>
                        <th class="text-nowrap" style="width: 50%;">{$LANG->getModule('title')}</th>
                        <th class="text-nowrap" style="width: 20%;">{$LANG->getModule('category')}</th>
                        <th style="width: 20%;"></th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$ROWS item=row}
                    <tr>
                        <td><input type="number" min="1" max="{count($ROWS)}" class="form-control form-control-sm" style="width: 5rem;" value="{$row.weight}" data-toggle="nvv-field" data-action="weight" data-reload="1" data-id="{$row.id}" aria-label="{$LANG->getModule('weight')}"></td>
                        <td>
                            <div class="hstack gap-3">
                                <span class="flex-shrink-0 rounded overflow-hidden bg-dark" style="width: 80px; height: 45px;">{if $row.thumb}<img src="{$row.thumb}" alt="" class="w-100 h-100 object-fit-cover">{/if}</span>
                                <div>
                                    <a href="{$LINK}content&amp;id={$row.id}">{$row.title}</a>
                                    <div class="small text-muted">{$row.source_name} · {$row.date}{if not $row.status} · {$LANG->getModule('status_0')}{/if}</div>
                                </div>
                            </div>
                        </td>
                        <td>{$row.cat_title}</td>
                        <td class="text-end"><button type="button" class="btn btn-sm btn-danger text-nowrap" data-toggle="nvv-del-item" data-id="{$row.id}"><i class="fa-solid fa-xmark"></i> {$LANG->getModule('group_remove')}</button></td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="4" class="text-center text-muted py-4">{$LANG->getModule('no_video')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
</div>
