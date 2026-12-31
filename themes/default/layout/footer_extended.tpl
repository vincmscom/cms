{assign var="VS_HOME" value="`$smarty.const.NV_BASE_SITEURL`index.php?`$smarty.const.NV_LANG_VARIABLE`=`$smarty.const.NV_LANG_DATA`"}
{assign var="VS_MOD" value="`$VS_HOME`&amp;`$smarty.const.NV_NAME_VARIABLE`="}
<footer class="vin-footer vin-scope" >
        <div class="vin-container">
            <div class="vin-footer__grid">
                <!-- Cột 1: Thương hiệu & Mạng xã hội -->
                <div>
                     <img src="{$GCONFIG.home_info.logo}"height="40"title="{$GCONFIG.home_info.company_name}">
                    <p class="vin-footer__desc">{$GCONFIG.home_info.hometext}</p>
                    <div class="vin-footer__socials">
                        <a href="{if isset($SITE_MODS.contact)}{$VS_MOD}contact{else}#{/if}" class="vin-social-btn" aria-label="Facebook">FB</a>
                        <a href="{if isset($SITE_MODS.contact)}{$VS_MOD}contact{else}#{/if}" class="vin-social-btn" aria-label="YouTube">YT</a>
                        <a href="{if isset($SITE_MODS.contact)}{$VS_MOD}contact{else}#{/if}" class="vin-social-btn" aria-label="Zalo">ZL</a>
                        <a href="{if isset($SITE_MODS.contact)}{$VS_MOD}contact{else}#{/if}" class="vin-social-btn" aria-label="LinkedIn">IN</a>
                    </div>
                </div>

                <!-- Cột 2: Chuyên mục -->
                <div>
                    <h3 class="vin-footer__col-title">{'Chuyên mục'|t:'theme'}</h3>
                    <ul class="vin-footer__list">
                        <li><a href="{if isset($SITE_MODS.news)}{$VS_MOD}news{else}#{/if}">{'Tin tức mới nhất'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.news)}{$VS_MOD}news{else}#{/if}">{'Công nghệ &amp; Chuyển đổi số'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.event)}{$VS_MOD}event{else}#{/if}">{'Sự kiện &amp; Hoạt động'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.news)}{$VS_MOD}news{else}#{/if}">{'Hướng dẫn &amp; Thủ thuật'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.about)}{$VS_MOD}about{else}#{/if}">{'Góc nhìn chuyên gia'|t:'theme'}</a></li>
                    </ul>
                </div>

                <!-- Cột 3: Tiện ích & Hỗ trợ -->
                <div>
                    <h3 class="vin-footer__col-title">{'Tiện ích &amp; Hỗ trợ'|t:'theme'}</h3>
                    <ul class="vin-footer__list">
                        <li><a href="{if isset($SITE_MODS.about)}{$VS_MOD}about{else}#{/if}">{'Giới thiệu VINCMS'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.download)}{$VS_MOD}download{else}#{/if}">{'Kho tài liệu &amp; Biểu mẫu'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.video)}{$VS_MOD}video{else}#{/if}">{'Thư viện Video &amp; Album'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.vote)}{$VS_MOD}vote{else}#{/if}">{'Khảo sát &amp; Bình chọn'|t:'theme'}</a></li>
                        <li><a href="{if isset($SITE_MODS.contact)}{$VS_MOD}contact{else}#{/if}">{'Chính sách bảo mật'|t:'theme'}</a></li>
                    </ul>
                </div>

                <!-- Cột 4: Liên hệ & Đăng ký bản tin -->
                <div>
                    <h3 class="vin-footer__col-title">{'Thông tin liên hệ'|t:'theme'}</h3>
                    <div class="vin-footer__info-item">&#128222; <strong style="color:#fff;">{$GCONFIG.home_info.company_name}</strong></div>
                    <div class="vin-footer__info-item">&#128222; Hotline: <strong style="color:#fff;">{$GCONFIG.home_info.phone}</strong></div>
                    <div class="vin-footer__info-item">&#9993; Email: <strong style="color:#fff;">{$GCONFIG.home_info.email}</strong></div>
                    <div class="vin-footer__info-item">&#128205; {$GCONFIG.home_info.address}</div>
                    <form class="vin-footer__newsletter" id="vinNewsletterForm">
                        <input type="email" placeholder="{'Nhập email nhận bản tin...'|t:'theme'|escape}" required>
                        <button type="submit" class="vin-btn vin-btn--primary vin-btn--sm">{'Đăng ký'|t:'theme'}</button>
                    </form>
                </div>
            </div>

            <div class="vin-footer__bottom">
                <span>{$GCONFIG.home_info.coppyright}</span>
                <span>{'Phát triển đồng bộ nhận diện thương hiệu VINCMS.'|t:'theme'}</span>
            </div>
        </div>
    </footer>
    <div class="vin-scope">
    <!-- Nút cuộn lên đầu trang -->
    <button type="button" class="vin-back-top" id="vinBackTop" aria-label="{'Cuộn lên đầu trang'|t:'theme'|escape}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
    </button>

    <!-- Modal thông báo thân thiện -->
    <div class="vin-modal" id="vinModal" role="dialog" aria-modal="true" aria-labelledby="vinModalTitle">
        <div class="vin-modal__box">
            <h3 class="vin-modal__title" id="vinModalTitle">{'Thông báo'|t:'theme'}</h3>
            <p class="vin-modal__msg" id="vinModalMsg">{'Nội dung thông báo.'|t:'theme'}</p>
            <button type="button" class="vin-btn vin-btn--primary vin-btn--sm" id="vinModalClose">{'Đóng'|t:'theme'}</button>
        </div>
    </div>
    </div>
