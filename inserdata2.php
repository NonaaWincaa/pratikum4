<?php
if ( $conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
// Data yang mau dimasukkan
$id = "12345";
$nama = "wincarlin";
$jurusan = "Informatika";
$alamat = "lembang";

// Query insert
$sql = "INSERT INTO Data_mahasiswa (nim, nama, jurusan, alamat) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $id, $nama, $jurusan, $alamat);

if ($stmt->execute()) {
    echo "Data berhasil ditambahkan";
    } else {
    echo $stmt->error;
}
    $stmt->close();
}
$conn->close();
?>