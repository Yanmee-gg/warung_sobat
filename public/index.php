<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
$total_pelanggan = $conn->query('SELECT COUNT(*) AS c FROM pelanggan')->fetch_assoc()['c'];
$trans_today = $conn->query("SELECT COUNT(*) AS c FROM transaksi WHERE tanggal_transaksi=CURDATE()")->fetch_assoc()['c'];
$omzet_week = $conn->query("SELECT WEEK(tanggal_transaksi) as wk, SUM(total_harga) as s FROM transaksi GROUP BY WEEK(tanggal_transaksi)")->fetch_all(MYSQLI_ASSOC);
?>
<div class="row">
  <div class="col-md-8">
    <div class="card p-3 mb-3">
      <h4>Dashboard</h4>
      <div class="row">
        <div class="col-sm-4">
          <div class="card p-3">
            <h6>Total Pelanggan</h6>
            <h3><?php echo $total_pelanggan;?></h3>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card p-3">
            <h6>Transaksi Hari Ini</h6>
            <h3><?php echo $trans_today;?></h3>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card p-3">
            <h6>Omzet Mingguan (sample)</h6>
            <ul>
            <?php foreach($omzet_week as $r) echo '<li>Minggu '.$r['wk'].' : '.($r['s']??0).'</li>'; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="card p-3 mb-3">
      <h5>Riwayat Transaksi Terakhir</h5>
      <table class="table table-hover">
        <thead><tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php
        $t = $conn->query('SELECT t.*, p.nama_pelanggan FROM transaksi t LEFT JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan ORDER BY t.tanggal_transaksi DESC LIMIT 10')->fetch_all(MYSQLI_ASSOC);
        foreach($t as $tr){
          echo '<tr><td>'.$tr['id_transaksi'].'</td><td>'.$tr['tanggal_transaksi'].'</td><td>'.htmlspecialchars($tr['nama_pelanggan']).'</td><td>'.$tr['total_harga'].'</td><td><a class="btn btn-sm btn-primary" href="transaksi_view.php?id='.$tr['id_transaksi'].'">View</a></td></tr>';
        }
        ?>
        </tbody>
      </table>
    </div>

  </div>

  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h5>Quick Links</h5>
      <p><a class="btn btn-add btn-sm" href="pelanggan.php">Kelola Pelanggan</a> <a class="btn btn-add btn-sm" href="produk.php">Kelola Produk</a></p>
      <p><a class="btn btn-edit btn-sm" href="transaksi.php">Buat Transaksi</a></p>
    </div>
  </div>
</div>
<?php require __DIR__.'/_footer.php'; ?>