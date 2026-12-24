<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'role' => UserRole::tryFrom((string) $request->query('role'))?->value ?? '',
        ];

        $users = User::withCount('orders')
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $keyword = '%'.$filters['q'].'%';
                $query->where(fn ($w) => $w->where('name', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword)
                    ->orWhere('phone', 'like', $keyword));
            })
            ->when($filters['role'] !== '', fn ($query) => $query->where('role', $filters['role']))
            ->orderBy('id')
            ->paginate(10)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'filters' => $filters, 'roles' => UserRole::cases()]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::enum(UserRole::class)]]);

        // Không cho tự hạ quyền của chính mình để hệ thống luôn còn ít nhất một quản trị viên
        if ($user->is($request->user())) {
            return back()->with('error', 'Bạn không thể tự đổi vai trò của chính mình.');
        }

        $user->role = UserRole::from($data['role']);
        $user->save();

        return back()->with('success', 'Đã đổi vai trò của '.$user->name.' thành "'.$user->role->label().'".');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('success', ($user->is_active ? 'Đã mở khóa' : 'Đã khóa').' tài khoản '.$user->email.'.');
    }
}
