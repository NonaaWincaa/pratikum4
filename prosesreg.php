<?php
include 'koneksireg.php';

$name = $_POST['name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$favcolor = $_POST['favcolor'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$message = $_POST['message'];
$username = $_POST['username'];
$password = md5($_POST['password']); // enkripsi sederhana

$query = "INSERT INTO users 
(name, email, dob, favcolor, gender, phone, message, username, password)
VALUES 
('$name','$email','$dob','$favcolor','$gender','$phone','$message','$username','$password')";

if (mysqli_query($conn, $query)) {
    echo "Registrasi berhasil!";
    echo "<br><a href='login.php'>Login sekarang</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>