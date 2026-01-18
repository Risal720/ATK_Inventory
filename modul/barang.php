<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../auth/login.php"); }
require '../config/koneksi.php';

// 1. Logika Tambah Barang
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_barang'];
    $kategori_id = $_POST['kategori_id'];
    $satuan = $_POST['satuan'];
    $stok_awal = $_POST['stok'];

    $stmt = $conn->prepare("INSERT INTO barang (nama_barang, kategori_id, satuan, stok) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $nama, $kategori_id, $satuan, $stok_awal);
    $stmt->execute();
    header("Location: barang.php?msg=added");
}

// 2. Logika Hapus Barang
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: barang.php?msg=deleted");
}

// Ambil data kategori untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Barang - Inventaris ATK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="../index.php">ATK Inventory</a>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">Tambah Barang Baru</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php while($k = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" placeholder="Rim/Pcs/Buku" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stok Awal</label>
                                <input type="number" name="stok" class="form-control" value="0">
                            </div>
                            <button type="submit" name="tambah" class="btn btn-primary w-100">Simpan Barang</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($conn, "SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id");
                                while ($row = mysqli_fetch_assoc($res)): ?>
                                    <tr>
                                        <td><?= $row['nama_barang'] ?></td>
                                        <td><span class="badge bg-secondary"><?= $row['nama_kategori'] ?></span></td>
                                        <td><?= $row['stok'] ?> <?= $row['satuan'] ?></td>
                                        <td>
                                            <a href="barang.php?hapus=<?= $row['id'] ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Hapus barang ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>