<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
// add
if(isset($_POST['action']) && $_POST['action']=='add'){
  $kode=$_POST['kode']; $nama=$_POST['nama']; $kategori=$_POST['kategori']; $harga=$_POST['harga']; $stok=$_POST['stok'];
  $stmt = $conn->prepare('INSERT INTO produk (kode_produk,nama_produk,kategori,harga,stok) VALUES (?,?,?,?,?)');
  $stmt->bind_param('sssdi',$kode,$nama,$kategori,$harga,$stok); $stmt->execute();
  header('Location: produk.php'); exit;
}
if(isset($_GET['delete'])){
  $id=(int)$_GET['delete'];
  $conn->query('DELETE FROM produk WHERE id_produk='.$id);
  header('Location: produk.php'); exit;
}
$rows = $conn->query('SELECT * FROM produk')->fetch_all(MYSQLI_ASSOC);
?>
<div class="card p-3">
  <h3>Produk</h3>
  <table class="table table-hover">
    <thead><tr><th>ID</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($rows as $r): ?>
    <tr>
      <td><?php echo $r['id_produk'];?></td>
      <td><?php echo htmlspecialchars($r['kode_produk']);?></td>
      <td><?php echo htmlspecialchars($r['nama_produk']);?></td>
      <td><?php echo htmlspecialchars($r['kategori']);?></td>
      <td><?php echo $r['harga'];?></td>
      <td><?php echo $r['stok'];?></td>
      <td>
        <a class="btn btn-sm btn-edit" href="produk_edit.php?id=<?php echo $r['id_produk'];?>">Edit</a>
        <a class="btn btn-sm btn-delete" href="?delete=<?php echo $r['id_produk'];?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach;?>
    </tbody>
  </table>
</div>
<div class="card p-3 mt-3">
  <h5>Tambah Produk</h5>
  <form method="post">
  <input type="hidden" name="action" value="add">
  <div class="mb-3"><label class="form-label">Kode</label><input name="kode" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Kategori</label><input name="kategori" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Harga</label><input name="harga" type="number" step="0.01" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Stok</label><input name="stok" type="number" class="form-control" required></div>
  <button class="btn btn-add">Tambah</button>
  </form>
</div>
<?php require __DIR__.'/_footer.php'; ?>