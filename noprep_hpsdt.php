<?php
include_once "koneksi.php";

if (isset($_GET['kode_sjp'])){
    $kode_sjp = $_GET['kode_sjp'];

    $query = "DELETE FROM sj_penemuan where kode_sjp ='$kode_sjp'";
    $hasil = mysqli_query($conn, $query);
}

// Delay 1 detik sebelum redirect
sleep(1);
header ("Location: halaman_lihat.php");
exit;

?>
