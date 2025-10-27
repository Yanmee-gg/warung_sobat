<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
$id = (int)($_GET['id'] ?? 0);
$t = $conn->query('SELECT t.*, p.nama_pelanggan FROM transaksi t LEFT JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan WHERE t.id_transaksi='.$id)->fetch_assoc();
$det = $conn->query('SELECT d.*, pr.nama_produk FROM detail_transaksi d JOIN produk pr ON d.id_produk=pr.id_produk WHERE d.id_transaksi='.$id)->fetch_all(MYSQLI_ASSOC);
?>
<div class="card p-3">
  <h3>Transaksi #<?php echo $t['id_transaksi'];?></h3>
  <p>Tanggal: <?php echo $t['tanggal_transaksi'];?></p>
  <p>Pelanggan: <?php echo htmlspecialchars($t['nama_pelanggan']);?></p>
  <table class="table">
    <thead><tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php foreach($det as $d) echo '<tr><td>'.htmlspecialchars($d['nama_produk']).'</td><td>'.$d['jumlah'].'</td><td>'.$d['subtotal'].'</td></tr>'; ?>
    </tbody>
  </table>
  <p><strong>Total: </strong><?php echo $t['total_harga'];?></p>
</div>
<?php require __DIR__.'/_footer.php'; ?>