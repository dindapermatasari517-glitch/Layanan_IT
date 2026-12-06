<?php
session_start();
include 'koneksi.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Cek apakah ID layanan ada di URL
if (isset($_GET['id'])) {
    $id_layanan = $_GET['id'];
    $email_user = $_SESSION['email'];

    // Ambil data layanan berdasarkan ID
    $query_select = mysqli_query($conn, "SELECT * FROM layanan WHERE id='$id_layanan'");
    $data_layanan = mysqli_fetch_assoc($query_select);

    // Cek apakah layanan tersebut milik pengguna yang sedang login
    if ($data_layanan && $data_layanan['email'] == $email_user) {
        // Jika cocok, lakukan penghapusan
        $query_hapus = mysqli_query($conn, "DELETE FROM layanan WHERE id='$id_layanan'");

        if ($query_hapus) {
            // Berhasil dihapus, arahkan kembali ke dashboard
            header('Location: dashboard_user.php');
            exit;
        } else {
            echo "Gagal menghapus data: " . mysqli_error($conn);
        }
    } else {
        echo "Anda tidak memiliki izin untuk menghapus data ini.";
    }
} else {
    echo "ID layanan tidak ditemukan.";
}

mysqli_close($conn);
?>