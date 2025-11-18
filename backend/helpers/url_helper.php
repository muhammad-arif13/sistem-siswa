<?php
if (!function_exists('base_url')) {
    function base_url($path = '') {
        // Ambil base URL dari konstanta BASE_URL yang ada di init.php
        $base = defined('BASE_URL') ? BASE_URL : 'http://localhost/sistem-siswa/';
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect($path = '') {
        header('Location: ' . base_url($path));
        exit;
    }
}