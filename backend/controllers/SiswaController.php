<?php
// Pastikan path benar dari folder backend/controllers/
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Siswa.php';

// Import Dompdf namespace
use Dompdf\Dompdf;

class SiswaController extends Controller
{
    private $siswa;

    public function __construct()
    {
        // Pastikan koneksi database sudah jalan dari Model.php
        $this->siswa = new Siswa();
    }

    /**
     * 📋 Tampilkan halaman daftar siswa
     */
    public function index()
    {
        $data['title'] = 'Data Siswa';
        $data['siswa'] = $this->siswa->getAll();
        $this->view('siswa/index', $data);
    }

    /**
     * 📤 Export Data ke CSV
     */
    public function export_csv()
    {
        $data = $this->siswa->getAll();

        // Atur header download
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=data_siswa.csv");

        // Buka stream output
        $output = fopen("php://output", "w");
        fputcsv($output, ["NIS", "Nama Siswa", "Kelas", "Email", "No. Telp", "Alamat"]);

        foreach ($data as $row) {
            fputcsv($output, [
                $row['nis'],
                $row['nama_siswa'],
                $row['kelas'],
                $row['email'],
                $row['no_telp'],
                $row['alamat']
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * 🧾 Export Data ke PDF
     * (Pastikan folder vendor/dompdf sudah ada)
     */
    public function export_pdf()
    {
        // Cek apakah Dompdf sudah tersedia
        $dompdf_path = __DIR__ . '/../../vendor/autoload.php';
        if (!file_exists($dompdf_path)) {
            die("❌ Dompdf belum terinstal. Jalankan: <b>composer require dompdf/dompdf</b>");
        }

        // Load autoload Dompdf
        require_once $dompdf_path;

        // Ambil data siswa dari model
        $data = $this->siswa->getAll();

        // HTML sederhana untuk isi PDF
        $html = "
            <h3 style='text-align:center;'>Data Siswa</h3>
            <table border='1' cellspacing='0' cellpadding='5' width='100%' style='border-collapse: collapse; font-family: Arial; font-size: 12px;'>
                <thead style='background:#0d6efd; color:white; text-align:center;'>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>";

        foreach ($data as $s) {
            $html .= "
                <tr>
                    <td>{$s['nis']}</td>
                    <td>{$s['nama_siswa']}</td>
                    <td>{$s['kelas']}</td>
                    <td>{$s['email']}</td>
                    <td>{$s['no_telp']}</td>
                    <td>{$s['alamat']}</td>
                </tr>";
        }

        $html .= "</tbody></table>";

        // Render PDF
        $dompdf = new Dompdf(); // ✅ ini yang benar (tanpa Dompdf\Dompdf)
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Download otomatis
        $dompdf->stream("data_siswa.pdf", ["Attachment" => true]);
    }
}