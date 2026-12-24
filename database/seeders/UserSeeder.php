<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Tài khoản mẫu. Mật khẩu của tất cả là: 12345678
     */
    public function run(): void
    {
        $accounts = [
            ['Phạm Minh Quân', 'admin@orbit.test', '0901000001', UserRole::Admin],
            ['Đỗ Thu Hà', 'staff@orbit.test', '0901000002', UserRole::Staff],
            ['Nguyễn Văn Khách', 'khach@orbit.test', '0901000003', UserRole::Customer],
            ['Trần Thị Mai', 'mai@orbit.test', '0901000004', UserRole::Customer],
            ['Lê Hoàng Nam', 'nam@orbit.test', '0901000005', UserRole::Customer],
        ];

        foreach ($accounts as [$name, $email, $phone, $role]) {
            $user = new User([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => '55 Giải Phóng, Hai Bà Trưng, Hà Nội',
                'password' => '12345678', // được tự động băm nhờ cast 'hashed' trong model
            ]);
            $user->role = $role;
            $user->email_verified_at = now();
            $user->save();
        }
    }
}
