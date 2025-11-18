<?php
/**
 * File Konfigurasi Aplikasi
 * Lokasi: backend/config/app.php
 */

$config = [
    // Nama aplikasi
    'app_name' => 'Sistem Informasi Data Siswa',

    // URL utama (ubah sesuai domain lokalmu)
    // contoh: http://localhost/sistem-siswa/  atau http://sistem-siswa.test/
    'base_url' => 'http://localhost/sistem-siswa/',

    // Zona waktu default
    'timezone' => 'Asia/Jakarta'
];

// Terapkan timezone ke seluruh sistem
date_default_timezone_set($config['timezone']);

// Buat konstanta global
define('BASE_URL', 'http://localhost/sistem-siswa');

define('APP_NAME', $config['app_name']);