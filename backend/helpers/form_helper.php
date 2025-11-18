<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!function_exists('set_flash')) {
    function set_flash($key, $message, $type = 'success') {
        $_SESSION['flash'][$key] = [
            'message' => $message,
            'type' => $type
        ];
    }
}

if (!function_exists('get_flash')) {
    function get_flash($key) {
        if (isset($_SESSION['flash'][$key])) {
            $data = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]); // hapus biar tampil sekali
            return $data;
        }
        return null;
    }
}