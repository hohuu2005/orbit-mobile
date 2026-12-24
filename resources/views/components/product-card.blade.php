@props(['product'])
<article class="pcard" style="--tint: {{ $product->color_hex ?: '#5B3DF5' }}">
    <div class="pcard-flags">
        @if ($product->isOnSale()) <span class="flag">Giảm {{ $product->discount_percent }}%</span> @endif
        @if (! $product->inStock()) <span class="flag flag-muted">Hết hàng</span>
        @elseif ($product->is_featured) <span class="flag flag-dark">Nổi bật</span> @endif
    </div>
    <a class="pcard-visual" href="{{ route('shop.show', $product) }}" tabindex="-1" aria-hidden="true">
        <x-product-visual :product="$product" />
    </a>
    <div class="pcard-body">
        <span class="pcard-brand">{{ $product->brand?->name }}</span>
        <a class="pcard-name" href="{{ route('shop.show', $product) }}">{{ $product->name }}</a>
        <span class="pcard-specs">{{ implode(', ', array_filter([
            $product->ram_gb ? 'RAM '.$product->ram_gb.' GB' : null,
            $product->storage_gb ? $product->storage_gb.' GB' : null,
            $product->battery_mah ? 'pin '.number_format($product->battery_mah, 0, ',', '.').' mAh' : null,
        ])) }}</span>
        <div class="pcard-price">
            <span class="price">@money($product->final_price)</span>
            @if ($product->isOnSale()) <span class="price-old">@money($product->price)</span> @endif
        </div>
        <div class="pcard-actions">
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button class="btn btn-primary btn-sm btn-block" @disabled(! $product->inStock())>
                    {{ $product->inStock() ? 'Thêm vào giỏ' : 'Tạm hết hàng' }}
                </button>
            </form>
            <form class="narrow" method="POST" action="{{ route('compare.add', $product) }}">
                @csrf
                <button class="btn btn-outline btn-sm" aria-label="So sánh {{ $product->name }}">So sánh</button>
            </form>
        </div>
    </div>
</article>
