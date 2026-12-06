<?php
// Pastikan koneksi.php sudah terhubung
include 'koneksi.php';

// Menampilkan data dari tabel 'layanan'
$no_layanan = 1;
$query_layanan = mysqli_query($conn, "SELECT * FROM layanan");

// Menampilkan data dari tabel 'review'
$no_review = 1;
$query_review = mysqli_query($conn, "SELECT * FROM review");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - IT Solution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="#">
                <i class="bi bi-person-badge me-2"></i> Admin Dashboard
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4 fw-bold text-center">Data Daftar Layanan</h2>
        <div class="card shadow-sm border-0 mb-5 animate__animated animate__fadeInUp">
            <div class="card-body">
                <table class="table table-hover table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Layanan</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row_layanan = mysqli_fetch_assoc($query_layanan)) {
                            echo "<tr>";
                            echo "<td>" . $no_layanan++ . "</td>";
                            echo "<td>" . htmlspecialchars($row_layanan['nama']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_layanan['layanan']) . "</td>";
                            echo "<td>" . (isset($row_layanan['tanggal_daftar']) ? htmlspecialchars($row_layanan['tanggal_daftar']) : htmlspecialchars($row_layanan['tanggal'])) . "</td>";
                            echo "<td><span class='badge " . ($row_layanan['status'] == 'Aktif' ? 'bg-success' : ($row_layanan['status'] == 'Ditunggu' ? 'bg-warning text-dark' : 'bg-info')) . "'>" . htmlspecialchars($row_layanan['status']) . "</span></td>";
                            echo "<td>" . htmlspecialchars($row_layanan['email']) . "</td>";
                            echo "<td>";
                            echo "<a href='edit_layanan.php?id=" . $row_layanan['id'] . "' class='btn btn-sm btn-info me-1 text-white'><i class='bi bi-pencil-square'></i> Edit</a>";
                            echo "<a href='hapus_layanan.php?id=" . $row_layanan['id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data layanan ini?\")'><i class='bi bi-trash'></i> Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <h2 class="mb-4 fw-bold text-center">Review Pengguna</h2>
        <div class="card shadow-sm border-0 animate__animated animate__fadeInUp">
            <div class="card-body">
                <table class="table table-hover table-bordered">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Review</th>
                            <th>Rating</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row_review = mysqli_fetch_assoc($query_review)) {
                            echo "<tr>";
                            echo "<td>" . $no_review++ . "</td>";
                            echo "<td>" . htmlspecialchars($row_review['nama']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_review['review']) . "</td>";
                            echo "<td><span class='text-warning'>" . str_repeat('★', $row_review['rating']) . str_repeat('☆', 5 - $row_review['rating']) . "</span></td>";
                            echo "<td>" . htmlspecialchars($row_review['tanggal']) . "</td>";
                            echo "<td>";
                            echo "<a href='edit_review.php?id=" . $row_review['id'] . "' class='btn btn-sm btn-info me-1 text-white'><i class='bi bi-pencil-square'></i> Edit</a>";
                            echo "<a href='hapus_review.php?id=" . $row_review['id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus review ini?\")'><i class='bi bi-trash'></i> Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>