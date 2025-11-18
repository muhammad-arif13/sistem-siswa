<?php
require_once __DIR__ . '/../core/Model.php';

class Siswa extends Model
{
    protected $table = 'siswa';

    // Ambil semua data siswa
    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table}";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil data berdasarkan ID
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_siswa = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Tambah data siswa baru
    public function insert($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} 
            (nis, nama_siswa, kelas, email, no_telp, alamat)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssss",
            $data['nis'],
            $data['nama_siswa'],
            $data['kelas'],
            $data['email'],
            $data['no_telp'],
            $data['alamat']
        );
        $stmt->execute();
        $stmt->close();
    }

    // Update data siswa
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET nis = ?, nama_siswa = ?, kelas = ?, email = ?, no_telp = ?, alamat = ?
            WHERE id_siswa = ?
        ");
        $stmt->bind_param(
            "ssssssi",
            $data['nis'],
            $data['nama_siswa'],
            $data['kelas'],
            $data['email'],
            $data['no_telp'],
            $data['alamat'],
            $id
        );
        $stmt->execute();
        $stmt->close();
    }

    // Hapus data siswa
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id_siswa = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}