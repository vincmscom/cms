{function name=tvsao}<span class="tv-sao tv-h-{$s.hanh}">{$s.ten}{if $s.sang}<span class="tv-sang" title="{$DO_SANG[$s.sang]|t:'tuvi'}"> ({$s.sang})</span>{/if}</span>{/function}
{assign var="NX" value=$LS.nam_xem|default:null}
<div class="tuvi mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 tv-cong-cu">
        <h1 class="h5 mb-0 me-auto text-break">{if $DATA.fullname}{$LANG->getModule('laso_of', $DATA.fullname)}{else}{$LANG->getModule('laso_of', $LANG->getModule('no_name'))}{/if}</h1>
        {if $URL}
        <form method="get" action="{$URL}" class="d-flex gap-1">
            <input type="number" class="form-control form-control-sm tv-nam" name="namxem" min="1900" max="2150" value="{$NX.nam|default:''}" aria-label="{$LANG->getModule('year_view')}">
            <button type="submit" class="btn btn-sm btn-secondary">{$LANG->getModule('view')}</button>
        </form>
        {/if}
        <button type="button" class="btn btn-sm btn-outline-secondary" data-tv-in>{$LANG->getModule('print')}</button>
        {if $URL_BACK}<a class="btn btn-sm btn-outline-secondary" href="{$URL_BACK}">{$LANG->getModule('back')}</a>{/if}
    </div>
    <div class="tv-khung">
        <div class="tv-laso">
            {foreach from=$THU_TU item=c name=o}
            {assign var="o" value=$LS.cung[$c]}
            <div class="tv-cung tv-c{$c}{if $c eq $LS.cung_menh} tv-menh{/if}" data-cung="{$c}" role="button" tabindex="0" aria-label="{$LANG->getModule('palace', $o.ten|t:'tuvi')}">
                <div class="tv-dau">
                    <span class="tv-canchi">{$o.can} {$o.chi}</span>
                    <span class="tv-ten">{$o.ten|t:'tuvi'}{if $o.la_than} <span class="tv-than">{$LANG->getModule('than')}</span>{/if}</span>
                    <span class="tv-dh" title="{$LANG->getModule('dai_han')}">{$o.dai_han}</span>
                </div>
                <div class="tv-chinh">
                    {foreach from=$o.chinh_tinh item=s}<div>{tvsao s=$s}</div>{foreachelse}<div class="tv-vcd">{$LANG->getModule('no_main')}</div>{/foreach}
                </div>
                <div class="tv-phu">
                    <div>{foreach from=$o.sao_tot item=s}<div>{tvsao s=$s}</div>{/foreach}</div>
                    <div>{foreach from=$o.sao_xau item=s}<div>{tvsao s=$s}</div>{/foreach}</div>
                </div>
                {if $o.luu}<div class="tv-luu">{foreach from=$o.luu item=s}<span>{$s}</span> {/foreach}</div>{/if}
                <div class="tv-cuoi">
                    {if $o.tuan}<span class="tv-khong">{$LANG->getModule('tuan')}</span>{/if}
                    {if $o.triet}<span class="tv-khong">{$LANG->getModule('triet')}</span>{/if}
                    {if $NX && $NX.dai_han eq $c}<span class="tv-han">{$LANG->getModule('dai_han')}</span>{/if}
                    {if $NX && $NX.tieu_han eq $c}<span class="tv-han">{$LANG->getModule('tieu_han')}</span>{/if}
                    <span class="tv-ts">{$o.trang_sinh|t:'tuvi'}</span>
                    <span class="tv-th" title="{$LANG->getModule('tieu_han')}">{$o.tieu_han}</span>
                </div>
            </div>
            {/foreach}
            <div class="tv-giua">
                {if $DATA.fullname}<div class="tv-hoten">{$DATA.fullname}</div>{/if}
                <dl>
                    <dt>{$LANG->getModule('solar_date')}</dt>
                    <dd>{$LS.gio_dong_ho} {$LS.duong_lich[0]}/{$LS.duong_lich[1]}/{$LS.duong_lich[2]}</dd>
                    <dt>{$LANG->getModule('lunar_date')}</dt>
                    <dd>{$LS.am_lich.ngay}/{$LS.am_lich.thang}{if $LS.am_lich.nhuan} {$LANG->getModule('leap')}{/if}/{$LS.am_lich.nam}</dd>
                    <dt>{$LANG->getModule('year')}</dt><dd>{$LS.can_chi.nam}</dd>
                    <dt>{$LANG->getModule('month')}</dt><dd>{$LS.can_chi.thang}</dd>
                    <dt>{$LANG->getModule('day')}</dt><dd>{$LS.can_chi.ngay}</dd>
                    <dt>{$LANG->getModule('hour')}</dt><dd>{$LS.can_chi.gio}</dd>
                    <dt>{$LANG->getModule('ban_menh')}</dt><dd><span class="tv-h-{$LS.hanh_menh}">{$LS.ban_menh|t:'tuvi'}</span></dd>
                    <dt>{$LANG->getModule('cuc')}</dt><dd><span class="tv-h-{$LS.hanh_cuc}">{$LS.cuc|t:'tuvi'}</span></dd>
                    <dt>{$LANG->getModule('menh_chu')}</dt><dd>{$LS.menh_chu}</dd>
                    <dt>{$LANG->getModule('than_chu')}</dt><dd>{$LS.than_chu}</dd>
                </dl>
                <div>{$LS.am_duong|t:'tuvi'}. {$LS.menh_cuc|t:'tuvi'}.</div>
                <div>{if $LS.thuan_ly}{$LANG->getModule('thuan_ly')}{else}{$LANG->getModule('nghich_ly')}{/if}.</div>
                {if $NX}<div class="tv-namxem">{$LANG->getModule('year_view')} {$NX.nam} ({$NX.can_chi}), {$LANG->getModule('age', $NX.tuoi)}</div>{/if}
            </div>
        </div>
        <p class="small text-body-secondary mt-2 mb-2 tv-huongdan">{$LANG->getModule('tap_note')}</p>
        {foreach from=$THU_TU item=c}
        {assign var="o" value=$LS.cung[$c]}
        <div class="tv-chitiet card mb-2" id="tv-ct-{$c}" hidden>
            <div class="card-body">
                <h2 class="h6">{$LANG->getModule('palace', $o.ten|t:'tuvi')}{if $o.la_than} ({$LANG->getModule('than')}){/if}, {$o.can} {$o.chi}</h2>
                <p class="mb-2">{foreach from=$o.chinh_tinh item=s name=ct}<strong>{tvsao s=$s}</strong>{if not $smarty.foreach.ct.last}, {/if}{foreachelse}{$LANG->getModule('no_main')}{/foreach}</p>
                {if $o.sao_tot}<h3 class="tv-nho">{$LANG->getModule('good_stars')}</h3><p class="mb-2">{foreach from=$o.sao_tot item=s name=st}{tvsao s=$s}{if not $smarty.foreach.st.last}, {/if}{/foreach}</p>{/if}
                {if $o.sao_xau}<h3 class="tv-nho">{$LANG->getModule('bad_stars')}</h3><p class="mb-2">{foreach from=$o.sao_xau item=s name=sx}{tvsao s=$s}{if not $smarty.foreach.sx.last}, {/if}{/foreach}</p>{/if}
                {if $o.luu}<h3 class="tv-nho">{$LANG->getModule('flow_stars', $NX.nam)}</h3><p class="mb-2">{', '|implode:$o.luu}</p>{/if}
                <p class="mb-0 small text-body-secondary">{$LANG->getModule('dai_han')} {$LANG->getModule('from_age', $o.dai_han)}. {$LANG->getModule('tieu_han')} {$LANG->getModule('year')|lower} {$o.tieu_han}. {$LANG->getModule('trang_sinh')}: {$o.trang_sinh|t:'tuvi'}.{if $o.tuan} {$LANG->getModule('tuan')}.{/if}{if $o.triet} {$LANG->getModule('triet')}.{/if}</p>
                {if !empty($LG.cung[$c])}
                <div class="tv-luangiai">
                    <h3 class="h6">{$LANG->getModule('interpretation')}</h3>
                    {foreach from=$LG.cung[$c] item=m}
                    <h4 class="tv-nho">{$m.tieu_de|t:'tuvi'}</h4>
                    {foreach from=$m.noi_dung item=t}<p>{$t|escape:'html'}</p>{/foreach}
                    {/foreach}
                </div>
                {/if}
            </div>
        </div>
        {/foreach}
        {if !empty($LG.tong_quan)}
        <div class="card mb-2 tv-tongquan">
            <div class="card-body">
                <h2 class="h6">{$LANG->getModule('overview')}</h2>
                {foreach from=$LG.tong_quan item=t name=tq}<p class="{if $smarty.foreach.tq.last}mb-0{else}mb-2{/if}">{$t|escape:'html'}</p>{/foreach}
            </div>
        </div>
        {/if}
        <p class="small text-body-secondary mb-1">{$LANG->getModule('legend')}</p>
        <p class="small text-body-secondary mb-0">{$LANG->getModule('disclaimer')}</p>
    </div>
</div>
