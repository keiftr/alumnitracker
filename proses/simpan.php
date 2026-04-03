<?php
include '../config/koneksi.php';

mysqli_query($conn, "INSERT INTO alumni 
(nama,email,no_hp,linkedin,instagram,facebook,tiktok,tempat_kerja,alamat_kerja,posisi,status,sosmed_perusahaan)
VALUES
('$_POST[nama]','$_POST[email]','$_POST[no_hp]','$_POST[linkedin]',
'$_POST[instagram]','$_POST[facebook]','$_POST[tiktok]',
'$_POST[tempat_kerja]','$_POST[alamat_kerja]',
'$_POST[posisi]','$_POST[status]','$_POST[sosmed_perusahaan]')");

header("Location: ../pages/dashboard.php");
?>