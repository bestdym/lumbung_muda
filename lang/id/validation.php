<?php

return [
    'confirmed' => 'Ulangan :attribute tidak sama.',
    'current_password' => 'Kata sandi sekarang salah.',
    'enum' => 'Pilihan :attribute tidak dikenal.',
    'exists' => 'Pilihan :attribute tidak ditemukan.',
    'in' => 'Pilihan :attribute tidak dikenal.',
    'integer' => 'Pilihan :attribute tidak dikenal.',
    'max' => ['string' => ':Attribute paling banyak :max huruf.'],
    'min' => ['string' => ':Attribute minimal :min karakter.'],
    'required' => ':Attribute wajib diisi.',
    'required_unless' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa tulisan.',
    'unique' => ':Attribute sudah dipakai.',

    'custom' => [
        'no_hp' => [
            'regex' => 'Nomor HP belum benar. Contoh: 081234567890.',
            'unique' => 'Nomor HP ini sudah terdaftar. Silakan masuk.',
        ],
    ],

    'attributes' => [
        'name' => 'nama',
        'no_hp' => 'nomor HP',
        'password' => 'kata sandi',
        'sandi_sekarang' => 'kata sandi sekarang',
        'desa_id' => 'desa',
        'jenis_usaha' => 'jenis usaha',
        'hasil_utama' => 'hasil utama',
        'jenis' => 'jenis pembeli',
        'nama_usaha' => 'nama usaha',
        'alasan' => 'alasan',
    ],
];
