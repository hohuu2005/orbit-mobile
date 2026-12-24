<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function validRegistration(array $override = []): array
    {
        return array_merge([
            'name' => 'Nguyễn Văn An',
            'email' => 'an@example.com',
            'phone' => '0912345678',
            'password' => 'matkhau123',
            'password_confirmation' => 'matkhau123',
        ], $override);
    }

    public function test_TC_001_trang_dang_nhap_va_dang_ky_mo_duoc(): void
    {
        $this->get('/login')->assertOk()->assertSee('Đăng nhập');
        $this->get('/register')->assertOk()->assertSee('Tạo tài khoản');
    }

    public function test_TC_002_dang_ky_thanh_cong_tao_tai_khoan_khach_hang_va_dang_nhap_luon(): void
    {
        $this->post('/register', $this->validRegistration())->assertRedirect('/');

        $user = User::where('email', 'an@example.com')->firstOrFail();
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_TC_003_khong_the_tu_gan_quyen_quan_tri_khi_dang_ky(): void
    {
        $this->post('/register', $this->validRegistration(['role' => 'admin', 'is_active' => 0]));

        $user = User::where('email', 'an@example.com')->firstOrFail();
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_TC_004_dang_ky_bao_loi_khi_bo_trong_sai_dinh_dang_hoac_trung_email(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'phone', 'password']);

        $this->post('/register', $this->validRegistration(['email' => 'khong-phai-email', 'phone' => '12345']))
            ->assertSessionHasErrors(['email', 'phone']);

        $this->post('/register', $this->validRegistration(['password' => '123', 'password_confirmation' => '123']))
            ->assertSessionHasErrors('password');

        $this->post('/register', $this->validRegistration(['password_confirmation' => 'khac-nhau-1']))
            ->assertSessionHasErrors('password');

        User::factory()->create(['email' => 'an@example.com']);
        $this->post('/register', $this->validRegistration())->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_TC_005_dang_nhap_dung_thi_vao_duoc_sai_thi_bao_loi(): void
    {
        $user = User::factory()->create(['email' => 'khach@example.com']);

        $this->post('/login', ['email' => 'khach@example.com', 'password' => 'sai-mat-khau'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'khach@example.com', 'password' => '12345678'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_TC_006_nhan_vien_dang_nhap_duoc_dua_toi_trang_quan_tri(): void
    {
        User::factory()->staff()->create(['email' => 'nv@example.com']);

        $this->post('/login', ['email' => 'nv@example.com', 'password' => '12345678'])->assertRedirect('/admin');
    }

    public function test_TC_007_tai_khoan_bi_khoa_khong_dang_nhap_duoc(): void
    {
        User::factory()->locked()->create(['email' => 'khoa@example.com']);

        $this->post('/login', ['email' => 'khoa@example.com', 'password' => '12345678'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_TC_008_tai_khoan_dang_dung_ma_bi_khoa_thi_bi_dang_xuat(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/account/orders')->assertOk();

        $user->is_active = false;
        $user->save();

        $this->get('/account/orders')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_TC_009_dang_xuat(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_TC_010_khach_chua_dang_nhap_bi_chuyen_ve_trang_dang_nhap(): void
    {
        foreach (['/checkout', '/account/orders', '/account/profile', '/admin', '/admin/products'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_TC_011_doi_mat_khau_can_dung_mat_khau_hien_tai(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'sai', 'password' => 'matkhaumoi1', 'password_confirmation' => 'matkhaumoi1',
        ])->assertSessionHasErrorsIn('password', 'current_password');

        $this->actingAs($user)->put('/account/password', [
            'current_password' => '12345678', 'password' => 'matkhaumoi1', 'password_confirmation' => 'matkhaumoi1',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(password_verify('matkhaumoi1', $user->fresh()->password));
    }

    public function test_TC_047_cap_nhat_ho_so_chi_luu_cac_truong_duoc_cho_phep(): void
    {
        $user = User::factory()->create(['email' => 'hoso@example.com']);

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Tên mới',
            'email' => 'email-gia@example.com',
            'phone' => '0911111111',
            'address' => 'Số 12, đường Thử, Hà Nội',
            'role' => 'admin',
            'is_active' => false,
        ])->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Tên mới', $user->name);
        $this->assertSame('hoso@example.com', $user->email);
        $this->assertSame('0911111111', $user->phone);
        $this->assertSame('Số 12, đường Thử, Hà Nội', $user->address);
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_TC_048_ho_so_khong_duoc_luu_khi_so_dien_thoai_sai(): void
    {
        $user = User::factory()->create(['name' => 'Tên cũ', 'phone' => '0912345678']);

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Tên mới',
            'phone' => '123',
        ])->assertSessionHasErrors('phone');

        $this->assertSame('Tên cũ', $user->fresh()->name);
        $this->assertSame('0912345678', $user->fresh()->phone);
    }
}
