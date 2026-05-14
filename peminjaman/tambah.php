<?php

include '../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $id_buku = $_POST['id_buku'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    mysqli_query(
        $conn,
        "INSERT INTO peminjaman
    VALUES(
        NULL,
        '$kode',
        '$nama',
        '$id_buku',
        '$tgl_pinjam',
        '$tgl_kembali',
        'Dipinjam'
    )"
    );

    mysqli_query(
        $conn,
        "UPDATE buku
    SET stok = stok - 1
    WHERE id_buku='$id_buku'"
    );

    header("Location: index.php");

}

$buku = mysqli_query(
    $conn,
    "SELECT * FROM buku
WHERE stok > 0"
);

?>
<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <div class="container mt-5">

        <div class="container-box">
            <h2>Tambah Peminjaman</h2>
            <form method="POST">

                <div class="mb-3">
                    <label>Kode Peminjaman</label>
                    <input type="text" name="kode" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Nama Peminjam</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Pilih Buku</label>
                    <select name="id_buku" class="form-select">

                        <?php while ($b = mysqli_fetch_assoc($buku)): ?>

                            <option value="<?= $b['id_buku']; ?>">
                                <?= $b['judul_buku']; ?>
                                | Stok : <?= $b['stok']; ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="mb-3">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control">

                </div>

                <div class="mb-3">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control">
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</body>

</html>