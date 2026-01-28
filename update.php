<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head><title>Edit Data</title></head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form method="POST">
        Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br>
        Email: <input type="text" name="email" value="<?php echo $row['email']; ?>"><br>
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', email='$email' WHERE id=$id");
    header("Location: index.php");
}
?>