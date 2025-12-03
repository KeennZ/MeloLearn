<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Melo Learn</title>

  <!-- TAILWIND CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- FONTS -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Audiowide&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
    .logo-font {
      font-family: 'Audiowide', sans-serif;
    }

    /* Animasi untuk logo dan ikon */
    .logo-container {
      animation: fadeInUp 1.5s ease-out;
    }

    .book-icon {
      animation: scaleIn 1.2s ease-out 0.5s both; /* Tetap asli tanpa tambahan */
      position: relative;
      z-index: 1;
    }

    .logo-text {
      position: relative;
      z-index: -1; /* Di belakang buku */
    }

    .logo-text span {
      display: inline-block;
      animation: simpleFadeGlow 1s ease-out both; /* Animasi baru: simple fade with glow */
    }

    /* Shimmer effect setelah animasi selesai, lewat 1 kali saja, lebih lambat dan premium */
    .logo-text::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0.8), transparent);
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.8), 0 0 40px rgba(255, 255, 255, 0.6); /* Glow lebih kuat */
      animation: shimmer 4s ease-in-out 2s; /* Lebih lambat dan premium */
    }

    /* Delay untuk setiap huruf, dimulai bersamaan dengan buku (delay 0.5s) */
    .logo-text span:nth-child(1) { animation-delay: 0.5s; } /* m */
    .logo-text span:nth-child(2) { animation-delay: 0.6s; } /* e */
    .logo-text span:nth-child(3) { animation-delay: 0.7s; } /* l */
    .logo-text span:nth-child(4) { animation-delay: 0.8s; } /* o */
    .logo-text span:nth-child(5) { animation-delay: 0.9s; } /* space */
    .logo-text span:nth-child(6) { animation-delay: 1.0s; } /* l */
    .logo-text span:nth-child(7) { animation-delay: 1.1s; } /* e */
    .logo-text span:nth-child(8) { animation-delay: 1.2s; } /* a */
    .logo-text span:nth-child(9) { animation-delay: 1.3s; } /* r */
    .logo-text span:nth-child(10) { animation-delay: 1.4s; } /* n */

    /* Animasi untuk bentuk latar belakang */
    .shape-green {
      animation: slideInLeft 1s ease-out;
    }

    .shape-blue {
      animation: slideInRight 1s ease-out 0.5s both;
    }

    /* Keyframes untuk animasi */
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(50px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes scaleIn {
      0% {
        opacity: 0;
        transform: scale(0.8);
      }
      100% {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes fadeIn {
      0% {
        opacity: 0;
      }
      100% {
        opacity: 1;
      }
    }

    @keyframes slideInLeft {
      0% {
        transform: translateX(-100%);
      }
      100% {
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      0% {
        transform: translateX(100%);
      }
      100% {
        transform: translateX(0);
      }
    }

    /* Keyframe baru: simple fade with glow */
    @keyframes simpleFadeGlow {
      0% {
        opacity: 0;
        transform: scale(0.9);
        text-shadow: 0 0 30px rgba(255, 255, 255, 1), 0 0 60px rgba(255, 255, 255, 0.8);
      }
      50% {
        opacity: 0.7;
        transform: scale(1.05);
        text-shadow: 0 0 25px rgba(255, 255, 255, 0.9), 0 0 50px rgba(255, 255, 255, 0.7);
      }
      100% {
        opacity: 1;
        transform: scale(1);
        text-shadow: 0 0 20px rgba(255, 255, 255, 0.8), 0 0 40px rgba(255, 255, 255, 0.6);
      }
    }

    /* Keyframe: shimmer kilauan (lewat 1 kali, lebih lambat dan premium) */
    @keyframes shimmer {
      0% {
        left: -100%;
      }
      50% {
        left: 50%;
      }
      100% {
        left: 100%;
      }
    }
  </style>
</head>

<body class="bg-white min-h-screen flex items-center justify-center relative overflow-hidden">

  <!-- SHAPE KIRI HIJAU -->
  <div class="absolute inset-0 bg-[#c6e7df] shape-green"
       style="clip-path: polygon(0 0, 22% 100%, 0 100%);">
  </div>

  <!-- SHAPE BIRU BAWAH -->
  <div class="absolute inset-0 bg-[#88a4b9] shape-blue"
       style="clip-path: polygon(0 100%, 100% 63%, 100% 100%, 0 100%);">
  </div>

  <!-- LOGO + TEKS DI TENGAH -->
  <div class="relative flex flex-col items-center -mt-10 logo-container">
    <div class="flex items-center -space-x-2">
      <img src={{ asset('asset/icon/logo.png') }} alt="book icon" class="w-52 book-icon">
      <h1 class="logo-font text-5xl text-black lowercase logo-text">
        <span>m</span><span>e</span><span>l</span><span>o</span> <span>l</span><span>e</span><span>a</span><span>r</span><span>n</span>
      </h1>
    </div>
  </div>

</body>
<script>
  // Setelah animasi selesai, arahkan ke halaman dashboard
  setTimeout(() => {
    window.location.href = "{{ route('user.dashboard') }}"; // Ganti dengan route dashboard guru
  }, 4000); // Sesuaikan waktu sesuai durasi animasi
</script>
</html>
