 <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:14px;">
          <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:12px;background:rgba(0,136,232,0.2);border:1px solid rgba(0,136,232,0.4);color:#38BDF8;display:flex;align-items:center;justify-content:center;font-size:17px;">
              <i class="fa-solid fa-server"></i>
            </div>
            <div>
              <div style="font-family:var(--vin-font-heading);font-weight:800;font-size:16px;">{$CAT.title1}</div>
              <div style="font-family:var(--vin-font-mono);font-size:11px;color:#34D399;">{$CAT.title2}</div>
            </div>
          </div>
          <span style="font-family:var(--vin-font-mono);font-size:11px;font-weight:700;padding:4px 10px;border-radius:8px;background:rgba(251,191,36,0.16);color:#FCD34D;">{$CAT.title3}</span>
        </div>

        <div class="vin-stats-grid">
          {foreach from=$ITEMS item=r}  
          <div class="vin-stat-box">
                         {if $r.weight == 1}
                        <div class="vin-stat-num">{$r.title1}</div>
                        {elseif $r.weight == 2}
                            <div class="vin-stat-num"style="color:#FBBF24;">{$r.title1}</div>
                        {elseif $r.weight == 3}
                            <div class="vin-stat-num"style="color:#34D399;">{$r.title1}</div>
                        {elseif $r.weight == 4}
                            <div class="vin-stat-num"style="color:#38BDF8;">{$r.title1}</div>
                        {/if}

            <div class="vin-stat-label">{$r.title2}</div>
            <div class="vin-stat-sub">{$r.title3}</div>
          </div>
           {/foreach}
         
        </div>
        <div class="vin-hero-upgrade">
          <div>
            <div class="vin-hero-upgrade-title">{$CAT.title4}</div>
            <div class="vin-hero-upgrade-desc">{$CAT.bodyhtml}</div>
          </div>
          <a href="{$CAT.link}" class="vin-btn vin-btn-white">{$CAT.link_text}</a>
        </div>