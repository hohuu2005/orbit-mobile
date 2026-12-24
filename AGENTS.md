# ORBIT Mobile - bản đồ dự án cho trợ lý AI

Đọc file này trước, rồi chỉ mở đúng file cần sửa. Không cần quét cả dự án.
Hướng dẫn cài đặt cho người: `README.md`. Nghiệp vụ chi tiết: `docs/Phan_tich_yeu_cau_nghiep_vu_ORBIT_Mobile.docx`.

## Dự án

Website bán điện thoại, đồ án môn Phần mềm nguồn mở. Laravel 13, PHP 8.4+, Blade, Eloquent, MySQL (kiểm thử dùng SQLite trong bộ nhớ).
Ba vai trò: `admin`, `staff`, `customer` (enum `App\Enums\UserRole`). Giao diện và thông báo đều bằng tiếng Việt.

## Lệnh

```
php artisan serve                 # chạy web tại http://127.0.0.1:8000
php artisan migrate:fresh --seed  # tạo lại bảng + dữ liệu mẫu (mật khẩu mọi tài khoản mẫu: 12345678)
php artisan test                  # 46 bài kiểm thử, phải đạt hết trước khi commit
php artisan route:list            # xem toàn bộ đường dẫn
```

## Không đọc, không sửa (tốn token, không cần thiết)

`vendor/`, `composer.lock`, `storage/`, `bootstrap/cache/`, `public/fonts/`, `docs/anh-man-hinh/`, `docs/so-do/*.png`, `config/` (cấu hình mặc định của Laravel, chỉ `config/app.php` đổi múi giờ).

## Sửa việc gì thì mở file nào

| Việc | File |
|---|---|
| Thêm / đổi đường dẫn | `routes/web.php` (file duy nhất, chia nhóm: công khai, `guest`, `auth`, `admin`) |
| Đăng ký, đăng nhập, đăng xuất | `app/Http/Controllers/AuthController.php`, `resources/views/auth/` |
| Trang chủ | `HomeController`, `resources/views/home.blade.php` |
| Danh sách, tìm, lọc, sắp xếp, chi tiết, trợ lý chọn máy | `ShopController` (hằng `SORTS`, `PRIORITIES`), `resources/views/shop/` |
| So sánh (tối đa 3, lưu session `compare`) | `CompareController`, `shop/compare.blade.php` |
| Giỏ hàng (session `cart` = `[product_id => số lượng]`) | `app/Services/CartService.php`, `CartController`, `cart/index.blade.php` |
| Đặt hàng, đổi trạng thái đơn, trừ / hoàn kho | `app/Services/OrderService.php`, `CheckoutController`, `checkout/create.blade.php` |
| Luồng trạng thái đơn | `app/Enums/OrderStatus.php` (`nextStatuses()`, `canChangeTo()`) |
| Đơn của tôi, hồ sơ, đổi mật khẩu | `AccountController`, `resources/views/account/` |
| Quản trị | `app/Http/Controllers/Admin/*Controller.php`, `resources/views/admin/<tên>/` |
| Kiểm tra dữ liệu form | `app/Http/Requests/*Request.php`; câu thông báo chung ở `lang/vi/validation.php` |
| Phân quyền | `app/Http/Middleware/CheckRole.php` (`role:admin,staff`), Gate `view-order`, `manage-users` trong `AppServiceProvider` |
| Chặn tài khoản bị khóa | `app/Http/Middleware/EnsureAccountIsActive.php` |
| Bảng dữ liệu | `database/migrations/2026_12_24_*`; dữ liệu mẫu ở `database/seeders/` |
| Khung trang, menu | `resources/views/layouts/app.blade.php` (cửa hàng), `layouts/admin.blade.php` (quản trị) |
| Màu sắc, bố cục | `public/css/app.css` (biến màu ở `:root` đầu file) |
| JavaScript | `public/js/app.js` (không dùng thư viện) |

## Bảng và quan hệ

`users` 1-n `orders` 1-n `order_items` n-1 `products` n-1 `brands`; `products` n-1 `categories`.
`order_items` lưu `product_name`, `unit_price` tại lúc đặt. `Product` dùng `slug` làm khóa trên đường dẫn (`getRouteKeyName`), kể cả trong trang quản trị.
Thuộc tính tính sẵn của `Product`: `final_price`, `discount_percent`, `isOnSale()`, `inStock()`, scope `active()`.

## Quy ước phải giữ

- Controller mỏng: kiểm tra dữ liệu để trong FormRequest, nghiệp vụ giỏ hàng / đơn hàng để trong Service.
- Không dùng npm, Vite, Tailwind, Bootstrap. CSS và JS là file thường trong `public/`, nạp bằng `asset()`.
- Blade: in dữ liệu bằng `{{ }}`; tiền dùng `@money($so)`; form thay đổi dữ liệu phải có `@csrf` và `@method(...)` khi cần.
- Thành phần dùng lại: `<x-field>` (ô nhập + nhãn + lỗi), `<x-product-card>`, `<x-product-visual>`, `<x-status-tag>`, `<x-logo>`.
- Lớp CSS có sẵn: `btn btn-primary|btn-ink|btn-outline|btn-danger btn-sm`, `card`, `table-wrap` + `table`, `tag tag-ok|tag-warn|tag-danger|tag-primary`, `form-grid`, `filter-bar`, `empty`, `flash`.
- Thông báo sau thao tác: `->with('success', ...)` hoặc `->with('error', ...)`; layout tự hiển thị.
- `role` và `is_active` của `User` không nằm trong `$fillable`. Muốn đổi phải gán trực tiếp rồi `save()`.
- Cột tiền và số lượng là số nguyên không âm. Không viết phép trừ giữa các cột này trong SQL thô (MySQL báo lỗi khi kết quả âm); tính bằng PHP.
- Danh sách có phân trang dùng `->paginate(n)->withQueryString()` và `{{ $ds->links() }}` (mẫu ở `partials/pagination.blade.php`).
- Tên hàm kiểm thử viết tiếng Việt không dấu, ví dụ `test_khach_hang_khong_vao_duoc_trang_quan_tri`.

## Quy tắc nghiệp vụ (đừng làm sai khi sửa)

- Mỗi sản phẩm tối đa 5 chiếc một đơn, không vượt tồn kho (`CartService::MAX_QTY_PER_ITEM`).
- Phí giao hàng 30.000 ₫, miễn phí khi tạm tính từ 2.000.000 ₫.
- Đặt hàng: chạy trong transaction, khóa dòng sản phẩm, trừ kho. Hủy đơn: hoàn kho. Hoàn thành: cộng `sold_count`.
- Trạng thái đơn: pending → confirmed → shipping → completed; hủy được trước completed; không quay ngược.
- Khách chỉ tự hủy đơn `pending`; nhân viên hủy phải ghi lý do.
- Không xóa hãng / danh mục còn sản phẩm. Sản phẩm đã có trong đơn thì chuyển `is_active = false` thay vì xóa.
- Quản trị viên không tự đổi vai trò hay tự khóa mình.

## Thêm một mục quản lý mới (ví dụ "Khuyến mãi")

1. Migration + Model (khai báo `$fillable`, quan hệ).
2. `app/Http/Requests/TenRequest.php` (rules + messages tiếng Việt).
3. `app/Http/Controllers/Admin/TenController.php`, chép khung từ `BrandController`.
4. Thêm `Route::resource(...)` vào nhóm `admin` trong `routes/web.php`.
5. View `resources/views/admin/ten/index.blade.php` và `form.blade.php`, chép từ `admin/brands/`.
6. Thêm liên kết vào menu trong `layouts/admin.blade.php`.
7. Viết bài kiểm thử trong `tests/Feature/`, chạy `php artisan test`.

## Khi trả lời người trong nhóm

Giải thích bằng tiếng Việt, từ ngữ đơn giản, từng bước. Chỉ sửa đúng phần được yêu cầu và nói rõ đã đổi file nào.
