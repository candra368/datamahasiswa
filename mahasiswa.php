<?php
include "config.php";

// INSERT / UPDATE
if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $id_prodi = $_POST['id_prodi'];

    mysqli_query($conn, "REPLACE INTO mahasiswa VALUES('$nim','$nama','$id_prodi')");
}

// DELETE
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$_GET[hapus]'");
}

// EDIT (ambil data)
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$_GET[edit]'");
    $edit = mysqli_fetch_array($q);
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background-color: #f0f4f8;
    }
    .header-card {
        background-color: #0d6efd;
        color: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }
    .form-card {
        background-color: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .table-hover tbody tr:hover {
        background-color: #e9f0ff;
    }
</style>

<div class="container mt-4">
    <div class="header-card">
        <h3>Data Mahasiswa</h3>
        <p>Kelola informasi mahasiswa dan prodi kampus</p>
    </div>

    <!-- Form Tambah/Edit Mahasiswa -->
    <div class="form-card mb-4">
        <form method="POST">
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input class="form-control" id="nim" name="nim" placeholder="NIM"
                    value="<?= $edit['nim'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Mahasiswa</label>
                <input class="form-control" id="nama" name="nama" placeholder="Nama"
                    value="<?= $edit['nama'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label for="id_prodi" class="form-label">ID Prodi</label>
                <input class="form-control" id="id_prodi" name="id_prodi" placeholder="ID Prodi"
                    value="<?= $edit['id_prodi'] ?? '' ?>" required>
            </div>

            <button class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
        </form>
    </div>

    <!-- Tabel Mahasiswa -->
    <div class="card p-3 shadow-sm">
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>ID Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT * FROM mahasiswa");
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $d['nim'] ?></td>
                    <td><?= $d['nama'] ?></td>
                    <td><?= $d['id_prodi'] ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="?edit=<?= $d['nim'] ?>">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <a class="btn btn-danger btn-sm" href="?hapus=<?= $d['nim'] ?>"
                            onclick="return confirm('Apakah anda yakin ingin menghapus?')">
                            <i class="bi bi-trash-fill"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>