<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Blog - IT Solution</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9fafb;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card img {
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      height: 200px;
      object-fit: cover;
    }
    .btn-primary {
      border-radius: 30px;
      padding: 6px 16px;
    }
    h2 {
      font-weight: 700;
      color: #333;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand fw-bold text-warning d-flex align-items-center" href="index.php">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Logo" width="40" class="me-2">
        IT Solution
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Layanan</a></li>
          <li class="nav-item"><a class="nav-link" href="portfolio.php">Portofolio</a></li>
          <li class="nav-item"><a class="nav-link" href="daftar_layanan.php">Daftar Layanan</a></li>
          <li class="nav-item"><a class="nav-link active" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Blog Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="mb-5 text-center">Artikel Terbaru</h2>
      <div class="row g-4">

        <!-- Artikel 1 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600&q=80" class="card-img-top" alt="Website Responsif">
            <div class="card-body">
              <h5 class="card-title">Pentingnya Website Responsif</h5>
              <p class="card-text">Website responsif memastikan tampilan optimal di semua perangkat, meningkatkan kepuasan pengguna dan konversi bisnis Anda.</p>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBlog1">Baca Selengkapnya</button>
            </div>
          </div>
        </div>

        <!-- Artikel 2 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?w=600&q=80" class="card-img-top" alt="Pengembang Aplikasi">
            <div class="card-body">
              <h5 class="card-title">Tips Memilih Perusahaan Aplikasi</h5>
              <p class="card-text">Pilih partner IT yang berpengalaman, portofolio jelas, dan mampu memahami kebutuhan bisnis Anda secara menyeluruh.</p>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBlog2">Baca Selengkapnya</button>
            </div>
          </div>
        </div>

        <!-- Artikel 3 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600&q=80" class="card-img-top" alt="Keamanan Siber">
            <div class="card-body">
              <h5 class="card-title">Mengapa Keamanan Siber Penting</h5>
              <p class="card-text">Serangan siber dapat merugikan reputasi dan keuangan perusahaan. Inilah alasan mengapa keamanan IT sangat penting.</p>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBlog3">Baca Selengkapnya</button>
            </div>
          </div>
        </div>

        <!-- Artikel 4 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <img src="images/cloud_computing.jpg" class="img-fluid rounded mb-3" alt="Cloud Computing"> 
            <div class="card-body">
              <h5 class="card-title">Cloud Computing: Solusi Efisiensi</h5>
              <p class="card-text">Cloud memungkinkan bisnis menghemat biaya infrastruktur dan meningkatkan fleksibilitas dalam pengelolaan data.</p>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBlog4">Baca Selengkapnya</button>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
  <div class="card h-100">
    <img src="images/artificial_intelligence.jpg" class="card-img-top" alt="Artificial Intelligence">
    <div class="card-body">
      <h5 class="card-title">Artificial Intelligence: Masa Depan</h5>
      <p class="card-text">AI kini hadir di berbagai bidang, mulai dari chatbot, analisis data, hingga personalisasi pengalaman pelanggan.</p>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBlog5">Baca Selengkapnya</button>
    </div>
  </div>
</div>

  <!-- Modal Artikel -->
  <!-- Modal 1 -->
  <div class="modal fade" id="modalBlog1" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Pentingnya Website Responsif</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&q=80" class="img-fluid rounded mb-3">
          <p>Website responsif adalah website yang menyesuaikan tampilan di berbagai perangkat, sehingga pengalaman pengguna tetap optimal baik di desktop, tablet, maupun smartphone.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="modalBlog2" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tips Memilih Perusahaan Aplikasi</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?w=800&q=80" class="img-fluid rounded mb-3">
          <p>Memilih perusahaan pengembang aplikasi yang tepat sangat penting untuk kesuksesan bisnis Anda. Pastikan perusahaan tersebut memiliki portofolio jelas, tim berpengalaman, serta mampu memahami kebutuhan spesifik bisnis Anda.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 3 -->
  <div class="modal fade" id="modalBlog3" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Mengapa Keamanan Siber Penting</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80" class="img-fluid rounded mb-3">
          <p>Serangan siber dapat menyebabkan kerugian besar bagi bisnis, baik secara finansial maupun reputasi. Dengan sistem keamanan siber yang kuat, perusahaan dapat melindungi data pelanggan dan menjaga kepercayaan publik.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalBlog4" tabindex="-1" aria-labelledby="modalBlog4Label" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalBlog4Label">Cloud Computing: Solusi Efisiensi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img src="images/cloud_computing.jpg" class="img-fluid rounded mb-3" alt="Cloud Computing">
        <p>Cloud computing memungkinkan perusahaan mengurangi biaya infrastruktur IT sekaligus meningkatkan fleksibilitas dalam pengelolaan data. Data dapat diakses kapan saja, dari mana saja, dengan tingkat keamanan yang tinggi.</p>
      </div>
    </div>
  </div>
</div>
  <!-- Modal 5 -->
  <div class="modal fade" id="modalBlog5" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Artificial Intelligence: Masa Depan</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="images/artificial_intelligence.jpg" class="card-img-top" alt="Artificial Intelligence">
          <p>Kecerdasan buatan (AI) membantu bisnis mengambil keputusan lebih cepat dan akurat. Dari chatbot, analisis data besar, hingga deteksi penipuan—AI adalah kunci masa depan bisnis digital.</p>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
