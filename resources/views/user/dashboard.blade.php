<!DOCTYPE html>
@php($u = Auth::user())

<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Melo Learn</title>

  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            poppins: ['Poppins', 'sans-serif'],
          },
        }
      }
    }
  </script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-image: url('asset/user/landinng.jpg'); 
      padding-top: 4rem; 
      overflow-x: hidden;
    }

    .hero-bg {
      position: relative;
      background-color: #80A1BA;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      overflow: hidden;
    }

    .section-kenapa {
      position: relative;
      background-color: #91C4C3;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      overflow: hidden;
    }

    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    
    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    
    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

   
    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.8);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
      }
      40% {
        transform: translateY(-10px);
      }
      60% {
        transform: translateY(-5px);
      }
    }

    
    @keyframes pulse {
      0% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
      100% {
        transform: scale(1);
      }
    }

    
    header {
      animation: fadeInUp 1s ease-out;
    }


    .swiper {
      animation: fadeInUp 1.5s ease-out 0.5s both;
    }

    
    .swiper-buttons button {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .swiper-buttons button:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
      animation: pulse 0.6s infinite;
    }

   
    .hero-bg h1 {
      animation: slideInLeft 1s ease-out 1s both;
    }
    .hero-bg p {
      animation: slideInLeft 1s ease-out 1.2s both;
    }
    .hero-bg .hero-circle {
      animation: scaleIn 1s ease-out 1.5s both;
    }

    
    .section-kenapa h2 {
      animation: bounce 1s ease-out 0.5s both;
    }
    .section-kenapa .grid-item:nth-child(1) {
      animation: slideInLeft 1s ease-out 1s both;
    }
    .section-kenapa .grid-item:nth-child(2) {
      animation: slideInRight 1s ease-out 1.2s both;
    }
    .section-kenapa .grid-item:nth-child(3) {
      animation: slideInLeft 1s ease-out 1.4s both;
    }
    .section-kenapa .grid-item:nth-child(4) {
      animation: slideInRight 1s ease-out 1.6s both;
    }

  
    .swiper-slide img {
      transition: transform 0.3s ease;
    }
    .swiper-slide:hover img {
      transform: scale(1.05);
    }

    .grid-item {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .grid-item:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .review-section {
      background-image: url('./asset/user/Wireframe.png');
      background-size: cover;
      background-position: center;
      color: #444;
      user-select: none;
      padding: 40px 0 60px;
    }

    .review-section .title-box {
      max-width: 600px;
      margin: 0 auto 30px;
      background: #B4DEBD;
      padding: 10px 0;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 8px 15px rgba(0,0,0,0.15);
      animation: titleFadeIn 1s ease-out;
    }

    @keyframes titleFadeIn {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .review-section .title-inner {
      display: inline-block;
      background: white;
      border-radius: 30px;
      padding: 18px 150px;
      border: 1px solid #333;
      font-size: 24px;
      font-weight: 600;
      color: #565656;
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
      user-select: none;
    }

    .review-section .slider-wrapper {
      width: 100vw;
      overflow: hidden;
      position: relative;
      padding: 20px 0 60px;
      background: transparent;
      perspective: 1000px;
    }

    .review-section .slider-track {
      display: flex;
      gap: 48px;
      width: max-content;
      padding-left: 24px;
      padding-right: 24px;
      transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .review-section .slide {
      background: white;
      width: 280px;
      aspect-ratio: 1 / 1;
      border-radius: 30px;
      padding: 30px 30px 25px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      cursor: pointer;
      transition: transform 0.8s ease-in-out, box-shadow 0.3s ease, opacity 0.8s ease, filter 0.3s ease;
      position: relative;
      flex-shrink: 0;
      border: 10px solid #B4DEBD;
      opacity: 0.6;
      transform-style: preserve-3d;
      transform-origin: center;
      filter: blur(1px);
    }

    .review-section .slide.center {
      box-shadow: 0 6px 16px rgba(0,0,0,0.15), 0 0 20px rgba(161, 201, 185, 0.5);
      animation: pulseGlow 2s ease-in-out infinite, slideEnter 0.8s ease-out;
      opacity: 1;
      transform: scale(1) rotateY(0deg);
      filter: blur(0);
      z-index: 5;
    }

    .review-section .slide.left {
      transform: scale(0.95) rotateY(-10deg);
      opacity: 0.8;
    }

    .review-section .slide.right {
      transform: scale(0.95) rotateY(10deg);
      opacity: 0.8;
    }

    .review-section .slide:hover {
      transform: scale(1.08) rotateY(-2deg);
      box-shadow: 0 22px 60px rgba(0,0,0,0.25);
      z-index: 10;
      filter: brightness(1.05);
    }

    @keyframes slideEnter {
      0% { opacity: 0; transform: scale(0.8); }
      100% { opacity: 1; transform: scale(1); }
    }

    @keyframes pulseGlow {
      0% { box-shadow: 0 6px 16px rgba(0,0,0,0.15), 0 0 20px rgba(161, 201, 185, 0.5); }
      50% { box-shadow: 0 6px 16px rgba(0,0,0,0.15), 0 0 30px rgba(161, 201, 185, 0.8); }
      100% { box-shadow: 0 6px 16px rgba(0,0,0,0.15), 0 0 20px rgba(161, 201, 185, 0.5); }
    }

    .review-section .profile {
      display: flex;
      gap: 18px;
      margin-bottom: 18px;
      user-select: text;
      align-items: center;
      animation: profileSlideIn 0.6s ease-out 0.2s both;
    }

    @keyframes profileSlideIn {
      0% { opacity: 0; transform: translateX(-30px); }
      100% { opacity: 1; transform: translateX(0); }
    }

    .review-section .profile img {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #b0c4b3;
      box-shadow: 0 0 6px rgba(173, 216, 230, 0.3);
      flex-shrink: 0;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .review-section .profile img:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 0 12px rgba(173, 216, 230, 0.6);
    }

    .review-section .profile-info {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .review-section .profile-info h3 {
      margin: 0 0 6px 0;
      font-size: 18px;
      font-weight: 700;
      color: #222;
    }

    .review-section .profile-info p {
      margin: 0 0 8px 0;
      font-size: 13px;
      font-style: italic;
      color: #666;
    }

    .review-section .stars {
      color: #f4c430;
      font-size: 22px;
      font-weight: 900;
      user-select: none;
      line-height: 1;
    }

    .review-section .text {
      font-size: 15px;
      line-height: 1.5;
      color: #444;
      overflow: hidden;
      display: -webkit-box;
      -webkit-line-clamp: 6;
      -webkit-box-orient: vertical;
      word-break: break-word;
      user-select: text;
      flex-grow: 1;
      animation: textFadeIn 0.8s ease-out 0.4s both;
    }

    @keyframes textFadeIn {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    @media screen and (max-width: 960px) {
      .review-section .slide {
        width: 220px;
      }
    }

    @media screen and (max-width: 600px) {
      .review-section .slide {
        width: 180px;
      }
      .review-section .title-inner {
        padding: 14px 40px;
        font-size: 20px;
      }
    }

   
    .faq-section {
  background-image: url('./asset/user/bg3.png');
  background-repeat: no-repeat;
  background-position: center;
  background-size: cover;
  background-attachment: scroll; 
}

    

    .title-box {
      max-width: 600px;
      margin: 30px auto 30px;
      background: #B4DEBD;
      padding: 10px 0;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    }

    .title-inner {
      display: inline-block;
      background: white;
      border-radius: 30px;
      padding: 18px 150px;
      border: 1px solid #333;
      font-size: 24px;
      font-weight: 600;
      color: #565656;
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
      user-select: none;
    }

    .faq-content {
      max-height: 0;
      overflow: hidden;
      padding-top: 0;
      padding-bottom: 0;
      transition: max-height 0.4s ease, padding 0.3s ease;
    }

    .faq-open {
      
    }

    .faq-item.hidden {
      display: none;
    }

    .load-more-btn {
      display: block;
      margin: 20px auto;
      padding: 10px 20px;
      background: #A9D598;
      color: white;
      border: none;
      border-radius: 20px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .load-more-btn:hover {
      background: #8BC34A;
    }
  </style>
</head>

<body class="text-gray-900 min-h-screen">
  <!-- SIDEBAR -->
  <div id="sidebar" class="fixed top-0 left-0 h-full w-[280px] bg-white shadow-xl 
      -translate-x-full transition-all duration-300 z-[9999]">

    <!-- Atas (Background biru) -->
   <div class="w-full h-32 bg-[#7EA7C8] flex items-center px-5 gap-4">
      <!-- Gambar Profil mengarah ke halaman Profile -->
      <a href="{{ route('profile.index') }}" class="shrink-0">
        <img
          src="{{ $u?->avatar_url ?? asset('images/default-avatar.png') }}"
          alt="Avatar"
          class="w-14 h-14 rounded-full object-cover border-2 border-white shadow"
        >
      </a>

      <div class="min-w-0">
        <!-- Nama Pengguna -->
        <h2 class="text-white font-semibold text-lg truncate">
          {{ $u?->name ?? 'Tamu' }}
        </h2>
        <!-- Username -->
        <p class="text-white text-sm truncate">
          @ {{ $u?->username ?? 'guest' }}
        </p>
      </div>
    </div>


    <!-- Menu List -->
    <div class="px-6 py-4 space-y-4">

      <!-- Beranda -->
      <div>
        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="./asset/icon/beranda.png" class="w-6">
          Beranda
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <!-- Kategori -->
      <div>
        <a href="{{ route('kategori') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="./asset/icon/category.png" class="w-6">
          Kategori 
          <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <!-- Materi -->
      <div>
        <a href="{{ route('materi') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="./asset/icon/book.png" class="w-6">
          Materi 
          <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <!-- My purchase -->
      <div>
        <a href="{{ route('my.purchase') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="./asset/icon/wallet.png" class="w-6">
          My purchase
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <!-- Logout -->
      <form method="POST" action="{{ route('logout') }}" class="mt-4" onsubmit="return confirm('Yakin mau logout?')">
        @csrf
        <button type="submit" class="flex items-center space-x-3 rounded-xl p-2 cursor-pointer text-white hover:bg-slate-300 font-semibold w-full">
          <img src="{{ asset('asset/icon/logout.png') }}" class="h-6 w-6" />
          <span class="text-[#000000]">Log out</span>
        </button>
      </form>


    </div>

    <!-- Logo bawah -->
    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-center">
      <img src="./asset/icon/logo.png" class="w-24 opacity-80 mx-auto">
    </div>
  </div>

  <!-- OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9998]"></div>

  <!-- Navbar -->
  <header class="w-full bg-[#FFFFFF] flex justify-between items-center px-6 py-4 shadow-md fixed top-0 z-50">
  <button id="menu-btn" class="text-gray-600 font-semibold flex items-center gap-2">
    <span class="text-2xl">☰</span> Menu
  </button>

  <div class="flex items-center space-x-4">
    <img src="{{ asset('asset/icon/logo.png') }}" alt="logo1" class="h-10" />
    <img src="{{ asset('asset/icon/logo2.png') }}" alt="logo2" class="h-10" />
  </div>
  
  <!-- Menampilkan profil atau login berdasarkan status user -->
  <div class="profile flex items-center gap-3">
      @if (Auth::check())
        <h1 class="hidden sm:block">
          Selamat Belajar, {{ Auth::user()->name }}!
        </h1>
        <a href="{{ route('profile.index') }}" class="shrink-0">
          <img src="{{ Auth::user()->avatar_url ?? asset('images/default-avatar.png') }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover border">
        </a>
      @else
        <a href="{{ route('login') }}" class="text-gray-600 font-semibold">Sign In</a>
      @endif
    </div>
</header>

  <!-- Swiper Landing Section -->
  <section class="w-full px-6 py-16 flex flex-col items-center bg-[url('./asset/landinng.jpg')] bg-cover bg-center">
    <div class="relative w-full max-w-5xl">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="bg-[#B7CADB] p-4 rounded-[40px] shadow-lg">
              <div class="rounded-[35px] h-[400px] flex overflow-hidden">
                <img src="./asset/user/slide1.png" alt="Tentang Mello Learn Image" class="w-full object-cover" />
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="bg-[#B7CADB] p-4 rounded-[40px] shadow-lg">
              <div class="rounded-[35px] h-[400px] flex overflow-hidden">
                <img src="./asset/user/slide2.png" alt="Mulai Belajar Image" class="w-full object-cover" />
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="bg-[#B7CADB] p-4 rounded-[40px] shadow-lg">
              <div class="rounded-[35px] h-[400px] flex overflow-hidden">
                <img src="./asset/user/slide3.png" alt="Ulasan Image" class="w-full object-cover" />
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="bg-[#B7CADB] p-4 rounded-[40px] shadow-lg">
              <div class="rounded-[35px] h-[400px] flex overflow-hidden">
                <img src="./asset/user/slide4.png" alt="Ulasan Image" class="w-full object-cover" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tombol kontrol -->
    <div class="swiper-buttons flex gap-6 mt-10 flex-wrap justify-center">
      <button id="btn-about" class="bg-[#A9D598] px-14 py-3 rounded-xl shadow-md text-white font-semibold">
        About
      </button>
      <button id="btn-study" class="bg-[#A9D598] px-14 py-3 rounded-xl shadow-md text-white font-semibold">
        Study now!
      </button>
      <button id="btn-review" class="bg-[#A9D598] px-14 py-3 rounded-xl shadow-md text-white font-semibold">
        Review
      </button>
    </div>
  </section>

  <!-- Hero Section (ABOUT PART 1) -->
  <section id="hero-section" class="hero-bg text-white py-24 px-10 md:px-24 relative z-0">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-12 relative z-10">
      <div class="md:w-1/2">
        <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
          Akses Kapan Saja, Di Mana Saja
        </h1>
        <p class="text-lg leading-relaxed">
          Aplikasi ini memungkinkan Anda untuk belajar kapan saja dan di mana saja, sesuai dengan jadwal dan kenyamanan Anda, belajar dengan cara yang sesuai dengan gaya dan kecepatan belajar Anda.
        </p>
      </div>
      <div class="md:w-1/2 flex justify-center items-center">
        <div class="hero-circle bg-[#B4DEBD]/90 backdrop-blur-sm p-10 rounded-full flex items-center justify-center text-center" style="width: 400px; height: 400px;">
          <h2 class="text-2xl font-semibold text-white">
            Dapatkan sertifikat untuk setiap kursus yang Anda selesaikan, sebagai bukti kompetensi Anda di setiap bidang.
          </h2>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Kenapa (ABOUT PART 2) -->
  <section id="kenapa-section" class="section-kenapa py-24 px-8 md:px-20 relative z-0">
    <div class="max-w-6xl mx-auto relative z-10 text-center">
      <div class="relative inline-block mb-12">
        <div class="relative flex items-center justify-center w-full">
          <div class="absolute bg-[#B4DEBD] rounded-[40px] shadow-lg -z-10 left-1/2 -translate-x-1/2" style="padding: 2.5rem 5rem; width: auto; min-width: 40vw;"></div>
          <h2 class="relative bg-white text-xl md:text-2xl px-16 py-2 rounded-full inline-block font-semibold border-2 border-black">
            kenapa harus melo learn?
          </h2>
        </div>
      </div>
      <div class="grid md:grid-cols-2 gap-8">
        <div class="grid-item bg-[#FFFFFF99] rounded-2xl p-8 shadow-md text-left backdrop-blur-sm">
          <h3 class="text-xl font-semibold mb-4">Fleksibilitas dalam Pembelajaran Mandiri</h3>
          <p>Dengan akses ke materi yang dapat dipelajari kapan saja dan di mana saja, Melo Learn memberikan fleksibilitas bagi siswa untuk belajar sesuai dengan ritme mereka sendiri, mendukung pembelajaran yang lebih mandiri dan efektif.</p>
        </div>

        <div class="grid-item bg-[#FFFFFF99] rounded-2xl p-8 shadow-md text-left backdrop-blur-sm">
          <h3 class="text-xl font-semibold mb-4">Konten Microlearning yang Efektif</h3>
          <p>Melo Learn menggunakan microlearning dengan materi 2–5 menit, seperti video, animasi, dan kuis, yang efektif untuk mempertahankan perhatian dan meningkatkan retensi pengetahuan.</p>
        </div>

        <div class="grid-item bg-[#FFFFFF99] rounded-2xl p-8 shadow-md text-left backdrop-blur-sm">
          <h3 class="text-xl font-semibold mb-4">Fleksibilitas Waktu dan Lokasi</h3>
          <p>Siswa dapat mengakses materi pembelajaran kapan saja dan di mana saja melalui perangkat seluler, memberikan fleksibilitas untuk belajar saat bepergian, di waktu luang, atau di tempat yang nyaman.</p>
        </div>

        <div class="grid-item bg-[#FFFFFF99] rounded-2xl p-8 shadow-md text-left backdrop-blur-sm">
          <h3 class="text-xl font-semibold mb-4">Akses ke Materi Terstruktur</h3>
          <p>Melo Learn menyajikan materi yang terstruktur dengan rapi, memudahkan siswa mengikuti pembelajaran secara sistematis, dari dasar hingga topik yang lebih kompleks.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- REVIEW & COMMENTS SLIDER -->
  <section id="review-section" class="review-section">
    <div class="title-box">
      <div class="title-inner">Review & Comments</div>
    </div>

    <div class="slider-wrapper" aria-label="Review slider">
      <div class="slider-track" id="slider-track">
        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/1dMXKkB/foto-vjlzulfah.jpg" alt="vjl.zulfah" />
            <div class="profile-info">
              <h3>vjl.zulfah</h3>
              <p>@juleha.asoy</p>
              <div class="stars">★★★★★</div>
            </div>
          </div>
          <div class="text">
            kemarin saya langganan melolearn yang 2 bulan, nilai bahasa jepang & matematika saya langsung naik drastis, padahal sebelum nya nilainya 25, smpe di tanyain saya sama gurunya, katanya belajar dimana, tapi sekarang langsung 89, gacor nih melolearn, mantap.
          </div>
        </div>

        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/WB5X5Rq/foto-raikenjer.jpg" alt="raikenjer" />
            <div class="profile-info">
              <h3>melany</h3>
              <p>@laany.m</p>
              <div class="stars">★★★★★<</div>
            </div>
          </div>
          <div class="text">
            mantap nih, ada bahasa jerman jadi saya sangat tertarik belajar di melo learn ini apalagi rating disini bagus sesuai kualitasnya.
          </div>
        </div>

        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/PDRnTkG/foto-studuk45.jpg" alt="studuk45" />
            <div class="profile-info">
              <h3>jack</h3>
              <p>@jacky.ki</p>
              <div class="stars">★★★☆☆</div>
            </div>
          </div>
          <div class="text">
            keren sih melo learn banyak pelajaran yang jarang ada di tempat lain, cuma menurut saya tambahkan lagi fiturnya supaya lebih menyenangkan.
          </div>
        </div>

        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/2nBzVBG/hanna-julia.jpg" alt="hanna.julia" />
            <div class="profile-info">
              <h3>ikennng</h3>
              <p>@pangsitkuah</p>
              <div class="stars">★★★★★</div>
            </div>
          </div>
          <div class="text">
            dari awam jadi paham, bikin semangat belajar. top banget!
          </div>
        </div>

        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/R4hLf1F/user5.jpg" alt="user5" />
            <div class="profile-info">
              <h3>jidunn</h3>
              <p>@jdnlznn</p>
              <div class="stars">★★★★☆</div>
            </div>
          </div>
          <div class="text">
            metode belajar menyenangkan, membantu memahami materi yang awalnya saya tidak paham.
          </div>
        </div>

        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/0FJKfjw/user7.jpg" alt="user7" />
            <div class="profile-info">
              <h3>Keyla</h3>
              <p>@zizahkeyla</p>
              <div class="stars">★★★★☆</div>
            </div>
          </div>
          <div class="text">
            coba bang request adain bahasa china, soalnya mau main dracin.
          </div>
        </div>

        <div class="slide">
          <div class="profile">
            <img src="https://i.ibb.co/QJbCqTf/user8.jpg" alt="user8" />
            <div class="profile-info">
              <h3>Arga Zidane</h3>
              <p>@jidanjidan</p>
              <div class="stars">★★★☆☆</div>
            </div>
          </div>
          <div class="text">
            overall oke tapi sedikit kurang puas sama fitur fiturnya sih.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ SECTION (MeloLearn Help, width ngepass) -->
  <section class="faq-section py-24 px-8 md:px-20 relative z-0">
    <div class="max-w-6xl mx-auto relative z-10">
      <div class="container">

        <div class="title-box">
          <div class="title-inner">Need some help?</div>
        </div>

        <!-- Container FAQ -->
        <div class="space-y-6" id="faq-container">
          <!-- FAQ 1 -->
          <div class="faq-item bg-[#91C4C3] w-full p-4 rounded-2xl shadow-md">
            <div class="bg-[#CDEBED] p-4 rounded-xl flex justify-between items-center cursor-pointer faq-header">
              <p class="text-gray-700 text-lg m-0">Bagaimana cara mengatur ulang kata sandi saya?</p>
              <img src="./asset/icon/down.png" alt="toggle arrow" class="w-8 h-8 transition-transform duration-300 faq-icon" />
            </div>
            <div class="faq-content text-gray-700 text-base bg-[#CDEBED] rounded-xl px-4">
              Jika Anda lupa kata sandi, klik opsi "Lupa kata sandi?" di halaman login. Masukkan email terdaftar dan ikuti petunjuk untuk mereset kata sandi.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="faq-item bg-[#91C4C3] w-full p-4 rounded-2xl shadow-md">
            <div class="bg-[#CDEBED] p-4 rounded-xl flex justify-between items-center cursor-pointer faq-header">
              <p class="text-gray-700 text-lg m-0">Apa fitur utama aplikasi ini?</p>
              <img src="./asset/icon/down.png" alt="toggle arrow" class="w-8 h-8 transition-transform duration-300 faq-icon" />
            </div>
            <div class="faq-content text-gray-700 text-base bg-[#CDEBED] rounded-xl px-4">
              Aplikasi menyediakan pembelajaran interaktif, kuis otomatis, progres belajar, dan dukungan real-time.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="faq-item bg-[#91C4C3] w-full p-4 rounded-2xl shadow-md">
            <div class="bg-[#CDEBED] p-4 rounded-xl flex justify-between items-center cursor-pointer faq-header">
              <p class="text-gray-700 text-lg m-0">Bagaimana cara bergabung ke komunitas pengguna?</p>
              <img src="./asset/icon/down.png" alt="toggle arrow" class="w-8 h-8 transition-transform duration-300 faq-icon" />
            </div>
            <div class="faq-content text-gray-700 text-base bg-[#CDEBED] rounded-xl px-4">
              Anda dapat mendaftar dalam komunitas melalui menu komunitas di aplikasi atau situs resmi kami. Terdapat berbagai forum diskusi dan kegiatan rutin.
            </div>
          </div>

          <!-- FAQ 4 (hidden initially) -->
          <div class="faq-item bg-[#91C4C3] w-full p-4 rounded-2xl shadow-md hidden">
            <div class="bg-[#CDEBED] p-4 rounded-xl flex justify-between items-center cursor-pointer faq-header">
              <p class="text-gray-700 text-lg m-0">Bagaimana saya bisa melacak perkembangan belajar saya?</p>
              <img src="./asset/icon/down.png" alt="toggle arrow" class="w-8 h-8 transition-transform duration-300 faq-icon" />
            </div>
            <div class="faq-content text-gray-700 text-base bg-[#CDEBED] rounded-xl px-4">
              Aplikasi menyediakan dashboard khusus yang menampilkan riwayat belajar dan pencapaian Anda secara real-time serta laporan mingguan.
            </div>
          </div>

          <!-- FAQ 5 (hidden initially) -->
          <div class="faq-item bg-[#91C4C3] w-full p-4 rounded-2xl shadow-md hidden">
            <div class="bg-[#CDEBED] p-4 rounded-xl flex justify-between items-center cursor-pointer faq-header">
              <p class="text-gray-700 text-lg m-0">Apakah aplikasi ini tersedia di perangkat seluler?</p>
              <img src="./asset/icon/down.png" alt="toggle arrow" class="w-8 h-8 transition-transform duration-300 faq-icon" />
            </div>
            <div class="faq-content text-gray-700 text-base bg-[#CDEBED] rounded-xl px-4">
              Ya, MeloLearn tersedia untuk perangkat iOS dan Android. Anda dapat mengunduhnya di App Store dan Google Play.
            </div>
          </div>
        </div>

        <!-- Load More Button -->
        <button class="load-more-btn" id="load-more-btn">Load More FAQs</button>
      </div>
    </div>
  </section>

  <!-- CTA BOX + FOOTER SECTION -->
  <section class="bg-[#7ea3be] font-poppins">
    <!-- Top Box Section -->
    <div class="flex justify-center px-4 max-w-3xl mx-auto py-8">
      <div class="bg-white max-w-xl w-full p-5 md:p-6 rounded-xl shadow text-center">
        <h1 class="text-lg md:text-xl font-semibold mb-2">
          Mulai perjalanan belajar Anda sekarang dengan Melo Learn!
        </h1>
        <p class="text-gray-700 leading-relaxed mb-1 text-xs md:text-sm">
          Temukan berbagai materi edukatif yang menarik dan interaktif, yang akan membantu Anda meningkatkan keterampilan dengan cara yang menyenangkan.
        </p>
        <p class="text-gray-700 leading-relaxed text-xs md:text-sm">
          Daftar sekarang dan akses pembelajaran berkualitas kapan saja, di mana saja!
        </p>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#222C4F] text-white py-10 px-6 md:px-16">
      <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10">
        <!-- Left Section -->
        <div>
          <div class="flex items-center space-x-3 mb-6">
            <img src="./asset/icon/logo.png" alt="logo" class="w-14" />
            <div class="text-xl font-semibold leading-tight">melo<br />learn</div>
          </div>

          <div class="grid grid-cols-3 gap-4 text-gray-300 text-sm mb-6">
            <div class="space-y-2">
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
            </div>
            <div class="space-y-2">
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
            </div>
            <div class="space-y-2">
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
              <p>lorem da ipsum</p>
            </div>
          </div>

          <div class="flex space-x-6 text-2xl">
            <i class="fab fa-facebook-square"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-whatsapp"></i>
          </div>
        </div>

        <!-- Right Section -->
        <div class="text-gray-300">
          <h3 class="text-lg font-semibold mb-4">Get the freshest Melolearn news</h3>
          <div class="flex flex-col md:flex-row md:items-center gap-4">
            <input
              type="text"
              placeholder="Your Email Here"
              class="w-full md:w-2/3 px-4 py-3 rounded-md text-black focus:outline-none"
            />
            <button class="bg-gray-300 text-black px-6 py-3 rounded-md font-semibold">
              Subscribe
            </button>
          </div>

          <label class="flex items-start space-x-3 mt-4 text-sm">
            <input type="checkbox" class="mt-1" />
            <span>By checking the box, you agree that you are 15 years of age</span>
          </label>
        </div>
      </div>

      <hr class="border-gray-600 my-10" />

      <div class="max-w-7xl mx-auto flex flex-wrap justify-between text-gray-400 text-sm gap-4">
        <a href="#" class="hover:text-white">Website Terms</a>
        <a href="#" class="hover:text-white">Privacy Policy</a>
        <a href="#" class="hover:text-white">Accessibility Statement</a>
        <a href="#" class="hover:text-white">lorem da ipsum</a>
        <a href="#" class="hover:text-white">lorem da ipsum</a>
        <a href="#" class="hover:text-white">lorem da ipsum</a>
      </div>

      <div class="max-w-7xl mx-auto mt-6 text-gray-500 text-xs flex flex-wrap justify-between gap-2">
        <p>© 2025 Melo Learn. All rights reserved.</p>
        <div class="space-x-6">
          <a href="#" class="hover:text-white">Privacy</a>
          <a href="#" class="hover:text-white">Terms & Condition</a>
        </div>
      </div>
    </footer>
  </section>

  <!-- Swiper Script -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    const swiper = new Swiper('.mySwiper', {
      loop: true,
      speed: 700,
      autoplay: { delay: 3000, disableOnInteraction: false }
    });
  </script>

  <!-- Sidebar Script -->
  <script>
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const menuBtn = document.getElementById("menu-btn");

    menuBtn.addEventListener("click", () => {
      sidebar.classList.remove("-translate-x-full");
      overlay.classList.remove("hidden");
    });

    overlay.addEventListener("click", () => {
      sidebar.classList.add("-translate-x-full");
      overlay.classList.add("hidden");
    });
  </script>

  <!-- Review Slider Script -->
  <script>
    const track = document.getElementById('slider-track');
    const slidesReview = document.querySelectorAll('.review-section .slide');
    let currentIndex = 0;
    const totalSlides = slidesReview.length;
    const slideWidthReview = slidesReview[0].offsetWidth + 48;

    const originalSlides = Array.from(slidesReview);
    for (let i = 0; i < totalSlides; i++) {
      const clone = originalSlides[i].cloneNode(true);
      track.appendChild(clone);
    }
    for (let i = 0; i < totalSlides; i++) {
      const clone = originalSlides[i].cloneNode(true);
      track.insertBefore(clone, track.firstChild);
    }

    const allSlides = document.querySelectorAll('.review-section .slide');
    const totalAllSlides = allSlides.length;

    // Hitung offset awal untuk memusatkan slide tengah
    const viewportWidth = window.innerWidth;
    const centerOffset = (viewportWidth - slidesReview[0].offsetWidth) / 2;
    const initialOffset = totalSlides * slideWidthReview - centerOffset;
    track.style.transform = `translateX(-${initialOffset}px)`;
    currentIndex = totalSlides;

    function updateSlide(index) {
      const slideWidth = slidesReview[0].offsetWidth + 48;
      const viewportWidth = window.innerWidth;
      const centerOffset = (viewportWidth - slidesReview[0].offsetWidth) / 2;
      const offset = index * slideWidth - centerOffset;
      track.style.transform = `translateX(-${offset}px)`;
      const activeIndex = index % totalSlides;
      allSlides.forEach((slide, i) => {
        slide.classList.remove('active', 'center', 'left', 'right');
        const slideIndex = i % totalSlides;
        if (slideIndex === activeIndex) {
          slide.classList.add('active', 'center');
        } else if (slideIndex === (activeIndex - 1 + totalSlides) % totalSlides) {
          slide.classList.add('left');
        } else if (slideIndex === (activeIndex + 1) % totalSlides) {
          slide.classList.add('right');
        }
      });
    }

    setInterval(() => {
      currentIndex++;
      if (currentIndex >= totalAllSlides - totalSlides) {
        track.style.transition = 'none';
        currentIndex = totalSlides;
        updateSlide(currentIndex);
        track.offsetHeight; // Trigger reflow
        track.style.transition = 'transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
      } else {
        updateSlide(currentIndex);
      }
    }, 4000);
  </script>

  <!-- FAQ Script (toggle + load more) -->
  <script>
    // FAQ toggle
    document.querySelectorAll('.faq-header').forEach((header) => {
      header.addEventListener('click', () => {
        const parent = header.parentElement;
        const content = parent.querySelector('.faq-content');
        const icon = parent.querySelector('.faq-icon');
        const padding = 16; // padding atas dan bawah

        const isOpen = content.classList.contains('faq-open');

        // Tutup semua FAQ
        document.querySelectorAll('.faq-content').forEach((c) => {
          c.style.maxHeight = null;
          c.style.paddingTop = 0;
          c.style.paddingBottom = 0;
          c.classList.remove('faq-open');
        });
        document.querySelectorAll('.faq-icon').forEach((i) => {
          i.src = "./asset/icon/down.png";
          i.style.transform = 'rotate(0deg)';
        });

        // Buka FAQ yang diklik
        if (!isOpen) {
          content.classList.add('faq-open');
          content.style.paddingTop = padding + "px";
          content.style.paddingBottom = padding + "px";
          content.style.maxHeight = content.scrollHeight + padding * 2 + "px";
          icon.src = "./asset/icon/up.png";
          icon.style.transform = 'rotate(180deg)';
        }
      });
    });

    // Load More functionality
    const loadMoreBtn = document.getElementById('load-more-btn');
    const hiddenFaqs = document.querySelectorAll('.faq-item.hidden');
    let currentFaqIndex = 0;

    loadMoreBtn.addEventListener('click', () => {
      if (currentFaqIndex < hiddenFaqs.length) {
        hiddenFaqs[currentFaqIndex].classList.remove('hidden');
        currentFaqIndex++;
        if (currentFaqIndex >= hiddenFaqs.length) {
          loadMoreBtn.style.display = 'none';
        }
      }
    });
  </script>

  <!-- Button About / Review behavior -->
  <script>
    const btnAbout  = document.getElementById('btn-about');
    const btnStudy  = document.getElementById('btn-study');
    const btnReview = document.getElementById('btn-review');

    const heroSection   = document.getElementById('hero-section');
    const kenapaSection = document.getElementById('kenapa-section');
    const reviewSection = document.getElementById('review-section');

    // Default state: About aktif → hero & kenapa tampil, review tampil juga boleh
    // Kalau mau review awalnya hidden, bisa tambahkan:
    // reviewSection.style.display = 'none';

    btnAbout.addEventListener('click', () => {
      // Pindah slide ke About
      swiper.slideTo(0);

      // Tampilkan Hero + Kenapa, sembunyikan Review
      heroSection.style.display   = 'block';
      kenapaSection.style.display = 'block';
      reviewSection.style.display = 'none';

      // Scroll pelan ke hero
      heroSection.scrollIntoView({ behavior: 'smooth' });
    });

    btnReview.addEventListener('click', () => {
      // Pindah slide ke Review
      swiper.slideTo(2);

      // Tampilkan Review saja, sembunyikan Hero + Kenapa
      heroSection.style.display   = 'none';
      kenapaSection.style.display = 'none';
      reviewSection.style.display = 'block';

      // Scroll pelan ke review section
      reviewSection.scrollIntoView({ behavior: 'smooth' });
    });

    // Study now! bebas, misal cuma pindah slide ke 2
    btnStudy.addEventListener('click', () => {
      swiper.slideTo(1);
    });
  </script>

  <!-- FontAwesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

</body>
</html>
