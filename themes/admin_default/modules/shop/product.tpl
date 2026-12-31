<div class="vsa">
    {include file='flash.tpl'}
    {if $ERROR}<div class="alert alert-danger">{$ERROR}</div>{/if}
    <form method="post" action="{$ACTION}" data-vsa-product>
        <input type="hidden" name="checkss" value="{$CHECKSS}">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="{$ITEM.id}">
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card mb-3"><div class="card-body">
                    <div class="mb-3"><label class="form-label" for="vs-title">Tên sản phẩm <span class="text-danger">*</span></label><input class="form-control" id="vs-title" name="title" value="{$ITEM.title}" maxlength="250" required></div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label" for="vs-alias">Liên kết tĩnh</label><input class="form-control" id="vs-alias" name="alias" value="{$ITEM.alias}" maxlength="230" placeholder="Để trống sẽ tạo từ tên"></div>
                        <div class="col-md-3"><label class="form-label" for="vs-sku">Mã hàng (SKU)</label><input class="form-control" id="vs-sku" name="sku" value="{$ITEM.sku}" maxlength="50"></div>
                        <div class="col-md-3"><label class="form-label" for="vs-unit">Đơn vị tính</label><input class="form-control" id="vs-unit" name="unit" value="{$ITEM.unit}" maxlength="30" placeholder="cái, bộ, chiếc"></div>
                    </div>
                    <div class="mb-3"><label class="form-label" for="vs-hometext">Dòng thông số ngắn</label><input class="form-control" id="vs-hometext" name="hometext" value="{$ITEM.hometext}" maxlength="500" placeholder="Intel Core i5 • 16GB RAM • 512GB SSD"><div class="form-text">Hiện dưới tên ở thẻ sản phẩm.</div></div>
                    <div class="mb-3"><label class="form-label" for="vs-hl">Điểm nổi bật (mỗi dòng một ý)</label><textarea class="form-control" id="vs-hl" name="highlights" rows="2">{$ITEM.highlights}</textarea><div class="form-text">Hiện dạng ✓ ở chế độ danh sách, tối đa 3 dòng.</div></div>
                    <div class="mb-3"><label class="form-label">Mô tả sản phẩm</label>{$BODY_EDITOR}</div>
                    <div class="mb-3"><label class="form-label" for="vs-specs">Thông số kỹ thuật (mỗi dòng “Tên: giá trị”)</label><textarea class="form-control" id="vs-specs" name="specs" rows="5" placeholder="CPU: Intel Core i5-1340P&#10;RAM: 16GB DDR5">{$ITEM.specs}</textarea></div>
                    <div class="mb-0"><label class="form-label">Chính sách bảo hành</label>{$WARRANTY_EDITOR}</div>
                </div></div>

                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted mb-1">Phiên bản và tồn kho</h3>
                    <p class="small text-muted">Mỗi dòng là một tổ hợp (ví dụ “16GB / 512GB” + “Xanh”), có giá cộng thêm so với giá bán và tồn kho riêng. Không cần phiên bản thì để trống bảng này và nhập tồn kho chung bên phải.</p>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6"><input class="form-control form-control-sm" name="opt1_name" value="{$ITEM.opt1_name}" maxlength="60" placeholder="Tên cột 1, ví dụ: Phiên bản cấu hình"></div>
                        <div class="col-md-6"><input class="form-control form-control-sm" name="opt2_name" value="{$ITEM.opt2_name}" maxlength="60" placeholder="Tên cột 2, ví dụ: Màu sắc"></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle vsa-rows" data-vsa-rows="variant">
                            <thead><tr><th>Giá trị cột 1</th><th>Giá trị cột 2</th><th>SKU riêng</th><th>Giá cộng thêm</th><th>Tồn kho</th><th>Ảnh riêng</th><th></th></tr></thead>
                            <tbody>
                            {foreach from=$VARIANTS item=v name=vs}
                            <tr>
                                <td><input type="hidden" name="v_id[]" value="{$v.id}"><input class="form-control form-control-sm" name="v_opt1[]" value="{$v.opt1}" maxlength="100"></td>
                                <td><input class="form-control form-control-sm" name="v_opt2[]" value="{$v.opt2}" maxlength="100"></td>
                                <td><input class="form-control form-control-sm" name="v_sku[]" value="{$v.sku}" maxlength="50"></td>
                                <td><input class="form-control form-control-sm" name="v_add[]" value="{$v.price_add}" inputmode="numeric"></td>
                                <td><input type="number" class="form-control form-control-sm" name="v_stock[]" value="{$v.stock}" min="0" style="width:90px"></td>
                                <td><div class="input-group input-group-sm"><input class="form-control" name="v_image[]" id="vimg{$smarty.foreach.vs.index}" value="{$v.image_url|default:''}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="vimg{$smarty.foreach.vs.index}" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button></div></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger" data-vsa-del aria-label="Xóa dòng"><i class="fa-solid fa-xmark"></i></button></td>
                            </tr>
                            {/foreach}
                            </tbody>
                        </table>
                    </div>
                    <template data-vsa-tpl="variant"><tr>
                        <td><input type="hidden" name="v_id[]" value="0"><input class="form-control form-control-sm" name="v_opt1[]" maxlength="100"></td>
                        <td><input class="form-control form-control-sm" name="v_opt2[]" maxlength="100"></td>
                        <td><input class="form-control form-control-sm" name="v_sku[]" maxlength="50"></td>
                        <td><input class="form-control form-control-sm" name="v_add[]" value="0" inputmode="numeric"></td>
                        <td><input type="number" class="form-control form-control-sm" name="v_stock[]" value="0" min="0" style="width:90px"></td>
                        <td><div class="input-group input-group-sm"><input class="form-control" name="v_image[]" id="vimg__N__"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="vimg__N__" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button></div></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger" data-vsa-del aria-label="Xóa dòng"><i class="fa-solid fa-xmark"></i></button></td>
                    </tr></template>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-vsa-add="variant"><i class="fa-solid fa-plus"></i> Thêm phiên bản</button>
                </div></div>

                <div class="card mb-3"><div class="card-body">
                    <h3 class="h6 text-uppercase text-muted mb-1">Lựa chọn thêm</h3>
                    <p class="small text-muted">Ví dụ nhóm “Gói bảo hành”: 12 tháng (0 đ, mặc định), 24 tháng (+1.500.000 đ). Khách chọn một mục trong mỗi nhóm, không quản lý tồn kho.</p>
                    <table class="table table-sm align-middle" data-vsa-rows="addon">
                        <thead><tr><th>Tên nhóm</th><th>Lựa chọn</th><th>Giá cộng thêm</th><th>Mặc định</th><th></th></tr></thead>
                        <tbody>
                        {foreach from=$ADDONS item=a name=as}
                        <tr>
                            <td><input type="hidden" name="a_id[]" value="{$a.id}"><input class="form-control form-control-sm" name="a_grp[]" value="{$a.grp}" maxlength="100"></td>
                            <td><input class="form-control form-control-sm" name="a_title[]" value="{$a.title}" maxlength="150"></td>
                            <td><input class="form-control form-control-sm" name="a_price[]" value="{$a.price}" inputmode="numeric"></td>
                            <td class="text-center"><input class="form-check-input" type="checkbox" name="a_default[]" value="{$smarty.foreach.as.index}"{if $a.is_default} checked{/if} data-vsa-idx></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger" data-vsa-del aria-label="Xóa dòng"><i class="fa-solid fa-xmark"></i></button></td>
                        </tr>
                        {/foreach}
                        </tbody>
                    </table>
                    <template data-vsa-tpl="addon"><tr>
                        <td><input type="hidden" name="a_id[]" value="0"><input class="form-control form-control-sm" name="a_grp[]" maxlength="100"></td>
                        <td><input class="form-control form-control-sm" name="a_title[]" maxlength="150"></td>
                        <td><input class="form-control form-control-sm" name="a_price[]" value="0" inputmode="numeric"></td>
                        <td class="text-center"><input class="form-check-input" type="checkbox" name="a_default[]" value="__N__" data-vsa-idx></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger" data-vsa-del aria-label="Xóa dòng"><i class="fa-solid fa-xmark"></i></button></td>
                    </tr></template>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-vsa-add="addon"><i class="fa-solid fa-plus"></i> Thêm lựa chọn</button>
                </div></div>
            </div>

            <div class="col-xl-4">
                <div class="card mb-3"><div class="card-body">
                    <div class="mb-3"><label class="form-label" for="vs-cat">Chuyên mục <span class="text-danger">*</span></label><select class="form-select" id="vs-cat" name="catid">{foreach from=$CATS item=c}<option value="{$c.id}"{if $ITEM.catid eq $c.id} selected{/if}>{'— '|str_repeat:$c.level}{$c.title}</option>{/foreach}</select></div>
                    <div class="mb-3"><label class="form-label" for="vs-brand">Thương hiệu</label><select class="form-select" id="vs-brand" name="brandid"><option value="0">—</option>{foreach from=$BRANDS key=bid item=bt}<option value="{$bid}"{if $ITEM.brandid eq $bid} selected{/if}>{$bt}</option>{/foreach}</select></div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label" for="vs-price">Giá bán (đ) <span class="text-danger">*</span></label><input class="form-control" id="vs-price" name="price" value="{$ITEM.price}" inputmode="numeric"></div>
                        <div class="col-6"><label class="form-label" for="vs-price-old">Giá gạch (đ)</label><input class="form-control" id="vs-price-old" name="price_old" value="{$ITEM.price_old}" inputmode="numeric"></div>
                    </div>
                    <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" role="switch" name="track_stock" value="1" id="vs-track"{if $ITEM.track_stock} checked{/if}><label class="form-check-label" for="vs-track">Quản lý tồn kho</label></div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label" for="vs-stock">Tồn kho chung</label><input type="number" class="form-control" id="vs-stock" name="stock" value="{$ITEM.stock}" min="0"><div class="form-text">Dùng khi không có phiên bản.</div></div>
                        <div class="col-6"><label class="form-label" for="vs-minq">Mua tối thiểu</label><input type="number" class="form-control" id="vs-minq" name="min_qty" value="{$ITEM.min_qty}" min="1"></div>
                    </div>
                    <div class="mb-3"><label class="form-label" for="vs-wg">Khối lượng (gram)</label><input type="number" class="form-control" id="vs-wg" name="weight_gram" value="{$ITEM.weight_gram}" min="0"><div class="form-text">Để dành tính phí vận chuyển qua API sau này.</div></div>
                    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="no_group_discount" value="1" id="vs-nogd"{if $ITEM.no_group_discount} checked{/if}><label class="form-check-label" for="vs-nogd">Không áp dụng giảm giá nhóm thành viên</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="status" value="1" id="vs-status"{if $ITEM.status} checked{/if}><label class="form-check-label" for="vs-status">Đang bán</label></div>
                </div></div>
                <div class="card mb-3"><div class="card-body">
                    <label class="form-label" for="vs-image">Ảnh đại diện</label>
                    <div class="input-group mb-2"><input class="form-control" id="vs-image" name="image" value="{$ITEM.image_url}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="vs-image" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button></div>
                    <div class="form-label mt-3">Album ảnh</div>
                    <div data-vsa-gallery>
                        {foreach from=$ITEM.gallery_list item=img name=g}
                        <div class="input-group input-group-sm mb-1"><input class="form-control" name="gallery[]" id="gal{$smarty.foreach.g.index}" value="{$img}"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="gal{$smarty.foreach.g.index}" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button><button type="button" class="btn btn-outline-danger" data-vsa-del aria-label="Xóa"><i class="fa-solid fa-xmark"></i></button></div>
                        {/foreach}
                    </div>
                    <template data-vsa-tpl="gallery"><div class="input-group input-group-sm mb-1"><input class="form-control" name="gallery[]" id="gal__N__"><button type="button" class="btn btn-secondary" data-toggle="selectfile" data-target="gal__N__" data-path="{$UPLOAD_DIR}" data-type="image" aria-label="Chọn ảnh"><i class="fa-solid fa-file-image"></i></button><button type="button" class="btn btn-outline-danger" data-vsa-del aria-label="Xóa"><i class="fa-solid fa-xmark"></i></button></div></template>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-vsa-add="gallery"><i class="fa-solid fa-plus"></i> Thêm ảnh</button>
                </div></div>
                <div class="card mb-3"><div class="card-body">
                    <div class="form-label">Nhóm sản phẩm</div>
                    {foreach from=$GROUPS item=g}<div class="form-check"><input class="form-check-input" type="checkbox" name="group_ids[]" value="{$g.id}" id="vs-g{$g.id}"{if in_array($g.id, $ITEM_GROUPS)} checked{/if}><label class="form-check-label" for="vs-g{$g.id}">{$g.title}</label></div>{foreachelse}<p class="text-muted small mb-0">Chưa có nhóm. <a href="{$LINK}groups">Tạo nhóm</a></p>{/foreach}
                    <label class="form-label mt-3" for="vs-kw">Từ khóa</label><input class="form-control" id="vs-kw" name="keywords" value="{$ITEM.keywords}" maxlength="255">
                </div></div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Lưu</button>
                    <button type="submit" class="btn btn-outline-primary" name="stay" value="1">Lưu và sửa tiếp</button>
                    <a class="btn btn-outline-secondary ms-auto" href="{$BACK}">Quay lại</a>
                </div>
            </div>
        </div>
    </form>
</div>
