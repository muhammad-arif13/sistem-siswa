</div> <!-- penutup sidebar container -->

<footer class="text-center py-3 bg-dark text-white mt-5">
    <small>&copy; <?= date('Y') ?> Sistem Informasi Siswa</small>
</footer>

<!-- Bootstrap Bundle JS (satu paket dgn Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>

<!-- Cek Bootstrap Loaded -->
<script>
if (typeof bootstrap === 'undefined') {
    console.error(
        "❌ Bootstrap JS belum terload! Coba cek koneksi CDN atau pastikan file script di bawah HTML terakhir.");
} else {
    console.log("✅ Bootstrap JS loaded:", typeof bootstrap !== 'undefined');
}
</script>

<!-- Custom Script Global -->
<script>
const base_url = "<?= BASE_URL ?>";
</script>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Theme Toggle Global -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("themeToggle");

    // Kalau halaman tidak punya tombol, jangan error
    if (!toggle) return;

    // Load theme
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
        toggle.textContent = "☀️";
    }

    // Ganti theme
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark");
        const dark = document.body.classList.contains("dark");
        toggle.textContent = dark ? "☀️" : "🌙";
        localStorage.setItem("theme", dark ? "dark" : "light");
    });
});
</script>

</body>

</html>