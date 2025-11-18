<?php
require_once __DIR__ . '/../core/Model.php';

class Guru extends Model {

  public function getAll() {
    $query = "SELECT * FROM guru ORDER BY id_guru DESC";
    $result = mysqli_query($this->db, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
  }

  public function getById($id) {
    $id = intval($id);
    $result = mysqli_query($this->db, "SELECT * FROM guru WHERE id_guru = $id");
    return mysqli_fetch_assoc($result);
  }

  public function insert($data) {
    $nip = mysqli_real_escape_string($this->db, $data['nip']);
    $nama = mysqli_real_escape_string($this->db, $data['nama_guru']);
    $jabatan = mysqli_real_escape_string($this->db, $data['jabatan']);
    $email = mysqli_real_escape_string($this->db, $data['email']);
    $no = mysqli_real_escape_string($this->db, $data['no_telp']);
    $alamat = mysqli_real_escape_string($this->db, $data['alamat'] ?? '');

    $q = "INSERT INTO guru (nip, nama_guru, jabatan, email, no_telp, alamat)
          VALUES ('$nip', '$nama', '$jabatan', '$email', '$no', '$alamat')";
    return mysqli_query($this->db, $q);
  }

  public function update($id, $data) {
    $id = intval($id);
    $nip = mysqli_real_escape_string($this->db, $data['nip']);
    $nama = mysqli_real_escape_string($this->db, $data['nama_guru']);
    $jabatan = mysqli_real_escape_string($this->db, $data['jabatan']);
    $email = mysqli_real_escape_string($this->db, $data['email']);
    $no = mysqli_real_escape_string($this->db, $data['no_telp']);
    $alamat = mysqli_real_escape_string($this->db, $data['alamat'] ?? '');

    $q = "UPDATE guru SET 
            nip='$nip', 
            nama_guru='$nama', 
            jabatan='$jabatan',
            email='$email', 
            no_telp='$no', 
            alamat='$alamat' 
          WHERE id_guru=$id";
    return mysqli_query($this->db, $q);
  }

  public function delete($id) {
    $id = intval($id);
    return mysqli_query($this->db, "DELETE FROM guru WHERE id_guru = $id");
  }
}