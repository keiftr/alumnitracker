<?php
include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>
<form method="GET">
    <input type="text" name="cari" placeholder="Cari alumni..." 
value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
    <button type="submit">Cari</button>
</form>

<h2>Dashboard Alumni</h2>
<a href="tambah.php">Tambah Data</a> |
<a href="../proses/logout.php">Logout</a>

<table border="1">
<tr>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>
<th>Tempat Kerja</th>
<th>Posisi</th>
<th>Status</th>
</tr>

<?php
if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
    $data = mysqli_query($conn, "SELECT * FROM alumni 
    WHERE nama LIKE '%$cari%' 
    OR tempat_kerja LIKE '%$cari%' 
    OR posisi LIKE '%$cari%'");
} else {
    $data = mysqli_query($conn, "SELECT * FROM alumni");
}

while($d = mysqli_fetch_array($data)){
    echo "<tr>
    <td>$d[nama]</td>
    <td>$d[email]</td>
    <td>$d[no_hp]</td>
    <td>$d[tempat_kerja]</td>
    <td>$d[posisi]</td>
    <td>$d[status]</td>
    </tr>";
}
?>
</table>