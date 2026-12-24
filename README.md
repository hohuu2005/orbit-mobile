# ORBIT Mobile - Website bán điện thoại

Đồ án môn **Phần mềm nguồn mở**, xây dựng bằng **PHP Laravel 13** (MVC, Blade, Eloquent).

Ý tưởng: một cửa hàng điện thoại trực tuyến kiểu "phiên bản tương lai". Ngoài các chức năng bán hàng quen thuộc
(tìm, lọc, giỏ hàng, đặt hàng, quản trị), website có **Trợ lý chọn máy**: khách nhập ngân sách và nhu cầu, hệ thống
xếp hạng các máy còn hàng trong tầm giá. Thương hiệu ORBIT Mobile, giao diện và hình minh họa sản phẩm do nhóm tự làm.

> Giá và thông số sản phẩm trong dữ liệu mẫu chỉ để minh họa.

---

## 1. Cần cài gì trước

| Phần mềm | Phiên bản | Ghi chú |
|---|---|---|
| PHP | **8.4 trở lên** | Có sẵn trong Laragon hoặc XAMPP bản mới. Kiểm tra: `php -v` |
| Composer | 2.x | Kiểm tra: `composer -V` |
| MySQL hoặc MariaDB | bất kỳ bản gần đây | Có sẵn trong Laragon / XAMPP |

Không cần Node.js, không cần `npm install`: CSS và JavaScript là file thường trong thư mục `public/`.

## 2. Cài đặt và chạy (làm lần lượt 7 bước)

Mở **Terminal** (hoặc CMD) ngay trong thư mục dự án rồi gõ từng lệnh.

```bash
# Bước 1. Tải thư viện Laravel về thư mục vendor (cần mạng, mất vài phút)
composer install

# Bước 2. Tạo file cấu hình .env từ file mẫu
copy .env.example .env          # Windows.  Trên macOS/Linux dùng: cp .env.example .env

# Bước 3. Tạo khóa bảo mật cho ứng dụng
php artisan key:generate
```

**Bước 4. Tạo cơ sở dữ liệu.** Bật MySQL (Laragon bấm *Start All*, XAMPP bấm *Start* ở dòng MySQL), mở phpMyAdmin
hoặc HeidiSQL và tạo một database trống tên **`orbit_store`**, bảng mã `utf8mb4_unicode_ci`.

Nếu MySQL của bạn có mật khẩu, hoặc bạn đặt tên database khác, mở file `.env` và sửa các dòng `DB_...`.

```bash
# Bước 5. Tạo bảng và nạp dữ liệu mẫu (33 sản phẩm, 5 tài khoản, 12 đơn hàng)
php artisan migrate --seed

# Bước 6. Chạy website
php artisan serve
```

**Bước 7.** Mở trình duyệt vào địa chỉ <http://127.0.0.1:8000>

Muốn xóa sạch dữ liệu và nạp lại từ đầu (ví dụ trước buổi demo): `php artisan migrate:fresh --seed`

### Chạy nhanh không cần MySQL

Mở `.env`, xóa 6 dòng `DB_...` của MySQL, bỏ dấu `#` ở dòng `DB_CONNECTION=sqlite`, tạo một file rỗng
`database/database.sqlite`, rồi chạy lại bước 5 và 6.

## 3. Tài khoản mẫu

Mật khẩu của tất cả tài khoản: **`12345678`**

| Vai trò | Email | Làm được gì |
|---|---|---|
| Quản trị viên | `admin@orbit.test` | Mọi thứ, kể cả quản lý người dùng |
| Nhân viên | `staff@orbit.test` | Quản lý sản phẩm, hãng, danh mục, xử lý đơn hàng |
| Khách hàng | `khach@orbit.test` | Mua hàng, xem và hủy đơn của mình |
| Khách hàng | `mai@orbit.test`, `nam@orbit.test` | Như trên |

## 4. Chức năng

**Phía khách hàng**
- Trang chủ: trợ lý chọn máy, chọn theo hãng, máy giảm sâu, máy nổi bật, máy mới về.
- Danh sách sản phẩm: tìm theo tên / chip / mã; lọc theo danh mục, hãng, khoảng giá, RAM, còn hàng; 5 kiểu sắp xếp; phân trang 12 sản phẩm.
- Chi tiết sản phẩm, gợi ý máy cùng tầm giá.
- So sánh tối đa 3 sản phẩm, tô nổi giá trị tốt nhất từng dòng.
- Giỏ hàng (lưu trong session), giới hạn 5 chiếc mỗi sản phẩm và không vượt tồn kho.
- Đăng ký, đăng nhập, đăng xuất, sửa hồ sơ, đổi mật khẩu.
- Đặt hàng (thanh toán khi nhận hàng hoặc chuyển khoản), miễn phí giao hàng cho đơn từ 2.000.000 ₫.
- Xem đơn hàng của mình, hủy đơn khi còn chờ xác nhận.

**Phía quản trị** (`/admin`)
- Tổng quan: doanh thu, số đơn theo trạng thái, biểu đồ 7 ngày, hàng sắp hết, hàng bán chạy.
- Sản phẩm: thêm, sửa, xóa, tải ảnh, tìm, lọc, sắp xếp, phân trang.
- Hãng, danh mục: thêm, sửa, xóa (không xóa được khi còn sản phẩm).
- Đơn hàng: tìm, lọc, cập nhật trạng thái theo đúng thứ tự, hủy đơn thì hàng trả về kho.
- Người dùng (chỉ quản trị viên): đổi vai trò, khóa / mở khóa tài khoản.

## 5. Cấu trúc mã nguồn (mô hình MVC)

```
app/
  Enums/            UserRole (vai trò), OrderStatus (trạng thái đơn và luồng chuyển trạng thái)
  Models/           User, Brand, Category, Product, Order, OrderItem + quan hệ giữa các bảng   (M)
  Http/
    Controllers/    Home, Shop, Compare, Cart, Checkout, Account, Auth                          (C)
    Controllers/Admin/  Dashboard, Product, Brand, Category, Order, User
    Requests/       Kiểm tra dữ liệu form: Register, Checkout, Profile, Product, Brand, Category
    Middleware/     CheckRole (phân quyền theo vai trò), EnsureAccountIsActive (chặn tài khoản bị khóa)
  Services/         CartService (giỏ hàng), OrderService (đặt hàng, đổi trạng thái, trừ / hoàn kho)
  Providers/        AppServiceProvider: Gate phân quyền, @money, mẫu phân trang
database/
  migrations/       Tạo bảng users, brands, categories, products, orders, order_items
  factories/        Tạo dữ liệu giả cho kiểm thử
  seeders/          Dữ liệu mẫu: UserSeeder, CatalogSeeder, OrderSeeder
resources/views/    Giao diện Blade                                                            (V)
  layouts/          app.blade.php (cửa hàng), admin.blade.php (quản trị)
  components/       Thẻ sản phẩm, hình minh họa sản phẩm, ô nhập liệu, nhãn trạng thái
  shop/ cart/ checkout/ account/ auth/ admin/ errors/
routes/web.php      Toàn bộ đường dẫn, chia nhóm theo quyền
public/css, js, fonts   Giao diện (CSS thuần, không cần build)
lang/vi/            Thông báo lỗi tiếng Việt
tests/              46 bài kiểm thử tự động
docs/               Sơ đồ (use case, ERD, chức năng...), ảnh màn hình, kết quả kiểm thử
AGENTS.md, CLAUDE.md Bản đồ dự án cho trợ lý AI trong VS Code (Copilot, Claude Code, Codex)
```

## 6. Kiểm thử

```bash
php artisan test
```

Lệnh này chạy 46 bài kiểm thử tự động trên một cơ sở dữ liệu tạm trong bộ nhớ, **không** đụng tới dữ liệu thật.
Danh sách bài kiểm thử, kết quả và các ca kiểm thử thủ công: xem `docs/KET_QUA_KIEM_THU.md`.

## 7. Bảo mật đã áp dụng

- Mọi form POST / PUT / PATCH / DELETE đều có `@csrf`; thiếu mã thì Laravel trả lỗi 419.
- Mật khẩu được băm (bcrypt) nhờ cast `hashed` trong model `User`.
- Middleware `auth` cho trang cần đăng nhập, `role:admin,staff` cho trang quản trị, `role:admin` cho quản lý người dùng.
- Gate `view-order`: khách chỉ xem / hủy được đơn của chính mình.
- `role` và `is_active` không nằm trong `$fillable` nên người dùng không tự gán quyền qua form.
- Giới hạn 6 lần đăng nhập mỗi phút (`throttle:6,1`), đổi mã phiên sau khi đăng nhập.
- Dữ liệu in ra bằng `{{ }}` của Blade nên được mã hóa, chống chèn mã HTML / JavaScript (XSS).
- Truy vấn dùng Eloquent / tham số ràng buộc, chống SQL injection.
- Ảnh tải lên chỉ nhận JPG, PNG, WEBP, tối đa 2 MB.

## 8. Lỗi hay gặp khi cài

| Hiện tượng | Cách xử lý |
|---|---|
| `Your Composer dependencies require a PHP version ">= 8.4"` | Máy đang dùng PHP cũ. Cài PHP 8.4 (Laragon: Menu > PHP > Version) |
| `SQLSTATE[HY000] [1049] Unknown database 'orbit_store'` | Chưa tạo database ở bước 4 |
| `SQLSTATE[HY000] [2002]` hoặc `Connection refused` | MySQL chưa bật |
| `No application encryption key has been specified` | Chưa chạy `php artisan key:generate` |
| Trang trắng hoặc lỗi 500 sau khi sửa `.env` | Chạy `php artisan config:clear` |
| Sửa giao diện mà không thấy đổi | Bấm Ctrl + F5 để trình duyệt tải lại CSS |
