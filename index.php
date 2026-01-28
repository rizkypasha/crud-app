<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Muhammad Rizky</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Daftar Mahasiswa Muhammad Rizky</h2>

    <!-- Form Search -->
    <form method="GET" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama atau email...">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
    </form>

    <a href="create.php" class="btn btn-success mb-3"><i class="bi bi-plus-circle"></i> Tambah Data</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = "SELECT * FROM mahasiswa";
        if (isset($_GET['search'])) {
            $search = $_GET['search'];
            $query = "SELECT * FROM mahasiswa WHERE nama LIKE '%$search%' OR email LIKE '%$search%'";
        }
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['email']}</td>
                    <td>
                        <a href='update.php?id={$row['id']}' class='btn btn-primary btn-sm me-2'>
                            <i class='bi bi-pencil-square'></i> Edit
                        </a>
                        <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>
                            <i class='bi bi-trash'></i> Hapus
                        </a>
                    </td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>