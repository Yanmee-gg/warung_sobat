<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
$id = (int)($_GET['id'] ?? 0);
$row = $conn->query('SELECT * FROM produk WHERE id_produk='.$id)->fetch_assoc();
if(!$row){ header('Location: produk.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
  $kode=$_POST['kode']; $nama=$_POST['nama']; $kategori=$_POST['kategori']; $harga=$_POST['harga']; $stok=$_POST['stok'];
  $stmt = $conn->prepare('UPDATE produk SET kode_produk=?,nama_produk=?,kategori=?,harga=?,stok=? WHERE id_produk=?');
  $stmt->bind_param('sssdis',$kode,$nama,$kategori,$harga,$stok,$id); $stmt->execute();
  header('Location: produk.php'); exit;
}
?>
<div class="card p-3">
  <h3>Edit Produk</h3>
  <form method="post">
  <div class="mb-3"><label class="form-label">Kode</label><input name="kode" value="<?php echo htmlspecialchars($row['kode_produk']);?>" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" value="<?php echo htmlspecialchars($row['nama_produk']);?>" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Kategori</label><input name="kategori" value="<?php echo htmlspecialchars($row['kategori']);?>" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Harga</label><input name="harga" type="number" step="0.01" value="<?php echo $row['harga'];?>" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Stok</label><input name="stok" type="number" value="<?php echo $row['stok'];?>" class="form-control" required></div>
  <button class="btn btn-edit">Update</button>
  </form>
</div>
<?php require __DIR__.'/_footer.php'; ?>