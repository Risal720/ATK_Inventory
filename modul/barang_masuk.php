<?php
require '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $barang_id = $_POST['barang_id'];
    $jumlah = $_POST['jumlah'];

    // Start Transaction
    mysqli_begin_transaction($conn);

    try {
        // 1. Insert ke tabel barang_masuk
        $stmt1 = $conn->prepare("INSERT INTO barang_masuk (barang_id, jumlah) VALUES (?, ?)");
        $stmt1->bind_param("ii", $barang_id, $jumlah);
        $stmt1->execute();

        // 2. Update stok di tabel barang
        $stmt2 = $conn->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
        $stmt2->bind_param("ii", $jumlah, $barang_id);
        $stmt2->execute();

        mysqli_commit($conn);
        header("Location: ../index.php?status=sukses_tambah");
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Error: " . $e->getMessage();
    }
}
?>