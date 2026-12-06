<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami - IT Solution</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>
<body>
  <!-- Navbar Konsisten -->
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
        <li class="nav-item"><a class="nav-link active" href="about.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="portfolio.php">Portofolio</a></li>
        <li class="nav-item"><a class="nav-link" href="daftar_layanan.php">Daftar Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
  <!-- Hero Section About -->
  <section class="py-5 bg-dark text-white position-relative" style="background: url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat; min-height: 320px;">
    <div class="container position-relative z-2">
      <div class="row align-items-center">
        <div class="col-md-7">
          <h1 class="display-4 fw-bold mb-3 text-shadow">Tentang <span class="text-warning">IT Solution</span></h1>
          <p class="lead mb-4 text-shadow">Kami adalah tim <span class="fw-bold text-info">profesional</span> yang berkomitmen menghadirkan <span class="fw-bold text-warning">solusi digital inovatif</span> untuk bisnis Anda. Fokus pada kualitas, inovasi, dan kepuasan klien.</p>
          <ul class="list-unstyled fs-5">
            <li class="mb-2"><i class="bi bi-lightbulb text-warning"></i> Inovasi Teknologi Terkini</li>
            <li class="mb-2"><i class="bi bi-people text-info"></i> Tim Berpengalaman</li>
            <li class="mb-2"><i class="bi bi-award text-success"></i> Portofolio Proyek Nyata</li>
          </ul>
        </div>
        <div class="col-md-5 d-none d-md-block text-end">
          <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=500&q=80" alt="Coding Team" class="img-fluid rounded shadow-lg animate__animated animate__fadeInRight" style="max-height: 220px;">
        </div>
      </div>
    </div>
    <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.5);"></div>
  </section>

  <!-- Visi & Misi -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-5 fw-bold">Visi & Misi</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0 animate__animated animate__fadeInUp">
            <div class="card-body text-center">
              <span class="display-5 text-warning"><i class="bi bi-eye"></i></span>
              <h5 class="card-title fw-bold mt-3">Visi</h5>
              <p class="card-text">Menjadi pemimpin inovasi teknologi di Indonesia dan Asia Tenggara.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0 animate__animated animate__fadeInUp" style="animation-delay: .2s;">
            <div class="card-body text-center">
              <span class="display-5 text-info"><i class="bi bi-bullseye"></i></span>
              <h5 class="card-title fw-bold mt-3">Misi</h5>
              <p class="card-text">Memberikan solusi digital terbaik untuk mendukung pertumbuhan bisnis klien melalui pengembangan perangkat lunak yang handal dan modern.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tim Kami -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-5 fw-bold">Tim Profesional Kami</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 animate__animated animate__fadeInUp">
            <img src="images/tim 1.jpg" class="card-img-top team-img" alt="CEO" style="height:320px;object-fit:contain;background:#fff;cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalAndi">
            <div class="card-body text-center">
              <h5 class="card-title">Dinda Permata Sari</h5>
              <p class="card-text">CEO & Founder</p>
              <span class="badge bg-warning text-dark">Leadership</span>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 animate__animated animate__fadeInUp" style="animation-delay: .2s;">
            <img src="images/tim 2.jpg" class="card-img-top team-img" alt="CTO" style="height:320px;object-fit:contain;background:#fff;cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalSiti">
            <div class="card-body text-center">
              <h5 class="card-title">Siti Rahma</h5>
              <p class="card-text">CTO</p>
              <span class="badge bg-info text-dark">Technology</span>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 animate__animated animate__fadeInUp" style="animation-delay: .4s;">
            <img src="images/tim 3.jpg" class="card-img-top team-img" alt="Lead Developer" style="height:320px;object-fit:contain;background:#fff;cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalBudi">
            <div class="card-body text-center">
              <h5 class="card-title">Budi Santoso</h5>
              <p class="card-text">Lead Developer</p>
              <span class="badge bg-success">Development</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal Profil Tim -->
<div class="modal fade" id="modalAndi" tabindex="-1" aria-labelledby="modalAndiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAndiLabel">Profil Dinda Permata Sari</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group list-group-flush mb-3">
          <li class="list-group-item"><strong>Jabatan:</strong> CEO & Founder</li>
          <li class="list-group-item"><strong>Pendidikan:</strong> S2 Teknik Informatika, Universitas Indonesia</li>
          <li class="list-group-item"><strong>Keahlian:</strong> Manajemen Proyek, Leadership, Bisnis Digital</li>
        </ul>
        <div class="mb-2"><strong>Penghargaan:</strong></div>
        <ul>
          <li>Top 10 Digital Leader Indonesia 2022</li>
          <li>Best Startup Mentor 2020</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalSiti" tabindex="-1" aria-labelledby="modalSitiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalSitiLabel">Profil Siti Rahma</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group list-group-flush mb-3">
          <li class="list-group-item"><strong>Jabatan:</strong> CTO</li>
          <li class="list-group-item"><strong>Pendidikan:</strong> S2 Sistem Informasi, ITB</li>
          <li class="list-group-item"><strong>Keahlian:</strong> Arsitektur Sistem, Cloud Computing, Teknologi Web</li>
        </ul>
        <div class="mb-2"><strong>Penghargaan:</strong></div>
        <ul>
          <li>Women in Tech Award 2021</li>
          <li>Best Cloud Architect 2019</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalBudi" tabindex="-1" aria-labelledby="modalBudiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalBudiLabel">Profil Budi Santoso</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group list-group-flush mb-3">
          <li class="list-group-item"><strong>Jabatan:</strong> Lead Developer</li>
          <li class="list-group-item"><strong>Pendidikan:</strong> S1 Ilmu Komputer, Universitas Gadjah Mada</li>
          <li class="list-group-item"><strong>Keahlian:</strong> Pengembangan Web, Mobile App, Database</li>
        </ul>
        <div class="mb-2"><strong>Penghargaan:</strong></div>
        <ul>
          <li>Best Mobile Developer Indonesia 2023</li>
          <li>Top 5 Web Innovator 2021</li>
        </ul>
      </div>
    </div>
  </div>
</div>

  <!-- Sejarah Perusahaan: Timeline Visual -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Sejarah Perusahaan</h2>
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="timeline">
          <div class="timeline-item mb-5 animate__animated animate__fadeInUp">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <span class="display-6 text-primary"><i class="bi bi-lightbulb"></i></span>
                <div class="fw-bold">2012</div>
              </div>
              <div class="col-md-10">
                <div class="card shadow-sm border-0">
                  <div class="card-body">
                    <h5 class="fw-bold mb-2">Awal Berdiri</h5>
                    <p class="mb-0">IT Solution didirikan oleh sekelompok profesional muda dengan visi menghadirkan solusi teknologi terbaik. Berawal dari ruang kerja kecil, kami mulai mengembangkan aplikasi sederhana untuk UMKM dan startup lokal.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="timeline-item mb-5 animate__animated animate__fadeInUp" style="animation-delay:.2s;">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <span class="display-6 text-success"><i class="bi bi-graph-up-arrow"></i></span>
                <div class="fw-bold">2015</div>
              </div>
              <div class="col-md-10">
                <div class="card shadow-sm border-0">
                  <div class="card-body">
                    <h5 class="fw-bold mb-2">Pertumbuhan & Kepercayaan Klien</h5>
                    <p class="mb-0">IT Solution mulai dipercaya klien besar di bidang keuangan, pendidikan, dan pemerintahan. Inovasi dan komitmen terhadap kualitas menjadi kunci utama dalam setiap proyek.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="timeline-item mb-5 animate__animated animate__fadeInUp" style="animation-delay:.4s;">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <span class="display-6 text-info"><i class="bi bi-phone"></i></span>
                <div class="fw-bold">2017</div>
              </div>
              <div class="col-md-10">
                <div class="card shadow-sm border-0">
                  <div class="card-body">
                    <h5 class="fw-bold mb-2">Ekspansi Layanan</h5>
                    <p class="mb-0">Perusahaan memperluas layanan ke pengembangan aplikasi mobile, cloud computing, dan membangun tim riset untuk teknologi AI dan IoT.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="timeline-item animate__animated animate__fadeInUp" style="animation-delay:.6s;">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <span class="display-6 text-warning"><i class="bi bi-award"></i></span>
                <div class="fw-bold">2025</div>
              </div>
              <div class="col-md-10">
                <div class="card shadow-sm border-0">
                  <div class="card-body">
                    <h5 class="fw-bold mb-2">IT Solution Kini</h5>
                    <p class="mb-0">IT Solution telah membantu ratusan klien dari berbagai sektor, menjadi salah satu perusahaan IT terkemuka di Indonesia. Komitmen inovasi dan solusi digital handal terus menjadi inspirasi bagi tim untuk tumbuh dan memberi dampak positif bagi dunia teknologi.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
.timeline-item {position:relative;}
.timeline-item:before {
  content: '';
  position: absolute;
  left: 40px;
  top: 0;
  bottom: 0;
  width: 4px;
  background: #e9ecef;
  border-radius: 2px;
  z-index: 0;
}
.timeline-item .display-6 {z-index:1;position:relative;}
@media (max-width: 768px) {
  .timeline-item:before {left: 20px;}
}
</style>

  <!-- Animasi Bootstrap & Animate.css & Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>