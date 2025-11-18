<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- =========================
     Apple-like Siswa Page
     file: backend/views/siswa/index.php
     ========================= -->



<div class="main-wrapper">
    <div class="container-page">
        <div class="card">
            <div class="header-row">
                <div class="page-title"><i class="bi bi-people-fill"></i> Data Siswa</div>

                <div class="controls">
                    <input id="searchInput" class="input-search" placeholder="Cari nama / NIS / kelas...">
                    <button id="themeToggle" class="btn-circle" title="Toggle theme">🌙</button>
                    <button id="btnTambah" class="btn-add"><i class="bi bi-plus-lg"></i>&nbsp; Tambah</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="table" aria-describedby="tabelSiswa">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelSiswa">
                        <?php if (!empty($siswa)): $no = 1; foreach ($siswa as $s): ?>
                        <tr class="row-ghost" data-id="<?= $s['id_siswa'] ?>">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($s['nis']) ?></td>
                            <td style="text-align:left;padding-left:14px;"><?= htmlspecialchars($s['nama_siswa']) ?>
                            </td>
                            <td><?= htmlspecialchars($s['kelas']) ?></td>
                            <td style="text-align:left;padding-left:14px;"><?= htmlspecialchars($s['email']) ?></td>
                            <td><?= htmlspecialchars($s['no_telp']) ?></td>
                            <td>
                                <button class="action-btn btnEdit" title="Edit"><i
                                        class="bi bi-pencil icon-sm"></i></button>
                                <button class="action-btn btnHapus" title="Hapus"><i
                                        class="bi bi-trash icon-sm"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7">Belum ada data siswa.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination" id="pagination"></div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="id_siswa">
                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input id="nis" class="form-control" placeholder="Masukkan NIS">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input id="nama_siswa" class="form-control" placeholder="Nama lengkap">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input id="kelas" class="form-control" placeholder="Contoh: X IPA 1">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input id="email" type="email" class="form-control" placeholder="email@example.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telp</label>
                    <input id="no_telp" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea id="alamat" class="form-control" rows="3" placeholder="Alamat lengkap"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button id="btnSimpan" class="btn btn-success">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const base_url = "http://localhost/sistem-siswa";
    const themeToggle = document.getElementById('themeToggle');
    const btnTambah = document.getElementById('btnTambah');
    const modalEl = document.getElementById('modalSiswa');
    const modal = new bootstrap.Modal(modalEl);
    const btnSimpan = document.getElementById('btnSimpan');
    const searchInput = document.getElementById('searchInput');
    const rows = Array.from(document.querySelectorAll('#tabelSiswa tr'));
    const paginationWrap = document.getElementById('pagination');

    // Pagination settings (client-side)
    let currentPage = 1;
    const rowsPerPage = 6;

    function showPage(page = 1) {
        currentPage = page;
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        rows.forEach((r, i) => r.style.display = (i >= start && i < end) ? '' : 'none');
        renderPagination();
    }

    function renderPagination() {
        const total = Math.ceil(rows.length / rowsPerPage);
        paginationWrap.innerHTML = '';
        for (let i = 1; i <= total; i++) {
            const btn = document.createElement('button');
            btn.className = 'page-link' + (i === currentPage ? ' active' : '');
            btn.textContent = i;
            btn.addEventListener('click', e => {
                e.preventDefault();
                showPage(i);
            });
            paginationWrap.appendChild(btn);
        }
    }

    // Dark toggle (persist)
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
        themeToggle.textContent = '☀️';
    }
    themeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        const dark = document.body.classList.contains('dark');
        themeToggle.textContent = dark ? '☀️' : '🌙';
        localStorage.setItem('theme', dark ? 'dark' : 'light');
    });

    // Live search + highlight
    searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        rows.forEach(r => {
            const t = r.textContent.toLowerCase();
            r.style.display = t.includes(q) ? '' : 'none';
        });
        // If searching, hide pagination
        paginationWrap.style.display = q ? 'none' : '';
    });

    // Toast helper
    const toast = (icon, msg) => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon,
            title: msg,
            showConfirmButton: false,
            timer: 2000
        });
    };

    // Add new
    btnTambah.addEventListener('click', () => {
        modalEl.querySelector('.modal-title').textContent = 'Tambah Siswa';
        modalEl.querySelectorAll('input, textarea').forEach(i => i.value = '');
        modal.show();
    });

    // Save (insert/update)
    btnSimpan.addEventListener('click', async () => {
        const id = document.getElementById('id_siswa').value;
        const data = {
            id,
            action: id ? 'update' : 'insert',
            nis: document.getElementById('nis').value,
            nama_siswa: document.getElementById('nama_siswa').value,
            kelas: document.getElementById('kelas').value,
            email: document.getElementById('email').value,
            no_telp: document.getElementById('no_telp').value,
            alamat: document.getElementById('alamat').value
        };

        try {
            const res = await fetch(base_url + '/backend/ajax/siswa_ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(data)
            });
            const json = await res.json();
            toast(json.status === 'success' ? 'success' : 'error', json.message);
            if (json.status === 'success') {
                modal.hide();
                setTimeout(() => location.reload(), 800);
            }
        } catch (err) {
            toast('error', 'Terjadi kesalahan');
        }
    });

    // Edit buttons
    document.querySelectorAll('.btnEdit').forEach(btn => {
        btn.addEventListener('click', async () => {
            const tr = btn.closest('tr');
            const id = tr.dataset.id;
            try {
                const res = await fetch(base_url + '/backend/ajax/siswa_ajax.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        action: 'get',
                        id
                    })
                });
                const json = await res.json();
                if (json.status === 'success') {
                    const d = json.data;
                    document.getElementById('id_siswa').value = d.id_siswa;
                    document.getElementById('nis').value = d.nis || '';
                    document.getElementById('nama_siswa').value = d.nama_siswa || '';
                    document.getElementById('kelas').value = d.kelas || '';
                    document.getElementById('email').value = d.email || '';
                    document.getElementById('no_telp').value = d.no_telp || '';
                    document.getElementById('alamat').value = d.alamat || '';
                    modalEl.querySelector('.modal-title').textContent = 'Edit Siswa';
                    modal.show();
                } else toast('error', json.message || 'Data tidak ditemukan');
            } catch (e) {
                toast('error', 'Gagal mengambil data');
            }
        });
    });

    // Delete buttons
    document.querySelectorAll('.btnHapus').forEach(btn => {
        btn.addEventListener('click', () => {
            const tr = btn.closest('tr');
            const id = tr.dataset.id;
            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data tidak bisa dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus'
            }).then(async (res) => {
                if (res.isConfirmed) {
                    try {
                        const r = await fetch(base_url +
                            '/backend/ajax/siswa_ajax.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded'
                                },
                                body: new URLSearchParams({
                                    action: 'delete',
                                    id
                                })
                            });
                        const json = await r.json();
                        toast(json.status === 'success' ? 'success' : 'error', json
                            .message);
                        if (json.status === 'success') setTimeout(() => location
                            .reload(), 800);
                    } catch (e) {
                        toast('error', 'Gagal hapus');
                    }
                }
            });
        });
    });

    // initial pagination
    showPage(1);
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>