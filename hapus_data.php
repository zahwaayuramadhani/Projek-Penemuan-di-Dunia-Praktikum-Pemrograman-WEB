<?php
include_once "koneksi.php";

if (isset($_GET['kode_sjp'])){
    $kode_sjp = $_GET['kode_sjp'];

    $query = "DELETE FROM sj_penemuan where kode_sjp = ?";

    $stmt = mysqli_prepare($conn, $query);

    if ($stmt){
        mysqli_stmt_bind_param($stmt, "i", $kode_sjp);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    }
}

// Delay 1 detik sebelum redirect
sleep(1);
header ("Location: halaman_lihat.php");
exit;

?>
