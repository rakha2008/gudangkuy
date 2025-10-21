<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "champion";

// Koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
