<?php

// Hanya aturan yang dipakai aplikasi. Kunci lain otomatis memakai bahasa cadangan (en).
return [
    'array' => ':attribute harus berupa array.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => [
        'numeric' => ':attribute tidak boleh lebih besar dari :max.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal bernilai :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',

    'attributes' => [
        'nama_alternatif' => 'nama sekolah',
        'alamat' => 'alamat',
        'nama_kriteria' => 'nama kriteria',
        'bobot' => 'bobot',
        'sifat' => 'sifat',
        'id_alternatif' => 'sekolah',
        'id_kriteria' => 'kriteria',
        'nilai' => 'nilai',
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
    ],
];
