<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Website Resmi Pencak Organisasi 1927 SMK Negeri 6 Jember">
  <meta name="keywords" content="pencak silat, organisasi 1927, smk negeri 6 jember, bela diri">
  <meta name="author" content="Pencak Organisasi 1927">
  <title>Presensi Pencak Organisasi 1927 | SMK Negeri 6 Jember</title>
  
  <!-- Favicon -->
  <link rel="icon" href="img/logo p.o.png" type="image/png">
  
  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Presensi Pencak Organisasi 1927">
  <meta property="og:description" content="Website Resmi Pencak Organisasi 1927 SMK Negeri 6 Jember">
  <meta property="og:image" content="img/logo p.o.png">
  <meta property="og:url" content="https://pencakorganisasi1927.sch.id">
  <meta property="og:type" content="website">
  
  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
  
  <style>
    :root {
      --primary: #C9A227;  
      --secondary: #1A120B; 
      --accent: #3A2E1E;   
      --light: #E5E5CB;     
      --dark: #161616;      
      --text-light: #F5F5F5;
      --text-dark: #333333;
    }
    
    /* Base Styles */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--light);
      color: var(--text-dark);
      line-height: 1.6;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }
    
    /* Preloader */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: var(--secondary);
      z-index: 9999;
      display: flex;
      justify-content: center;
      align-items: center;
      transition: opacity 0.5s ease;
    }
    
    .loader {
      width: 50px;
      height: 50px;
      border: 5px solid var(--primary);
      border-radius: 50%;
      border-top-color: transparent;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      100% { transform: rotate(360deg); }
    }
    
    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }
    
    ::-webkit-scrollbar-track {
      background: var(--light);
    }
    
    ::-webkit-scrollbar-thumb {
      background: var(--primary);
      border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #b38e1f;
    }
    
    /* Navbar */
    .navbar {
      background-color: var(--secondary);
      border-bottom: 3px solid var(--primary);
      transition: all 0.3s ease;
      padding: 10px 0;
    }
    
    .navbar.scrolled {
      padding: 5px 0;
      background-color: rgba(26, 18, 11, 0.98);
      backdrop-filter: blur(10px);
    }
    
    .navbar-brand {
      font-weight: 700;
      color: var(--primary) !important;
      display: flex;
      align-items: center;
      font-size: clamp(0.9rem, 2vw, 1.1rem);
    }
    
    .navbar-brand img {
      height: 40px;
      margin-right: 10px;
      transition: all 0.3s ease;
    }
    
    .nav-link {
      color: var(--light) !important;
      font-weight: 500;
      margin: 0 10px;
      position: relative;
      transition: all 0.3s ease;
      font-size: clamp(0.9rem, 1.1vw, 1rem);
    }
    
    .nav-link:hover,
    .nav-link.active {
      color: var(--primary) !important;
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--primary);
      transition: width 0.3s ease;
    }
    
    .nav-link:hover::after,
    .nav-link.active::after {
      width: 100%;
    }
    
    .navbar-toggler {
      border-color: var(--primary);
      padding: 0.25rem 0.5rem;
    }
    
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(201, 162, 39, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
      width: 1.25em;
      height: 1.25em;
    }
    
    /* Hero Section */
    .hero-section {
      background: linear-gradient(rgba(26, 18, 11, 0.85), rgba(26, 18, 11, 0.85)), 
                  url('img/foto kemakam pahlawan.jpg') no-repeat center center;
      background-size: cover;
      min-height: 100vh;
      color: var(--text-light);
      position: relative;
      overflow: hidden;
      padding-top: 80px;
      display: flex;
      align-items: center;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.5) 100%);
      animation: pulse 8s infinite alternate;
      z-index: 0;
    }
    
    @keyframes pulse {
      0% { opacity: 0.3; }
      100% { opacity: 0.7; }
    }
    
    .hero-content {
      position: relative;
      z-index: 1;
    }
    
    .hero-image {
      width: min(280px, 80%);
      height: min(280px, 80vw);
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid var(--primary);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      transition: all 0.5s ease;
      transform: scale(0.9);
      opacity: 0;
      animation: fadeInScale 1s forwards 0.5s;
    }
    
    @keyframes fadeInScale {
      to {
        transform: scale(1);
        opacity: 1;
      }
    }
    
    .hero-title {
      color: var(--primary);
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      position: relative;
      overflow: hidden;
      font-size: clamp(1.8rem, 5vw, 3.5rem);
      line-height: 1.2;
    }
    
    .hero-title::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 3px;
      background-color: var(--primary);
      animation: underlineExpand 1.5s forwards 1s;
    }
    
    @keyframes underlineExpand {
      to {
        width: 100%;
      }
    }
    
    .hero-subtitle {
      color: var(--light);
      font-weight: 500;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 1s forwards 0.8s;
      font-size: clamp(1.1rem, 2.5vw, 1.8rem);
      margin: 1rem 0 1.5rem;
    }
    
    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .btn-hero {
      background-color: var(--primary);
      color: var(--secondary);
      font-weight: 600;
      border: none;
      padding: 12px 35px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 1s forwards 1s;
      font-size: clamp(0.9rem, 1.2vw, 1.1rem);
      border-radius: 50px;
      box-shadow: 0 4px 15px rgba(201, 162, 39, 0.4);
    }
    
    .btn-hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: 0.5s;
    }
    
    .btn-hero:hover {
      background-color: var(--light);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      color: var(--secondary);
    }
    
    .btn-hero:hover::before {
      left: 100%;
    }
    
    /* Floating Elements */
    .floating-element {
      position: absolute;
      background-color: rgba(201, 162, 39, 0.2);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
    }
    
    .floating-1 {
      width: 100px;
      height: 100px;
      top: 20%;
      left: 10%;
      animation: float 8s ease-in-out infinite;
    }
    
    .floating-2 {
      width: 150px;
      height: 150px;
      bottom: 15%;
      right: 10%;
      animation: float 10s ease-in-out infinite 2s;
    }
    
    .floating-3 {
      width: 80px;
      height: 80px;
      top: 60%;
      left: 15%;
      animation: float 7s ease-in-out infinite 1s;
    }
    
    @keyframes float {
      0%, 100% {
        transform: translateY(0) rotate(0deg);
      }
      50% {
        transform: translateY(-20px) rotate(5deg);
      }
    }
    
    /* Section Common Styles */
    .section {
      padding: 5rem 0;
      position: relative;
    }
    
    .section-title {
      color: var(--secondary);
      position: relative;
      display: inline-block;
      font-size: clamp(1.8rem, 3vw, 2.5rem);
      margin-bottom: 3rem;
      text-align: center;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      width: 80px;
      height: 4px;
      background-color: var(--primary);
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
    }
    
    /* Sejarah Section */
    .sejarah-section {
      background-color: var(--light);
    }
    
    .sejarah-text {
      background-color: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border-left: 4px solid var(--primary);
      font-size: clamp(0.95rem, 1.1vw, 1.05rem);
      text-align: justify;
    }
    
    .sejarah-text::first-letter {
      font-size: 2.5rem;
      font-weight: bold;
      color: var(--primary);
      float: left;
      margin-right: 10px;
      line-height: 0.8;
      margin-top: 5px;
    }
    
    /* Galeri Section */
    .galeri-section {
      background: linear-gradient(to bottom, var(--light), var(--accent));
    }
    
    .galeri-title {
      color: var(--secondary);
    }
    
    .card {
      border: none;
      border-radius: 10px;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      background-color: var(--secondary);
      transform: translateY(50px);
      opacity: 0;
      height: 100%;
    }
    
    .card.animated {
      animation: fadeInUp 0.8s forwards;
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }
    
    .card-img-top {
      height: 200px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .card:hover .card-img-top {
      transform: scale(1.1);
    }
    
    .card-body {
      color: var(--light);
      padding: 1.5rem;
    }
    
    .card-title {
      color: var(--primary);
      font-weight: 600;
      font-size: clamp(1.1rem, 1.3vw, 1.3rem);
      margin-bottom: 0.75rem;
    }
    
    .card-text {
      font-size: clamp(0.9rem, 1.1vw, 1rem);
      margin-bottom: 1rem;
    }
    
    /* Lightbox Override */
    .lightbox .lb-image {
      border: 5px solid var(--primary);
      border-radius: 5px;
    }
    
    .lb-data .lb-close {
      filter: brightness(0) invert(1);
    }
    
    /* Kontak Section */
    .kontak-section {
      background-color: var(--accent);
      color: var(--light);
    }
    
    .kontak-form {
      background-color: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 10px;
      padding: 2rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .form-control {
      background-color: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: var(--light);
      padding: 0.75rem 1rem;
      margin-bottom: 1.5rem;
    }
    
    .form-control:focus {
      background-color: rgba(255, 255, 255, 0.2);
      border-color: var(--primary);
      color: var(--light);
      box-shadow: 0 0 0 0.25rem rgba(201, 162, 39, 0.25);
    }
    
    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }
    
    .btn-kontak {
      background-color: var(--primary);
      color: var(--secondary);
      font-weight: 600;
      padding: 0.75rem 2rem;
      border: none;
      transition: all 0.3s ease;
    }
    
    .btn-kontak:hover {
      background-color: var(--light);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .kontak-info {
      margin-top: 2rem;
    }
    
    .kontak-item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 1.5rem;
    }
    
    .kontak-icon {
      background-color: var(--primary);
      color: var(--secondary);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      flex-shrink: 0;
    }
    
    /* Footer */
    .footer {
      background-color: var(--secondary);
      color: var(--light);
      border-top: 3px solid var(--primary);
      padding: 3rem 0 1rem;
    }
    
    .footer-logo {
      height: 80px;
      transition: transform 0.5s ease;
      margin-bottom: 1.5rem;
    }
    
    .footer-logo:hover {
      transform: rotate(15deg) scale(1.1);
    }
    
    .footer-title {
      font-size: clamp(1.5rem, 2vw, 1.8rem);
      margin-bottom: 1.5rem;
      color: var(--primary);
    }
    
    .social-icons {
      margin-bottom: 1.5rem;
    }
    
    .social-icons a {
      color: var(--light);
      font-size: 1.5rem;
      margin: 0 10px;
      transition: all 0.3s ease;
      display: inline-block;
    }
    
    .social-icons a:hover {
      color: var(--primary);
      transform: translateY(-5px) rotate(10deg);
    }
    
    .footer-links {
      margin-bottom: 1.5rem;
    }
    
    .footer-links a {
      color: var(--light);
      text-decoration: none;
      transition: all 0.3s ease;
      position: relative;
      margin: 0 10px;
      font-size: clamp(0.9rem, 1.1vw, 1rem);
    }
    
    .footer-links a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -2px;
      left: 0;
      background-color: var(--primary);
      transition: width 0.3s ease;
    }
    
    .footer-links a:hover::after {
      width: 100%;
    }
    
    .copyright {
      color: var(--primary);
      font-size: 0.9rem;
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(201, 162, 39, 0.3);
    }
    
    /* Back to Top Button */
    .back-to-top {
      background-color: var(--primary);
      color: var(--secondary);
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 999;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
    }
    
    .back-to-top.active {
      opacity: 1;
      visibility: visible;
    }
    
    .back-to-top:hover {
      background-color: var(--light);
      transform: translateY(-5px);
    }
    
    /* Responsive Adjustments */
    @media (max-width: 1199.98px) {
      .section {
        padding: 4rem 0;
      }
    }
    
    @media (max-width: 991.98px) {
      .navbar-collapse {
        background-color: var(--secondary);
        padding: 1rem;
        margin-top: 0.5rem;
        border-radius: 5px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      }
      
      .nav-link {
        margin: 0.5rem 0;
        padding: 0.5rem 0;
      }
      
      .hero-section {
        text-align: center;
        padding-top: 70px;
      }
      
      .hero-content .row {
        flex-direction: column-reverse;
      }
      
      .hero-image {
        margin-bottom: 2rem;
      }
      
      .sejarah-text {
        padding: 1.5rem;
      }
    }
    
    @media (max-width: 767.98px) {
      .section {
        padding: 3rem 0;
      }
      
      .section-title {
        margin-bottom: 2rem;
      }
      
      .card-img-top {
        height: 180px;
      }
      
      .kontak-form {
        padding: 1.5rem;
      }
      
      .footer-logo {
        height: 60px;
      }
      
      .footer-links a {
        display: block;
        margin: 0.5rem 0;
        text-align: center;
      }
      
      .back-to-top {
        width: 40px;
        height: 40px;
        bottom: 20px;
        right: 20px;
      }
    }
    
    @media (max-width: 575.98px) {
      .navbar-brand img {
        height: 30px;
      }
      
      .hero-title {
        font-size: 1.8rem;
      }
      
      .hero-subtitle {
        font-size: 1.2rem;
      }
      
      .btn-hero {
        padding: 10px 25px;
      }
      
      .sejarah-text::first-letter {
        font-size: 2rem;
      }
      
      .card-img-top {
        height: 150px;
      }
      
      .kontak-icon {
        width: 35px;
        height: 35px;
        font-size: 0.9rem;
      }
      
      .social-icons a {
        font-size: 1.2rem;
        margin: 0 8px;
      }
    }
    
    @media (max-width: 400px) {
      .hero-title {
        font-size: 1.5rem;
      }
      
      .hero-subtitle {
        font-size: 1rem;
      }
      
      .section-title {
        font-size: 1.5rem;
      }
      
      .card-img-top {
        height: 130px;
      }
    }
    
    /* Print Styles */
    @media print {
      .navbar, .back-to-top, .btn {
        display: none !important;
      }
      
      body {
        background-color: white;
        color: black;
        font-size: 12pt;
      }
      
      .hero-section {
        min-height: auto;
        padding: 2rem 0;
        background: none;
        color: black;
      }
      
      .hero-title {
        color: black;
        text-shadow: none;
      }
      
      .section {
        page-break-before: avoid;
        padding: 1rem 0;
      }
      
      .card {
        box-shadow: none;
        border: 1px solid #ddd;
        page-break-inside: avoid;
      }
    }
  </style>
</head>
<body>

<!-- Preloader -->
<div id="preloader">
  <div class="loader"></div>
</div>

<!-- Floating Background Elements -->
<div class="floating-element floating-1"></div>
<div class="floating-element floating-2"></div>
<div class="floating-element floating-3"></div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="img/logo p.o.png" alt="Logo Pencak Organisasi">
      PENCAK ORGANISASI 1927
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="#sejarah">Sejarah</a></li>
        <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section" id="beranda">
  <div class="container hero-content">
    <div class="row align-items-center">
      <div class="col-lg-5 text-center mb-5 mb-lg-0">
        <img src="img/mas yanto.jpg" alt="Pelatih Pencak Organisasi" class="hero-image img-fluid">
      </div>
      <div class="col-lg-7 text-center text-lg-start">
        <h1 class="hero-title animate__animated animate__fadeInDown">PRESENSI PENCAK ORGANISASI</h1>
        <h3 class="hero-subtitle animate__animated animate__fadeIn animate__delay-1s">SMK NEGERI 6 JEMBER</h3>
        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
          <a href="#kegiatan" class="btn btn-hero btn-lg animate__animated animate__fadeIn animate__delay-1s">
            <i class="fas fa-arrow-right me-2"></i>Lihat Kegiatan
          </a>
          <a href="#kontak" class="btn btn-hero btn-lg animate__animated animate__fadeIn animate__delay-1s" style="animation-delay: 1.2s;">
            <i class="fas fa-envelope me-2"></i>Hubungi Kami
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Sejarah Section -->
<section class="section sejarah-section" id="sejarah">
  <div class="container">
    <h2 class="section-title animate__animated">Sejarah Pencak Organisasi</h2>
    <div class="row align-items-center">
      <div class="col-lg-4 text-center mb-5 mb-lg-0 animate__animated">
        <img src="img/logo p.o.png" alt="Logo Pencak Organisasi" class="img-fluid mb-4" style="max-height: 250px;">
        <div class="mt-4">
          <h4 class="text-primary fw-bold">MAYOR JENDRAL IMAM SOEJA'I</h4>
          <p class="text-muted">Pendiri Pencak Organisasi 1927</p>
        </div>
      </div>
      <div class="col-lg-8 animate__animated">
        <div class="sejarah-text">
          <p>
            Selamat Datang di Perguruan Silat "Pencak Organisasi". Disini kalian akan diberitahu tentang sejarah Pencak Organisasi 1927.
            Pencak Organisasi berdiri di kota Lumajang, pada tanggal 27 Agustus 1927, didirikan oleh seorang pahlawan yang bernama
            MAYOR JENDRAL IMAM SOEJA'I, beliau seorang pahlawan yang pada masa itu berjuang untuk bangsa kita Indonesia. 
          </p>
          <p>
            Bapak Imam Soeja'i mendirikan perguruan silat pencak organisasi sebagai gerakan yang "Bawah Tanah" yang menentang penjajah.
            Pencak Organisasi berdiri di desa Tempeh Kabupaten Lumajang dan sejak itu telah melahirkan banyak pesilat-pesilat handal
            yang mengharumkan nama bangsa.
          </p>
          <p>
            Pada tahun 1950-an, Pencak Organisasi mulai berkembang ke berbagai daerah di Jawa Timur, termasuk Jember. Di SMK Negeri 6 Jember,
            Pencak Organisasi menjadi salah satu ekstrakurikuler unggulan yang tidak hanya mengajarkan bela diri tetapi juga nilai-nilai
            kebangsaan, disiplin, dan karakter.
          </p>
          <p>
            Saat ini, Pencak Organisasi 1927 terus melestarikan warisan budaya bangsa melalui pendidikan silat yang mengedepankan
            sportivitas, persaudaraan, dan pengembangan diri. Kami bangga menjadi bagian dari sejarah panjang ini dan berkomitmen
            untuk terus melahirkan generasi pesilat yang berprestasi dan berkarakter.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Galeri Kegiatan Section -->
<section class="section galeri-section" id="kegiatan">
  <div class="container">
    <h2 class="section-title galeri-title animate__animated">Galeri Kegiatan</h2>
    <div class="row g-4">
      <!-- 1 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto sejawa bali.jpg" data-lightbox="galeri" data-title="Juara Umum 1 - P.O Beraksi Sejawa-Bali">
            <img src="img/foto sejawa bali.jpg" class="card-img-top" alt="Juara Umum 1">
          </a>
          <div class="card-body">
            <h5 class="card-title">Juara Umum 1</h5>
            <p class="card-text">P.O Beraksi Sejawa-Bali</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>15 Maret 2023</small>
          </div>
        </div>
      </div>
      <!-- 2 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto juara umum.jpg" data-lightbox="galeri" data-title="Piala Kejuaraan - Jember P.O Beraksi">
            <img src="img/foto juara umum.jpg" class="card-img-top" alt="Piala Jember">
          </a>
          <div class="card-body">
            <h5 class="card-title">Piala Kejuaraan</h5>
            <p class="card-text">Piala yang didapat di Jember P.O Beraksi</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>22 April 2023</small>
          </div>
        </div>
      </div>
      <!-- 3 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto juara 1 seni.jpg" data-lightbox="galeri" data-title="Juara 1 Seni - Penampilan seni terbaik">
            <img src="img/foto juara 1 seni.jpg" class="card-img-top" alt="Juara Seni">
          </a>
          <div class="card-body">
            <h5 class="card-title">Juara 1 Seni</h5>
            <p class="card-text">Penampilan seni terbaik</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>5 Mei 2023</small>
          </div>
        </div>
      </div>
      <!-- 4 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto tampil job fair.jpg" data-lightbox="galeri" data-title="Penampilan Jobfair - Acara Jobfair SMK Negeri 6 Jember">
            <img src="img/foto tampil job fair.jpg" class="card-img-top" alt="Jobfair">
          </a>
          <div class="card-body">
            <h5 class="card-title">Penampilan Jobfair</h5>
            <p class="card-text">Penampilan seni di acara Jobfair</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>12 Juni 2023</small>
          </div>
        </div>
      </div>
      <!-- 5 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto kejuaraan chsmpionship jember.jpg" data-lightbox="galeri" data-title="Juara Umum - Kejuaraan di Gor Kaliwates Jember">
            <img src="img/foto kejuaraan chsmpionship jember.jpg" class="card-img-top" alt="Gor Kaliwates">
          </a>
          <div class="card-body">
            <h5 class="card-title">Juara Umum</h5>
            <p class="card-text">Juara Umum di Gor Kaliwates Jember</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>30 Juli 2023</small>
          </div>
        </div>
      </div>
      <!-- 6 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto lumajang.jpg" data-lightbox="galeri" data-title="Kejuaraan Lumajang - Peserta kejuaraan di Lumajang">
            <img src="img/foto lumajang.jpg" class="card-img-top" alt="Kejuaraan Lumajang">
          </a>
          <div class="card-body">
            <h5 class="card-title">Kejuaraan Lumajang</h5>
            <p class="card-text">Peserta kejuaraan di Lumajang</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>18 Agustus 2023</small>
          </div>
        </div>
      </div>
      <!-- 7 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto kemakam pahlawan .jpg" data-lightbox="galeri" data-title="Makam Pendiri - Kemakam pahlawan yang mendirikan P.O">
            <img src="img/foto kemakam pahlawan .jpg" class="card-img-top" alt="Kemakam Pahlawan">
          </a>
          <div class="card-body">
            <h5 class="card-title">Makam Pendiri</h5>
            <p class="card-text">Kemakam pahlawan yang mendirikan P.O</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>27 Agustus 2023</small>
          </div>
        </div>
      </div>
      <!-- 8 -->
      <div class="col-12 col-sm-6 col-lg-3 col-md-6">
        <div class="card h-100">
          <a href="img/foto popda.jpg" data-lightbox="galeri" data-title="Popda XIV - Peserta Pekan Olahraga Pelajar Daerah">
            <img src="img/foto popda.jpg" class="card-img-top" alt="Popda XIV">
          </a>
          <div class="card-body">
            <h5 class="card-title">Popda XIV</h5>
            <p class="card-text">Peserta Pekan Olahraga Pelajar Daerah</p>
            <small class="text-light opacity-75"><i class="fas fa-calendar-alt me-2"></i>10 September 2023</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Kontak Section -->
<section class="section kontak-section" id="kontak">
  <div class="container">
    <h2 class="section-title text-light animate__animated">Hubungi Kami</h2>
    <div class="row">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <div class="kontak-form">
          <h3 class="text-center text-light mb-4">Kirim Pesan</h3>
          <form id="formKontak">
            <div class="mb-3">
              <input type="text" class="form-control" id="nama" placeholder="Nama Lengkap" required>
            </div>
            <div class="mb-3">
              <input type="email" class="form-control" id="email" placeholder="Alamat Email" required>
            </div>
            <div class="mb-3">
              <input type="tel" class="form-control" id="telepon" placeholder="Nomor Telepon">
            </div>
            <div class="mb-3">
              <textarea class="form-control" id="pesan" rows="5" placeholder="Pesan Anda" required></textarea>
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-kontak">
                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
              </button>
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="kontak-info">
          <h3 class="text-center text-light mb-4">Informasi Kontak</h3>
          <div class="kontak-item">
            <div class="kontak-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
              <h5 class="text-primary">Lokasi</h5>
              <p class="text-light mb-0">SMK Negeri 6 Jember<br>Jl. Mastrip No. 109, Jember, Jawa Timur</p>
            </div>
          </div>
          <div class="kontak-item">
            <div class="kontak-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <div>
              <h5 class="text-primary">Telepon</h5>
              <p class="text-light mb-0"> Mas Yanto: +62 815-2826-3782</p>
            </div>
          </div>
          <div class="kontak-item">
            <div class="kontak-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div>
              <h5 class="text-primary">Email</h5>
              <p class="text-light mb-0">pencakorganisasi1927@smkn6jember.sch.id<br>po1927.jember@gmail.com</p>
            </div>
          </div>
          <div class="kontak-item">
            <div class="kontak-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div>
              <h5 class="text-primary">Jam Latihan</h5>
              <p class="text-light mb-0">Rabu: 15.00-17.00 WIB<br>Sabtu: 14.00-17.00 WIB</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <img src="img/logo p.o.png" alt="Logo Pencak Organisasi" class="footer-logo">
        <h3 class="footer-title">PENCAK ORGANISASI 1927</h3>
        
        <div class="social-icons">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
        
        <div class="footer-links">
          <a href="#beranda">Beranda</a>
          <a href="#sejarah">Sejarah</a>
          <a href="#kegiatan">Kegiatan</a>
          <a href="#kontak">Kontak</a>
          <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Kebijakan Privasi</a>
        </div>
        
        <div class="copyright">
          &copy; <span id="tahun"></span> Pencak Organisasi 1927. Semua Hak Dilindungi.
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Privacy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="privacyModalLabel">Kebijakan Privasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h6>1. Pengumpulan Informasi</h6>
        <p>Kami mengumpulkan informasi yang Anda berikan secara sukarela melalui formulir kontak, termasuk nama, alamat email, dan nomor telepon.</p>
        
        <h6>2. Penggunaan Informasi</h6>
        <p>Informasi yang kami kumpulkan digunakan untuk:</p>
        <ul>
          <li>Merespons pertanyaan dan permintaan Anda</li>
          <li>Mengirim informasi tentang kegiatan Pencak Organisasi 1927</li>
          <li>Meningkatkan layanan kami</li>
        </ul>
        
        <h6>3. Perlindungan Informasi</h6>
        <p>Kami menerapkan langkah-langkah keamanan yang wajar untuk melindungi informasi pribadi Anda dari akses, penggunaan, atau pengungkapan yang tidak sah.</p>
        
        <h6>4. Pembaruan Kebijakan</h6>
        <p>Kebijakan privasi ini dapat diperbarui dari waktu ke waktu. Versi terbaru akan selalu tersedia di halaman ini.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  // Preloader
  window.addEventListener('load', function() {
    const preloader = document.getElementById('preloader');
    setTimeout(function() {
      preloader.style.opacity = '0';
      setTimeout(function() {
        preloader.style.display = 'none';
      }, 500);
    }, 1000);
  });

  // Set tahun copyright
  document.getElementById('tahun').textContent = new Date().getFullYear();

  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    const backToTop = document.querySelector('.back-to-top');
    
    if (window.scrollY > 100) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    
    // Back to top button
    if (window.scrollY > 300) {
      backToTop.classList.add('active');
    } else {
      backToTop.classList.remove('active');
    }
    
    // Animate elements when they come into view
    animateOnScroll('.animate__animated');
    animateOnScroll('.card');
  });

  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Close mobile menu when clicking a link
      const navbarCollapse = document.querySelector('.navbar-collapse');
      if (navbarCollapse.classList.contains('show')) {
        new bootstrap.Collapse(navbarCollapse).hide();
      }
      
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      
      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        const offset = 70;
        const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - offset;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });

  // Form submission
  document.getElementById('formKontak').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Simulate form submission
    Swal.fire({
      icon: 'success',
      title: 'Pesan Terkirim!',
      text: 'Terima kasih atas pesan Anda. Kami akan segera menghubungi Anda.',
      confirmButtonColor: '#C9A227'
    });
    
    // Reset form
    this.reset();
  });

  // Lightbox configuration
  lightbox.option({
    'resizeDuration': 200,
    'wrapAround': true,
    'positionFromTop': 100,
    'albumLabel': 'Gambar %1 dari %2'
  });

  // Close mobile menu when clicking outside
  document.addEventListener('click', function(event) {
    const navbarCollapse = document.querySelector('.navbar-collapse');
    const navbarToggler = document.querySelector('.navbar-toggler');
    
    if (navbarCollapse.classList.contains('show') && 
        !event.target.closest('.navbar-collapse') && 
        event.target !== navbarToggler) {
      new bootstrap.Collapse(navbarCollapse).hide();
    }
  });

  // Floating elements animation
  function animateFloatingElements() {
    const elements = document.querySelectorAll('.floating-element');
    elements.forEach(element => {
      const randomX = Math.random() * 20 - 10;
      const randomY = Math.random() * 20 - 10;
      element.style.transform = `translate(${randomX}px, ${randomY}px)`;
    });
    
    setTimeout(animateFloatingElements, 3000);
  }
  
  // Start floating elements animation
  animateFloatingElements();

  // Animate elements on scroll
  function animateOnScroll(selector) {
    const elements = document.querySelectorAll(selector);
    
    elements.forEach(element => {
      const elementTop = element.getBoundingClientRect().top;
      const windowHeight = window.innerHeight;
      
      if (elementTop < windowHeight - 100) {
        if (element.classList.contains('card')) {
          element.classList.add('animated');
        } else {
          const animationClass = element.classList[1].split('animate__animated ')[1];
          if (animationClass) {
            element.classList.add(animationClass);
          }
        }
      }
    });
  }
  // Trigger scroll event on load
  window.dispatchEvent(new Event('scroll'));
</script>
</body>
</html>