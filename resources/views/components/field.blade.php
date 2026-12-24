@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null, 'bag' => 'default', 'wrap' => ''])
{{-- Một ô nhập liệu kèm nhãn, gợi ý và thông báo lỗi. type: text, email, password, number, textarea, select --}}
@php
    $error = $errors->getBag($bag)->first($name);
    $id = 'f-'.$bag.'-'.$name;
    $current = $type === 'password' ? null : old($name, $value);
    $describedBy = trim(($hint ? $id.'-hint ' : '').($error ? $id.'-error' : ''));
@endphp
<div class="field {{ $wrap }}">
    <label for="{{ $id }}" @class(['required' => $required])>{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @class(['textarea', 'is-invalid' => $error]) @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attributes }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @class(['select', 'is-invalid' => $error]) @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attributes }}>{{ $slot }}</select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" @class(['input', 'is-invalid' => $error]) @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attributes }}>
    @endif
    @if ($hint) <div class="hint" id="{{ $id }}-hint">{{ $hint }}</div> @endif
    @if ($error) <div class="field-error" id="{{ $id }}-error">{{ $error }}</div> @endif
</div>
