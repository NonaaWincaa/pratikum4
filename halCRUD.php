<?php
include 'koneksiCRUD.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<!-- FORM TAMBAH -->
<form method="POST" action="">
    Nama: <input type="text" name="nama" required>
    NIM: <input type="text" name="nim" required>
    Jurusan: <input type="text" name="jurusan" required>
    <input type="submit" name="tambah" value="Tambah">
</form>

<br>

<?php
// CREATE
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO mahasiswa (nama,nim,jurusan) 
    VALUES ('$_POST[nama]','$_POST[nim]','$_POST[jurusan]')");
    echo "Data berhasil ditambah <br>";
}

// DELETE
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$_GET[hapus]");
}

// UPDATE
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE mahasiswa SET 
        nama='$_POST[nama]',
        nim='$_POST[nim]',
        jurusan='$_POST[jurusan]'
        WHERE id=$_POST[id]");
}
?>

<!-- READ -->
<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NIM</th>
    <th>Jurusan</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
$no = 1;

while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['nim']; ?></td>
    <td><?= $d['jurusan']; ?></td>
    <td>
        <a href="?edit=<?= $d['id']; ?>">Edit</a> |
        <a href="?hapus=<?= $d['id']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<br>

<!-- FORM EDIT -->
<?php
if (isset($_GET['edit'])) {
    $edit = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$_GET[edit]");
    $e = mysqli_fetch_array($edit);
?>
<h3>Edit Data</h3>
<form method="POST">
    <input type="hidden" name="id" value="<?= $e['id']; ?>">
    Nama: <input type="text" name="nama" value="<?= $e['nama']; ?>">
    NIM: <input type="text" name="nim" value="<?= $e['nim']; ?>">
    Jurusan: <input type="text" name="jurusan" value="<?= $e['jurusan']; ?>">
    <input type="submit" name="update" value="Update">
</form>
<?php } ?>

</body>
</html>