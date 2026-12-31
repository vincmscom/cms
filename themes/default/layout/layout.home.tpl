{include file='header_only.tpl'}
{include file='header_extended.tpl'}
<div class="main-content">
    <div class="container g-4 py-4">
        [THEME_ERROR_INFO]
       


        <div class="row g-4">
            <aside class="main-start">
                <div class="vstack vstack-blocks">
                    [LEFT]
                </div>
            </aside>
            <main class="main-content">
                 [HEADER]
                {$MODULE_CONTENT}

                 <div class="vstack vstack-blocks mt-4 mb-4">
                [BOTTOM]
                  </div>

            </main>
            <aside class="main-end">
                <div class="vstack vstack-blocks">
                    [RIGHT]
                </div>
            </aside>
        </div>
    </div>
</div>
{include file='footer_extended.tpl'}
{include file='footer_only.tpl'}
