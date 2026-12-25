<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$lang_translator['author'] = 'VinCMS <support@vincms.com>';
$lang_translator['createdate'] = '23/12/2026, 00:00';
$lang_translator['copyright'] = '@Copyright (C) 2026 VinCMS';
$lang_translator['info'] = '';
$lang_translator['langtype'] = 'lang_module';

$lang_module['add_article'] = 'Viết bài mới';
$lang_module['edit_article'] = 'Sửa bài viết';
$lang_module['categories'] = 'Chuyên mục';
$lang_module['category'] = 'Chuyên mục';
$lang_module['add_category'] = 'Thêm chuyên mục';
$lang_module['edit_category'] = 'Sửa chuyên mục';
$lang_module['all_categories'] = 'Tất cả chuyên mục';
$lang_module['choose_category'] = 'Chọn chuyên mục';
$lang_module['parent'] = 'Chuyên mục cha';
$lang_module['groups'] = 'Nhóm tin';
$lang_module['add_group'] = 'Thêm nhóm tin';
$lang_module['edit_group'] = 'Sửa nhóm tin';
$lang_module['num_articles'] = 'Số bài';
$lang_module['config'] = 'Cấu hình';
$lang_module['title'] = 'Tiêu đề';
$lang_module['alias'] = 'Địa chỉ tĩnh';
$lang_module['alias_auto'] = 'Để trống để tạo tự động';
$lang_module['hometext'] = 'Tóm tắt';
$lang_module['bodyhtml'] = 'Nội dung';
$lang_module['image'] = 'Ảnh đại diện';
$lang_module['imagealt'] = 'Mô tả ảnh';
$lang_module['seo_description'] = 'Mô tả cho SEO';
$lang_module['keywords'] = 'Từ khoá';
$lang_module['publtime'] = 'Thời gian đăng';
$lang_module['publtime_note'] = 'Chọn giờ sau hiện tại để hẹn đăng.';
$lang_module['publish'] = 'Đăng bài';
$lang_module['unpublish'] = 'Gỡ bài';
$lang_module['save_draft'] = 'Lưu nháp';
$lang_module['published'] = 'Đã đăng';
$lang_module['draft'] = 'Bản nháp';
$lang_module['scheduled'] = 'Hẹn đăng';
$lang_module['status'] = 'Trạng thái';
$lang_module['all_status'] = 'Tất cả trạng thái';
$lang_module['show'] = 'Hiện';
$lang_module['hide'] = 'Ẩn';
$lang_module['weight'] = 'Thứ tự';
$lang_module['views'] = 'Lượt xem';
$lang_module['view'] = 'Xem';
$lang_module['actions'] = 'Thao tác';
$lang_module['search_title'] = 'Tìm theo tiêu đề';
$lang_module['no_articles'] = 'Chưa có bài viết nào';
$lang_module['no_data'] = 'Chưa có dữ liệu';
$lang_module['confirm_delete'] = 'Xoá mục này? Không khôi phục được.';
$lang_module['related'] = 'Bài cùng chuyên mục';
$lang_module['draft_preview'] = 'Bài này chưa đăng, chỉ quản trị xem được.';
$lang_module['per_page'] = 'Số bài mỗi trang';
$lang_module['error_title'] = 'Chưa nhập tiêu đề';
$lang_module['error_cat'] = 'Chưa chọn chuyên mục';
$lang_module['error_body'] = 'Chưa nhập nội dung';
$lang_module['error_cat_used'] = 'Chuyên mục còn bài viết hoặc chuyên mục con nên chưa xoá được';
$lang_module['error_parent'] = 'Chuyên mục cha không hợp lệ';
$lang_module['error_key'] = 'Khoá API không đúng định dạng';
$lang_module['ai_title'] = 'AI Gemini viết bản nháp';
$lang_module['ai_topic'] = 'Chủ đề bài viết';
$lang_module['ai_tone'] = 'Giọng văn';
$lang_module['ai_tone_default'] = 'Trung lập, dễ đọc';
$lang_module['ai_words'] = 'Số từ';
$lang_module['ai_source'] = 'Tư liệu (không bắt buộc): dán ghi chú, số liệu để AI bám theo';
$lang_module['ai_run'] = 'Viết bản nháp';
$lang_module['ai_note'] = 'AI có thể viết sai. Hãy đọc và kiểm tra trước khi đăng. Gói miễn phí của Google có thể dùng dữ liệu gửi đi để cải thiện sản phẩm.';
$lang_module['ai_overwrite'] = 'Nội dung đang soạn sẽ bị thay bằng bản AI viết. Tiếp tục?';
$lang_module['ai_key'] = 'Khoá API Gemini';
$lang_module['ai_key_saved'] = 'Đã lưu khoá. Để trống nếu không đổi';
$lang_module['ai_key_note'] = 'Lấy khoá tại aistudio.google.com/apikey. Khoá được mã hoá trước khi lưu vào cơ sở dữ liệu.';
$lang_module['ai_key_delete'] = 'Xoá khoá đang lưu';
$lang_module['ai_model'] = 'Model';
$lang_module['ai_load_models'] = 'Lấy danh sách';
$lang_module['ai_model_note'] = 'Lưu khoá trước, sau đó bấm Lấy danh sách để xem model khoá của bạn dùng được.';
$lang_module['ai_no_key'] = 'Chưa có khoá API Gemini.';
$lang_module['ai_no_topic'] = 'Chưa nhập chủ đề';
$lang_module['ai_quota'] = 'Đã hết hạn mức Gemini. Hãy thử lại sau.';
$lang_module['ai_busy'] = 'Máy chủ Gemini đang quá tải, đã tự thử lại và thử model dự phòng nhưng chưa được. Vui lòng thử lại sau vài phút.';
$lang_module['ai_failed'] = 'Gemini không trả được kết quả';
$lang_module['ai_empty'] = 'Gemini trả về nội dung trống hoặc sai định dạng, hãy thử lại';
$lang_module['no_curl'] = 'Máy chủ chưa bật PHP cURL nên chưa dùng được AI.';
$lang_module['siteinfo_publtime'] = 'Bài đã đăng';
$lang_module['siteinfo_drafts'] = 'Bản nháp chờ đăng';
$lang_module['siteinfo_totalpost'] = 'Tổng số bài viết';
$lang_module['home_config'] = 'Hiển thị trang chủ';
$lang_module['home_view'] = 'Kiểu trang chủ';
$lang_module['view_list'] = 'Bài viết dạng danh sách';
$lang_module['view_grid'] = 'Bài viết dạng lưới';
$lang_module['view_cat'] = 'Theo chuyên mục';
$lang_module['home_cat_num'] = 'Số bài mỗi chuyên mục';
$lang_module['home_cat_num_note'] = 'Chỉ dùng cho kiểu "Theo chuyên mục".';
$lang_module['tags'] = 'Thẻ';
$lang_module['block_numrow'] = 'Số bài hiển thị';
$lang_module['block_showimage'] = 'Hiện ảnh';
$lang_module['block_days'] = 'Trong số ngày gần đây';
$lang_module['block_group'] = 'Nhóm tin';
$lang_module['block_title_length'] = 'Cắt tên còn số ký tự (0: giữ nguyên)';
