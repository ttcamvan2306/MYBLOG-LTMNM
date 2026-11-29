# MyBlog — Hệ thống Blog Chia sẻ Kiến thức & Công nghệ

**MyBlog** là ứng dụng web blog cộng đồng được xây dựng bằng **Laravel 12**, **Blade Template**, **Tailwind CSS v4** và cơ sở dữ liệu **MySQL (XAMPP)**, hỗ trợ đầy đủ quy trình viết bài, xét duyệt xuất bản, thảo luận và kiểm duyệt bình luận.

---

## 1. Công nghệ sử dụng

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade Template, Tailwind CSS v4 (`@tailwindcss/vite`), Material Symbols Outlined
- **Cơ sở dữ liệu:** MySQL (XAMPP, cổng `3306`, tên CSDL: `myblog`)
- **Kiểm thử tự động:** PHPUnit (`php artisan test`)

---

## 2. Các chức năng chính

### Độc giả & Thành viên
- **Trang chủ:** Slide bài viết nổi bật, danh sách bài viết (1 thẻ lớn + lưới 3 cột), sắp xếp theo *Mới nhất* / *Xem nhiều nhất*, và bảng xếp hạng Top 5 bài đọc nhiều.
- **Chuyên mục & Tìm kiếm:** Lọc bài viết theo từng chuyên mục (*Công nghệ*, *Đời sống*, *Học tập*...), lọc theo thẻ tag (`#tag`), thời gian và từ khóa.
- **Chi tiết bài viết:** Thanh tiến độ đọc, mục lục tự động (Table of Contents), thích bài viết, lưu bài viết (bookmark), theo dõi tác giả, bình luận và trả lời bình luận.
- **Hồ sơ & Trang tác giả:** Xem thống kê bài viết, tổng lượt xem, số người theo dõi và cập nhật thông tin cá nhân / ảnh đại diện.

### Tác giả viết bài
- **Soạn thảo & Quản lý bài viết cá nhân:** Tạo bài viết mới với ảnh bìa, chọn chuyên mục và chọn từ danh sách thẻ tag mặc định do Admin quy định.
- **Quy trình kiểm duyệt:** Lưu bản nháp hoặc gửi bài chờ Admin duyệt; xem lý do phản hồi khi bài viết cần chỉnh sửa.
- **Báo cáo bình luận vi phạm:** Tác giả có quyền báo cáo các bình luận spam / vi phạm ngay trên bài viết của mình để Admin kiểm tra và xử lý.

### Quản trị viên (Admin)
- **Tổng quan hệ thống (Dashboard):** Thống kê số bài viết, lượt xem, người dùng, bình luận và biểu đồ hoạt động 7 ngày gần nhất.
- **Duyệt bài viết:** Xem trước bài viết chờ duyệt của thành viên, phê duyệt xuất bản hoặc từ chối kèm lý do chi tiết (Admin chỉ có quyền xem và duyệt, không tự ý sửa nội dung bài của người dùng khác).
- **Đăng bài:** Bài viết do Admin đăng được xuất bản công khai ngay mà không qua bước chờ duyệt.
- **Quản lý bình luận & Báo cáo:** Kiểm tra các bình luận bị tác giả báo cáo, chấp nhận báo cáo (ẩn hoặc xóa vĩnh viễn bình luận) hoặc bác bỏ báo cáo.
- **Quản lý chuyên mục & Người dùng:** Thêm/sửa/xóa chuyên mục; tạo tài khoản, phân quyền hoặc khóa/mở khóa tài khoản vi phạm.

---

## 3. Hướng dẫn cài đặt & Chạy dự án (XAMPP + MySQL)

### Bước 1: Clone dự án & cài đặt thư viện PHP
```bash
git clone <LINK_REPOSITORY>
cd myblog
composer install
```

### Bước 2: Tạo file cấu hình `.env`
```bash
copy .env.example .env
php artisan key:generate
```
*(File `.env.example` đã được cấu hình sẵn kết nối MySQL XAMPP: `DB_DATABASE=myblog`, `DB_USERNAME=root`, `DB_PASSWORD=`).*

### Bước 3: Khởi tạo Cơ sở dữ liệu MySQL trên XAMPP
1. Mở **XAMPP Control Panel** -> Bật **Apache** và **MySQL**.
2. Truy cập `http://localhost/phpmyadmin` -> Tạo database mới tên **`myblog`** (`utf8mb4_unicode_ci`).
3. **Cách 1 (Khuyên dùng — có sẵn toàn bộ bài viết, tài khoản và ảnh hiện tại):**
   - Chọn database `myblog` -> vào tab **Import (Nhập)** -> chọn file **`database/myblog.sql`** trong thư mục dự án -> bấm **Import**.
4. **Cách 2 (Tạo dữ liệu mẫu mới bằng Migration & Seeder):**
   ```bash
   php artisan migrate:fresh --seed
   ```

### Bước 4: Tạo liên kết thư mục ảnh & Build giao diện
```bash
php artisan storage:link
npm install
npm run build
```

### Bước 5: Khởi chạy Server
```bash
php artisan serve
```
- **Trang chủ:** `http://127.0.0.1:8000`
- **Trang quản trị (Admin):** `http://127.0.0.1:8000/admin`

---

## 4. Danh sách tài khoản đăng nhập có sẵn

Tất cả tài khoản dưới đây dùng chung mật khẩu: **`password`**

| Nhóm vai trò | Họ và tên | Email đăng nhập | Ghi chú |
|---|---|---|---|
| **Quản trị viên (Admin)** | Nguyễn Tuấn Anh | `admin@gmail.com` | Toàn quyền quản trị hệ thống |
| **Độc giải** | Trần Bình | `binhtran@gmail.com` |Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Lê Minh Châu | `chaule0110@gmail.com` |  Xem hoặc đăng bài |
| **Độc giả** | Võ Thu Hà | `ha@myblog.test` | Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Đặng Gia Bảo | `bao@myblog.test` | Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Phạm Quốc Huy | `huypham1001@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi|
| **Độc giả** | Nguyễn Hoàng Nam | `namnguyen@gmail.com` |Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi|
| **Độc giả** | Trần Thị Mai Hương | `huongtran1211@gmail.com` | Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Lê Quang Vinh | `vinhle123.vn@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Phạm Ngọc Ánh | `anhananh@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Đỗ Minh Tuấn | `tuanminhdo2005@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Bùi Thanh Thảo | `thahthao11@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Hoàng Đức Trọng | `ductrong1708@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Vũ Khánh Linh | `khanhlinhxinhgei@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Ngô Gia Khiêm | `giakhiem012@gmail` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Độc giả** | Đinh Phương Thảo | `phuongthao@gmail.com` |  Xem hoặc đăng bài, Đọc bài, bình luận, theo dõi |
| **Tài khoản bị khóa** | Hoàng Văn Spam | `spam@myblog.test` |  Xem hoặc đăng bài, Dùng để kiểm thử chặn đăng nhập |

---

## 5. Cấu trúc thư mục chính

```text
myblog/
├── app/
│   ├── Http/Controllers/       # Controllers cho Độc giả, Thành viên & Admin/
│   ├── Http/Middleware/        # Middleware kiểm tra quyền Admin & trạng thái tài khoản
│   ├── Models/                 # User, Post, Category, Comment
│   └── Support/                # HtmlSanitizer (làm sạch HTML & tạo mục lục tự động)
├── database/
│   ├── migrations/             # Cấu trúc các bảng CSDL
│   ├── seeders/                # DatabaseSeeder tạo dữ liệu mẫu
│   └── myblog.sql              # File dump MySQL đầy đủ để import vào phpMyAdmin
├── public/images/              # Ảnh bìa mẫu mặc định
├── resources/views/            # Giao diện Blade (layouts, posts, authors, account, admin...)
├── routes/web.php              # Khai báo toàn bộ route của hệ thống
└── storage/app/public/         # Lưu ảnh bìa bài viết (covers/) và ảnh đại diện (avatars/)
```
