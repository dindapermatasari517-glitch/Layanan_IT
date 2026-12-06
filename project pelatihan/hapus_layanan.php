<?php
// Pastikan koneksi.php sudah terhubung
include 'koneksi.php';

// Cek apakah parameter ID layanan ada di URL
if(isset($_GET['id'])) {
    // Ambil ID dari URL
    $id_layanan = $_GET['id'];

    // Buat query untuk menghapus data layanan
    $query_hapus = "DELETE FROM layanan WHERE id = $id_layanan";

    // Jalankan query
    if (mysqli_query($conn, $query_hapus)) {
        // Jika penghapusan berhasil, arahkan kembali ke halaman admin
        header("Location: admin.php");
        exit();
    } else {
        // Jika terjadi error, tampilkan pesan
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Jika tidak ada ID, arahkan kembali ke halaman admin dengan pesan error
    echo "ID layanan tidak ditemukan.";
    echo "<a href='admin.php'>Kembali</a>";
}

// Tutup koneksi database
mysqli_close($conn);
?>