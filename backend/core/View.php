<?php
class View {
    public static function render($view, $data = []) {
        extract($data);
        $file = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($file)) {
            require $file;
        } else {
            die("❌ File view tidak ditemukan di $file");
        }
    }
}