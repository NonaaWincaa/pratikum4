<!DOCTYPE html>
<html>
<head>
    <title>Form Registrasi</title>
</head>
<body>

<h2>Formulir Pendaftaran</h2>

<form action="prosesreg.php" method="POST">
    Nama: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Tanggal Lahir: <input type="date" name="dob" required><br><br>
    Warna Favorit: <input type="color" name="favcolor"><br><br>

    Jenis Kelamin:
    <input type="radio" name="gender" value="Pria">Pria
    <input type="radio" name="gender" value="Wanita">Wanita <br><br>

    No HP: <input type="text" name="phone" required><br><br>

    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    Pesan: <textarea name="message"></textarea><br><br>

    <input type="submit" value="Daftar">
</form>

</body>
</html>