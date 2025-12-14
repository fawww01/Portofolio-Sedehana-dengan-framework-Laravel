<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio Fauzan')</title>

    <!-- Hubungkan ke file CSS di public/css -->
    <link rel="stylesheet" href="{{ asset(path: 'css/style.css') }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/LogoFauzan.jpg') }}" type="image/jpg">

    <!-- Bootstrap & Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Lottie -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>

<body>
    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar initial fixed-top">
      <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand d-flex align-items-center fw-semibold" href="#">
          <img src="{{ asset('images/Logofauzan.png') }}" alt="Logo" class="nav-logo me-2">
          <span>Portofolio Fauzan</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav align-items-center">
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- ===== ISI HALAMAN ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="footer-hover text-center py-4" style="background: #000; color: #d4af37; cursor: pointer;">
        <div class="footer-content">
            <small>© 2025 Fauzan Ardiansyah | By Support ChatGpt, menggunakan Framework Laravel 12</small>
            <div class="footer-links mt-2">
                <a href="#privacy">Privacy</a> | 
                <a href="#terms">Terms</a> | 
                <a href="#security">Security</a>
            </div>
        </div>
    </footer>

    <!-- Script eksternal -->
    <script src="{{ asset(path: 'js/script.js') }}"></script>
</body>
</html>
