<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: auth/login.php"); }
require 'config/koneksi.php';

// Batas stok tipis
$limit_stok = 10;

// Logika Pencarian
$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = $_POST['keyword'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Inventaris ATK</title>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">ATK Inventory System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-2">
                        <a href="modul/barang.php" class="btn btn-outline-light btn-sm">Kelola Barang</a>
                    </li>
                    <li class="nav-item me-2">
                        <a href="modul/transaksi.php" class="btn btn-primary btn-sm">+ Transaksi Baru</a>
                    </li>
                    <li class="nav-item me-2">
                        <a href="modul/riwayat.php" class="btn btn-info btn-sm text-white">Lihat Riwayat</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="auth/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_GET['status'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php
                if ($_GET['status'] == 'sukses_tambah') echo "Stok berhasil ditambahkan!";
                if ($_GET['status'] == 'out_success') echo "Stok berhasil dikurangi!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h2 class="mb-md-0">Daftar Inventaris Barang</h2>
            </div>
            <div class="col-md-6">
                <form action="" method="POST" class="d-flex">
                    <input type="text" name="keyword" class="form-control me-2" placeholder="Cari nama barang..." value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit" name="cari" class="btn btn-secondary">Cari</button>
                    <?php if($keyword != ""): ?>
                        <a href="index.php" class="btn btn-link text-decoration-none">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <?php
        $query_warning = mysqli_query($conn, "SELECT nama_barang, stok FROM barang WHERE stok < $limit_stok");
        if (mysqli_num_rows($query_warning) > 0 && $keyword == ""): 
        ?>
            <div class="alert alert-warning shadow-sm border-start border-4 border-warning">
                <h5 class="alert-heading">⚠️ Peringatan Stok Tipis!</h5>
                <p class="mb-0">Segera lakukan pengadaan untuk barang berikut:</p>
                <hr>
                <ul class="mb-0">
                    <?php while($w = mysqli_fetch_assoc($query_warning)): ?>
                        <li><strong><?= $w['nama_barang']; ?></strong> (Sisa: <?= $w['stok']; ?>)</li>
                    <?php endwhile; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Modifikasi Query untuk mendukung Pencarian
                        $sql = "SELECT b.*, k.nama_kategori FROM barang b 
                                LEFT JOIN kategori k ON b.kategori_id = k.id 
                                WHERE b.nama_barang LIKE '%$keyword%'";
                        
                        $res = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($res) > 0) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                // LOGIKA WARNA KATEGORI BARU
                                if ($row['nama_kategori'] == 'Kertas') {
                                    $badge_color = 'bg-warning text-dark'; // Kuning
                                } elseif ($row['nama_kategori'] == 'Alat Tulis') {
                                    $badge_color = 'bg-primary'; // Biru
                                } elseif ($row['nama_kategori'] == 'Buku') {
                                    $badge_color = 'bg-success'; // Hijau
                                } elseif ($row['nama_kategori'] == 'Arsip & Map') {
                                    $badge_color = 'bg-info text-dark'; // Biru Muda
                                } else {
                                    $badge_color = 'bg-secondary'; // Abu-abu untuk lainnya
                                }
                                
                                // Highlight jika stok tipis
                                $stok_style = ($row['stok'] < $limit_stok) ? 'text-danger fw-bold' : 'fw-bold';
                                $stok_icon = ($row['stok'] < $limit_stok) ? '⚠️ ' : '';

                                echo "<tr>
                                        <td>{$row['nama_barang']}</td>
                                        <td><span class='badge $badge_color'>{$row['nama_kategori']}</span></td>
                                        <td class='$stok_style'>$stok_icon {$row['stok']}</td>
                                        <td>{$row['satuan']}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Barang dengan kata kunci '<strong>$keyword</strong>' tidak ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>