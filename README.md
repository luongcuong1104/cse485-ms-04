# MiniShop — Quản lý danh mục sản phẩm (Phiếu 04)

Dự án quản lý danh mục sản phẩm của MiniShop sử dụng PHP kết nối cơ sở dữ liệu MySQL thông qua thư viện PDO bảo mật cao (chống SQL Injection bằng Prepared Statement).

## 1. Cấu hình Cơ sở dữ liệu

- **Tên cơ sở dữ liệu:** `minishop_cse485`
- **Tên bảng:** `categories`
- **Tài khoản mặc định:**
  - Host: `127.0.0.1` hoặc `localhost`
  - Username: `root`
  - Password: `""` (để trống - cấu hình mặc định trên XAMPP)

## 2. Hướng dẫn cài đặt & import database

### Cách 1: Sử dụng phpMyAdmin (Khuyên dùng)
1. Mở phpMyAdmin (thường là `http://localhost/phpmyadmin`).
2. Nhấp vào tab **Import** ở menu trên cùng.
3. Chọn tệp [schema.sql](file:///c:/xampp/htdocs/cse485-ms-04/schema.sql) từ thư mục dự án của bạn.
4. Bấm **Go** để thực thi tạo cơ sở dữ liệu, tạo bảng và nạp 3 bản ghi dữ liệu mẫu.

### Cách 2: Sử dụng Dòng lệnh MySQL (MySQL CLI)
Mở terminal hoặc Command Prompt và chạy lệnh sau (nhập mật khẩu nếu được hỏi):
```bash
mysql -u root -p < schema.sql
```

## 3. Lệnh kiểm tra nhanh số lượng dữ liệu
Bạn có thể mở SQL tab trong phpMyAdmin hoặc bảng điều khiển CLI để kiểm tra số dòng danh mục hiện tại:
```sql
USE minishop_cse485;
SELECT COUNT(*) FROM categories;
```
Kết quả ban đầu sẽ trả về đúng **`3`** dòng tương ứng với 3 danh mục đã seed sẵn (Ban phim, Chuot, Man hinh).
