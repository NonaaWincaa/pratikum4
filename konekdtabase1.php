<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "pratikum4_webpro";

$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
    if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
        } else {
     echo "Koneksi berhasil!!";
    }
    $conn->close();
?>