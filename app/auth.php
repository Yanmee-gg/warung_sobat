<?php
require_once __DIR__.'/config.php';
$conn = get_db();

$conn->query("CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role VARCHAR(20),
  name VARCHAR(100)
);");
$check = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
if($check==0){
  $conn->query("INSERT INTO users (email,password,role,name) VALUES
    ('admin@example.com', '".password_hash("admin123", PASSWORD_DEFAULT)."','admin','Administrator'),
    ('kasir@example.com', '".password_hash("kasir123", PASSWORD_DEFAULT)."','kasir','Kasir')");
}

function is_logged(){
    return isset($_SESSION['user']);
}
function user(){
    return $_SESSION['user'] ?? null;
}
function require_login(){
    if(!is_logged()){
        header('Location: /db_penjualan_app_bootstrap/public/login.php');
        exit;
    }
}
?>