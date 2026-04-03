<?php
include 'config/koneksi.php';

if(isset($_SESSION['login'])){
    header("Location: pages/dashboard.php");
} else {
    header("Location: pages/login.php");
}
?>