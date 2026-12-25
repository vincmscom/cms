# VinCMS

VinCMS là hệ quản trị nội dung mã nguồn mở viết bằng PHP, phát triển từ [NukeViet 5](https://github.com/nukeviet/nukeviet).

Trang chủ: https://vincms.com

## Tính năng

- Quản lý website bằng module, giao diện (theme) và khối (block)
- Đa ngôn ngữ, giao diện quản trị dùng Bootstrap 5
- Kho ứng dụng: tìm, đánh dấu, cài đặt và cập nhật ứng dụng ngay trong mục **Mở rộng**
- Cập nhật lõi bằng một nút, gói cập nhật được kiểm tra chữ ký số

## Yêu cầu

- PHP 8.2 trở lên, có phần mở rộng `openssl` và `zip`
- MySQL hoặc MariaDB
- Máy chủ web Apache, Nginx hoặc IIS

## Cài đặt

1. Tải bản phát hành và giải nén vào thư mục gốc của website.
2. Tạo một cơ sở dữ liệu trống.
3. Mở website trên trình duyệt và làm theo trình cài đặt.
4. Cài xong, kiểm tra lại quyền ghi của các file, thư mục theo hướng dẫn của trình cài đặt.

## Cập nhật

Vào **Công cụ web → Kiểm tra phiên bản**, bấm **Cập nhật ngay** khi có bản mới.

- Hãy sao lưu cơ sở dữ liệu trước khi cập nhật. File bị thay được sao lưu tự động.
- Web chỉ nhận bản cập nhật khi đã có khóa công khai trong `includes/vincms_update_key.php`.

## Thông tin được gửi đi

Mỗi ngày một lần, website gửi **tên miền và phiên bản VinCMS** về vincms.com để thống kê. Quản trị tối cao có thể tắt tại **Công cụ web → Kiểm tra phiên bản**.

## Báo lỗi

Báo lỗi và góp ý tại mục **Issues** của kho mã này. Với lỗi bảo mật, vui lòng không đăng công khai mà liên hệ qua https://vincms.com.

## Giấy phép

VinCMS phát hành theo giấy phép **GNU GPL phiên bản 2 trở lên**, xem file [LICENSE.txt](LICENSE.txt).

VinCMS kế thừa mã nguồn của NukeViet CMS. Bản quyền phần mã gốc thuộc về các tác giả NukeViet, xem thêm [NOTICE.txt](NOTICE.txt).
