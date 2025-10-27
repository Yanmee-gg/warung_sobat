<?php
require_once __DIR__.'/_header.php';
$conn = get_db();
$id = (int)($_GET['id'] ?? 0);
$row = $conn->query('SELECT * FROM pelanggan WHERE id_pelanggan='.$id)->fetch_assoc();
if(!$row){ header('Location: pelanggan.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
  $nama=$_POST['nama']; $email=$_POST['email']; $hp=$_POST['no_hp']; $alamat=$_POST['alamat'];
  $stmt = $conn->prepare('UPDATE pelanggan SET nama_pelanggan=?,email=?,no_hp=?,alamat=? WHERE id_pelanggan=?');
  $stmt->bind_param('ssssi',$nama,$email,$hp,$alamat,$id); $stmt->execute();
  header('Location: pelanggan.php'); exit;
}
?>
<div class="card p-3">
  <h3>Edit Pelanggan</h3>
  <form method="post">
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" value="<?php echo htmlspecialchars($row['nama_pelanggan']);?>" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input name="email" value="<?php echo htmlspecialchars($row['email']);?>" type="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">No HP</label><input name="no_hp" value="<?php echo htmlspecialchars($row['no_hp']);?>" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control"><?php echo htmlspecialchars($row['alamat']);?></textarea></div>
  <button class="btn btn-edit">Update</button>
  </form>
</div>
<?php require __DIR__.'/_footer.php'; ?>