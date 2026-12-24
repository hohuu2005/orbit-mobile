@props(['product'])
{{-- Ảnh sản phẩm: dùng ảnh đã tải lên nếu có, nếu không thì vẽ hình minh họa theo màu máy --}}
@php
    $hex = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $product->color_hex) ? $product->color_hex : '#5B3DF5';
    $kind = $product->category?->slug ?? 'dien-thoai';
    $uid = 'pv'.$product->id.'-'.substr(md5(uniqid('', true)), 0, 5);
@endphp
@if ($product->image)
    <img class="visual" src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy">
@elseif ($kind === 'dong-ho-thong-minh')
    <svg class="visual" viewBox="0 0 200 400" role="img" aria-label="{{ $product->name }}">
        <rect x="68" y="20" width="64" height="110" rx="14" fill="{{ $hex }}" opacity=".75"/>
        <rect x="68" y="270" width="64" height="110" rx="14" fill="{{ $hex }}" opacity=".75"/>
        <rect x="38" y="110" width="124" height="180" rx="38" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)" stroke-width="2"/>
        <rect x="50" y="122" width="100" height="156" rx="28" fill="#12122A"/>
        <circle cx="100" cy="200" r="34" fill="none" stroke="#00C2C7" stroke-width="7" stroke-dasharray="150 214" stroke-linecap="round" transform="rotate(-90 100 200)"/>
        <circle cx="100" cy="200" r="21" fill="none" stroke="#FFB56B" stroke-width="7" stroke-dasharray="80 132" stroke-linecap="round" transform="rotate(-90 100 200)"/>
        <rect x="162" y="176" width="8" height="30" rx="4" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)"/>
    </svg>
@elseif ($kind === 'phu-kien')
    <svg class="visual" viewBox="0 0 200 400" role="img" aria-label="{{ $product->name }}">
        <rect x="30" y="150" width="140" height="150" rx="46" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)" stroke-width="2"/>
        <path d="M30 212h140" stroke="rgba(0,0,0,.28)" stroke-width="3"/>
        <circle cx="100" cy="236" r="5" fill="#00C2C7"/>
        <rect x="52" y="92" width="34" height="52" rx="17" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)" stroke-width="2"/>
        <rect x="114" y="92" width="34" height="52" rx="17" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)" stroke-width="2"/>
        <rect x="62" y="136" width="14" height="40" rx="7" fill="{{ $hex }}" stroke="rgba(0,0,0,.2)"/>
        <rect x="124" y="136" width="14" height="40" rx="7" fill="{{ $hex }}" stroke="rgba(0,0,0,.2)"/>
    </svg>
@elseif ($kind === 'may-tinh-bang')
    <svg class="visual" viewBox="0 0 300 400" role="img" aria-label="{{ $product->name }}">
        <defs><linearGradient id="{{ $uid }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#5B3DF5"/><stop offset=".6" stop-color="#00B8C4"/><stop offset="1" stop-color="#FFB56B"/></linearGradient></defs>
        <rect x="14" y="14" width="272" height="372" rx="26" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)" stroke-width="2"/>
        <rect x="28" y="28" width="244" height="344" rx="14" fill="#12122A"/>
        <circle cx="150" cy="250" r="120" fill="url(#{{ $uid }})" opacity=".9"/>
        <rect x="28" y="28" width="244" height="344" rx="14" fill="none" stroke="rgba(255,255,255,.12)"/>
        <circle cx="150" cy="21" r="3" fill="rgba(0,0,0,.45)"/>
    </svg>
@else
    <svg class="visual" viewBox="0 0 200 400" role="img" aria-label="{{ $product->name }}">
        <defs>
            <linearGradient id="{{ $uid }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#5B3DF5"/><stop offset=".6" stop-color="#00B8C4"/><stop offset="1" stop-color="#FFB56B"/></linearGradient>
            <clipPath id="{{ $uid }}c"><rect x="24" y="22" width="152" height="356" rx="20"/></clipPath>
        </defs>
        <rect x="12" y="10" width="176" height="380" rx="32" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)" stroke-width="2"/>
        <rect x="24" y="22" width="152" height="356" rx="20" fill="#12122A"/>
        <g clip-path="url(#{{ $uid }}c)">
            <circle cx="150" cy="330" r="130" fill="url(#{{ $uid }})" opacity=".92"/>
            <ellipse cx="100" cy="250" rx="150" ry="46" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="2" transform="rotate(-24 100 250)"/>
        </g>
        <rect x="80" y="32" width="40" height="12" rx="6" fill="#000"/>
        <rect x="188" y="110" width="5" height="46" rx="2.5" fill="{{ $hex }}" stroke="rgba(0,0,0,.25)"/>
    </svg>
@endif
