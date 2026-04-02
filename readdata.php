<?php
$conn = new mysqli("localhost", "root", "", "nama_database");

$sql = "SELECT * FROM mahasiswa";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "NIM: " . $row['nim'] . "<br>";
    echo "Nama: " . $row['nama'] . "<br>";
    echo "Jurusan: " . $row['jurusan'] . "<br><br>";
}
?>