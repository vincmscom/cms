{include file='header_only.tpl'}
{include file='header_extended.tpl'}
<div class="main-content">
    [CUSTOM_HOME_TOP]
    <div class="container py-4">
        [THEME_ERROR_INFO]
        [HEADER]
        {$MODULE_CONTENT}
        [CUSTOM_HOME_CONTENT]
    </div>
    [CUSTOM_HOME_BOTTOM]
</div>
{include file='footer_extended.tpl'}
{include file='footer_only.tpl'}
