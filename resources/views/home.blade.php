@extends('layouts.app')

@section('title', 'Beranda - Portofolio Fauzan')

@section('content')

<!-- ===== HERO ===== -->
<section class="hero d-flex flex-column justify-content-center align-items-center text-center" id="hero">
  <div class="hero-content">
    <img src="{{ asset('images/Logofauzan.png') }}" alt="Foto Fauzan" class="hero-img mb-3">
    <h1 class="fw-bold text-white hover-animate">
      Halo, Saya <span class="text-gradient">Fauzan Ardiansyah</span> 
    </h1>
    <p class="lead text-light mt-2 hover-animate">Students • Web Developer • All Design</p>
    <a href="#about" class="btn btn-outline-light mt-4 px-4 py-2 fw-semibold hero-btn">Jelajahi Portofolio</a>
  </div>
</section>

<!-- ===== ABOUT ===== -->
<section id="about" class="about-section text-center">
  <div class="mode-toggle">
    <button id="toggleMode" class="btn-mode">🌙 Malam</button>
  </div>

  <h2 class="section-title hover-move">Tentang Saya</h2>
  <div class="about-card">
    <div class="about-image hover-zoom">
      <img src="{{ asset('images/FotoFauzan.jpg') }}" alt="Foto Fauzan">
    </div>
    <div class="about-description hover-move">
      <h3>Fauzan Ardiansyah</h3>
      <p>
        TTL : Bandung, 01 Januari 2008<br>
        Asal Sekolah : SMKn 7 Baleendah<br>
        Alamat : Reungas Condong, Baleendah<br>
        No Hp : 090602549681<br>
        Slogan : Hidup Ini Hanya Untuk Ibadah
        
      </p>
    </div>
  </div>
</section>

<!-- ===== SKILLS ===== -->
<section id="skills" class="text-center py-5" style="background-color: #fff;">
  <div class="container">
    <h2 class="section-title mb-5 text-dark">Keahlian Saya</h2>
    <div class="skills-grid">
      @foreach ([['html.png','HTML','73%'],['css.png','CSS','70%'],['java-script.png','JavaScript','65%'],['php.png','PHP','70%'],['laravel.png','Laravel','65%'],['ui-ux.png','UI/UX Design','65%']] as [$img, $skill, $percent])
      <div class="skill-card">
        <div class="icon-circle">
          <img src="{{ asset('images/' . $img) }}" alt="{{ $skill }}">
        </div>
        <h5>{{ $skill }}</h5>
        <div class="progress"><div class="progress-bar" style="width: {{ $percent }}"></div></div>
        <p>{{ $percent }}</p>
      </div>
      @endforeach
    </div>

    <div class="skills-buttons">
      <a href="{{ url('/projek') }}" class="btn-gold">Project Saya</a>
      <a href="{{ url('/prestasi') }}" class="btn-gold">Prestasi Saya</a>
    </div>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section id="contact" class="text-center py-5" style="background-color: #fff;">
  <div class="container">
    <h2 class="section-title mb-3" style="color: #d4af37;">Hubungi Saya</h2>
    <p class="text-dark mb-4" style="opacity:0.8;">Terhubung dengan saya di media sosial berikut:</p>
    <div class="social-icons d-flex justify-content-center gap-4">
      <a href="https://www.instagram.com/fzzanar8" target="_blank"><i class="bi bi-instagram"></i></a>
      <a href="https://www.facebook.com/share/1Ffwh4Ecfm/" target="_blank"><i class="bi bi-facebook"></i></a>
      <a href="https://www.tiktok.com/@fzznnv_" target="_blank"><i class="bi bi-tiktok"></i></a>
      <a href="https://github.com/fawww01" target="_blank"><i class="bi bi-github"></i></a>
      <a href="mailto:fauzanardiansyah2008@gmail.com"><i class="bi bi-envelope-fill"></i></a>
    </div>
  </div>
</section>

@endsection
