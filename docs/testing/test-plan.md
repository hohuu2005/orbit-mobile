# Kế hoạch kiểm thử ORBIT Mobile

## Căn cứ khảo sát

Khảo sát `php artisan route:list` trong môi trường `testing` với SQLite trong bộ nhớ (không đọc/ghi dữ liệu MySQL) cho thấy 52 route, gồm route cửa hàng, tài khoản, quản trị và route nền tảng Laravel. Đối chiếu thêm `routes/web.php`, controller, middleware, FormRequest, model, service, enum, migration, factory, seeder, view và test hiện có. Dữ liệu kiểm thử thực tế chạy sau đó được cô lập ở MySQL `orbit_store_test`.

## Danh mục chức năng và ưu tiên

| Ưu tiên | Nhóm | Chức năng xác nhận có trong mã | Quy tắc và hướng kiểm thử |
|---|---|---|---|
| P1 | Tài khoản và quyền | Đăng ký, đăng nhập, đăng xuất; tài khoản `admin`, `staff`, `customer`; khóa/mở khóa; hồ sơ và đổi mật khẩu | Kiểm tra dữ liệu hợp lệ/không hợp lệ, không tự nâng quyền, người chưa đăng nhập, khách/nhân viên/quản trị viên, tài khoản bị khóa và dữ liệu lưu thực tế. |
| P1 | Đặt hàng và kho | Giỏ hàng trong session; checkout với `cod` hoặc `bank`; tạo đơn `pending`; trừ kho; phí giao hàng 30.000 đồng dưới ngưỡng 2.000.000 đồng; hủy đơn hoàn kho; hoàn thành cộng số đã bán | Kiểm tra số lượng 1–5, tồn kho, giỏ trống, ranh giới miễn phí giao hàng, tổng tiền/chi tiết đơn trong DB, dữ liệu đơn cũ, luồng trạng thái và quyền sở hữu đơn. |
| P1 | Quản trị đơn và người dùng | Nhân viên/quản trị viên xem và xử lý đơn; chỉ quản trị viên quản lý vai trò/trạng thái tài khoản | Kiểm tra quyền customer/staff/admin, khóa tài khoản, dữ liệu đổi trạng thái và số lượng kho/bán sau thao tác. |
| P2 | Danh mục và sản phẩm | Quản trị CRUD hãng, danh mục, sản phẩm; tải ảnh; ẩn/xóa sản phẩm; không xóa hãng/danh mục còn sản phẩm | Kiểm tra xác thực đầu vào, trùng tên/mã, khóa ngoại, slug, dữ liệu DB, lọc và phân trang quản trị. |
| P2 | Tìm sản phẩm | Tìm theo tên/mã/chip; lọc hãng, danh mục, giá thực trả, RAM, còn hàng; sắp xếp; phân trang 12 sản phẩm | Xác nhận tập kết quả và thứ tự bằng nội dung đáp ứng, gồm giá khuyến mãi và sản phẩm ngừng bán. |
| P3 | Khám phá sản phẩm | Trang chủ, chi tiết, gợi ý cùng danh mục, trợ lý theo ngân sách/ưu tiên | Chỉ dùng sản phẩm đang bán; tư vấn lọc theo danh mục điện thoại, còn hàng và ngân sách. |
| P3 | So sánh | Lưu danh sách so sánh trong session, tối đa 3 sản phẩm; bỏ sản phẩm | Kiểm tra không trùng, giới hạn và sản phẩm ẩn. |

## Route thực tế

- Công khai: `/`, `/products`, `/products/{product}`, `/advisor`, `/compare`, `/compare/{product}`, `/cart`, `/cart/{product}`.
- Guest: `/login`, `/register` và các POST tương ứng; đăng nhập có `throttle:6,1`.
- Đăng nhập: `/logout`, `/checkout`, `/account/orders`, `/account/orders/{order}`, hủy đơn, hồ sơ và đổi mật khẩu.
- `admin` hoặc `staff`: dashboard, CRUD hãng/danh mục/sản phẩm, danh sách/chi tiết/cập nhật trạng thái đơn.
- Chỉ `admin`: danh sách người dùng, đổi vai trò, khóa/mở khóa.

## Mã test và phạm vi

- `TC-001`–`TC-011`: xác thực, khóa tài khoản, truy cập khách, đổi mật khẩu.
- `TC-012`–`TC-020`, `TC-049`–`TC-052`: trang cửa hàng, tìm/lọc/sắp xếp/phân trang, tư vấn, so sánh.
- `TC-021`–`TC-030`, `TC-053`–`TC-057`: giỏ hàng, kiểm tra dữ liệu checkout, quyền sở hữu, giá/phí, kho và trạng thái.
- `TC-031`–`TC-043`, `TC-058`–`TC-062`: phân quyền quản trị, CRUD catalog, xử lý đơn, người dùng, dashboard.
- `TC-044`–`TC-046`: enum luồng trạng thái đơn.

Chi tiết từng case, kết quả và minh chứng nằm trong [BAO-CAO-KIEM-THU.md](./BAO-CAO-KIEM-THU.md).

## Phần không có trong mã / giới hạn

- Không có chức năng tạo/xóa người dùng từ trang quản trị; quản trị chỉ tìm/lọc, đổi vai trò và khóa/mở khóa.
- Không có đặt lại mật khẩu qua email, cổng thanh toán trực tuyến hay API thanh toán; `cod`/`bank` chỉ là lựa chọn lưu trên đơn.
- Không có route riêng để quản lý kho; số lượng kho được nhập khi sửa sản phẩm và thay đổi khi đặt/hủy/hoàn thành đơn.
- Không chạy kiểm thử trình duyệt, tải đồng thời hoặc mô phỏng tranh chấp mua chiếc cuối; các phần này cần môi trường/thời gian riêng.
- Không khẳng định đã kiểm thử hết mọi tổ hợp trường validation, mọi định dạng ảnh, hoặc mọi lựa chọn sắp xếp/lọc quản trị; các case tự động tập trung vào luồng và ranh giới nghiệp vụ chính.
