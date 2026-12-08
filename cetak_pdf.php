<?php
require_once 'dompdf/autoload.inc.php';
include 'config\koneksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnable', true);
$options->set('chroot', __DIR__);

$dompdf = new Dompdf($options);

ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Tiket F1</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 11px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle;
        }
        th {
            background-color: #e10600;
            color: #fff;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Tiket Formula 1</h2>
        <p>Dicetak pada : <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Gambar</th>
                <th width="12%">Kode Tiket</th>
                <th width="18%">Nama Penonton</th>
                <th width="18%">Sirkuit</th>
                <th width="13%">Kategori</th>
                <th width="12%">Harga</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM tiket_f1 ORDER BY kode_tiket ASC";
            $result = mysqli_query($koneksi, $query);
            $no = 1;

            while ($row = mysqli_fetch_assoc($result)) {
                $imgPath = __DIR__ . '/uploads/' . $row['gambar'];
                $imgTag = file_exists($imgPath)
                    ? "<img src='uploads/" . htmlspecialchars($row['gambar']) . "' width='80'>"
                    : "-";

                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $imgTag . "</td>";
                echo "<td>" . htmlspecialchars($row['kode_tiket']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_penonton']) . "</td>";
                echo "<td>" . htmlspecialchars($row['sirkuit']) . "</td>";
                echo "<td>" . htmlspecialchars($row['kategori_tiket']) . "</td>";
                echo "<td>Rp " . number_format((int)$row['harga'], 0, ',', '.') . "</td>";
                echo "<td>" . htmlspecialchars($row['status_tiket']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
$html = ob_get_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A3', 'landscape');
$dompdf->render();
$dompdf->stream('Data_Tiket_F1.pdf', ["Attachment" => false]);
?>