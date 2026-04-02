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
     if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $nama  = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $alamat = $_POST['alamat'];

        $sql = "INSERT INTO Data_mahasiswa (id, nama, jurusan, alamat) VALUES ('$id', '$nama', '$jurusan', '$alamat')";
        $stmt = $conn->prepare (query : $sql);
        $stmt->bind_param("ssss", $id, $nama, $jurusan, $alamat);

        if ($stmt->execute()) {
            echo "Data berhasil ditambahkan";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

    $conn->close();
?> 