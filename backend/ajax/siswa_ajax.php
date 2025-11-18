<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Siswa.php';

$Siswa = new Siswa();
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'insert':
            $Siswa->insert($_POST);
            echo json_encode(['status' => 'success', 'message' => 'Siswa berhasil ditambahkan!']);
            break;

        case 'update':
            $id = intval($_POST['id']);
            $Siswa->update($id, $_POST);
            echo json_encode(['status' => 'success', 'message' => 'Data siswa diperbarui!']);
            break;

        case 'delete':
            $id = intval($_POST['id']);
            $Siswa->delete($id);
            echo json_encode(['status' => 'success', 'message' => 'Data siswa dihapus!']);
            break;

        case 'get':
            $id = intval($_POST['id']);
            $data = $Siswa->getById($id);
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenal!']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit;