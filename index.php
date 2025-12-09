<?php
require 'config/koneksi.php';

function validate($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$usernameErr = $passwordErr = NULL;
$username = $password = NULL;
$flag = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["username"])) {
        $usernameErr = "*Username Belum Diisi";
        $flag = false;
    } else {
        $username = validate($_POST['username']);
    }

    if (empty($_POST["password"])) {
        $passwordErr = "*Password Belum Diisi";
        $flag = false;
    } else {
        $password = validate($_POST['password']);
    }

    if ($flag) {
        $sql = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
        if (mysqli_num_rows($sql) > 0) {
            $data = mysqli_fetch_assoc($sql);
            session_start();
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $password;
            $_SESSION['nama'] = $data['nama'];
            header('location:dashboard.php');
            exit;
        } else {
            echo "<script>alert('Username/Password Tidak Ditemukan'); window.location = 'index.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - SPK SAW</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #22c1c3 0%, #154a6e 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card-login {
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 450px;
}
.form-control:focus {
    box-shadow: 0 0 10px rgba(21,74,110,0.5);
    border-color: #154a6e;
}
.btn-login {
    background: #154a6e;
    color: white;
    font-weight: bold;
    transition: 0.3s;
}
.btn-login:hover {
    background: #0d3a53;
}
.error {
    font-size: 12px;
    color: firebrick;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="card card-login p-4">
    <div class="text-center mb-4">
        <h2 style="font-weight:bold;">Selamat Datang</h2>
        <p>Masuk untuk melanjutkan ke Sistem Pendukung Keputusan Rekomendasi Universitas Terbaik di Indonesia</p>
    </div>

    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="mb-3">
            <input type="text" name="username" class="form-control form-control-lg" placeholder="Username" value="<?= $username; ?>">
            <span class="error"><?= $usernameErr; ?></span>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control form-control-lg" placeholder="Password">
            <span class="error"><?= $passwordErr; ?></span>
        </div>
        <button type="submit" class="btn btn-login btn-lg w-100">LOGIN</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
