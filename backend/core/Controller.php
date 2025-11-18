<?php
class Controller {

    // Fungsi untuk memanggil model
    public function model($model) {
        $file = __DIR__ . '/../models/' . $model . '.php';
        if (file_exists($file)) {
            require_once $file;
            return new $model;
        } else {
            die("❌ Model '$model' tidak ditemukan di $file");
        }
    }

    // Fungsi untuk memanggil view
    public function view($view, $data = []) {
        extract($data);
        $file = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($file)) {
            require $file;
        } else {
            die("❌ View '$view' tidak ditemukan di $file");
        }
    }
}