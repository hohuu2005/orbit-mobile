# Báo cáo kiểm thử ORBIT Mobile

**Ngày chạy:** 24/12/2026  
**Mã nguồn tại HEAD:** `ade57730a72b9584828e3efece662fee99385515`  
**Kết quả chính:** hai lần chạy PHPUnit liên tiếp đều đạt 62/62 test, 374 assertions mỗi lần.

## 1. Tổng quan

Phạm vi dựa trên route/controller/request/model/service/migration/view hiện có; danh sách chức năng và ưu tiên ở [test-plan.md](./test-plan.md). Không sửa mã ứng dụng. Các test Feature dùng `RefreshDatabase`; bootstrap test kiểm tra MySQL đang chọn đúng `orbit_store_test` trước khi PHPUnit khởi tạo test. `phpunit.xml` cũng khóa kết nối `mysql` và tên DB này; `.env.testing` cục bộ không chứa thông tin đăng nhập và được gitignore. Bộ test lấy thông tin kết nối MySQL từ cấu hình môi trường hiện có nhưng ghi đè database thành `orbit_store_test`, xóa `DB_URL`, rồi xác minh `SELECT DATABASE()`.

Minh chứng khảo sát route: [route-list.txt](./evidence/route-list.txt). Minh chứng kiểm tra DB đích và phiên bản máy chủ: [database-check.txt](./evidence/database-check.txt).

| Thành phần | Giá trị thực tế |
|---|---|
| PHP | 8.5.4 |
| Laravel | 13.39.0 |
| PHPUnit | 12.5.42 |
| MySQL | 8.4.13 (kết nối và xác nhận DB đích trước khi chạy) |
| Database kiểm thử | `orbit_store_test` |
| Commit/HEAD | `ade57730a72b9584828e3efece662fee99385515` |

Chạy lại trong thư mục `orbit-mobile`:

```bash
php artisan config:clear
php artisan test
php artisan test --log-junit docs/testing/evidence/junit.xml
php artisan test --coverage
```

Lệnh coverage hiện dừng vì thiếu Xdebug/PCOV; không có phần trăm coverage để báo cáo. Không cài thêm extension trong đợt này.

## 2. File test

| File | Nội dung | Số test |
|---|---|---:|
| [AuthTest.php](../../tests/Feature/AuthTest.php) | Đăng ký/nhập/xuất, khóa tài khoản, hồ sơ, mật khẩu | 13 |
| [ShopTest.php](../../tests/Feature/ShopTest.php) | Cửa hàng, tìm/lọc/sắp xếp, tư vấn, so sánh | 13 |
| [CartCheckoutTest.php](../../tests/Feature/CartCheckoutTest.php) | Giỏ hàng, checkout, đơn, kho, quyền sở hữu | 15 |
| [AdminTest.php](../../tests/Feature/AdminTest.php) | Quyền, catalog, đơn, người dùng, dashboard | 18 |
| [OrderStatusTest.php](../../tests/Unit/OrderStatusTest.php) | Quy tắc enum trạng thái đơn | 3 |
| **Tổng** |  | **62** |

`tests/bootstrap.php` và `phpunit.xml` là cấu hình bảo vệ database kiểm thử, không phải test case. Không thêm factory mới.

## 3. Danh sách test case và kết quả

Điều kiện mặc định: test Feature chạy với database kiểm thử được làm mới theo test; mọi kết quả dưới đây được đối chiếu với JUnit lần chạy thứ hai. `Pass (n)` là số assertion thực tế được ghi trong JUnit. Minh chứng theo mã test có trong [junit.xml](./evidence/junit.xml); log tóm tắt hai lần chạy: [test-output.txt](./evidence/test-output.txt), [test-output-second.txt](./evidence/test-output-second.txt).

| Mã | Chức năng | Mô tả | Điều kiện trước | Dữ liệu vào | Các bước | Kết quả mong đợi | Kết quả thực tế | Trạng thái | File và hàm test | Minh chứng |
|---|---|---|---|---|---|---|---|---|---|---|
| TC-001 | Xác thực | Hiển thị trang đăng nhập/đăng ký | Khách | GET login/register | Mở hai trang | 200, tiêu đề đúng | Pass (4) | Pass | AuthTest::test_TC_001_trang_dang_nhap_va_dang_ky_mo_duoc | JUnit TC-001 |
| TC-002 | Đăng ký | Tạo khách hàng và đăng nhập | Email chưa dùng | Họ tên, email, phone, password hợp lệ | POST register | Redirect, user customer được lưu, đã auth | Pass (6) | Pass | AuthTest::test_TC_002_dang_ky_thanh_cong_tao_tai_khoan_khach_hang_va_dang_nhap_luon | JUnit TC-002 |
| TC-003 | Phân quyền | Không tự gán admin/khóa qua đăng ký | Khách | `role=admin`, `is_active=0` | Đăng ký | DB vẫn là customer, active | Pass (2) | Pass | AuthTest::test_TC_003_khong_the_tu_gan_quyen_quan_tri_khi_dang_ky | JUnit TC-003 |
| TC-004 | Validation đăng ký | Thiếu/sai/trùng dữ liệu | Khách và email đã tồn tại | Rỗng, email/phone sai, mật khẩu ngắn/khác, email trùng | Gửi các request đăng ký | Có lỗi validation; không đăng nhập | Pass (15) | Pass | AuthTest::test_TC_004_dang_ky_bao_loi_khi_bo_trong_sai_dinh_dang_hoac_trung_email | JUnit TC-004 |
| TC-005 | Đăng nhập | Sai rồi đúng mật khẩu | User customer tồn tại | Password sai/đúng | POST login hai lần | Sai bị từ chối; đúng đăng nhập | Pass (8) | Pass | AuthTest::test_TC_005_dang_nhap_dung_thi_vao_duoc_sai_thi_bao_loi | JUnit TC-005 |
| TC-006 | Đăng nhập staff | Điều hướng theo vai trò | Staff hoạt động | Thông tin staff hợp lệ | Đăng nhập | Redirect `/admin` | Pass (2) | Pass | AuthTest::test_TC_006_nhan_vien_dang_nhap_duoc_dua_toi_trang_quan_tri | JUnit TC-006 |
| TC-007 | Tài khoản khóa | Không cho đăng nhập | User inactive | Email/password đúng | POST login | Bị từ chối, guest | Pass (3) | Pass | AuthTest::test_TC_007_tai_khoan_bi_khoa_khong_dang_nhap_duoc | JUnit TC-007 |
| TC-008 | Tài khoản khóa | Đăng xuất phiên đang hoạt động khi bị khóa | User đã đăng nhập | `is_active=false` | Request account sau khi khóa | Redirect login, guest | Pass (4) | Pass | AuthTest::test_TC_008_tai_khoan_dang_dung_ma_bi_khoa_thi_bi_dang_xuat | JUnit TC-008 |
| TC-009 | Đăng xuất | Hủy phiên | User đã auth | POST logout | Đăng xuất | Redirect home, guest | Pass (3) | Pass | AuthTest::test_TC_009_dang_xuat | JUnit TC-009 |
| TC-010 | Middleware auth | Chặn khách trên route riêng tư | Chưa đăng nhập | checkout/account/admin URLs | GET từng URL | Chuyển login | Pass (10) | Pass | AuthTest::test_TC_010_khach_chua_dang_nhap_bi_chuyen_ve_trang_dang_nhap | JUnit TC-010 |
| TC-011 | Mật khẩu | Đổi mật khẩu cần mật khẩu hiện tại | User đăng nhập | Current password sai/đúng, mật khẩu mới | PUT password | Sai bị lỗi; đúng được lưu dạng hash | Pass (4) | Pass | AuthTest::test_TC_011_doi_mat_khau_can_dung_mat_khau_hien_tai | JUnit TC-011 |
| TC-012 | Cửa hàng | Trang chủ và chi tiết sản phẩm | Sản phẩm featured | Sản phẩm có tên/slug/SKU | GET home/detail | Hiển thị sản phẩm và thông số | Pass (5) | Pass | ShopTest::test_TC_012_trang_chu_va_trang_chi_tiet_hien_san_pham | JUnit TC-012 |
| TC-013 | Tìm kiếm | Tìm khớp và không khớp | Có hai sản phẩm | Từ khóa khớp/không khớp | GET products?q | Chỉ thấy sản phẩm khớp hoặc empty state | Pass (5) | Pass | ShopTest::test_TC_013_tim_kiem_theo_tu_khoa | JUnit TC-013 |
| TC-014 | Lọc sản phẩm | Hãng, giá, còn hàng | Hai hãng, ba sản phẩm | Brand, price_max, in_stock | GET với từng bộ lọc | Tập kết quả đúng | Pass (8) | Pass | ShopTest::test_TC_014_loc_theo_hang_khoang_gia_va_con_hang | JUnit TC-014 |
| TC-015 | Lọc giá | Dùng giá khuyến mãi | Sản phẩm giảm giá | Giá gốc 12 triệu, giá sale 9 triệu | Lọc max 10 triệu | Sản phẩm vẫn có trong kết quả | Pass (1) | Pass | ShopTest::test_TC_015_loc_gia_dung_gia_khuyen_mai | JUnit TC-015 |
| TC-016 | Sắp xếp | Giá tăng/giảm | Ba sản phẩm giá khác nhau | `price_asc`, `price_desc` | GET products theo sort | Thứ tự giá đúng | Pass (2) | Pass | ShopTest::test_TC_016_sap_xep_theo_gia_tang_dan | JUnit TC-016 |
| TC-017 | Phân trang | 12 sản phẩm/trang | Có 15 sản phẩm | page 1 và 2 | GET products | Hiển thị đúng dải 1–12, 13–15 | Pass (5) | Pass | ShopTest::test_TC_017_phan_trang_12_san_pham_moi_trang | JUnit TC-017 |
| TC-018 | Chi tiết sản phẩm | Sản phẩm ẩn/không tồn tại | Sản phẩm inactive | Slug ẩn và slug lạ | GET detail | Cả hai trả 404 | Pass (3) | Pass | ShopTest::test_TC_018_san_pham_ngung_ban_hoac_khong_ton_tai_tra_ve_404 | JUnit TC-018 |
| TC-019 | Tư vấn | Ngân sách, ưu tiên pin, còn hàng | Điện thoại có thông số khác nhau | Budget 10 triệu, priority pin | GET advisor | Chỉ gợi ý phù hợp, đúng thứ tự | Pass (4) | Pass | ShopTest::test_TC_019_tro_ly_chon_may_chi_goi_y_may_trong_ngan_sach_va_con_hang | JUnit TC-019 |
| TC-020 | So sánh | Tối đa 3 sản phẩm và bỏ khỏi danh sách | Có 4 sản phẩm | Thêm lần lượt 4 sản phẩm | POST/GET/DELETE compare | Từ chối món thứ tư; còn đúng 2 sau khi bỏ | Pass (9) | Pass | ShopTest::test_TC_020_so_sanh_toi_da_ba_san_pham | JUnit TC-020 |
| TC-021 | Giỏ hàng | Thêm, sửa, xóa | Sản phẩm còn hàng | Số lượng 2 rồi 4 | POST/PATCH/DELETE cart | Session đổi đúng; giỏ rỗng sau xóa | Pass (8) | Pass | CartCheckoutTest::test_TC_021_them_cap_nhat_va_bo_san_pham_trong_gio | JUnit TC-021 |
| TC-022 | Giỏ hàng | Tồn kho, max 5, dữ liệu sai | Tồn 2/50/0 | 3, 5+1, hết hàng, chuỗi và số âm | Thêm sản phẩm | Không vượt tồn/max; input sai bị lỗi | Pass (10) | Pass | CartCheckoutTest::test_TC_022_gio_hang_khong_vuot_qua_ton_kho_va_gioi_han_5_chiec | JUnit TC-022 |
| TC-023 | Checkout | Khách không đặt hàng | Chưa auth | POST cart/checkout | Thử mở và gửi checkout | Chuyển login; không có Order | Pass (5) | Pass | CartCheckoutTest::test_TC_023_khach_chua_dang_nhap_khong_dat_hang_duoc | JUnit TC-023 |
| TC-024 | Checkout validation | Thiếu/sai thông tin nhận hàng | User auth, có giỏ | Rỗng, phone/address/payment sai | POST checkout | Báo lỗi; đơn/kho không đổi | Pass (13) | Pass | CartCheckoutTest::test_TC_024_dat_hang_bao_loi_khi_thieu_hoac_sai_thong_tin | JUnit TC-024 |
| TC-025 | Đặt hàng | Lưu đơn, trừ kho, chốt giá | User auth, stock 5 | 2 sản phẩm giá sale 10 triệu | Đặt hàng rồi đổi giá catalog | DB lưu tổng/giá snapshot; kho còn 3; giỏ rỗng | Pass (12) | Pass | CartCheckoutTest::test_TC_025_dat_hang_thanh_cong_tru_kho_luu_gia_va_xoa_gio | JUnit TC-025 |
| TC-026 | Phí giao hàng | Dưới ngưỡng tính phí | User auth, có giỏ | 2 x 300.000 | Checkout | Phí 30.000, tổng 630.000 | Pass (3) | Pass | CartCheckoutTest::test_TC_026_don_duoi_2_trieu_tinh_phi_giao_hang | JUnit TC-026 |
| TC-027 | Kho | Không đặt quá tồn còn lại | Giỏ có 3; kho giảm còn 1 | Checkout | POST checkout sau khi tồn đổi | Không tạo đơn, kho vẫn 1 | Pass (5) | Pass | CartCheckoutTest::test_TC_027_khong_dat_duoc_khi_kho_khong_con_du_hang | JUnit TC-027 |
| TC-028 | Quyền đơn | Khách chỉ xem/hủy đơn mình | Owner và user khác | ID đơn owner | GET/PATCH dưới hai user | Owner OK; người khác 403; đơn lạ 404 | Pass (7) | Pass | CartCheckoutTest::test_TC_028_khach_chi_xem_duoc_don_cua_chinh_minh | JUnit TC-028 |
| TC-029 | Hủy đơn | Khách hủy pending, hoàn kho | Đơn pending, stock đã trừ | Lý do hủy | PATCH cancel | Status/reason lưu; kho hồi đúng | Pass (5) | Pass | CartCheckoutTest::test_TC_029_khach_huy_don_cho_xac_nhan_thi_hang_tra_ve_kho | JUnit TC-029 |
| TC-030 | Hủy đơn | Khách không hủy đơn đã xác nhận | Đơn confirmed | Hủy không lý do | PATCH cancel | Báo lỗi; trạng thái/kho không đổi | Pass (3) | Pass | CartCheckoutTest::test_TC_030_khach_khong_tu_huy_duoc_don_da_xac_nhan | JUnit TC-030 |
| TC-031 | Phân quyền admin | Customer không vào quản trị | Customer auth | GET/POST admin | Gọi dashboard/catalog/user routes | 403; không tạo sản phẩm | Pass (8) | Pass | AdminTest::test_TC_031_khach_hang_khong_vao_duoc_trang_quan_tri | JUnit TC-031 |
| TC-032 | Phân quyền staff | Staff quản lý hàng/đơn, không quản user | Staff auth | GET admin, cập nhật user | Gọi routes theo quyền | Catalog/đơn OK; user 403, dữ liệu không đổi | Pass (8) | Pass | AdminTest::test_TC_032_nhan_vien_quan_ly_hang_va_don_nhung_khong_quan_ly_nguoi_dung | JUnit TC-032 |
| TC-033 | Quản lý người dùng | Admin đổi người khác, không tự đổi/khóa | Admin và target | Role hợp lệ/sai, toggle | PATCH role/toggle | Target đổi đúng; admin giữ quyền và active | Pass (12) | Pass | AdminTest::test_TC_033_quan_tri_vien_doi_vai_tro_va_khoa_tai_khoan_nguoi_khac_nhung_khong_tu_khoa_minh | JUnit TC-033 |
| TC-034 | Sản phẩm CRUD | Tạo, sửa, slug, giá sale | Staff auth | SKU chữ thường, giá, tồn, tên mới | POST rồi PUT product | SKU uppercase; slug/giá/tồn được lưu | Pass (11) | Pass | AdminTest::test_TC_034_them_sua_san_pham | JUnit TC-034 |
| TC-035 | Sản phẩm validation | Thiếu/sai/trùng/biên | Staff, catalog hợp lệ | SKU trùng/sai, giá âm/sai, sale cao, tồn âm, file exe | POST product nhiều dữ liệu | Báo đúng lỗi; không phát sinh row sai | Pass (28) | Pass | AdminTest::test_TC_035_san_pham_bao_loi_khi_bo_trong_sai_dinh_dang_hoac_trung_ma | JUnit TC-035 |
| TC-036 | Upload ảnh | Lưu ảnh sản phẩm hợp lệ | Staff auth | Ảnh PNG giả lập | POST product | DB có đường dẫn; file tồn tại | Pass (3) | Pass | AdminTest::test_TC_036_tai_anh_san_pham | JUnit TC-036 |
| TC-037 | Xóa sản phẩm | Xóa mới, ẩn sản phẩm đã có đơn | Staff, sản phẩm mới/đã bán | DELETE hai sản phẩm | Xóa theo slug | Mới bị xóa; sản phẩm có lịch sử chuyển inactive | Pass (4) | Pass | AdminTest::test_TC_037_xoa_san_pham_chua_ban_thi_xoa_han_da_ban_thi_chi_ngung_ban | JUnit TC-037 |
| TC-038 | Hãng CRUD | Tạo/sửa/xóa, chặn trùng | Staff auth | Tên hãng trùng/rỗng, country | POST/PUT/DELETE | Lưu/sửa/xóa đúng; validation trùng | Pass (9) | Pass | AdminTest::test_TC_038_them_sua_xoa_hang_va_chan_trung_ten | JUnit TC-038 |
| TC-039 | Xóa catalog | Chặn xóa hãng/danh mục đang dùng | Sản phẩm có quan hệ catalog | DELETE brand/category | Gọi hai route xóa | Báo lỗi; hai bản ghi còn | Pass (4) | Pass | AdminTest::test_TC_039_khong_xoa_duoc_hang_hoac_danh_muc_con_san_pham | JUnit TC-039 |
| TC-040 | Danh mục | Tạo và chặn tên trùng | Staff auth | Tên mới rồi trùng | POST category | Lưu slug; trùng bị validation | Pass (4) | Pass | AdminTest::test_TC_040_them_danh_muc | JUnit TC-040 |
| TC-041 | Trạng thái đơn | Đi đúng luồng, cộng số đã bán | Staff, đơn pending | completed nhảy cóc, rồi confirmed/shipping/completed | PATCH từng trạng thái | Không nhảy cóc; cuối cùng sold_count tăng | Pass (10) | Pass | AdminTest::test_TC_041_xu_ly_don_theo_dung_thu_tu_va_cong_so_luong_da_ban | JUnit TC-041 |
| TC-042 | Hủy đơn admin | Cần lý do và hoàn kho | Staff, đơn confirmed | Thiếu rồi có cancel_reason | PATCH status cancelled | Thiếu lý do lỗi; hợp lệ hủy và hoàn kho | Pass (6) | Pass | AdminTest::test_TC_042_huy_don_can_ly_do_va_tra_hang_ve_kho | JUnit TC-042 |
| TC-043 | Quản trị đơn | Tìm/lọc và chi tiết | Staff, đơn nhiều trạng thái | Status và mã đơn | GET list/detail | Kết quả lọc đúng; id lạ 404 | Pass (7) | Pass | AdminTest::test_TC_043_tim_va_loc_don_hang | JUnit TC-043 |
| TC-044 | Enum trạng thái | Pending chỉ sang confirmed/cancelled | Unit test | Các enum tiếp theo | Gọi `canChangeTo` | Chỉ hai chuyển trạng thái hợp lệ | Pass (4) | Pass | OrderStatusTest::test_TC_044_don_cho_xac_nhan_chi_chuyen_duoc_sang_xac_nhan_hoac_huy | JUnit TC-044 |
| TC-045 | Enum trạng thái | Trạng thái kết thúc không đổi | Unit test | completed/cancelled | Gọi `nextStatuses` | Danh sách rỗng | Pass (2) | Pass | OrderStatusTest::test_TC_045_don_da_hoan_thanh_hoac_da_huy_khong_doi_duoc_nua | JUnit TC-045 |
| TC-046 | Enum trạng thái | Không quay ngược | Unit test | shipping/confirmed về trước | Gọi `canChangeTo` | Chuyển ngược bị từ chối | Pass (2) | Pass | OrderStatusTest::test_TC_046_khong_duoc_quay_nguoc_trang_thai | JUnit TC-046 |
| TC-047 | Hồ sơ | Chỉ cập nhật trường được phép | Customer auth | Tên/phone/address kèm email/role giả | PUT profile | Hồ sơ hợp lệ lưu; email/role/active không bị sửa | Pass (7) | Pass | AuthTest::test_TC_047_cap_nhat_ho_so_chi_luu_cac_truong_duoc_cho_phep | JUnit TC-047 |
| TC-048 | Hồ sơ validation | Phone sai không lưu thay đổi | Customer auth | Tên mới, phone sai | PUT profile | Báo lỗi; DB giữ tên/phone cũ | Pass (4) | Pass | AuthTest::test_TC_048_ho_so_khong_duoc_luu_khi_so_dien_thoai_sai | JUnit TC-048 |
| TC-049 | Lọc sản phẩm | Danh mục và RAM tối thiểu | Hai danh mục, RAM khác nhau | category + ram=12 | GET products | Chỉ hiện điện thoại RAM đủ | Pass (4) | Pass | ShopTest::test_TC_049_loc_danh_muc_va_ram_toi_thieu | JUnit TC-049 |
| TC-050 | Sắp xếp | Bán chạy và tỷ lệ giảm giá | Sản phẩm có số bán/giá khác nhau | bestseller, discount | GET theo sort | Thứ tự xếp đúng | Pass (2) | Pass | ShopTest::test_TC_050_sap_xep_ban_chay_va_giam_gia | JUnit TC-050 |
| TC-051 | Sản phẩm ẩn | Không hiển thị ở cửa hàng | Một sản phẩm active, một inactive | GET home/products | Mở hai trang | Ẩn không xuất hiện | Pass (3) | Pass | ShopTest::test_TC_051_san_pham_ngung_ban_khong_hien_tren_cua_hang | JUnit TC-051 |
| TC-052 | So sánh | Không trùng, từ chối sản phẩm ẩn | Active và inactive product | Thêm active hai lần, rồi inactive | POST compare | Session chỉ chứa một id; inactive 404 | Pass (5) | Pass | ShopTest::test_TC_052_so_sanh_khong_them_trung_va_tu_choi_san_pham_an | JUnit TC-052 |
| TC-053 | Giỏ hàng | Cap số lượng và xóa khi 0 | Product stock 8 | Update 99 rồi 0 | POST/PATCH cart | Giỏ tối đa 5, 0 xóa; kho không đổi | Pass (5) | Pass | CartCheckoutTest::test_TC_053_cap_nhat_gio_gioi_han_so_luong_va_xoa_khi_bang_khong | JUnit TC-053 |
| TC-054 | Giỏ hàng | Loại sản phẩm đã ngừng bán | Product trong session cart | Đổi product inactive | GET cart | Hiện giỏ trống, session được dọn | Pass (3) | Pass | CartCheckoutTest::test_TC_054_san_pham_ngung_ban_duoc_loai_khoi_gio | JUnit TC-054 |
| TC-055 | Checkout | Giỏ trống không tạo đơn | User auth, cart trống | GET/POST checkout | Gọi hai route | Redirect về cart; DB không có đơn | Pass (7) | Pass | CartCheckoutTest::test_TC_055_checkout_gio_trong_quay_ve_gio_hang | JUnit TC-055 |
| TC-056 | Phí giao hàng | Đúng ngưỡng 2 triệu được miễn phí | User auth, stock 2 | 2 x 1.000.000 | Checkout | Shipping 0, total 2 triệu, kho 0 | Pass (5) | Pass | CartCheckoutTest::test_TC_056_don_dat_dung_muc_mien_phi_giao_hang | JUnit TC-056 |
| TC-057 | Checkout | Bank, ghi chú, người nhận | User auth, có giỏ | payment bank, note, tên khác | Checkout và đọc DB | Order/item lưu đúng dữ liệu | Pass (6) | Pass | CartCheckoutTest::test_TC_057_dat_hang_chuyen_khoan_luu_ghi_chu_va_thong_tin_nguoi_nhan | JUnit TC-057 |
| TC-058 | Catalog CRUD | Sửa/xóa danh mục, slug hãng trùng | Staff auth | Tạo/sửa/xóa category; hai tên cùng slug | POST/PUT/DELETE catalog | Cập nhật/xóa đúng; slug hãng có hậu tố duy nhất | Pass (9) | Pass | AdminTest::test_TC_058_tao_sua_xoa_danh_muc_va_tao_slug_hang_khong_trung | JUnit TC-058 |
| TC-059 | Sản phẩm quản trị | Tìm, lọc tồn, phân trang | Staff, 12 sản phẩm | SKU, state out, page 2 | GET admin/products | Match đúng, dải trang 2 đúng | Pass (5) | Pass | AdminTest::test_TC_059_quan_tri_tim_loc_va_phan_trang_san_pham | JUnit TC-059 |
| TC-060 | Người dùng | Lọc vai trò/từ khóa, mở khóa | Admin, customer/staff/locked | query customer, toggle locked | GET/PATCH user | Lọc đúng; tài khoản mở lại active | Pass (5) | Pass | AdminTest::test_TC_060_quan_tri_loc_nguoi_dung_va_mo_khoa_tai_khoan | JUnit TC-060 |
| TC-061 | Quyền đơn | Staff xem được đơn người khác, customer không | Staff, customer, order | GET admin order | Gọi cùng đơn dưới hai vai trò | Staff 200; customer 403 | Pass (3) | Pass | AdminTest::test_TC_061_nhan_vien_duoc_xem_don_khach_khac_nhung_khach_bi_tu_choi | JUnit TC-061 |
| TC-062 | Dashboard | Số liệu lấy từ DB | Admin, 1 product, 1 pending order | Dữ liệu mẫu tạo bằng factory | GET admin dashboard | Counts đúng số dòng thực tế | Pass (5) | Pass | AdminTest::test_TC_062_tong_quan_quan_tri_hien_thi_so_lieu_tu_co_so_du_lieu | JUnit TC-062 |

## 4. Thống kê và minh chứng chạy

| Lượt | Lệnh | Test | Pass | Fail/Error | Skip | Assertions | Kết quả |
|---|---|---:|---:|---:|---:|---:|---|
| 1 | `php artisan test` | 62 | 62 | 0 | 0 | 374 | Pass |
| 2 | `php artisan test --log-junit docs/testing/evidence/junit.xml` | 62 | 62 | 0 | 0 | 374 | Pass |
| Coverage | `php artisan test --coverage` | — | — | — | — | — | Blocked: không có Xdebug/PCOV |

Coverage không có số phần trăm; output nguyên văn ở [coverage-output.txt](./evidence/coverage-output.txt): `ERROR Code coverage driver not available. Did you install Xdebug or PCOV?`

## 5. Lỗi phát hiện

Không phát hiện lỗi ứng dụng trong 62 case của hai lượt chạy nghiệm thu. Không có test case Fail cần giữ lại; JUnit ghi `errors=0`, `failures=0`, `skipped=0`.

Ghi chú dựng test harness: lần chạy sơ bộ trước hai lượt nghiệm thu chưa có `APP_KEY` cho môi trường testing nên phát sinh lỗi cấu hình; đã bổ sung khóa test-only trong `phpunit.xml`. Một assertion nháp của TC-054 khớp tên sản phẩm trong thông báo flash dù giỏ đã trống; assertion được chỉnh để kiểm tra trạng thái giỏ trống/session thay vì nhầm thông báo đó với dòng sản phẩm. Đây là vấn đề cấu hình/test assertion, không phải lỗi ứng dụng; hai lượt nghiệm thu cuối đều chạy lại toàn bộ suite.

## 6. Chưa kiểm thử / giới hạn

- Coverage bị Blocked do thiếu Xdebug/PCOV, không ước lượng.
- Chưa mô phỏng nhiều giao dịch đồng thời mua chiếc cuối; cần kiểm thử tải/concurrency riêng.
- Chưa chạy E2E trên trình duyệt, responsive/accessibility, hoặc kiểm thử thủ công.
- Chưa kiểm tra toàn bộ tổ hợp validation, giới hạn dung lượng ảnh tối đa, mọi bộ lọc/sắp xếp của trang quản trị, hay CSRF/throttle qua nhiều request thực.
- Không có luồng reset mật khẩu, thanh toán gateway, tạo/xóa người dùng admin hoặc quản lý kho độc lập trong routes hiện tại nên không viết test giả định các chức năng này.
