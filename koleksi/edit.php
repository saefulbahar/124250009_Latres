<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM buku
WHERE id_buku='$id'"
);

$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $kode = $_POST['kode'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    mysqli_query(
        $conn,
        "UPDATE buku SET
    kode_buku='$kode',
    judul_buku='$judul',
    pengarang='$pengarang',
    kategori='$kategori',
    stok='$stok'
    WHERE id_buku='$id'"
    );

    header("Location: index.php");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <div class="container mt-5">

        <div class="container-box">

            <h2>Edit Buku</h2>

            <form method="POST">
                <div class="mb-3">
                    <label>ID Buku</label>
                    <input type="text" value="<?= $row['id_buku']; ?>" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label>Kode Buku</label>
                    <input type="text" name="kode" value="<?= $row['kode_buku']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" value="<?= $row['judul_buku']; ?>" class="form-control">
                </div>

                <div class="mb-3">

                    <label>Pengarang</label>

                    <input type="text" name="pengarang" value="<?= $row['pengarang']; ?>" class="form-control">

                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori" class="form-select">

                        <option><?= $row['kategori']; ?></option>
                        <option>Fiksi</option>
                        <option>Sains</option>
                        <option>Teknologi</option>

                    </select>

                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?= $row['stok']; ?>" class="form-control">
                </div>

                <button type="submit" name="update" class="btn btn-primary">
                    Update
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</body>

</html>