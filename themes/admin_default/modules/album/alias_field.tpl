{* Ô liên kết tĩnh, cần ALIAS_TYPE và ALIAS_ID *}
<div class="input-group">
    <input type="text" class="form-control" id="album_alias" name="alias" value="{$DATA.alias}" maxlength="250">
    <button type="button" class="btn btn-secondary" data-album-alias="{$ALIAS_TYPE}" data-id="{$ALIAS_ID}" data-url="{$BASE_URL}" title="{$LANG->getModule('alias_get')}" aria-label="{$LANG->getModule('alias_get')}"><i class="fa-solid fa-rotate"></i></button>
</div>
