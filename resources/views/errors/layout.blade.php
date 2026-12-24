<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') @yield('title') | ORBIT Mobile</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="error-page">
        <div>
            <div class="error-code">@yield('code')</div>
            <h1 style="font-size:2rem">@yield('title')</h1>
            <p class="muted" style="max-width:48ch;margin:.8rem auto 1.4rem">@yield('message')</p>
            <a class="btn btn-primary" href="{{ url('/') }}">Về trang chủ</a>
        </div>
    </main>
</body>
</html>
