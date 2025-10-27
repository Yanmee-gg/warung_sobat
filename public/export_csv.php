<?php
require_once __DIR__.'/_header.php';
$conn = get_db();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="transaksi_'.$from.'_to_'.$to.'.csv"');

$out = fopen('php://output','w');
fputcsv($out, ['ID','Tanggal','Pelanggan','Produk','Jumlah','Subtotal','TotalTransaksi']);

$res = $conn->query("SELECT t.id_transaksi,t.tanggal_transaksi,p.nama_pelanggan,pr.nama_produk,d.jumlah,d.subtotal,t.total_harga
FROM transaksi t
JOIN detail_transaksi d ON t.id_transaksi=d.id_transaksi
LEFT JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan
LEFT JOIN produk pr ON d.id_produk=pr.id_produk
WHERE t.tanggal_transaksi BETWEEN '$from' AND '$to'");
while($r=$res->fetch_assoc()){
  fputcsv($out, [$r['id_transaksi'],$r['tanggal_transaksi'],$r['nama_pelanggan'],$r['nama_produk'],$r['jumlah'],$r['subtotal'],$r['total_harga']]);
}
fclose($out);
