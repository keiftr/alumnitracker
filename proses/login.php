<?php
include '../config/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$data = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");
$cek = mysqli_num_rows($data);

if($cek > 0){
    $_SESSION['login'] = true;
    header("Location: ../pages/dashboard.php");
} else {
    echo "Login gagal";
}
?>