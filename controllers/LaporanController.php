<?php
require_once BASE_PATH . '/config/database.php';

class LaporanController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {
        if ($_SESSION['role'] !== 'admin') { header("Location: /smk_parkir/dashboard"); exit; }

        $data_laporan = [];
        $tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-d');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
        
        $total_pendapatan = 0;

        // Query Laporan
        $query = "SELECT * FROM transaksi_parkir 
                  WHERE status = 'keluar' 
                  AND DATE(waktu_keluar) BETWEEN :awal AND :akhir 
                  ORDER BY waktu_keluar ASC"; // Ubah jadi ASC agar urut tanggal
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':awal', $tgl_awal);
        $stmt->bindParam(':akhir', $tgl_akhir);
        $stmt->execute();
        $data_laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Hitung Total
        foreach($data_laporan as $row) {
            $total_pendapatan += $row['biaya_akhir'];
        }

        // ==========================================
        // LOGIKA EXPORT EXCEL PROFESIONAL
        // ==========================================
        if (isset($_GET['export']) && $_GET['export'] == 'excel') {
            $filename = "Laporan_Parkir_" . date('d-m-Y', strtotime($tgl_awal)) . "_sd_" . date('d-m-Y', strtotime($tgl_akhir)) . ".xls";
            
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header("Pragma: no-cache");
            header("Expires: 0");

            // Style CSS khusus untuk Excel agar ada border hitam
            echo '
            <html xmlns:x="urn:schemas-microsoft-com:office:excel">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
                <!--[if gte mso 9]>
                <xml>
                    <x:ExcelWorkbook>
                        <x:ExcelWorksheets>
                            <x:ExcelWorksheet>
                                <x:Name>Laporan Parkir</x:Name>
                                <x:WorksheetOptions>
                                    <x:Print>
                                        <x:ValidPrinterInfo/>
                                    </x:Print>
                                </x:WorksheetOptions>
                            </x:ExcelWorksheet>
                        </x:ExcelWorksheets>
                    </x:ExcelWorkbook>
                </xml>
                <![endif]-->
                <style>
                    body { font-family: Arial, sans-serif; }
                    .title { font-size: 16px; font-weight: bold; text-align: center; margin-bottom: 20px; }
                    .subtitle { font-size: 12px; text-align: center; margin-bottom: 10px; }
                    table { border-collapse: collapse; width: 100%; }
                    th { background-color: #eeeeee; border: 1px solid #000000; padding: 5px; text-align: center; }
                    td { border: 1px solid #000000; padding: 5px; }
                    .num { mso-number-format:"\#\,\#\#0"; text-align: right; } /* Format Angka Excel */
                    .text-center { text-align: center; }
                    .total-row { font-weight: bold; background-color: #ffffcc; border: 1px solid #000000; }
                </style>
            </head>
            <body>';

            echo '<div class="title">LAPORAN PENDAPATAN PARKIR<br>SMK MUHAMMADIYAH 1 MUNTILAN</div>';
            echo '<div class="subtitle">Periode: ' . date('d F Y', strtotime($tgl_awal)) . ' s/d ' . date('d F Y', strtotime($tgl_akhir)) . '</div><br>';

            echo '<table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Karcis</th>
                            <th>Plat Nomor</th>
                            <th>Jenis Kendaraan</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Biaya (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>';

            $no = 1;
            foreach($data_laporan as $d) {
                echo "<tr>
                        <td class='text-center'>".$no++."</td>
                        <td>".$d['kode_karcis']."</td>
                        <td class='text-center'>".$d['plat_nomor']."</td>
                        <td class='text-center'>".ucfirst($d['jenis_kendaraan'])."</td>
                        <td class='text-center'>".$d['waktu_masuk']."</td>
                        <td class='text-center'>".$d['waktu_keluar']."</td>
                        <td class='num'>".$d['biaya_akhir']."</td> 
                      </tr>";
            }

            // Baris Total
            echo '<tr class="total-row">
                    <td colspan="6" style="text-align: right; font-weight: bold;">TOTAL PENDAPATAN</td>
                    <td class="num" style="font-weight: bold;">'.$total_pendapatan.'</td>
                  </tr>';
            
            echo '</tbody></table>';
            
            // Tanda Tangan
            echo '<br><br>
                  <table>
                    <tr>
                        <td colspan="5" style="border:none;"></td>
                        <td colspan="2" style="border:none; text-align:center;">
                            Muntilan, '.date('d F Y').'<br>Petugas Parkir,<br><br><br><br>
                            <b><u>'.$_SESSION['nama'].'</u></b>
                        </td>
                    </tr>
                  </table>';

            echo '</body></html>';
            exit; // Stop script agar tidak me-load view web
        }

        require BASE_PATH . '/views/admin/laporan.php';
    }
}
?>