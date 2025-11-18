<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container mt-4" style="max-width:600px;">
    <h3>Edit Data Guru</h3>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($guru['nip']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text" name="nama_guru" class="form-control" value="<?= htmlspecialchars($guru['nama_guru']) ?>"
                required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($guru['jabatan']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($guru['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($guru['no_telp']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($guru['alamat']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('backend/guru') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>