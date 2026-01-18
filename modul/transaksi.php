<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../auth/login.php"); }
require '../config/koneksi.php';

// Ambil data barang untuk dropdown
$barang_query = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
$barang_list = mysqli_fetch_all($barang_query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Barang - Inventaris ATK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Input Transaksi Stok</span>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card border-success shadow">
                    <div class="card-header bg-success text-white">Input Barang Masuk (Tambah Stok)</div>
                    <div class="card-body">
                        <form action="barang_masuk.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Pilih Barang</label>
                                <select name="barang_id" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang_list as $b) : ?>
                                        <option value="<?= $b['id']; ?>"><?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Masuk</label>
                                <input type="number" name="jumlah" class="form-control" min="1" required>
                            </div>
                            <button type="submit" name="simpan" class="btn btn-success w-100">Tambah Stok</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card border-danger shadow">
                    <div class="card-header bg-danger text-white">Input Barang Keluar (Kurangi Stok)</div>
                    <div class="card-body">
                        <form action="barang_keluar.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Pilih Barang</label>
                                <select name="barang_id" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang_list as $b) : ?>
                                        <option value="<?= $b['id']; ?>"><?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Keluar</label>
                                <input type="number" name="jumlah" class="form-control" min="1" required>
                            </div>
                            <button type="submit" name="keluar" class="btn btn-danger w-100">Kurangi Stok</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>