<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Sementara: PHP 8.5 menandai PDO::MYSQL_ATTR_SSL_CA sebagai deprecated pada
// config bawaan framework (folder vendor). Peringatan itu tercetak sebelum
// respons dan dapat merusak cookie sesi (login). Hapus blok ini setelah
// menjalankan: composer update laravel/framework --with-all-dependencies
if (PHP_VERSION_ID >= 80500) {
    error_reporting(error_reporting() & ~E_DEPRECATED);
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Tamu yang membuka halaman admin diarahkan ke login,
        // pengguna yang sudah login diarahkan ke dashboard.
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
