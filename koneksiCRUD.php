<?php
$conn = mysqli_connect("localhost", "root", "", "db_crud");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>