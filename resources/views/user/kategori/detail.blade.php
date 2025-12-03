<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Materi Kategori: {{ $kategori->name }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #82a1bb; }
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-thumb { background-color: #7db2aa; border-radius: 10px; }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
    .card-hover { transition: 0.3s ease; }
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1), 0 0 30px rgba(187,227,201,.8);
    }

    .btn-glow:hover {
      box-shadow: 0 0 15px rgba(187,227,201,.8);
      transform: scale(1.05);
    }
  </style>
</head>
<body class="min-h-screen">
<!-- SIDEBAR -->
  <div id="sidebar" class="fixed top-0 left-0 h-full w-[280px] bg-white shadow-xl 
      -translate-x-full transition-all duration-300 z-[9999]">

    <!-- Atas (Background biru) -->
  <div class="w-full h-32 bg-[#7EA7C8] flex items-center px-5 gap-4">
    <!-- Gambar Profil -->
    <img src="{{ $user->profile_picture }}" class="w-14 h-14 rounded-full object-cover"> <!-- Menggunakan gambar profil pengguna -->
    <div>
      <!-- Nama Pengguna -->
      <h2 class="text-white font-semibold text-lg">{{ $user->name }}</h2> <!-- Menampilkan nama pengguna -->
      <!-- Username -->
     <p class="text-white text-lg">@ {{$user->username }}</p> 
    </div>
  </div>


    <!-- Menu List -->
    <div class="px-6 py-4 space-y-4">

      <!-- Beranda -->
      <div>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-gray-700 text-lg">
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
      <img src="{{ asset('asset/icon/logo.png') }}">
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
   <div class="profile">
    <h1>Have a 
      good study, {{ $user->name }}!</h1> 
</div>

  </header>

<!-- OVERLAY -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9998]"></div>

<!-- CONTENT -->


    <!-- Title -->
    <section class="max-w-6xl mx-auto mb-6">

    <div class="pt-20 p-6">
    <div class="absolute left-6 top-90px">
    <a href="{{ route('kategori') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Back" class="w-16 h-16">
    </a>
</div>
      <div class="bg-white rounded-xl flex items-center p-4 shadow-md">
        <div class="flex-grow font-semibold text-xl text-gray-700 px-6">
          Materi Kategori: <span class="text-blue-600">{{ $kategori->name }}</span>
        </div>
      </div>
    </section>

    <main id="materi-list" class="max-w-6xl mx-auto space-y-4">

      @forelse($materi as $item)
      <article class="bg-white rounded-xl shadow-md flex items-center overflow-hidden p-2 space-x-3 card-hover fade-in-up">
        
        <!-- Guru Section -->
        <div class="bg-[#bbe3c9] rounded-xl p-2 flex flex-col items-center space-y-1 w-[160px] min-h-[120px] justify-center">
         <img 
    src="{{ $item->guru->avatar_url ?? asset('asset/icon/default.png') }}" 
    class="w-12 h-12 rounded-full border-4 border-white object-cover"
/>



          <div class="text-gray-800 text-center">
            <h3 class="text-sm font-normal">{{ $item->guru->name }}</h3>
            <p class="text-xs opacity-90">@ {{ $item->guru->username }}</p>
          </div>
        </div>

        <!-- Materi Section -->
        <div class="flex flex-grow items-center justify-between">
          <div class="pr-4 max-w-xl">

            <h4 class="uppercase text-gray-900 font-semibold text-lg tracking-wide mb-1">
              {{ $item->title }}
            </h4>

            <span class="bg-[#7db2aa] text-white rounded-full px-3 py-0.5 inline-block font-medium text-xs">
              {{ $item->category->name ?? 'Tanpa Kategori' }}
            </span>

            <p class="text-gray-900 text-xs leading-relaxed mt-1 max-w-xl">
              {{ Str::limit($item->content ?? 'Tidak ada deskripsi', 150) }}
            </p>

          </div>

          <a href="{{ route('materi.show', $item->id) }}" 
             class="bg-[#bbe3c9] text-gray-800 rounded-full py-1.5 px-6 font-light text-sm hover:bg-[#a5d6b0] transition btn-glow">
             mulai
          </a>

        </div>

      </article>
      @empty
        <p class="text-center text-white text-lg font-semibold">Belum ada materi di kategori ini.</p>
      @endforelse

    </main>

</div>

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

</body>
</html>
