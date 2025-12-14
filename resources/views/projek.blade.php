<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portofolio Fauzan</title>
  <link rel="stylesheet" href="{{ asset('css/projek.css') }}" />
  <script src="{{ asset('js/projek.js') }}"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body>
  <header class="navbar">
    <div class="logo">Portofolio <span>Fauzan</span></div>
    <ul class="nav-links">
      <li><a href="/">Beranda</a></li>
      <li><a href="/prestasi">Prestasi</a></li>
      <li><a href="#projek" class="active">Projek</a></li>
    </ul>
  </header>

  <section class="header">
    <div class="hero-text">
      <h2>Projek Saya</h2>
      <p>Eksplorasi berbagai karya yang telah saya buat</p>
    </div>
  </section>

  <section id="projek" class="projects">
    <div class="project-card show">
      <img src="images/apk_spp.jpg" alt="Projek 1">
      <h3>Aplikasi Pembayaran SPP</h3>
      <p>Aplikasi manajemen pembayaran sekolah berbasis web dengan dashboard admin interaktif.</p>
      <a href="#" class="btn">Lihat di GitHub</a>
    </div>

    <div class="project-card show">
      <img src="images/apk_laundry.jpg" alt="Projek 2">
      <h3>Sistem Laundry</h3>
      <p>Aplikasi pencatatan transaksi laundry dengan laporan otomatis dan pencetakan nota.</p>
      <a href="#" class="btn">Lihat di GitHub</a>
    </div>

    <div class="project-card show">
      <img src="images/projek3.jpg" alt="Projek 3">
      <h3>Kalkulator Digital</h3>
      <p>Kalkulator modern dengan tampilan minimalis untuk menghitung operasi dasar dengan cepat.</p>
      <a href="#" class="btn">Lihat di GitHub</a>
    </div>
  </section>

  <!-- Tombol Mode -->
  <button id="theme-toggle" class="theme-floating">
    <i class="fa-solid fa-moon"></i>
  </button>
</body>
</html>
