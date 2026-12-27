<?php

return [

    /*
     * Pendaftaran pembeli ditutup sampai fitur jual beli dibuka (tahap 7 di docs/RANCANGAN.md).
     * Akun pembeli yang sudah ada tetap bisa masuk.
     */
    'pendaftaran_pembeli' => (bool) env('PENDAFTARAN_PEMBELI', false),

];
