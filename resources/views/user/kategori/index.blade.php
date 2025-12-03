  <!doctype html>
  @php($u = auth()->user())

  <html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pilih Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
      body {
        margin: 0;
        background-color: #7F9BB3; /* warna biru */
        font-family: 'Poppins', sans-serif;
        padding-top: 4rem; /* padding untuk navbar fixed */
        overflow-x: hidden;
      }
      main.container {
        margin: 3rem auto 4rem;
        padding: 0 1rem;
      }
      /* Kotak judul dan deskripsi */
      .header-box {
        background: white;
        max-width: 600px;
        margin: 0 auto;
        border-radius: 15px 15px 15px 15px;
        padding: 1rem 0;
        font-weight: 600;
        font-size: 1.25rem;
        color: #454545;
        text-align: center;
        user-select: none;
        box-sizing: border-box;
        box-shadow: 0 1px 11px rgb(255 255 255 / 0.5);
        /* Animasi fade-in dari atas */
        animation: fadeInDown 0.8s ease-out forwards;
        opacity: 0;
        transform: translateY(-20px);
      }
      .desc-box {
        background: white;
        max-width: 600px;
        margin: 4px auto 0;
        border-radius: 15px 15px 15px 15px;
        padding: 1rem 1.5rem;
        font-weight: 400;
        font-size: 0.95rem;
        color: #5a5a5a;
        line-height: 1.5;
        text-align: center;
        user-select: none;
        box-sizing: border-box;
        box-shadow: 0 1px 6px rgb(0 0 0 / 0.1);
        /* Animasi fade-in dari atas dengan delay */
        animation: fadeInDown 0.8s ease-out 0.3s forwards;
        opacity: 0;
        transform: translateY(-20px);
      }
      /* Grid kartu */
      .cards-grid {
        margin-top: 3rem;
        width: 100%;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
      }
      /* Kartu kategori */
      .card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem 1.5rem 2rem;
        box-shadow: 0 0 18px 6px rgba(174, 221, 217, 0.4);
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94); /* Transisi smooth dan premium */
        user-select: none;
        /* Animasi staggered pop-in dengan scale dan rotate */
        opacity: 0;
        transform: scale(0.8) rotate(-5deg) translateY(30px);
      }
      .card:nth-child(1) {
        animation: popIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.6s forwards;
      }
      .card:nth-child(2) {
        animation: popIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.8s forwards;
      }
      .card:nth-child(3) {
        animation: popIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) 1s forwards;
      }
      .card:hover {
        transform: scale(1.08) rotate(2deg); /* Membesar dan rotate ringan */
        box-shadow: 0 0 40px 15px rgba(174, 221, 217, 1), 0 0 60px 20px rgba(145, 196, 195, 0.6); /* Glow effect premium */
      }
      .card img {
        width: 160px;
        height: 160px;
        object-fit: contain;
        margin-bottom: 1.5rem;
        pointer-events: none;
        user-select: none;
      }
      .card h2 {
        font-weight: 400;
        font-size: 1.125rem;
        margin-bottom: 1.25rem;
        color: #000;
        user-select: text;
      }
      /* Tombol pilih */
      .btn-pilih {
        background-color: #91C4C3;
        color: white;
        padding: 10px 40px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.3s ease, transform 0.2s ease;
        width: 130px;
        text-align: center;
      }
      .btn-pilih:hover {
        background-color: #80A1BA;
        transform: translateY(-2px); /* Efek lift ringan */
      }

      /* Keyframes untuk animasi */
      @keyframes fadeInDown {
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      @keyframes popIn {
        to {
          opacity: 1;
          transform: scale(1) rotate(0deg) translateY(0);
        }
      }
    </style>
  </head>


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

    <div class="profile flex items-center gap-3">
      <h1 class="hidden sm:block">
        Have a good study, {{ $u?->name ?? 'Learner' }}!
      </h1>

      {{-- Optional: avatar kecil di navbar --}}
      <a href="{{ route('profile.index') }}" class="shrink-0">
        <img
          src="{{ $u?->avatar_url ?? asset('images/default-avatar.png') }}"
          alt="Avatar"
          class="w-9 h-9 rounded-full object-cover border"
        >
      </a>
    </div>
    </header>

    
  <body>
      <div class="absolute top-1 left-4 flex items-center space-x-5 z-20">
        <a href="{{ route('user.dashboard') }}">
          <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Kembali" class="w-12 h-12 cursor-pointer">
        </a>
      </div>
    <main class="container" role="main" aria-label="Pilih Kategori">
      <div class="header-box" role="heading" aria-level="1" aria-label="Judul Halaman">
        Pilih Kategori
      </div>
      <div class="desc-box" aria-label="Deskripsi Pilih Kategori">
        Pilih kategori yang Anda minati, dan temukan beragam materi yang akan membantu Anda berkembang.
      </div>

      <div class="cards-grid" role="list" aria-label="Daftar Kategori">
       <section class="card">
                <img src="{{ asset('asset/user/matematika.png') }}" alt="Kategori Matematika">
                <h2>MATEMATIKA</h2>
                <a href="{{ route('user.kategori.detail', 1) }}">
                    <button class="btn-pilih">Pilih</button>
                </a>
            </section>

            <!-- Bahasa (ID = 2) -->
            <section class="card">
                <img src="{{ asset('asset/user/bahasa.png') }}" alt="Kategori Bahasa">
                <h2>BAHASA</h2>
                <a href="{{ route('user.kategori.detail', 2) }}">
                    <button class="btn-pilih">Pilih</button>
                </a>
            </section>

            <!-- Programming (ID = 3) -->
            <section class="card">
                <img src="{{ asset('asset/user/program.png') }}" alt="Kategori Programming">
                <h2>PROGRAMMING</h2>
                <a href="{{ route('user.kategori.detail', 3) }}">
                    <button class="btn-pilih">Pilih</button>
                </a>
            </section>
      </div>
    </main>
  </body>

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
  </html>
