<?php
include_once "koneksi.php";
//
// kalo include aja bisa dipanggil berkali kali
// kalo once cukup sekali

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['button'])) {
    // Aksi jika tombol ditekan
    $tahun =$_POST['tahun'];
    $penemuan =$_POST['penemuan'];
    $bidang =$_POST['bidang'];
    $nama_tokoh =$_POST['nama_tokoh'];
    $jk=$_POST['jk'];
    $asal_tokoh =$_POST['asal_tokoh']; 

    $query = "INSERT into sj_penemuan (tahun, penemuan, bidang, nama_tokoh, jk, 
    asal_tokoh) VALUES ('$tahun','$penemuan', '$bidang', '$nama_tokoh', '$jk', '$asal_tokoh')";
    $hasil = mysqli_query ($conn, $query);
    if ($hasil){
        echo "<p>Data berhasil ditambahkan</p>";
        echo "<br><br><input type='button' width='203' value='Kembali' onclick=\"window.location.href='halaman_input.php'\">";
    } else {
        echo "Terjadi kesalahan: ".mysqli_error($conn);
    }
}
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
        background-attachment: fixed;        font-family: Arial, sans-serif;
        line-height: 1.5;
        margin: 0;
        padding-top: 50px;
        text-align: center;
        margin-bottom: 30px;
    }

    p {
        font-weight: bold;
        font-size: 20px;
        text-align: center;
        color: green;
        background-color: white;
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
    background-color:rgb(224, 224, 224);
    cursor: pointer;
    }
    </style>
</head>
<body>
    
</body>
</html>