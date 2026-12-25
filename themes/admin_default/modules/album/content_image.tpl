<li class="nva-item" data-id="{$image.id}">
    <div class="nva-item-thumb"><img src="{$image.thumb}" alt="" loading="lazy" draggable="false"><span class="nva-item-cover">{$LANG->getModule('cover')}</span></div>
    <input type="text" class="form-control form-control-sm" value="{$image.title}" maxlength="250" placeholder="{$LANG->getModule('image_caption')}" aria-label="{$LANG->getModule('image_caption')}" data-image-field="title">
    <details{if $image.section neq '' or $image.description neq ''} open{/if}>
        <summary>{$LANG->getModule('image_more')}</summary>
        <input type="text" class="form-control form-control-sm mb-1" value="{$image.section}" maxlength="100" list="album-sections" placeholder="{$LANG->getModule('image_section')}" aria-label="{$LANG->getModule('image_section')}" data-image-field="section">
        <textarea class="form-control form-control-sm" rows="2" placeholder="{$LANG->getModule('image_desc')}" aria-label="{$LANG->getModule('image_desc')}" data-image-field="description">{$image.description}</textarea>
    </details>
    <div class="nva-item-tools">
        <button type="button" data-image-act="left" title="{$LANG->getModule('move_left')}" aria-label="{$LANG->getModule('move_left')}"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" data-image-act="right" title="{$LANG->getModule('move_right')}" aria-label="{$LANG->getModule('move_right')}"><i class="fa-solid fa-arrow-right"></i></button>
        <button type="button" data-image-act="cover" title="{$LANG->getModule('image_cover')}" aria-label="{$LANG->getModule('image_cover')}"><i class="fa-solid fa-star"></i></button>
        <button type="button" data-image-act="delete" title="{$LANG->getGlobal('delete')}" aria-label="{$LANG->getGlobal('delete')}"><i class="fa-solid fa-trash"></i></button>
    </div>
</li>
