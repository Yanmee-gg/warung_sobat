<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
// Handle add
if(isset($_POST['action']) && $_POST['action']=='add'){
  $nama=$_POST['nama']; $email=$_POST['email']; $hp=$_POST['no_hp']; $alamat=$_POST['alamat'];
  $stmt = $conn->prepare('INSERT INTO pelanggan (nama_pelanggan,email,no_hp,alamat) VALUES (?,?,?,?)');
  $stmt->bind_param('ssss',$nama,$email,$hp,$alamat); $stmt->execute();
  header('Location: pelanggan.php'); exit;
}
if(isset($_GET['delete'])){
  $id=(int)$_GET['delete'];
  $conn->query('DELETE FROM pelanggan WHERE id_pelanggan='.$id);
  header('Location: pelanggan.php'); exit;
}
$rows = $conn->query('SELECT * FROM pelanggan')->fetch_all(MYSQLI_ASSOC);
?>
<div class="card p-3">
  <h3>Pelanggan</h3>
  <table class="table table-hover">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>No HP</th><th>Aksi</th></thead>
    <tbody>
    <?php foreach($rows as $r): ?>
    <tr>
      <td><?php echo $r['id_pelanggan'];?></td>
      <td><?php echo htmlspecialchars($r['nama_pelanggan']);?></td>
      <td><?php echo htmlspecialchars($r['email']);?></td>
      <td><?php echo htmlspecialchars($r['no_hp']);?></td>
      <td>
        <a class="btn btn-sm btn-edit" href="pelanggan_edit.php?id=<?php echo $r['id_pelanggan'];?>">Edit</a>
        <a class="btn btn-sm btn-delete" href="?delete=<?php echo $r['id_pelanggan'];?>" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach;?>
    </tbody>
  </table>
</div>
<div class="card p-3 mt-3">
  <h5>Tambah Pelanggan</h5>
  <form method="post">
  <input type="hidden" name="action" value="add">
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">No HP</label><input name="no_hp" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
  <button class="btn btn-add">Tambah</button>
  </form>
</div>
<?php require __DIR__.'/_footer.php'; ?>