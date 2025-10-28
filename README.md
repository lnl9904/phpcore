Student Manager (PHP core)

Cấu trúc thư mục:

/student-manager
  /backend
    db.php            # file kết nối CSDL
  /frontend
    index.php         # danh sách sinh viên
    create.php        # thêm mới
    edit.php          # sửa
    delete.php        # xóa
  /database
    schema.sql        # tạo bảng mẫu

Hướng dẫn nhanh:

1. Đặt thư mục `student-manager` vào thư mục gốc của web server (ví dụ: XAMPP `htdocs`).
   Ví dụ với XAMPP trên Windows: copy `student-manager` vào `C:\xampp\htdocs\`.

2. Tạo database và bảng bằng cách import file `database/schema.sql` (qua phpMyAdmin hoặc mysql CLI):

   - phpMyAdmin: mở phpMyAdmin → Import → chọn file `schema.sql` và Import.
   - mysql CLI: mysql -u root -p < database/schema.sql

3. Cấu hình kết nối nếu cần:
   Mở `backend/db.php` và chỉnh thông tin `$host`, `$user`, `$pass`, `$db` nếu khác mặc định.

4. Truy cập app trong trình duyệt:
   http://localhost/student-manager/frontend/index.php

Ghi chú:
- Ứng dụng sử dụng PDO và prepared statements.
- Đây là ví dụ tối giản, nếu muốn triển khai thực tế hãy bổ sung tính năng bảo mật (CSRF, xác thực người dùng), validation nâng cao, và xử lý lỗi phù hợp.
