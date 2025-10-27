<?php
require_once __DIR__.'/_header.php';
require __DIR__.'/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
$conn = get_db();
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1','ID');
$sheet->setCellValue('B1','Tanggal');
$sheet->setCellValue('C1','Pelanggan');
$sheet->setCellValue('D1','Produk');
$sheet->setCellValue('E1','Jumlah');
$sheet->setCellValue('F1','Subtotal');
$res = $conn->query("SELECT t.id_transaksi,t.tanggal_transaksi,p.nama_pelanggan,pr.nama_produk,d.jumlah,d.subtotal
FROM transaksi t
JOIN detail_transaksi d ON t.id_transaksi=d.id_transaksi
LEFT JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan
LEFT JOIN produk pr ON d.id_produk=pr.id_produk
WHERE t.tanggal_transaksi BETWEEN '$from' AND '$to'");
$row = 2;
while($r=$res->fetch_assoc()){
  $sheet->setCellValue('A'.$row,$r['id_transaksi']);
  $sheet->setCellValue('B'.$row,$r['tanggal_transaksi']);
  $sheet->setCellValue('C'.$row,$r['nama_pelanggan']);
  $sheet->setCellValue('D'.$row,$r['nama_produk']);
  $sheet->setCellValue('E'.$row,$r['jumlah']);
  $sheet->setCellValue('F'.$row,$r['subtotal']);
  $row++;
}
$writer = new Xlsx($spreadsheet);
$filename = 'transaksi_'.$from.'_to_'.$to.'.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$filename.'"');
$writer->save('php://output');
exit;
