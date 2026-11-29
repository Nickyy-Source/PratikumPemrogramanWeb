<?php
include '../koneksi.php';
require_once '../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$query = mysqli_query($koneksi, 'SELECT categories, description, price FROM tb_categories ORDER BY id ASC');
if (!$query) {
    http_response_code(500);
    exit('Data kategori gagal dimuat.');
}

$html = '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h3 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 7px; }
        th { background: #f2f2f2; text-align: center; }
        .number { text-align: center; }
        .price { text-align: right; white-space: nowrap; }
    </style>
</head>
<body>
    <h3>Data Categories</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 24%;">Categories</th>
                <th>Description</th>
                <th style="width: 18%;">Price</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
while ($category = mysqli_fetch_assoc($query)) {
    $name = htmlspecialchars($category['categories'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8');
    $price = number_format((float) $category['price'], 0, ',', '.');

    $html .= '<tr>
        <td class="number">' . $no . '</td>
        <td>' . $name . '</td>
        <td>' . $description . '</td>
        <td class="price">Rp ' . $price . '</td>
    </tr>';
    $no++;
}

$html .= '</tbody></table>
</body>
</html>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('laporan-kategori.pdf', ['Attachment' => true]);