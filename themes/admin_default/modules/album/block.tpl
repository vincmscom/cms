<div class="card">
    <div class="card-body">
        <div class="table-responsive" data-album-list data-url="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}&amp;bid={$BID}" data-checkss="{$CHECKSS}">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-nowrap">{$LANG->getModule('weight')}</th>
                        <th class="text-nowrap"></th>
                        <th class="text-nowrap">{$LANG->getModule('album_title')}</th>
                        <th class="text-nowrap text-center">{$LANG->getModule('num_images')}</th>
                        <th class="text-nowrap">{$LANG->getModule('functions')}</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$ROWS item=row}
                    <tr>
                        <td><select class="form-select form-select-sm" style="width: 75px" data-album-act="weight" data-id="{$row.id}" aria-label="{$LANG->getModule('weight')}">
                                {for $i=1 to count($ROWS)}<option value="{$i}"{if $i eq $row.weight} selected{/if}>{$i}</option>{/for}
                            </select></td>
                        <td>{if $row.thumb neq ''}<img class="nva-list-thumb" src="{$row.thumb}" alt="" loading="lazy">{/if}</td>
                        <td style="min-width: 200px"><a href="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}=content&amp;id={$row.id}">{$row.title}</a></td>
                        <td class="text-center">{$row.num_images}</td>
                        <td class="text-nowrap"><button type="button" class="btn btn-sm btn-danger" data-album-act="delete" data-id="{$row.id}"><i class="fa-solid fa-xmark"></i> {$LANG->getModule('group_remove')}</button></td>
                    </tr>
                    {foreachelse}
                    <tr><td colspan="5" class="text-center text-muted py-4">{$LANG->getModule('group_empty')}</td></tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
</div>
