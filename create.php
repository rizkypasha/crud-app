<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Tambah Data</title></head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form method="POST">
        Nama: <input type="text" name="nama"><br>
        Email: <input type="text" name="email"><br>
        <button type="submit" name="submit">Simpan</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, email) VALUES ('$nama','$email')");
    header("Location: index.php");
}
?>