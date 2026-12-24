@extends('layouts.app')
@section('title', 'Trợ lý chọn máy')

@section('content')
<div class="container section">
    <h1 style="font-size:2.4rem">Trợ lý chọn máy</h1>
    <p class="muted" style="max-width:62ch">Cho biết ngân sách và điều bạn cần nhất. Hệ thống lấy các điện thoại còn hàng trong tầm giá rồi xếp theo thông số ứng với nhu cầu đó, máy nào bằng nhau thì máy rẻ hơn đứng trước.</p>

    <form class="card" method="GET" action="{{ route('shop.advisor') }}" style="max-width:640px;margin-top:1rem">
        <div class="advisor-row">
            <label for="budget"><strong>Ngân sách tối đa</strong></label>
            <output id="budget-out" for="budget" class="display" style="font-size:1.6rem;color:var(--primary-dark)"></output>
        </div>
        <input id="budget" type="range" name="budget" min="3000000" max="45000000" step="500000" value="{{ $budget ?: 15000000 }}" data-budget="budget-out" style="width:100%;accent-color:var(--primary);margin:.4rem 0 1rem">
        <fieldset style="border:0;padding:0;margin:0 0 1rem">
            <legend class="label">Bạn cần nhất điều gì?</legend>
            <div class="chips">
                @foreach ($priorities as $key => [$label])
                    <label class="chip"><input type="radio" name="priority" value="{{ $key }}" @checked($priority ? $priority === $key : $loop->first)><span>{{ $label }}</span></label>
                @endforeach
            </div>
        </fieldset>
        <button class="btn btn-primary" type="submit">Tìm máy hợp với tôi</button>
    </form>

    @if ($asked)
        <section style="margin-top:2rem">
            @if (! $priority || $budget <= 0)
                <div class="card empty"><strong>Thiếu thông tin</strong>Hãy chọn ngân sách và một nhu cầu rồi bấm tìm lại.</div>
            @elseif ($results->isEmpty())
                <div class="card empty">
                    <strong>Chưa có máy nào trong tầm giá @money($budget)</strong>
                    Hãy thử nâng ngân sách lên một chút.
                </div>
            @else
                <div class="section-head">
                    <h2>{{ $results->count() }} máy hợp nhất với ngân sách @money($budget)</h2>
                    <span class="muted">Tiêu chí: {{ $priorities[$priority][2] }}</span>
                </div>
                <div class="grid-products">
                    @foreach ($results as $product) <x-product-card :product="$product" /> @endforeach
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
