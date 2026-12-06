<?php
include 'koneksi.php';

// Check if an ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id_layanan = $_GET['id'];

// Fetch the existing data of the service
$query = "SELECT * FROM layanan WHERE id = $id_layanan";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Check if data was found
if (!$data) {
    echo "Data layanan tidak ditemukan.";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $layanan = $_POST['layanan'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $email = $_POST['email'];

    // Update query
    $update_query = "UPDATE layanan SET 
                     nama = '$nama', 
                     layanan = '$layanan', 
                     tanggal = '$tanggal', 
                     status = '$status', 
                     email = '$email' 
                     WHERE id = $id_layanan";

    if (mysqli_query($conn, $update_query)) {
        header("Location: admin.php?status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan - Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4 fw-bold text-center">Edit Data Layanan</h2>
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="edit_layanan.php?id=<?php echo $id_layanan; ?>" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Pengguna</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="layanan" class="form-label">Layanan</label>
                        <input type="text" class="form-control" id="layanan" name="layanan" value="<?php echo htmlspecialchars($data['layanan']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Daftar</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($data['tanggal']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Ditunggu" <?php echo ($data['status'] == 'Ditunggu') ? 'selected' : ''; ?>>Ditunggu</option>
                            <option value="Aktif" <?php echo ($data['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Selesai" <?php echo ($data['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="admin.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>