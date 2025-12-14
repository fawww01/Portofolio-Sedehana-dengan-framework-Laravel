<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Perjalanan Prestasi - Fauzan</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/prestasi.css') }}" />

  <!-- Font Awesome (ikon) -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="" crossorigin="anonymous" />

</head>
<body>
  <!-- NAVBAR -->
  <header class="navbar">
    <div class="logo">Portofolio<span class="dot">Fauzan</span></div>
    <nav class="nav-links">
      <a href="/">Beranda</a>
      <a href="/projek">Projek</a>
    </nav>
  </header>

  <!-- HERO / PRESTASI -->
  <main>
    <section class="hero">
      <div class="hero-inner">
      </div>
    </section>

    <section class="prestasi-section" id="prestasi">
      <div class="container">
                <h1 class="site-title">Perjalanan Prestasi Jiujitsu</h1>

        <div class="timeline">
          <!-- timeline items (blade loop used in previous snippet; static fallback here if not using blade) -->
          <div class="timeline-item left">
            <span class="timeline-year">2023</span>
            <div class="timeline-content">
              <img src="{{ asset('images/ajjoc.jpg') }}" alt="AJJOC">
              <h3>AJJOC Prov National 2023 - Juara 3</h3>
              <p>U16 -56 BJJ | 2023</p>
            </div>
          </div>

          <div class="timeline-item right">
            <span class="timeline-year">2024</span>
            <div class="timeline-content">
              <img src="{{ asset('images/untar.jpg') }}" alt="Untar">
              <h3>Untar National Champion 2024 - Juara 2</h3>
              <p>U18 -56 BJJ | 2024</p>
            </div>
          </div>

          <div class="timeline-item left">
            <span class="timeline-year">2024</span>
            <div class="timeline-content">
              <img src="{{ asset('images/DepokBjj.jpg') }}" alt="Depok">
              <h3>Depok Open National 2024 - Juara 3</h3>
              <p>U18 -56 BJJ | 2024</p>
            </div>
          </div>

          <div class="timeline-item right">
            <span class="timeline-year">2025</span>
            <div class="timeline-content">
              <img src="{{ asset('images/sjc.jpg') }}" alt="SJC">
              <h3>SJC National 2025 - Juara 3</h3>
              <p>U18 -56 BJJ | 2025</p>
            </div>
          </div>

          <div class="timeline-item left">
            <span class="timeline-year">2025</span>
            <div class="timeline-content">
              <img src="{{ asset('images/KJI.jpg') }}" alt="KJI">
              <h3>Antar KJI National 2025 - Juara 2</h3>
              <p>U18 -56 BJJ | 2025</p>
            </div>
          </div>

          <div class="timeline-item right">
            <span class="timeline-year">2025</span>
            <div class="timeline-content">
              <img src="{{ asset('images/perangBintang.jpg') }}" alt="Perang Bintang">
              <h3>Perang Bintang National - Juara 2</h3>
              <p>U18 -60 BJJ | 2025</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- GALERI -->
    <section class="gallery-section" id="galeri">
      <div class="container">
        <h2 class="section-title">Galeri Kegiatan</h2>

        <div class="album-controls album-buttons">
          <button data-album="jiujitsu" class="active">Jiujitsu</button>
          <button data-album="hadroh">Hadroh</button>
          <button data-album="memanah">Memanah</button>
        </div>

        <div id="jiujitsu" class="gallery active">
          <img src="{{ asset('images/jiujitsu1.jpg') }}" alt="Jiujitsu 1">
          <img src="{{ asset('images/jiujitsu2.jpg') }}" alt="Jiujitsu 2">
          <img src="{{ asset('images/jiujitsu3.jpg') }}" alt="Jiujitsu 3">
          <img src="{{ asset('images/jiujitsu4.jpg') }}" alt="Jiujitsu 4">
          <img src="{{ asset('images/jiujitsu5.jpg') }}" alt="Jiujitsu 5">
          <img src="{{ asset('images/jiujitsu6.jpg') }}" alt="Jiujitsu 6">
          <img src="{{ asset('images/jiujitsu7.jpg') }}" alt="Jiujitsu 7">
        </div>

        <div id="hadroh" class="gallery">
          <img src="{{ asset('images/hadroh1.jpg') }}" alt="Hadroh 1">
          <img src="{{ asset('images/hadroh2.jpg') }}" alt="Hadroh 2">
          <img src="{{ asset('images/hadroh3.jpg') }}" alt="Hadroh 3">
          <img src="{{ asset('images/hadroh4.jpg') }}" alt="Hadroh 4">
          <img src="{{ asset('images/hadroh5.jpg') }}" alt="Hadroh 5">
          <img src="{{ asset('images/hadroh6.jpg') }}" alt="Hadroh 6">
        </div>

        <div id="memanah" class="gallery">
          <img src="{{ asset('images/memanah1.jpg') }}" alt="Memanah 1">
          <img src="{{ asset('images/memanah2.jpg') }}" alt="Memanah 2">
          <img src="{{ asset('images/memanah3.jpg') }}" alt="Memanah 3">
          <img src="{{ asset('images/memanah4.jpg') }}" alt="Memanah 4">
          <img src="{{ asset('images/memanah5.jpg') }}" alt="Memanah 5">
          <img src="{{ asset('images/memanah6.jpg') }}" alt="Memanah 6">
        </div>
      </div>
    </section>


  <!-- LIGHTBOX -->
  <div id="lightbox" class="lightbox" aria-hidden="true">
    <button id="lightbox-close" class="lightbox-close" aria-label="Tutup">&times;</button>
    <img id="lightbox-img" src="" alt="Foto besar">
  </div>

  <!-- BLUR OVERLAY (anti-screenshot prompt) -->
  <div id="blur-overlay" aria-hidden="true">
    <div class="blur-message">
      <h2>⚠️ Akses Dibatasi</h2>
      <p>Screenshot dan perekaman layar tidak diizinkan untuk melindungi karya orisinal.</p>
    </div>
  </div>

 

      <!-- Tombol Mode Malam/Siang -->
    <button id="themeToggle" class="theme-toggle">
      <i class="fas fa-moon"></i>
    </button>

  <!-- FOOTER -->
  <footer class="site-footer">
    <p>© 2025 Fauzan Ardiansyah | Semua Hak Dilindungi</p>
  </footer>

  <!-- JS -->
  <script src="{{ asset('js/prestasi.js') }}"></script>
</body>
</html>
