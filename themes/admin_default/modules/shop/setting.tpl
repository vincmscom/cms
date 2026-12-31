<div class="vsa">
    {include file='flash.tpl'}
    <form method="post" action="{$ACTION}">
        <input type="hidden" name="checkss" value="{$CHECKSS}"><input type="hidden" name="action" value="save">
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">Cửa hàng</h3>
                    <div class="mb-2"><label class="form-label">Tên cửa hàng</label><input class="form-control" name="shop_name" value="{$CONFIG.shop_name}" maxlength="100"></div>
                    <div class="mb-2"><label class="form-label">Tiêu đề trang chủ cửa hàng</label><input class="form-control" name="shop_title" value="{$CONFIG.shop_title}" maxlength="250" placeholder="Hệ thống mua sắm doanh nghiệp — VinShop"></div>
                    <div class="mb-2"><label class="form-label">Mô tả</label><input class="form-control" name="shop_desc" value="{$CONFIG.shop_desc}" maxlength="500"></div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Hotline</label><input class="form-control" name="hotline" value="{$CONFIG.hotline}" maxlength="30"></div>
                        <div class="col-6"><label class="form-label">Email cửa hàng</label><input type="email" class="form-control" name="email" value="{$CONFIG.email}" maxlength="100"></div>
                    </div>
                    <div class="mb-2"><label class="form-label">Dòng chữ chân trang cửa hàng</label><input class="form-control" name="support_note" value="{$CONFIG.support_note}" maxlength="250"></div>
                    <div class="mb-0"><label class="form-label">Email nhận tin đơn mới (cách nhau dấu phẩy)</label><input class="form-control" name="notify_emails" value="{$CONFIG.notify_emails}"></div>
                </div></div>
                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">Hiển thị</h3>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4"><label class="form-label">Trang chủ cửa hàng</label><select class="form-select" name="home_view"><option value="grid"{if $CONFIG.home_view eq 'grid'} selected{/if}>Dạng lưới</option><option value="list"{if $CONFIG.home_view eq 'list'} selected{/if}>Dạng danh sách</option><option value="cat"{if $CONFIG.home_view eq 'cat'} selected{/if}>Theo chuyên mục</option></select></div>
                        <div class="col-md-4"><label class="form-label">Sản phẩm mỗi trang</label><input type="number" class="form-control" name="per_page" value="{$CONFIG.per_page}" min="4" max="60"></div>
                        <div class="col-md-4"><label class="form-label">Mỗi chuyên mục (trang chủ)</label><input type="number" class="form-control" name="cat_home_num" value="{$CONFIG.cat_home_num}" min="4" max="24"></div>
                    </div>
                    <div class="mb-2"><label class="form-label">Khoảng giá để lọc (mỗi dòng “từ-đến|Nhãn”, 0 là không giới hạn)</label><textarea class="form-control font-monospace" name="price_ranges" rows="4">{$CONFIG.price_ranges}</textarea></div>
                    <div class="mb-0"><label class="form-label">Từ khóa xu hướng (mỗi dòng một từ)</label><textarea class="form-control" name="trending" rows="3">{$CONFIG.trending}</textarea><div class="form-text">Để trống thì lấy các từ khách tìm nhiều nhất.</div></div>
                </div></div>
            </div>
            <div class="col-lg-6">
                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">Thanh toán</h3>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="pay_cod" value="1" id="s-pc"{if $CONFIG.pay_cod} checked{/if}><label class="form-check-label" for="s-pc">Thanh toán khi nhận hàng (COD)</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="pay_bank" value="1" id="s-pb"{if $CONFIG.pay_bank} checked{/if}><label class="form-check-label" for="s-pb">Chuyển khoản ngân hàng (anh xác nhận tay khi nhận tiền)</label></div>
                    <div class="row g-2 my-1">
                        <div class="col-md-4"><input class="form-control form-control-sm" name="bank_name" value="{$CONFIG.bank_name}" maxlength="100" placeholder="Ngân hàng" aria-label="Ngân hàng"></div>
                        <div class="col-md-4"><input class="form-control form-control-sm" name="bank_account" value="{$CONFIG.bank_account}" maxlength="30" placeholder="Số tài khoản" aria-label="Số tài khoản"></div>
                        <div class="col-md-4"><input class="form-control form-control-sm" name="bank_holder" value="{$CONFIG.bank_holder}" maxlength="100" placeholder="Chủ tài khoản" aria-label="Chủ tài khoản"></div>
                        <div class="col-12"><input class="form-control form-control-sm" name="bank_note" value="{$CONFIG.bank_note}" maxlength="250" placeholder="Ghi chú cho khách (tùy chọn)" aria-label="Ghi chú chuyển khoản"></div>
                    </div>
                    <div class="form-text mb-2">Ví nội bộ, mã QR tự xác nhận và các cổng thanh toán khác là gói thêm, cài xong sẽ hiện ở trang thanh toán.</div>
                    <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" role="switch" name="guest_checkout" value="1" id="s-gc"{if $CONFIG.guest_checkout} checked{/if}><label class="form-check-label" for="s-gc">Cho khách chưa đăng nhập đặt hàng</label></div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Hạn thanh toán (giờ)</label><input type="number" class="form-control" name="pay_hours" value="{$CONFIG.pay_hours}" min="1" max="720"><div class="form-text">Quá hạn đơn tự hủy, hàng trả về kho.</div></div>
                        <div class="col-6"><label class="form-label">Số lượng tối đa mỗi món</label><input type="number" class="form-control" name="max_qty" value="{$CONFIG.max_qty}" min="1" max="9999"></div>
                    </div>
                </div></div>
                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">Giảm giá theo nhóm thành viên</h3>
                    <p class="small text-muted">Ví dụ nhóm “Doanh nghiệp” giảm 35%, nhãn “Ưu đãi doanh nghiệp”. Thành viên thuộc nhiều nhóm được mức cao nhất. Tạo nhóm ở module Tài khoản → Nhóm thành viên.</p>
                    <table class="table table-sm align-middle" data-vsa-rows="gd">
                        <thead><tr><th>Nhóm</th><th style="width:90px">%</th><th>Nhãn hiển thị</th><th></th></tr></thead>
                        <tbody>
                        {foreach from=$RULES item=r}
                        <tr>
                            <td><select class="form-select form-select-sm" name="gd_group[]"><option value="0">—</option>{foreach from=$USER_GROUPS key=gid item=gt}<option value="{$gid}"{if $r.group eq $gid} selected{/if}>{$gt}</option>{/foreach}</select></td>
                            <td><input class="form-control form-control-sm" name="gd_pct[]" value="{$r.pct}" inputmode="decimal"></td>
                            <td><input class="form-control form-control-sm" name="gd_label[]" value="{$r.label}" maxlength="60" placeholder="Ưu đãi doanh nghiệp"></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger" data-vsa-del aria-label="Xóa"><i class="fa-solid fa-xmark"></i></button></td>
                        </tr>
                        {/foreach}
                        </tbody>
                    </table>
                    <template data-vsa-tpl="gd"><tr><td><select class="form-select form-select-sm" name="gd_group[]"><option value="0">—</option>{foreach from=$USER_GROUPS key=gid item=gt}<option value="{$gid}">{$gt}</option>{/foreach}</select></td><td><input class="form-control form-control-sm" name="gd_pct[]" inputmode="decimal"></td><td><input class="form-control form-control-sm" name="gd_label[]" maxlength="60"></td><td><button type="button" class="btn btn-sm btn-outline-danger" data-vsa-del aria-label="Xóa"><i class="fa-solid fa-xmark"></i></button></td></tr></template>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-vsa-add="gd"><i class="fa-solid fa-plus"></i> Thêm nhóm</button>
                </div></div>
                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">Khác</h3>
                    <div class="row g-2 mb-2">
                        <div class="col-4"><label class="form-label">Thuế VAT (%)</label><input type="number" class="form-control" name="vat_rate" value="{$CONFIG.vat_rate}" min="0" max="20"></div>
                        <div class="col-4"><label class="form-label">Ghi chú VAT</label><input class="form-control" name="vat_note" value="{$CONFIG.vat_note}" maxlength="50"></div>
                        <div class="col-4"><label class="form-label">Cảnh báo sắp hết khi còn</label><input type="number" class="form-control" name="low_stock" value="{$CONFIG.low_stock}" min="0"></div>
                    </div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="reviews_auto" value="1" id="s-ra"{if $CONFIG.reviews_auto} checked{/if}><label class="form-check-label" for="s-ra">Hiện đánh giá ngay, không cần duyệt</label></div>
                    <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" role="switch" name="reviews_buyer_only" value="1" id="s-rb"{if $CONFIG.reviews_buyer_only} checked{/if}><label class="form-check-label" for="s-rb">Chỉ khách đã nhận hàng mới được đánh giá</label></div>
                    <label class="form-label">Điều khoản hiện ở trang thanh toán</label>{$TERMS_EDITOR}
                </div></div>
                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted">Gói mở rộng</h3>
                    {if $ADDONS}<ul class="list-unstyled mb-2">{foreach from=$ADDONS item=a}<li><b>{$a.title}</b> <span class="badge text-bg-light">{$a.type_text}</span> <small class="text-muted">{$a.version}</small></li>{/foreach}</ul>{else}<p class="text-muted mb-2">Chưa bật gói mở rộng nào.</p>{/if}
                    <a class="btn btn-sm btn-outline-primary" href="{$ADDONS_LINK}">Quản lý gói mở rộng</a>
                </div></div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Lưu cấu hình</button>
    </form>
</div>
