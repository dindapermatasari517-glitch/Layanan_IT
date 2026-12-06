<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Layanan - IT Solution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <?php
    include 'koneksi.php';
    ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning d-flex align-items-center" href="index.php">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Logo" width="48" class="me-2">
                IT Solution
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="portfolio.php">Portofolio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="daftar_layanan.php">Daftar Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="py-5">
        <div class="container">
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-success text-white">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong class="me-auto">Sukses!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        Data berhasil disimpan!
                    </div>
                </div>
            </div>

            <div class="card shadow mb-5">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Form Pendaftaran Layanan</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success">Terima kasih sudah menggunakan layanan kami, tunggu hasilnya. Kami akan konfirmasi kembali.</div>
                    <?php endif; ?>
                    <?php
                    // Cek status layanan berdasarkan email (jika ingin lebih spesifik, bisa gunakan session/email login)
                    if (isset($_GET['email'])) {
                        $email = $_GET['email'];
                        $cek = mysqli_query($conn, "SELECT status FROM layanan WHERE email='$email' ORDER BY id DESC LIMIT 1");
                        if ($cek && mysqli_num_rows($cek) > 0) {
                            $row = mysqli_fetch_assoc($cek);
                            if ($row['status'] == 'Selesai') {
                                echo '<div class="alert alert-info">Permintaan pelanggan sudah selesai.</div>';
                            }
                        }
                    }
                    ?>
                    <form method="POST" action="proses_layanan.php">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" class="form-control" name="telepon" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Layanan</label>
                            <select class="form-select" name="layanan" required>
                                <option value="">Pilih Layanan</option>
                                <option value="Pengembangan Web">Pengembangan Web</option>
                                <option value="Aplikasi Mobile">Aplikasi Mobile</option>
                                <option value="Konsultasi IT">Konsultasi IT</option>
                                <option value="Database & Backend">Database & Backend</option>
                            </select>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Daftar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow mb-5">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Review Layanan Kami</h3>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahReview">
                        <i class="bi bi-plus-circle"></i> Tambah Review
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama Pengguna</th>
                                    <th>Review</th>
                                    <th>Rating</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($conn, "SELECT * FROM review ORDER BY id DESC");
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>{$no}</td>";
                                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                    // Menggunakan kolom 'komentar' dari database
                                    echo "<td>" . htmlspecialchars($row['komentar']) . "</td>"; 
                                    // Menggunakan kolom 'penilaian' dari database
                                    echo "<td><span class='text-warning'>" . str_repeat('★', $row['penilaian']) . str_repeat('☆', 5 - $row['penilaian']) . "</span></td>"; 
                                    echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                                    echo "</tr>";
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTambahReview" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Tambah Review Layanan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="proses_review.php">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Penilaian (1-5)</label>
                                    <select class="form-select" name="penilaian" required> 
                                        <option value="">Pilih Penilaian</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Komentar</label>
                                    <textarea class="form-control" rows="3" name="komentar" required></textarea> 
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tipe Review</label>
                                    <select class="form-select" name="tipe" required>
                                        <option value="Kepuasan">Kepuasan</option>
                                        <option value="Pengaduan">Pengaduan</option>
                                    </select>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

            <script>
                // JavaScript untuk menampilkan Toast Notifikasi
                document.addEventListener('DOMContentLoaded', function() {
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.get('success') === '1') {
                        const toastEl = document.getElementById('liveToast');
                        const toast = new bootstrap.Toast(toastEl);
                        toast.show();
                    }
                });
            </script>
        </div>
    </section>
</body>
</html>