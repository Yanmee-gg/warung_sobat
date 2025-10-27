<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
// add transaction
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['save_trans'])){
  $id_pelanggan = (int)$_POST['id_pelanggan'];
  $tanggal = $_POST['tanggal'];
  $conn->begin_transaction();
  $stmt = $conn->prepare('INSERT INTO transaksi (tanggal_transaksi,id_pelanggan,total_harga) VALUES (?,?,0)');
  $stmt->bind_param('si',$tanggal,$id_pelanggan); $stmt->execute();
  $id_trans = $conn->insert_id;
  $total = 0;
  foreach($_POST['produk_id'] as $i => $pid){
    $pid = (int)$pid;
    $jumlah = (int)$_POST['jumlah'][$i];
    $price = $conn->query('SELECT harga FROM produk WHERE id_produk='.$pid)->fetch_assoc()['harga'];
    $sub = $price * $jumlah;
    $stmt = $conn->prepare('INSERT INTO detail_transaksi (id_transaksi,id_produk,jumlah,subtotal) VALUES (?,?,?,?)');
    $stmt->bind_param('iiid',$id_trans,$pid,$jumlah,$sub); $stmt->execute();
    $conn->query('UPDATE produk SET stok=stok-'. $jumlah .' WHERE id_produk='.$pid);
    $total += $sub;
  }
  $conn->query('UPDATE transaksi SET total_harga='.$total.' WHERE id_transaksi='.$id_trans);
  $conn->commit();
  header('Location: transaksi.php'); exit;
}
$trans = $conn->query('SELECT t.*, p.nama_pelanggan FROM transaksi t LEFT JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan ORDER BY t.tanggal_transaksi DESC')->fetch_all(MYSQLI_ASSOC);
$pel = $conn->query('SELECT * FROM pelanggan')->fetch_all(MYSQLI_ASSOC);
$prod = $conn->query('SELECT * FROM produk')->fetch_all(MYSQLI_ASSOC);
?>
<div class="card p-3">
  <h3>Transaksi</h3>
  <form method="post">
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d');?>"></div>
      <div class="col-md-8 mb-3"><label class="form-label">Pelanggan</label>
        <select name="id_pelanggan" class="form-select">
        <?php foreach($pel as $p) echo '<option value="'.$p['id_pelanggan'].'">'.htmlspecialchars($p['nama_pelanggan']).'</option>'; ?>
        </select>
      </div>
    </div>
    <div id="items">
      <div class="item row mb-2 align-items-end">
        <div class="col-md-7">
          <label class="form-label">Produk</label>
          <select name="produk_id[]" class="form-select">
            <?php foreach($prod as $p) echo '<option value="'.$p['id_produk'].'">'.htmlspecialchars($p['nama_produk']).' (Rp '.$p['harga'].')</option>'; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Jumlah</label>
          <input name="jumlah[]" type="number" class="form-control" value="1" min="1">
        </div>
        <div class="col-md-2"><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.item').remove()">Hapus</button></div>
      </div>
    </div>
    <button type="button" class="btn btn-sm btn-add" onclick="addItem()">Tambah Item</button>
    <button name="save_trans" class="btn btn-primary">Simpan Transaksi</button>
  </form>
</div>
<div class="card p-3 mt-3">
  <h5>Riwayat Transaksi</h5>
  <table class="table table-hover">
    <thead><tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($trans as $t): ?>
    <tr>
      <td><?php echo $t['id_transaksi'];?></td>
      <td><?php echo $t['tanggal_transaksi'];?></td>
      <td><?php echo htmlspecialchars($t['nama_pelanggan']);?></td>
      <td><?php echo $t['total_harga'];?></td>
      <td><a class="btn btn-sm btn-primary" href="transaksi_view.php?id=<?php echo $t['id_transaksi'];?>">View</a></td>
    </tr>
    <?php endforeach;?>
    </tbody>
  </table>
</div>
<script>
function addItem(){
  var node = document.querySelector('.item').cloneNode(true);
  document.getElementById('items').appendChild(node);
}
</script>
<?php require __DIR__.'/_footer.php'; ?>