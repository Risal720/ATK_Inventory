<?php
require '../config/koneksi.php';

if (isset($_POST['keluar'])) {
    $barang_id = $_POST['barang_id'];
    $jumlah_keluar = $_POST['jumlah'];

    // Cek stok saat ini
    $check = $conn->prepare("SELECT stok FROM barang WHERE id = ?");
    $check->bind_param("i", $barang_id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();

    if ($result['stok'] < $jumlah_keluar) {
        die("Error: Stok tidak cukup! Stok tersedia: " . $result['stok']);
    }

    // Eksekusi jika stok cukup
    mysqli_begin_transaction($conn);
    $stmt1 = $conn->prepare("INSERT INTO barang_keluar (barang_id, jumlah) VALUES (?, ?)");
    $stmt1->bind_param("ii", $barang_id, $jumlah_keluar);
    
    $stmt2 = $conn->prepare("UPDATE barang SET stok = stok - ? WHERE id = ?");
    $stmt2->bind_param("ii", $jumlah_keluar, $barang_id);

    if ($stmt1->execute() && $stmt2->execute()) {
        mysqli_commit($conn);
        header("Location: ../index.php?status=sukses_tambah");
    } else {
        mysqli_rollback($conn);
    }
}
?>