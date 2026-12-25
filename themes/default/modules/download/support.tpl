<div class="dl-support">
    <i class="fa-solid fa-headset"></i>
    <div>
        <strong>{$LANG->getModule('support_title')}</strong>
        {if not empty($HOTLINE)}<div>Hotline: <a href="tel:{$HOTLINE}">{$HOTLINE}</a></div>{/if}
        {if not empty($EMAIL)}<div>Email: <a href="mailto:{$EMAIL}">{$EMAIL}</a></div>{/if}
    </div>
</div>
