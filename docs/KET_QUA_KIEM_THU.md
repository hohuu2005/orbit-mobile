# Kết quả kiểm thử - ORBIT Mobile

## 1. Kiểm thử tự động

Chạy bằng lệnh `php artisan test` (PHPUnit). Lần chạy gần nhất: **46 bài, 296 phép kiểm tra, tất cả đạt.**
Kiểm thử dùng cơ sở dữ liệu SQLite tạm trong bộ nhớ nên không ảnh hưởng dữ liệu thật.

### Đăng nhập, đăng ký, tài khoản (`tests/Feature/AuthTest.php`)

| # | Nội dung kiểm thử | Kết quả |
|---|---|---|
| 1 | Trang đăng nhập và đăng ký mở được | Đạt |
| 2 | Đăng ký thành công tạo tài khoản khách hàng và đăng nhập luôn | Đạt |
| 3 | Không thể tự gán quyền quản trị khi đăng ký (gửi kèm `role=admin` vẫn là khách hàng) | Đạt |
| 4 | Đăng ký báo lỗi khi bỏ trống, sai định dạng email / số điện thoại, mật khẩu ngắn, nhập lại không khớp, trùng email | Đạt |
| 5 | Đăng nhập đúng thì vào được, sai mật khẩu thì báo lỗi | Đạt |
| 6 | Nhân viên đăng nhập được đưa tới trang quản trị | Đạt |
| 7 | Tài khoản bị khóa không đăng nhập được | Đạt |
| 8 | Tài khoản đang dùng mà bị khóa thì bị đăng xuất ở lần truy cập kế tiếp | Đạt |
| 9 | Đăng xuất | Đạt |
| 10 | Khách chưa đăng nhập vào trang cần đăng nhập thì bị chuyển về trang đăng nhập | Đạt |
| 11 | Đổi mật khẩu cần đúng mật khẩu hiện tại | Đạt |

### Cửa hàng (`tests/Feature/ShopTest.php`)

| # | Nội dung kiểm thử | Kết quả |
|---|---|---|
| 12 | Trang chủ và trang chi tiết hiện sản phẩm | Đạt |
| 13 | Tìm kiếm theo từ khóa; không có kết quả thì hiện thông báo | Đạt |
| 14 | Lọc theo hãng, khoảng giá và còn hàng | Đạt |
| 15 | Lọc giá dùng giá khuyến mãi (giá khách thực trả) | Đạt |
| 16 | Sắp xếp theo giá tăng dần, giảm dần | Đạt |
| 17 | Phân trang 12 sản phẩm mỗi trang | Đạt |
| 18 | Sản phẩm ngừng bán hoặc không tồn tại trả về trang 404 | Đạt |
| 19 | Trợ lý chọn máy chỉ gợi ý máy trong ngân sách và còn hàng, xếp đúng thứ tự | Đạt |
| 20 | So sánh tối đa 3 sản phẩm | Đạt |

### Giỏ hàng và đặt hàng (`tests/Feature/CartCheckoutTest.php`)

| # | Nội dung kiểm thử | Kết quả |
|---|---|---|
| 21 | Thêm, cập nhật và bỏ sản phẩm trong giỏ | Đạt |
| 22 | Giỏ hàng không vượt quá tồn kho và giới hạn 5 chiếc; hết hàng thì không thêm được; số lượng sai định dạng bị từ chối | Đạt |
| 23 | Khách chưa đăng nhập không đặt hàng được | Đạt |
| 24 | Đặt hàng báo lỗi khi thiếu hoặc sai thông tin; không tạo đơn, không trừ kho | Đạt |
| 25 | Đặt hàng thành công: trừ kho, lưu tên và giá lúc đặt, xóa giỏ; đổi giá sau đó không ảnh hưởng đơn cũ | Đạt |
| 26 | Đơn dưới 2 triệu tính phí giao hàng 30.000 ₫ | Đạt |
| 27 | Không đặt được khi kho không còn đủ hàng | Đạt |
| 28 | Khách chỉ xem được đơn của chính mình (đơn người khác: lỗi 403; đơn không tồn tại: 404) | Đạt |
| 29 | Khách hủy đơn chờ xác nhận thì hàng trả về kho | Đạt |
| 30 | Khách không tự hủy được đơn đã xác nhận | Đạt |

### Quản trị (`tests/Feature/AdminTest.php`)

| # | Nội dung kiểm thử | Kết quả |
|---|---|---|
| 31 | Khách hàng không vào được trang quản trị (lỗi 403) | Đạt |
| 32 | Nhân viên quản lý hàng và đơn nhưng không quản lý người dùng | Đạt |
| 33 | Quản trị viên đổi vai trò, khóa tài khoản người khác nhưng không tự hạ quyền / tự khóa mình | Đạt |
| 34 | Thêm, sửa sản phẩm; mã tự chuyển chữ in hoa; đường dẫn tự tạo theo tên | Đạt |
| 35 | Sản phẩm báo lỗi khi bỏ trống, sai định dạng, trùng mã, giá âm, giá khuyến mãi cao hơn giá niêm yết, file không phải ảnh | Đạt |
| 36 | Tải ảnh sản phẩm | Đạt |
| 37 | Xóa sản phẩm chưa bán thì xóa hẳn; đã có trong đơn thì chỉ chuyển sang ngừng bán | Đạt |
| 38 | Thêm, sửa, xóa hãng và chặn trùng tên | Đạt |
| 39 | Không xóa được hãng hoặc danh mục còn sản phẩm | Đạt |
| 40 | Thêm danh mục, chặn trùng tên | Đạt |
| 41 | Xử lý đơn theo đúng thứ tự, không nhảy cóc; hoàn thành thì cộng số lượng đã bán | Đạt |
| 42 | Hủy đơn cần lý do và trả hàng về kho | Đạt |
| 43 | Tìm và lọc đơn hàng | Đạt |

### Quy tắc trạng thái đơn (`tests/Unit/OrderStatusTest.php`)

| # | Nội dung kiểm thử | Kết quả |
|---|---|---|
| 44 | Đơn chờ xác nhận chỉ chuyển được sang đã xác nhận hoặc đã hủy | Đạt |
| 45 | Đơn đã hoàn thành hoặc đã hủy không đổi được nữa | Đạt |
| 46 | Không được quay ngược trạng thái | Đạt |

## 2. Kiểm thử thủ công trên trình duyệt

| # | Thao tác | Kết quả mong đợi | Kết quả |
|---|---|---|---|
| T1 | Gửi form đăng nhập không kèm mã CSRF (dùng công cụ gửi POST trực tiếp) | Lỗi 419, không đăng nhập được | Đạt |
| T2 | Khách hàng gõ thẳng địa chỉ `/admin` | Trang lỗi 403 "Bạn không có quyền vào trang này" | Đạt (ảnh 11) |
| T3 | Gõ một địa chỉ không tồn tại | Trang lỗi 404 | Đạt (ảnh 12) |
| T4 | Đặt hàng với số điện thoại `123`, địa chỉ `HN` | Hiện lỗi cạnh từng ô, giữ lại dữ liệu đã nhập | Đạt (ảnh 08) |
| T5 | Thêm sản phẩm với mã đã tồn tại, tên 1 ký tự, giá khuyến mãi cao hơn giá niêm yết | Hiện 5 lỗi, không lưu | Đạt (ảnh 15) |
| T6 | Đặt hàng hợp lệ | Chuyển tới trang đơn hàng, trạng thái "Chờ xác nhận" | Đạt (ảnh 09) |
| T7 | Mở trang chủ trên màn hình điện thoại (390 px) | Không bị tràn ngang, đọc được | Đạt (ảnh 19) |
| T8 | Mở lần lượt các màn hình chính (27 ảnh chụp) và theo dõi lỗi JavaScript của trình duyệt | Không có lỗi JavaScript | Đạt |

Ảnh minh chứng nằm trong thư mục `docs/anh-man-hinh/`.

## 3. Giới hạn của đợt kiểm thử này

- Kiểm thử tự động chạy trên SQLite. Chưa chạy trên MySQL trong đợt này; nhóm cần tự chạy lại toàn bộ luồng trên MySQL của máy mình trước buổi bảo vệ.
- Chưa kiểm thử tải nặng (nhiều người đặt cùng lúc). Mã nguồn đã khóa dòng sản phẩm trong transaction khi đặt hàng, nhưng chưa có bài đo thực tế.
