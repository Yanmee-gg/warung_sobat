<?php
require_once __DIR__.'/_header.php';
require __DIR__.'/../vendor/autoload.php';
require_once __DIR__ . '/../app/config.php';
$conn = get_db();
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$res = $conn->query("SELECT t.id_transaksi,t.tanggal_transaksi,p.nama_pelanggan,pr.nama_produk,d.jumlah,d.subtotal,t.total_harga
FROM transaksi t
JOIN detail_transaksi d ON t.id_transaksi=d.id_transaksi
LEFT JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan
LEFT JOIN produk pr ON d.id_produk=pr.id_produk
WHERE t.tanggal_transaksi BETWEEN '$from' AND '$to'");
$rows = $res->fetch_all(MYSQLI_ASSOC);
$pdf = new \TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->AddPage();
$html = '<h2>Laporan Transaksi '.htmlspecialchars($from).' s/d '.htmlspecialchars($to).'</h2>';
$html .= '<table border="1" cellpadding="4"><tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>';
foreach($rows as $r){
  $html .= '<tr><td>'.$r['id_transaksi'].'</td><td>'.$r['tanggal_transaksi'].'</td><td>'.htmlspecialchars($r['nama_pelanggan']).'</td><td>'.htmlspecialchars($r['nama_produk']).'</td><td>'.$r['jumlah'].'</td><td>'.$r['subtotal'].'</td></tr>';
}
$html .= '</table>';
$pdf->writeHTML($html);
$pdf->Output('laporan_transaksi.pdf','D');
exit;
