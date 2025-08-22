<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tagihan_rumahtangga";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
session_start();
function cek_login(){
    if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
}
?>
