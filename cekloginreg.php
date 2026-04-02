<?php
include 'koneksireg.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "Login berhasil!";
    echo "<br><a href='dashboard.php'>Masuk ke Dashboard</a>";
} else {
    echo "Login gagal!";
}
?>