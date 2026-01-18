<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../auth/login.php"); }
require '../config/koneksi.php';

// Query menggabungkan dua tabel transaksi dengan UNION
$query = "
    (SELECT b.nama_barang, bm.jumlah, bm.tanggal, 'Masuk' as tipe, 'text-success' as warna
     FROM barang_masuk bm
     JOIN barang b ON bm.barang_id = b.id)
    UNION
    (SELECT b.nama_barang, bk.jumlah, bk.tanggal, 'Keluar' as tipe, 'text-danger' as warna
     FROM barang_keluar bk
     JOIN barang b ON bk.barang_id = b.id)
    ORDER BY tanggal DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - Inventaris ATK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Riwayat Inventaris</span>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Log Aktivitas Stok</h5>
                <button onclick="window.print()" class="btn btn-sm btn-secondary">Cetak Laporan</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal & Waktu</th>
                                <th>Nama Barang</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= date('d M Y, H:i', strtotime($row['tanggal'])); ?></td>
                                    <td><?= $row['nama_barang']; ?></td>
                                    <td>
                                        <span class="fw-bold <?= $row['warna']; ?>">
                                            <?= $row['tipe']; ?>
                                        </span>
                                    </td>
                                    <td><?= $row['jumlah']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                            
                            <?php if (mysqli_num_rows($result) == 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada transaksi stok.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>