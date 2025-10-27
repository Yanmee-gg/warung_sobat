<?php
require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/auth.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = $_POST['email']; $pass = $_POST['password'];
    $stmt = get_db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s',$email); $stmt->execute(); $res = $stmt->get_result()->fetch_assoc();
    if($res && password_verify($pass, $res['password'])){
        $_SESSION['user'] = $res;
        header('Location: index.php'); exit;
    } else $err = 'Email atau password salah';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Toko Sukses</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(180deg,#e9f0fb,#f4f7fb);">
<div class="d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="card p-4" style="width:420px; border-radius:12px;">
    <div class="text-center mb-3">
      <img src="assets/logo.png" style="height:60px"><h4 class="mt-2">Toko Sukses</h4>
    </div>
    <?php if(!empty($err)): ?><div class="alert alert-danger"><?php echo $err;?></div><?php endif;?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>
</body>
</html>
