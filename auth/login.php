<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: ../koleksi/index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>

<body class="login-page">

    <div class="card-login shadow">

        <div class="title">
            <h2>Pustaka Digital</h2>
            <p>Sistem Perpustakaan Nasional</p>
        </div>

        <?php if (isset($_GET['error'])): ?>

            <div class="alert alert-danger">
                Username atau Password salah!
            </div>

        <?php endif; ?>

        <?php if (isset($_GET['kosong'])): ?>

            <div class="alert alert-warning">
                Username dan Password tidak boleh kosong!
            </div>

        <?php endif; ?>

        <form method="POST" action="proses_login.php">

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control">

            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Masuk
            </button>

        </form>

    </div>

</body>

</html>