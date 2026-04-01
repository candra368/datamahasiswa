<?php
session_start();
include "config.php";

$message = '';

if (isset($_POST['ganti'])) {
    $user = $_SESSION['user'];
    $pass = md5($_POST['pass']);

    mysqli_query($conn, "UPDATE user SET passw='$pass' WHERE userid='$user'");
    $message = "Password berhasil diubah!";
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
    .card-form {
        width: 100%;
        max-width: 400px;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        background-color: white;
    }
    .form-header {
        text-align: center;
        margin-bottom: 20px;
    }
    .form-header h3 {
        color: #0d6efd;
        font-weight: bold;
    }
    .form-header i {
        font-size: 3rem;
        color: #0d6efd;
    }
</style>

<div class="card-form">
    <div class="form-header">
        <i class="bi bi-key-fill"></i>
        <h3>Ganti Password</h3>
        <p class="text-muted">Aman dan mudah diubah</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="pass" class="form-label">Password Baru</label>
            <input type="password" class="form-control" id="pass" name="pass" placeholder="Masukkan password baru" required>
        </div>
        <button class="btn btn-primary w-100" name="ganti"><i class="bi bi-arrow-repeat me-1"></i> Ganti Password</button>
    </form>
</div>+