<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM peminjaman
WHERE id_peminjaman='$id'"
);

$row = mysqli_fetch_assoc($data);

$id_buku = $row['id_buku'];

mysqli_query(
    $conn,
    "UPDATE peminjaman
SET status_peminjaman='Dikembalikan'
WHERE id_peminjaman='$id'"
);

mysqli_query(
    $conn,
    "UPDATE buku
SET stok = stok + 1
WHERE id_buku='$id_buku'"
);

header("Location: index.php");

?>