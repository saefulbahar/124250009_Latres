<?php

session_start();

include '../config/koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT peminjaman.*, buku.judul_buku
FROM peminjaman
JOIN buku
ON peminjaman.id_buku = buku.id_buku"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peminjaman</title>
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
                <h2>Data Peminjaman</h2>
                <a href="tambah.php" class="btn btn-primary">
                    Catat peminjaman
                </a>

            </div>

            <table class="table table-bordered">
                <tr class="table-primary">
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($query)):
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>
                        <td><?= $row['kode_peminjaman']; ?></td>
                        <td><?= $row['nama_peminjam']; ?></td>
                        <td><?= $row['judul_buku']; ?></td>
                        <td><?= $row['tanggal_pinjam']; ?></td>
                        <td><?= $row['tanggal_kembali']; ?></td>
                        <td><?= $row['status_peminjaman']; ?></td>

                        <td>

                            <?php if ($row['status_peminjaman'] == 'Dipinjam'): ?>

                                <a href="kembalikan.php?id=<?= $row['id_peminjaman']; ?>" class="btn btn-info btn-sm"
                                    onclick="return confirm('Konfirmasi pengembalian?')">
                                    Kembalikan
                                </a>

                            <?php else: ?>

                                <button class="btn btn-success btn-sm">
                                    Selesai
                                </button>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</body>

</html>