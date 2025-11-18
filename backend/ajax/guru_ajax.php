<?php
// Matikan semua output sebelumnya
while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan tidak ada karakter BOM
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

// ✅ Path sesuai posisi file sekarang
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../models/Guru.php';

$Guru = new Guru();
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'insert':
            $nip      = trim($_POST['nip'] ?? '');
            $nama     = trim($_POST['nama_guru'] ?? '');
            $jabatan  = trim($_POST['jabatan'] ?? 'Guru Mapel');
            $email    = trim($_POST['email'] ?? '');
            $no_telp  = trim($_POST['no_telp'] ?? '');
            $alamat   = trim($_POST['alamat'] ?? '');

            if (empty($nip) || empty($nama)) {
                throw new Exception("NIP dan Nama wajib diisi!");
            }

            $Guru->insert([
                'nip' => $nip,
                'nama_guru' => $nama,
                'jabatan' => $jabatan,
                'email' => $email,
                'no_telp' => $no_telp,
                'alamat' => $alamat
            ]);

            echo json_encode(['status' => 'success', 'message' => '✅ Data guru berhasil ditambahkan!']);
            break;

        case 'update':
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception("ID guru tidak valid!");
            $Guru->update($id, $_POST);
            echo json_encode(['status' => 'success', 'message' => '✏️ Data guru berhasil diperbarui!']);
            break;

        case 'delete':
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception("ID guru tidak valid!");
            $Guru->delete($id);
            echo json_encode(['status' => 'success', 'message' => '🗑️ Data guru berhasil dihapus!']);
            break;

        case 'get':
            $id = intval($_POST['id'] ?? 0);
            $data = $Guru->getById($id);
            if (!$data) throw new Exception("Data guru tidak ditemukan!");
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid.']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit;