<?php

return [

    /*
    | Pendaftaran akun mandiri melalui halaman /signup.
    | Matikan (false) pada lingkungan produksi bila akun hanya dibuat oleh administrator.
    */
    'registration' => (bool) env('REGISTRATION_ENABLED', true),

    /*
    | Akun administrator awal yang dibuat oleh DatabaseSeeder.
    | Segera ganti kata sandinya setelah login pertama.
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL', 'admin@esekolahku.test'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

];
