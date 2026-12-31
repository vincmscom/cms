<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$lang_translator['author'] = 'TMS Holdings <contact@tms.vn>';
$lang_translator['createdate'] = '25/12/2026, 12:00';
$lang_translator['copyright'] = '@Copyright (C) 2026 TMS Holdings. All rights reserved';
$lang_translator['info'] = '';
$lang_translator['langtype'] = 'lang_module';

$lang_module['main'] = 'Cửa hàng';
$lang_module['all'] = 'Tất cả';
$lang_module['variant'] = 'Phiên bản';
$lang_module['color'] = 'Màu sắc';

// Trạng thái đơn
$lang_module['st_pending'] = 'Chờ thanh toán';
$lang_module['st_paid'] = 'Đã xác nhận • Đã thanh toán';
$lang_module['st_processing'] = 'Đang xử lý tại kho';
$lang_module['st_shipping'] = 'Đang giao hàng';
$lang_module['st_completed'] = 'Đã hoàn thành';
$lang_module['st_cancelled'] = 'Đã hủy';
$lang_module['st_refunded'] = 'Đã hoàn tiền';
$lang_module['tl_pending'] = 'Đặt hàng thành công';
$lang_module['tl_paid'] = 'Đã thanh toán';
$lang_module['tl_processing'] = 'Đang xử lý tại kho';
$lang_module['tl_shipping'] = 'Đang vận chuyển';
$lang_module['tl_completed'] = 'Giao hàng thành công';
$lang_module['pay_cod'] = 'Thanh toán khi nhận hàng (COD)';
$lang_module['pay_cod_note'] = 'Trả tiền mặt cho người giao hàng khi nhận hàng.';
$lang_module['pay_bank'] = 'Chuyển khoản ngân hàng';
$lang_module['pay_bank_note'] = 'Chuyển khoản theo số tài khoản hiện ở bước sau, cửa hàng xác nhận đơn khi nhận được tiền.';
$lang_module['pay_unknown'] = 'Cổng thanh toán đã gỡ';
// Tên hiện cho đơn cũ khi addon thanh toán đã gỡ
$lang_module['pay_wallet'] = 'Ví nội bộ';
$lang_module['pay_qr'] = 'Chuyển khoản ngân hàng (VietQR)';
$lang_module['step_done'] = 'Thành công • Đã hoàn tất';
$lang_module['step_doing'] = 'Đang thực hiện';

// Sắp xếp
$lang_module['sort_popular'] = 'Phổ biến nhất';
$lang_module['sort_newest'] = 'Mới nhất';
$lang_module['sort_bestseller'] = 'Bán chạy';
$lang_module['sort_price_asc'] = 'Giá tăng dần';
$lang_module['sort_price_desc'] = 'Giá giảm dần';
$lang_module['sort_rating'] = 'Đánh giá cao';

// Tiêu đề trang
$lang_module['cart_title'] = 'Giỏ hàng của bạn';
$lang_module['checkout_title'] = 'Thanh toán';
$lang_module['myorders_title'] = 'Đơn hàng của tôi';
$lang_module['order_title'] = 'Đơn hàng %s';
$lang_module['invoice_title'] = 'Thanh toán đơn hàng %s';
$lang_module['wishlist'] = 'Sản phẩm yêu thích';
$lang_module['wishlist_title'] = 'Sản phẩm yêu thích';

// Giỏ hàng, mã giảm giá
$lang_module['added_to_cart'] = 'Đã thêm “%s” vào giỏ hàng';
$lang_module['reorder_done'] = 'Đã thêm các sản phẩm của đơn cũ vào giỏ hàng';
$lang_module['cart_empty_checkout'] = 'Hãy chọn ít nhất một sản phẩm trong giỏ để thanh toán.';
$lang_module['cart_has_error'] = 'Có sản phẩm trong giỏ đã hết hàng hoặc đổi lựa chọn, hãy kiểm tra lại.';
$lang_module['coupon_applied'] = 'Đã áp dụng mã %s';
$lang_module['coupon_invalid'] = 'Mã giảm giá không đúng hoặc đã tắt.';
$lang_module['coupon_expired'] = 'Mã giảm giá chưa đến hạn hoặc đã hết hạn.';
$lang_module['coupon_used_up'] = 'Mã giảm giá đã hết lượt dùng.';
$lang_module['coupon_min'] = 'Mã này áp dụng cho đơn từ %s.';
$lang_module['coupon_login'] = 'Hãy đăng nhập để dùng mã này.';

// Lỗi
$lang_module['addons'] = 'Gói mở rộng';
$lang_module['no_permission'] = 'Bạn không có quyền làm việc này.';
$lang_module['err_no_shipment'] = 'Đơn này chưa có vận đơn của hãng vận chuyển.';
$lang_module['err_ship_cancel'] = 'Hãng đã lấy hàng, không hủy vận đơn được nữa. Liên hệ hãng để chuyển hoàn.';
$lang_module['log_ship_cancel'] = 'Đã hủy vận đơn %s';
$lang_module['err_area'] = 'Chọn tỉnh thành và phường xã để tính phí giao hàng.';
$lang_module['err_order_failed'] = 'Chưa tạo được đơn hàng, vui lòng thử lại sau ít phút.';
$lang_module['err_product_missing'] = 'Sản phẩm không còn bán.';
$lang_module['err_choose_variant'] = 'Hãy chọn phiên bản còn bán.';
$lang_module['err_out_of_stock'] = 'Sản phẩm đã hết hàng.';
$lang_module['err_stock_left'] = 'Chỉ còn %s sản phẩm.';
$lang_module['err_stock_changed'] = '“%s” vừa hết hàng hoặc không đủ số lượng, hãy kiểm tra lại giỏ hàng.';
$lang_module['err_name'] = 'Hãy nhập tên người nhận.';
$lang_module['err_phone'] = 'Số điện thoại chưa đúng.';
$lang_module['err_email'] = 'Email chưa đúng.';
$lang_module['err_address'] = 'Hãy nhập địa chỉ đầy đủ.';
$lang_module['err_ship'] = 'Hãy chọn cách giao hàng.';
$lang_module['err_ship_area'] = 'Cách giao hàng này không giao tới địa chỉ đã chọn, hãy chọn cách giao khác.';
$lang_module['err_company_name'] = 'Hãy nhập tên công ty.';
$lang_module['err_company_tax'] = 'Mã số thuế gồm 10 số (có thể thêm -xxx) hoặc 12-13 số.';
$lang_module['err_pay_method'] = 'Hãy chọn cách thanh toán.';
$lang_module['err_no_pay_method'] = 'Cửa hàng chưa bật cách thanh toán nào.';
$lang_module['err_cannot_pay'] = 'Đơn này không còn thanh toán được.';
$lang_module['err_cannot_cancel'] = 'Đơn đã thanh toán hoặc đã đóng, không hủy được. Hãy liên hệ cửa hàng.';
$lang_module['err_pay_later'] = 'Đơn đã tạo nhưng chưa mở được trang thanh toán. Bấm “Thanh toán ngay” để thử lại.';
$lang_module['err_order_missing'] = 'Không tìm thấy đơn hàng.';
$lang_module['order_cancelled'] = 'Đã hủy đơn hàng.';
$lang_module['cancel_by_customer'] = 'Khách tự hủy';
$lang_module['lookup_not_found'] = 'Không tìm thấy đơn khớp mã đơn và thông tin liên hệ.';

// Đánh giá
$lang_module['review_login'] = 'Hãy đăng nhập để đánh giá.';
$lang_module['review_short'] = 'Nội dung đánh giá quá ngắn.';
$lang_module['review_buyer_only'] = 'Bạn có thể đánh giá sau khi nhận được sản phẩm này.';
$lang_module['review_dup'] = 'Bạn đã đánh giá sản phẩm này.';
$lang_module['review_thanks'] = 'Cảm ơn bạn đã đánh giá.';
$lang_module['review_pending'] = 'Cảm ơn bạn, đánh giá sẽ hiện sau khi được duyệt.';

// Yêu thích
$lang_module['wish_added'] = 'Đã thêm “%s” vào danh sách yêu thích';
$lang_module['wish_removed'] = 'Đã bỏ “%s” khỏi danh sách yêu thích';
$lang_module['wish_login'] = 'Hãy đăng nhập để lưu sản phẩm yêu thích.';
$lang_module['wish_full'] = 'Danh sách yêu thích đã đủ %s sản phẩm, hãy bỏ bớt trước khi thêm.';

// Nhật ký đơn
$lang_module['log_created'] = 'Khách đặt hàng';
$lang_module['log_paid'] = 'Đã thanh toán qua %s';
$lang_module['log_paid_manual'] = 'Quản trị xác nhận đã nhận tiền chuyển khoản';
$lang_module['log_cod'] = 'Đặt hàng, thanh toán khi nhận hàng';
$lang_module['log_zero_total'] = 'Đơn 0 đ, không cần thanh toán';
$lang_module['log_expired'] = 'Quá hạn thanh toán, đơn tự hủy';
$lang_module['log_customer_cancel'] = 'Khách hủy đơn';
$lang_module['log_admin_cancel'] = 'Quản trị hủy đơn';
$lang_module['log_processing'] = 'Đang chuẩn bị hàng tại kho';
$lang_module['log_shipping'] = 'Đã giao cho đơn vị vận chuyển';
$lang_module['log_completed'] = 'Giao hàng thành công';
$lang_module['log_refunded'] = 'Hủy đơn và hoàn tiền';
$lang_module['log_restocked'] = 'Khách đã trả hàng, cộng lại tồn kho';

// Email
$lang_module['mail_subject_new'] = 'Đã nhận đơn hàng %s - %s';
$lang_module['mail_subject_paid'] = 'Đơn hàng %s đã thanh toán - %s';
$lang_module['mail_subject_shipping'] = 'Đơn hàng %s đang được giao - %s';
$lang_module['mail_subject_completed'] = 'Đơn hàng %s đã giao thành công - %s';
$lang_module['mail_subject_cancelled'] = 'Đơn hàng %s đã hủy - %s';
$lang_module['mail_subject_refunded'] = 'Đơn hàng %s đã hoàn tiền - %s';
$lang_module['mail_subject_admin'] = 'Đơn hàng mới %s của %s';

// Thông báo quản trị
$lang_module['notify_new'] = 'Đơn hàng mới %1$s của %2$s, %3$s đ';
$lang_module['notify_paid'] = 'Đơn hàng %1$s đã thanh toán %3$s đ';
$lang_module['notify_cancelled'] = 'Đơn hàng %1$s đã hủy';
$lang_module['notify_underpaid'] = 'Đơn hàng %1$s: cổng thanh toán báo trả %3$s đ, thấp hơn tổng đơn, cần kiểm tra';
$lang_module['notify_paycheck'] = 'Đơn hàng %1$s: cổng thanh toán báo nhận %3$s đ, cần kiểm tra';
$lang_module['siteinfo_to_ship'] = 'Đơn hàng cần giao';
$lang_module['siteinfo_reviews'] = 'Đánh giá sản phẩm chờ duyệt';
$lang_module['siteinfo_products'] = 'Sản phẩm đang bán';

// Quản trị
$lang_module['orders'] = 'Đơn hàng';
$lang_module['products'] = 'Sản phẩm';
$lang_module['product_add'] = 'Thêm sản phẩm';
$lang_module['product_edit'] = 'Sửa sản phẩm';
$lang_module['cats'] = 'Chuyên mục';
$lang_module['brands'] = 'Thương hiệu';
$lang_module['groups'] = 'Nhóm sản phẩm';
$lang_module['coupons'] = 'Mã giảm giá';
$lang_module['shipping'] = 'Giao hàng';
$lang_module['reviews'] = 'Đánh giá';
$lang_module['report'] = 'Báo cáo doanh thu';
$lang_module['report_title'] = 'Báo cáo doanh thu';
$lang_module['export'] = 'Xuất đơn hàng';
$lang_module['export_empty'] = 'Không có đơn hàng nào khớp bộ lọc để xuất.';
$lang_module['setting'] = 'Cấu hình';
$lang_module['copied'] = 'Đã nhân bản, bản sao đang ẩn';
$lang_module['err_title'] = 'Hãy nhập tên.';
$lang_module['err_cat'] = 'Hãy chọn chuyên mục.';
$lang_module['err_price'] = 'Hãy nhập giá bán.';
$lang_module['err_variant_dup'] = 'Phiên bản “%s” bị trùng.';
$lang_module['err_variant_price'] = 'Giá cộng thêm làm giá phiên bản nhỏ hơn 0.';
$lang_module['err_in_use'] = 'Đang có %s sản phẩm dùng mục này, hãy chuyển sản phẩm sang mục khác trước.';
$lang_module['err_has_sub'] = 'Chuyên mục còn chuyên mục con.';
$lang_module['err_coupon_code'] = 'Mã gồm 3-30 ký tự chữ, số, gạch.';
$lang_module['err_coupon_value'] = 'Mức giảm chưa đúng (phần trăm từ 1 đến 100).';
$lang_module['err_coupon_dup'] = 'Mã này đã có.';
$lang_module['err_flow'] = 'Đơn ở trạng thái hiện tại không làm được thao tác này.';
$lang_module['err_already_paid'] = 'Khách vừa thanh toán xong, không hủy được.';
$lang_module['err_refund_reason'] = 'Hãy nhập lý do hoàn tiền.';

// Block
$lang_module['block_title'] = 'Tiêu đề';
$lang_module['block_num'] = 'Số sản phẩm';
$lang_module['block_num_lines'] = 'Số dòng hiện';
$lang_module['block_cats'] = 'Chuyên mục';
$lang_module['block_cats_hint'] = 'Không chọn: lấy các chuyên mục cấp 1.';
$lang_module['block_groups'] = 'Nhóm sản phẩm';
$lang_module['block_groups_hint'] = 'Mỗi nhóm một tab. Không chọn: lấy 3 nhóm đầu.';
$lang_module['block_group'] = 'Lấy từ nhóm';
$lang_module['block_group_auto_featured'] = 'Tự động: bán chạy nhất';
$lang_module['block_group_auto_promo'] = 'Tự động: đang giảm giá nhiều nhất';
$lang_module['block_tag'] = 'Nhãn cạnh tiêu đề';
$lang_module['block_tag_promo_hint'] = 'Để trống thì hiện mức giảm cao nhất, ví dụ -35%.';
$lang_module['block_all_tab'] = 'Có tab “Tất cả”';
$lang_module['block_extra_title'] = 'Ô thêm: tiêu đề';
$lang_module['block_extra_hint'] = 'Ô cuối cùng, ví dụ “Ưu đãi doanh nghiệp”. Để trống thì không hiện.';
$lang_module['block_extra_note'] = 'Ô thêm: dòng phụ';
$lang_module['block_extra_icon'] = 'Ô thêm: biểu tượng';
$lang_module['block_extra_link'] = 'Ô thêm: liên kết';
