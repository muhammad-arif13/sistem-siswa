<?php
session_start();

require_once __DIR__ . '/backend/config/app.php';
require_once __DIR__ . '/backend/config/database.php';

// ✅ Load core MVC
require_once __DIR__ . '/backend/core/Controller.php';
require_once __DIR__ . '/backend/core/Model.php';
require_once __DIR__ . '/backend/core/View.php';

global $koneksi;

// ✅ Load semua helper
foreach (glob(__DIR__ . '/backend/helpers/*.php') as $helper) {
    require_once $helper;
}

date_default_timezone_set('Asia/Jakarta');

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/sistem-siswa/');
}