<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "pratikum4_webpro";

$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
    if ($conn->connect_error) {
         die("Koneksi gagal: " . $conn->connect_error);
    } 

    $sql = "SELECT * FROM Data_mahasiswa";
    $result = $conn->query($sql);


 if ($result->num_rows > 0) {
     while($row = $result->fetch_assoc()) { 
        echo "<tr>
                <td> . $row['id'] . </td>
                <td> . $row['nama'] . </td>
                <td> . $row['jurusan'] . </td>
                <td> . $row['alamat'] . </td>
            </tr>";
        }
     } else {
        echo "<tr>
                <td colspan='4'>No results found</td>
            </tr>";
        }
        
        $conn->close();
 ?>