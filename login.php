<?php 
session_start(); 
include "koneksi.php";  // Pastikan ini menyimpan koneksi ke $koneksi 
 
if (isset($_POST['login'])){
$username = $_POST['username']; 
$password = $_POST['password']; 

// Query ke tabel users 
$query = "SELECT * FROM login_member WHERE username = ? AND password = ?"; 
$stmt = mysqli_prepare($conn, $query); 
mysqli_stmt_bind_param($stmt, "ss", $username, $password); // bind param 
mysqli_stmt_execute(statement: $stmt); 
$result = mysqli_stmt_get_result($stmt); 
 
if ($row = mysqli_fetch_assoc($result)) { 
    // Login sukses 
    $_SESSION['username'] = $row['username']; 
    $_SESSION['level'] = $row['level']; // misalnya 'admin' atau 'user' 
    header(header: "Location: index2.php"); 
    exit; 
} else { 
    echo "Login gagal!"; 
} 
}
?>