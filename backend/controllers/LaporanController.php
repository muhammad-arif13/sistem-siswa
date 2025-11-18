<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Guru.php';

class LaporanController extends Controller
{
  public function guruCsv()
  {
    $Guru = new Guru();
    $rows = $Guru->getAll();

    $filename = 'data_guru_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');
    // header kolom
    fputcsv($output, ['No','NIP','Nama Guru','Jabatan','Email','No. Telp']);
    $no=1;
    foreach ($rows as $r) {
      fputcsv($output, [
        $no++,
        $r['nip'],
        $r['nama_guru'],
        $r['jabatan'],
        $r['email'],
        $r['no_telp'],
      ]);
    }
    fclose($output);
    exit;
  }

  public function guruPdf()
  {
    // Jika belum install dompdf → fallback ke tampilan HTML yang bisa di-print
    if (!class_exists('Dompdf\Dompdf')) {
      // Render view HTML sederhana lalu user tekan Ctrl+P → Save as PDF
      $Guru = new Guru();
      $data['guru'] = $Guru->getAll();
      // pakai mini view khusus cetak
      require __DIR__ . '/../views/laporan/guru_pdf_fallback.php';
      return;
    }

    // Jika sudah install Dompdf via composer
    require_once __DIR__ . '/../../vendor/autoload.php';
    $Guru = new Guru();
    $rows = $Guru->getAll();

    ob_start();
    ?>
<html>

<head>
    <style>
    body {
        font-family: DejaVu Sans, Arial, sans-serif;
        font-size: 12px;
    }

    h2 {
        text-align: center;
        margin-bottom: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #333;
        padding: 6px;
    }

    th {
        background: #efefef;
    }
    </style>
</head>

<body>
    <h2>Laporan Data Guru</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Guru</th>
                <th>Jabatan</th>
                <th>Email</th>
                <th>No. Telp</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($rows as $r): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['nip']) ?></td>
                <td><?= htmlspecialchars($r['nama_guru']) ?></td>
                <td><?= htmlspecialchars($r['jabatan']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['no_telp']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>
<?php
    $html = ob_get_clean();

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream('data_guru_' . date('Ymd_His') . '.pdf', ['Attachment' => true]);
    exit;
  }
}