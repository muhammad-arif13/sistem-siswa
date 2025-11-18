<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container mt-4" style="max-width:700px;">
    <a href="<?= base_url('backend/guru') ?>" class="btn btn-secondary mb-3">&larr; Kembali</a>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Detail Guru</h4>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th style="width: 30%;">NIP</th>
                    <td><?= htmlspecialchars($guru['nip']) ?></td>
                </tr>
                <tr>
                    <th>Nama Guru</th>
                    <td><?= htmlspecialchars($guru['nama_guru']) ?></td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td><?= htmlspecialchars($guru['jabatan']) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($guru['email']) ?></td>
                </tr>
                <tr>
                    <th>No. Telepon</th>
                    <td><?= htmlspecialchars($guru['no_telp']) ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= nl2br(htmlspecialchars($guru['alamat'])) ?></td>
                </tr>
                <tr>
                    <th>Dibuat Pada</th>
                    <td><?= htmlspecialchars($guru['created_at']) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>