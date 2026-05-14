<?php

session_start();

include '../config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

if ($username == "" || $_POST['password'] == "") {

    header("Location: login.php?kosong=1");
    exit;

}

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
WHERE username='$username'
AND password='$password'"
);

$cek = mysqli_num_rows($query);

if ($cek > 0) {

    $_SESSION['login'] = true;

    header("Location: ../koleksi/index.php");

} else {

    header("Location: login.php?error=1");

}

?>