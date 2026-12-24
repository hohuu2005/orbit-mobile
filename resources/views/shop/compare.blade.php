@extends('layouts.app')
@section('title', 'So sánh sản phẩm')

@section('content')
@php
    // Mỗi dòng: [nhãn, hàm lấy giá trị số để so, hàm hiển thị, 'max' hoặc 'min' là tốt hơn]
    $rows = [
        ['Giá bán', fn ($p) => $p->final_price, fn ($p) => number_format($p->final_price, 0, ',', '.').' ₫', 'min'],
        ['RAM', fn ($p) => $p->ram_gb, fn ($p) => $p->ram_gb ? $p->ram_gb.' GB' : 'Không có', 'max'],
        ['Bộ nhớ trong', fn ($p) => $p->storage_gb, fn ($p) => $p->storage_gb ? $p->storage_gb.' GB' : 'Không có', 'max'],
        ['Màn hình', fn ($p) => $p->screen_inch, fn ($p) => $p->screen_inch ? str_replace('.', ',', (string) $p->screen_inch).' inch' : 'Không có', 'max'],
        ['Pin', fn ($p) => $p->battery_mah, fn ($p) => $p->battery_mah ? number_format($p->battery_mah, 0, ',', '.').' mAh' : 'Không có', 'max'],
        ['Camera chính', fn ($p) => $p->camera_mp, fn ($p) => $p->camera_mp ? $p->camera_mp.' MP' : 'Không có', 'max'],
    ];
@endphp
<div class="container section">
    <div class="section-head">
        <h1 style="font-size:2.2rem">So sánh sản phẩm</h1>
        <span class="muted">Đang so sánh {{ $products->count() }} / {{ \App\Http\Controllers\CompareController::MAX }} sản phẩm</span>
    </div>

    @if ($products->isEmpty())
        <div class="card empty">
            <strong>Chưa có sản phẩm nào để so sánh</strong>
            Bấm nút "So sánh" trên thẻ sản phẩm để thêm tối đa 3 máy vào đây.
            <div style="margin-top:1rem"><a class="btn btn-primary" href="{{ route('shop.index') }}">Chọn sản phẩm</a></div>
        </div>
    @else
        <div class="table-wrap">
            <table class="compare-table">
                <thead>
                    <tr>
                        <th scope="col"><span class="sr-only">Thông số</span></th>
                        @foreach ($products as $product)
                            <td style="--tint: {{ $product->color_hex }}">
                                <x-product-visual :product="$product" />
                                <a href="{{ route('shop.show', $product) }}"><strong>{{ $product->name }}</strong></a>
                                <form method="POST" action="{{ route('compare.remove', $product) }}" style="margin-top:.4rem">
                                    @csrf @method('DELETE')
                                    <button class="link-btn small" type="submit">Bỏ khỏi so sánh</button>
                                </form>
                            </td>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Hãng</th>
                        @foreach ($products as $product) <td>{{ $product->brand->name }}</td> @endforeach
                    </tr>
                    <tr>
                        <th scope="row">Chip xử lý</th>
                        @foreach ($products as $product) <td>{{ $product->chip ?: 'Không có' }}</td> @endforeach
                    </tr>
                    @foreach ($rows as [$label, $number, $text, $better])
                        @php
                            $values = $products->map($number)->filter();
                            $best = $values->isEmpty() ? null : ($better === 'min' ? $values->min() : $values->max());
                            $allSame = $values->unique()->count() <= 1;
                        @endphp
                        <tr>
                            <th scope="row">{{ $label }}</th>
                            @foreach ($products as $product)
                                <td @class(['is-best' => ! $allSame && $products->count() > 1 && $number($product) && $number($product) == $best])>{{ $text($product) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <th scope="row">Tình trạng</th>
                        @foreach ($products as $product) <td>{{ $product->inStock() ? 'Còn hàng' : 'Hết hàng' }}</td> @endforeach
                    </tr>
                    <tr>
                        <th scope="row"><span class="sr-only">Mua hàng</span></th>
                        @foreach ($products as $product)
                            <td>
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button class="btn btn-primary btn-sm" @disabled(! $product->inStock())>{{ $product->inStock() ? 'Thêm vào giỏ' : 'Tạm hết hàng' }}</button>
                                </form>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
        @if ($products->count() > 1)
            <p class="hint">Ô được tô nền xanh là giá trị tốt nhất của dòng đó: giá thấp nhất, hoặc thông số cao nhất.</p>
        @endif
    @endif
</div>
@endsection
