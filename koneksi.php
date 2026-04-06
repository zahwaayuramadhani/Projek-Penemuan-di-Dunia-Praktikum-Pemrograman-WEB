<?php
// variable konfigurasi database
$host = "localhost";
$user = "root";
$password = "";
$database = "db_penemuan";

// membuat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// if (!$conn){
//     echo "Koneksi Gagal";
// } else {
//     echo "Koneksi Berhasil";
// }

?>