<?php
include "config.php";
session_start();

if (isset($_POST['login'])) {
    $user = $_POST['userid'];
    $pass = md5($_POST['passw']);

    $data = mysqli_query($conn, "SELECT * FROM user WHERE userid='$user' AND passw='$pass'");

    if (mysqli_num_rows($data) > 0) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Login gagal! Username atau password salah.";
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background-color: #f0f4f8;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .login-card {
        width: 100%;
        max-width: 400px;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        background-color: white;
    }
    .login-header {
        text-align: center;
        margin-bottom: 20px;
    }
    .login-header h3 {
        color: #0d6efd;
        font-weight: bold;
    }
    .login-icon {
        font-size: 3rem;
        color: #0d6efd;
    }
</style>

<div class="login-card">
    <div class="login-header">
        <i class="bi bi-people-fill login-icon"></i>
        <h3>Data Mahasiswa</h3>
        <p class="text-muted">Silahkan login untuk mengakses Data Mahasiswa</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <input class="form-control" type="text" name="userid" placeholder="User" required>
        </div>
        <div class="mb-3">
            <input class="form-control" type="password" name="passw" placeholder="Password" required>
        </div>
        <button class="btn btn-primary w-100" name="login"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
    </form>
</div>