<?php

session_start();

include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
}

$data = mysqli_query(
    $conn,
    "SELECT * FROM buku"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Koleksi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="main-page">

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">

        <div class="container-fluid">
            <div class="d-flex align-items-center">

                <a class="navbar-brand me-4">
                    Pustaka Digital
                </a>

                <a href="../koleksi/index.php" class="nav-link text-white">
                    Koleksi Buku
                </a>

                <a href="../peminjaman/index.php" class="nav-link text-white">
                    Peminjaman
                </a>

            </div>

            <div>

                <a href="../auth/logout.php" class="btn btn-light text-black">
                    Keluar
                </a>

            </div>

        </div>

    </nav>

    <div class="container mt-5">

        <div class="container-box">

            <div class="d-flex justify-content-between mb-3">

                <h2>Koleksi Buku</h2>

                <a href="tambah.php" class="btn btn-primary">
                    Tambah Koleksi
                </a>

            </div>

            <table class="table table-bordered">
                <tr class="table-primary">

                    <th>ID</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

                <?php while ($row = mysqli_fetch_assoc($data)): ?>

                    <?php

                    if ($row['stok'] == 0) {

                        $status = "Habis";

                    } elseif ($row['stok'] <= 5) {

                        $status = "Menipis";

                    } else {

                        $status = "Tersedia";

                    }

                    ?>

                    <tr>
                        <td><?= $row['id_buku']; ?></td>
                        <td><?= $row['kode_buku']; ?></td>
                        <td><?= $row['judul_buku']; ?></td>
                        <td><?= $row['pengarang']; ?></td>
                        <td><?= $row['kategori']; ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $status; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_buku']; ?>" class="btn btn-success btn-sm">
                                Edit
                            </a>

                            <a href="hapus.php?id=<?= $row['id_buku']; ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</body>

</html>