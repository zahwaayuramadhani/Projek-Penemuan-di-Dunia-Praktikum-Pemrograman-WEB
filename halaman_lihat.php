<?php
session_start();

//cek apakah sudah login
if (!isset($_SESSION['username'])) {
    echo "Anda harus login terlebih dahulu.";
    exit;
}

// Cek apakah user adalah admin
if ($_SESSION['level'] !== 'admin') {
    echo "<h3>Akses ditolak. Halaman ini hanya untuk admin.</h3>";
    exit;
} 

include_once "koneksi.php";

//memanggil data dari database
$panggil = "SELECT * from sj_penemuan";
$hasil = mysqli_query($conn, $panggil);
echo "<h4>DATA SEJARAH PENEMUAN DUNIA</h4>";
echo "<table width='600' border='1'>
        <tr bgcolor = 'green'>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Kode Buku</th>
        <th>Pengarang</th>
        <th>Penerbit</th>
        <th>Tahun Terbit</th>
        <th>Asal Tokoh</th>
        <th>Edit</th>
        <th>Hapus</th>
        </tr>";
        
$nomer_urut = 0;
while ($tampil = mysqli_fetch_array($hasil)){
    $kode_sjp= $tampil['kode_sjp'];
    $tahun = $tampil['tahun'];
    $penemuan = $tampil['penemuan'];
    $bidang = $tampil['bidang'];
    $nama_tokoh = $tampil['nama_tokoh'];
    $jk = $tampil['jk'];
    $asal_tokoh = $tampil['asal_tokoh'];
    // menambahkan nomor urut dengan perulangan
    $nomer_urut++;

    echo "
    <tr>
    <td>$nomer_urut</td>
    <td>$tahun</td>
    <td>$penemuan</td>
    <td>$bidang</td>
    <td>$nama_tokoh</td>
    <td>$jk</td>
    <td>$asal_tokoh</td>
    <td><a href='form_edit.php?kode_sjp=$kode_sjp'>Edit</a></td>
    <td><a href='noprep_hpsdt.php?kode_sjp=$kode_sjp'>Hapus</a></td>
    </tr>";
}    echo "</table>";
    echo "<br><br><input type='button' width='203' value='Kembali' onclick=\"window.location.href='index2.php'\">";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
        background-image: url('image.png');
        background-size: cover;
        background-attachment: fixed;
        font-family: Arial, sans-serif;
        line-height: 1.5;
        margin: 0;
        padding-top: 50px;
        text-align: left;
        margin-bottom: 30px;
    }

    table {
        width: 800px;
        margin: auto;
        padding: 20px;
        background-color: white;
    }

    h4 {
        font-weight: bold;
        font-size: 18px;
        text-align: center;
    }

    input[type="button"]:hover {
        background-color:rgb(189, 189, 189);
    }

    input[type="button"] {
    margin: 1px;
    padding: 10px 20px;
    font-size: 14px;
    border: 1px solid #999;
    border-radius: 5px;
    background-color: #e0e0e0;
    cursor: pointer;
    margin-left: 19%;
    }
    </style>
</head>
<body>
    
</body>
</html>