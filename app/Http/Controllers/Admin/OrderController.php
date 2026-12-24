<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => OrderStatus::tryFrom((string) $request->query('status'))?->value ?? '',
            'sort' => in_array($request->query('sort'), ['newest', 'oldest', 'total_desc'], true) ? $request->query('sort') : 'newest',
        ];

        $query = Order::with('user')->withCount('items');

        if ($filters['q'] !== '') {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn ($w) => $w->where('code', 'like', $keyword)
                ->orWhere('receiver_name', 'like', $keyword)
                ->orWhere('receiver_phone', 'like', $keyword));
        }
        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }
        match ($filters['sort']) {
            'oldest' => $query->oldest(),
            'total_desc' => $query->orderByDesc('total'),
            default => $query->latest(),
        };

        return view('admin.orders.index', [
            'orders' => $query->paginate(10)->withQueryString(),
            'filters' => $filters,
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $service): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'cancel_reason' => ['nullable', 'string', 'max:255', 'required_if:status,cancelled'],
        ], [
            'cancel_reason.required_if' => 'Hãy ghi lý do khi hủy đơn.',
        ]);

        try {
            $service->changeStatus($order, OrderStatus::from($data['status']), $data['cancel_reason'] ?? null);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'Đơn '.$order->code.' đã chuyển sang trạng thái "'.$order->status->label().'".');
    }
}
