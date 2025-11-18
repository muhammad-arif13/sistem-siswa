<?php
class GuruController extends Controller {

  public function index() {
    $Guru = $this->model('Guru');
    $data['guru'] = $Guru->getAll();
    $this->view('guru/index', $data);
  }

 public function tambah() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $Guru = $this->model('Guru');
        if ($Guru->insert($_POST)) {
            set_flash('guru', 'Data guru berhasil ditambahkan!');
            redirect('backend/guru');
        } else {
            set_flash('guru', 'Gagal menambah data guru!', 'danger');
            redirect('backend/guru');
        }
    }
    $this->view('guru/tambah');
}

public function edit() {
    $Guru = $this->model('Guru');
    $id = $_GET['id'] ?? 0;
    $data['guru'] = $Guru->getById($id);

    if (!$data['guru']) {
        set_flash('guru', 'Data guru tidak ditemukan!', 'warning');
        redirect('backend/guru');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($Guru->update($id, $_POST)) {
            set_flash('guru', 'Data guru berhasil diperbarui!');
            redirect('backend/guru');
        } else {
            set_flash('guru', 'Gagal memperbarui data guru!', 'danger');
            redirect('backend/guru');
        }
    }

    $this->view('guru/edit', $data);
}

public function hapus() {
    $id = $_GET['id'] ?? 0;
    $Guru = $this->model('Guru');
    $Guru->delete($id);
    set_flash('guru', 'Data guru berhasil dihapus!', 'success');
    redirect('backend/guru');
}

public function detail() {
    $Guru = $this->model('Guru');
    $id = $_GET['id'] ?? 0;
    $data['guru'] = $Guru->getById($id);

    if (!$data['guru']) {
        set_flash('guru', 'Data guru tidak ditemukan!', 'warning');
        redirect('backend/guru');
    }

    $this->view('guru/detail', $data);
}

}