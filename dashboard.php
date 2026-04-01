<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- ...sisa kode dashboard ala kampus... -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background-color: #f0f4f8;
    }
    .dashboard-header {
        background-color: #0d6efd;
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 30px;
    }
    .card-link {
        transition: transform 0.2s;
    }
    .card-link:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .card-link i {
        font-size: 2rem;
        color: #0d6efd;
    }
</style>

<div class="container mt-4">
    <div class="dashboard-header">
        <h2>Selamat Datang, <?php echo $_SESSION['user']; ?></h2>
        <p>Portal Dashboard Kampus</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="mahasiswa.php" class="card text-center card-link p-4 text-decoration-none text-dark">
                <i class="bi bi-people-fill mb-3"></i>
                <h5>Data Mahasiswa</h5>
                <p>Kelola informasi mahasiswa dan prodi</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="ganti_password.php" class="card text-center card-link p-4 text-decoration-none text-dark">
                <i class="bi bi-key-fill mb-3"></i>
                <h5>Ganti Password</h5>
                <p>Ubah password akun Anda dengan aman</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="logout.php" class="card text-center card-link p-4 text-decoration-none text-danger">
                <i class="bi bi-box-arrow-right mb-3"></i>
                <h5>Logout</h5>
                <p>Keluar dari dashboard kampus</p>
            </a>
        </div>
    </div>
</div>
    </div>
    
</div>