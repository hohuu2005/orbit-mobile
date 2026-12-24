<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Tên ngắn để dùng trong routes/web.php
        $middleware->alias([
            'role' => CheckRole::class,
        ]);
        // Kiểm tra tài khoản bị khóa ở mọi request web
        $middleware->web(append: [
            EnsureAccountIsActive::class,
        ]);
        // Chưa đăng nhập thì chuyển về trang đăng nhập; đã đăng nhập thì về trang chủ
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
