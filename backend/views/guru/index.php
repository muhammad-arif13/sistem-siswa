<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Asumsikan BASE_URL_BACKEND sudah didefinisikan di config/app.php
const BASE_URL_BACKEND = "<?= base_url('backend'); ?>";
const BASE_URL = "<?= base_url(); ?>"; // Base URL untuk frontend/assets
</script>

<div class="container py-5">
    <div class="card-modern">
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="title"><i class="bi bi-person-lines-fill"></i> Data Guru</h3>

            <div class="d-flex align-items-center gap-3">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari guru..." />

                <button id="themeToggle">🌙</button>

                <button class="btn-add" id="btnTambah">
                    <i class="bi bi-plus-circle"></i> Tambah
                </button>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        ⬇️ Export
                    </button>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('backend/export/guru/csv'); ?>">Export CSV</a>
                        </li>
                        <li><a class="dropdown-item" href="<?= base_url('backend/export/guru/pdf'); ?>"
                                target="_blank">Export PDF</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table text-center align-middle" id="mainTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelGuru">
                    <?php if (!empty($guru)): $no = 1; foreach($guru as $g): ?>
                    <tr data-id="<?= $g['id_guru'] ?>">
                        <td class="row-num"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($g['nip']) ?></td>
                        <td><?= htmlspecialchars($g['nama_guru']) ?></td>
                        <td><?= htmlspecialchars($g['jabatan']) ?></td>
                        <td><?= htmlspecialchars($g['email']) ?></td>
                        <td><?= htmlspecialchars($g['no_telp']) ?></td>

                        <td>
                            <button class="btn btn-sm btn-outline-primary btnEdit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger btnHapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <nav>
            <ul class="pagination justify-content-center" id="pagination"></ul>
        </nav>
    </div>
</div>

<div class="modal fade" id="modalGuru" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="id_guru">

                <div class="mb-3">
                    <label>NIP</label>
                    <input type="text" id="nip" class="form-control" />
                </div>

                <div class="mb-3">
                    <label>Nama Guru</label>
                    <input type="text" id="nama_guru" class="form-control" />
                </div>

                <div class="mb-3">
                    <label>Jabatan</label>
                    <input type="text" id="jabatan" class="form-control" />
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" id="email" class="form-control" />
                </div>

                <div class="mb-3">
                    <label>No. Telp</label>
                    <input type="text" id="no_telp" class="form-control" />
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea id="alamat" class="form-control"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-success" id="btnSimpanGuru">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    // --- INISIASI BOOTSTRAP MODAL (Perbaikan ReferenceError) ---
    // Karena Bootstrap JS dimuat di footer, kita inisiasi di sini
    const modalElement = document.getElementById("modalGuru");
    const modal = new bootstrap.Modal(modalElement);
    // --------------------------------------------------------

    const btnTambah = document.getElementById("btnTambah");
    const btnSimpanGuru = document.getElementById("btnSimpanGuru");
    const tbody = document.getElementById("tabelGuru");
    const rowsPerPage = 5;
    let currentPage = 1;
    let allRows = [...tbody.querySelectorAll("tr")]; // Data mentah awal

    /* ----------------------------------------------------
        HELPER FUNCTIONS
    ---------------------------------------------------- */

    // 🍞 TOAST (SweetAlert2)
    const toast = (icon, msg) => Swal.fire({
        toast: true,
        icon,
        title: msg,
        position: "top-end",
        showConfirmButton: false,
        timer: 1800
    });

    // 🔨 MEMBUAT BARIS BARU (Untuk Insert/Update dinamis)
    function createRow(guru, index) {
        return `
            <tr data-id="${guru.id_guru}">
                <td class="row-num">${index}</td>
                <td>${guru.nip}</td>
                <td>${guru.nama_guru}</td>
                <td>${guru.jabatan}</td>
                <td>${guru.email}</td>
                <td>${guru.no_telp}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary btnEdit"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-outline-danger btnHapus"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `;
    }

    // 🔁 RE-BIND EVENT LISTENERS (Dipanggil setelah Tambah/Hapus)
    function bindEvents() {
        document.querySelectorAll(".btnEdit").forEach(btn => btn.removeEventListener('click', handleEdit));
        document.querySelectorAll(".btnHapus").forEach(btn => btn.removeEventListener('click', handleDelete));

        document.querySelectorAll(".btnEdit").forEach(btn => btn.addEventListener('click', handleEdit));
        document.querySelectorAll(".btnHapus").forEach(btn => btn.addEventListener('click', handleDelete));
    }


    /* ----------------------------------------------------
        CRUD AJAX HANDLERS
    ---------------------------------------------------- */

    // ➕ TAMBAH GURU (Tampilkan Modal)
    btnTambah.addEventListener("click", () => {
        document.querySelector(".modal-title").textContent = "Tambah Guru";
        document.getElementById("id_guru").value = ""; // Reset ID
        document.querySelectorAll("#modalGuru input, #modalGuru textarea")
            .forEach(i => i.value = "");
        document.getElementById("jabatan").value = "Guru Mapel";
        modal.show();
    });

    // 💾 SIMPAN (INSERT / UPDATE)
    btnSimpanGuru.addEventListener("click", () => {
        const id = document.getElementById("id_guru").value;

        const data = {
            action: id ? "update" : "insert",
            id,
            nip: document.getElementById("nip").value,
            nama_guru: document.getElementById("nama_guru").value,
            jabatan: document.getElementById("jabatan").value,
            email: document.getElementById("email").value,
            no_telp: document.getElementById("no_telp").value,
            alamat: document.getElementById("alamat").value
        };

        fetch(BASE_URL_BACKEND + "/ajax/guru_ajax.php", {
                method: "POST",
                body: new URLSearchParams(data),
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                }
            })
            .then(r => r.json())
            .then(json => {
                toast(json.status, json.message);
                if (json.status === "success") {
                    modal.hide(); // Tutup modal

                    // --- PEMBARUAN TABEL DINAMIS ---
                    if (data.action === "insert") {
                        // Tambahkan baris baru ke DOM
                        const newRowHtml = createRow(json.data, allRows.length + 1);
                        tbody.insertAdjacentHTML('beforeend', newRowHtml);

                        // Update allRows dan Pagination
                        allRows.push(tbody.lastElementChild);
                        showPage(Math.ceil(allRows.length /
                            rowsPerPage)); // Pindah ke halaman terakhir
                    } else {
                        // Update baris yang sudah ada
                        const row = document.querySelector(`tr[data-id="${id}"]`);
                        if (row) {
                            row.innerHTML = createRow(json.data, row.querySelector('.row-num')
                                .textContent).match(/<td>.*<\/td>/s).join('');
                        }
                    }
                    bindEvents(); // Re-bind event handler
                }
            });
    });

    // ✏️ EDIT GURU (Ambil Data)
    function handleEdit(event) {
        const id = event.currentTarget.closest("tr").dataset.id;
        document.querySelector(".modal-title").textContent = "Edit Guru";

        fetch(BASE_URL_BACKEND + "/ajax/guru_ajax.php", {
                method: "POST",
                body: new URLSearchParams({
                    action: "get",
                    id
                }),
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                }
            })
            .then(r => r.json())
            .then(json => {
                if (json.status !== "success") {
                    toast("error", json.message);
                    return;
                }

                const d = json.data;
                document.getElementById("id_guru").value = d.id_guru;
                document.getElementById("nip").value = d.nip;
                document.getElementById("nama_guru").value = d.nama_guru;
                document.getElementById("jabatan").value = d.jabatan;
                document.getElementById("email").value = d.email;
                document.getElementById("no_telp").value = d.no_telp;
                document.getElementById("alamat").value = d.alamat;

                modal.show();
            });
    }

    // 🗑️ HAPUS GURU
    function handleDelete(event) {
        const rowElement = event.currentTarget.closest("tr");
        const id = rowElement.dataset.id;
        const nama = rowElement.children[2].textContent; // Ambil Nama Guru

        Swal.fire({
            title: `Hapus ${nama}?`,
            text: "Data tidak dapat dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus",
            cancelButtonText: "Batal"
        }).then(result => {
            if (result.isConfirmed) {

                fetch(BASE_URL_BACKEND + "/ajax/guru_ajax.php", {
                        method: "POST",
                        body: new URLSearchParams({
                            action: "delete",
                            id
                        }),
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        }
                    })
                    .then(r => r.json())
                    .then(json => {
                        toast(json.status, json.message);
                        if (json.status === "success") {
                            // --- PEMBARUAN TABEL DINAMIS ---
                            rowElement.remove(); // Hapus baris dari DOM
                            allRows = allRows.filter(r => r !== rowElement); // Hapus dari array

                            // Perbarui nomor urut
                            tbody.querySelectorAll("tr").forEach((row, index) => {
                                row.querySelector('.row-num').textContent = index + 1;
                            });

                            showPage(currentPage); // Refresh pagination
                        }
                    });

            }
        });
    }

    /* ----------------------------------------------------
        PAGINATION & SEARCH (Disesuaikan untuk Data Dinamis)
    ---------------------------------------------------- */

    // Panggil fungsi bindEvents() dan showPage() saat awal
    bindEvents();
    showPage(currentPage);


    // ... (Logika Dark Mode, Search, dan Pagination sisanya tetap sama, 
    // pastikan fungsi pagination menggunakan array 'allRows' yang telah diperbarui)

    // Note: Fungsi showPage harus dimodifikasi untuk bekerja dengan 'allRows'
    // yang sudah difilter dan tidak terpengaruh oleh display:none dari search.

});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>