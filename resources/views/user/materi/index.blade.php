<!DOCTYPE html>
<html lang="id">

@php
    $user = auth()->user();
@endphp

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pusat Materi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #82a1bb;
    }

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
      box-shadow: 0 10px 20px rgba(0,0,0,0.1),
                  0 0 30px rgba(187,227,201,0.8),
                  0 0 50px rgba(187,227,201,0.4);
      filter: drop-shadow(0 0 10px rgba(187,227,201,0.6));
    }

    .btn-glow { transition: 0.3s ease; }
    .btn-glow:hover {
      box-shadow: 0 0 15px rgba(187,227,201,0.8),
                  0 0 30px rgba(187,227,201,0.4);
      transform: scale(1.05);
    }

    /* ✨ FIX POSISI KOMPONEN */
    #materi-list article {
      display: flex;
      width: 100%;
      align-items: center;
      justify-content: space-between;
    }

    .guru-box {
      min-width: 160px;
      max-width: 160px;
    }

    .materi-detail {
      flex: 1;
    }

    .materi-detail p {
      max-width: 420px;
    }

    /* Biar layout ga geser */
    @media(max-width: 768px) {
      #materi-list article {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>

<body class="min-h-screen">

<!-- SIDEBAR -->
<div id="sidebar"
  class="fixed top-0 left-0 h-full w-[280px] bg-white shadow-xl -translate-x-full transition-all duration-300 z-[9999]">

  <div class="w-full h-32 bg-[#7EA7C8] flex items-center px-5 gap-4">
    <a href="{{ route('profile.index') }}" class="shrink-0">
      <img
        src="{{ $user->avatar_url ?? asset('images/default-avatar.png') }}"
        alt="Avatar"
        class="w-14 h-14 rounded-full object-cover border-2 border-white shadow"
      >
    </a>

    <div>
      <h2 class="text-white font-semibold text-lg">{{ $user->name }}</h2>
      <p class="text-white text-lg">@ {{ $user->username }}</p>
    </div>
  </div>

  <div class="px-6 py-4 space-y-4">

    <div>
      <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 text-gray-700 text-lg">
        <img src="{{ asset('asset/icon/beranda.png') }}" class="w-6" />
        Beranda
      </a>
      <div class="w-full h-px bg-gray-300 mt-3"></div>
    </div>

    <div>
      <a href="{{ route('kategori') }}" class="flex items-center gap-3 text-gray-700 text-lg">
        <img src="{{ asset('asset/icon/category.png') }}" class="w-6" />
        Kategori
        <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
      </a>
      <div class="w-full h-px bg-gray-300 mt-3"></div>
    </div>

    <div>
      <a href="{{ route('materi') }}" class="flex items-center gap-3 text-gray-700 text-lg">
        <img src="{{ asset('asset/icon/book.png') }}" class="w-6" />
        Materi
        <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
      </a>
      <div class="w-full h-px bg-gray-300 mt-3"></div>
    </div>

    <div>
      <a href="{{ route('my.purchase') }}" class="flex items-center gap-3 text-gray-700 text-lg">
        <img src="{{ asset('asset/icon/wallet.png') }}" class="w-6" />
        My purchase
      </a>
      <div class="w-full h-px bg-gray-300 mt-3"></div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-4"
          onsubmit="return confirm('Yakin mau logout?')">
      @csrf
      <button type="submit" class="flex items-center space-x-3 rounded-xl p-2 cursor-pointer text-white hover:bg-slate-300 font-semibold w-full">
        <img src="{{ asset('asset/icon/logout.png') }}" class="h-6 w-6" />
        <span class="text-black">Log out</span>
      </button>
    </form>
  </div>

  <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-center">
    <img src="{{ asset('asset/icon/logo.png') }}">
  </div>

</div>

<!-- OVERLAY -->
<div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9998]"></div>

<!-- NAVBAR -->
<header class="w-full bg-white flex justify-between items-center px-6 py-4 shadow-md fixed top-0 z-50">
  <button id="menu-btn" class="text-gray-600 font-semibold flex items-center gap-2">
    <span class="text-2xl">☰</span> Menu
  </button>

  <div class="flex items-center space-x-4">
    <img src="{{ asset('asset/icon/logo.png') }}" class="h-10" />
    <img src="{{ asset('asset/icon/logo2.png') }}" class="h-10" />
  </div>

  <div class="profile">
    <h1>Have a good study, {{ $user->name }}!</h1>
  </div>
</header>

<!-- MAIN CONTENT -->
<div class="pt-20 p-6">
  <section class="max-w-6xl mx-auto mb-6">
    <div class="bg-white rounded-xl flex items-center p-3 space-x-3 shadow-md">

      <div class="flex-grow font-semibold text-lg text-gray-700 select-none px-4">
        Pusat Materi
      </div>

      <div class="flex items-center border border-gray-400 rounded-xl flex-grow max-w-2xl h-10 px-4">
        <svg class="w-5 h-5 text-gray-500 mr-3" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="7" />
          <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
        <input id="search-input" type="text" placeholder="Search"
               class="w-full outline-none text-gray-600 text-sm bg-transparent" />
      </div>

    </div>
  </section>

  <!-- LIST MATERI -->
  <main id="materi-list" class="max-w-6xl mx-auto space-y-4">

    @forelse($materi as $item)
      <article class="bg-white rounded-xl shadow-md flex items-center overflow-hidden p-2 space-x-4 card-hover fade-in-up">

        <!-- guru -->
        <div class="bg-[#bbe3c9] guru-box rounded-xl p-2 flex flex-col items-center space-y-1 min-h-[120px] justify-center">
          @php $guru = $item->guru; @endphp

          <img
            src="{{ $guru->avatar_url ?? asset('asset/icon/default-avatar.png') }}"
            class="w-14 h-14 rounded-full object-cover border-2 border-white shadow"
          />

          <div class="text-gray-800 text-center">
            <h3 class="text-sm font-normal">{{ $guru->name }}</h3>
            <p class="text-xs opacity-90">@ {{ $guru->username }}</p>
          </div>
        </div>

        <!-- detail -->
        <div class="flex materi-detail items-center justify-between">

          <div class="pr-4">
            <h4 class="uppercase text-gray-900 font-semibold text-lg tracking-wide mb-1">
              {{ $item->title }}
            </h4>

            <span class="bg-[#7db2aa] text-white rounded-full px-3 py-0.5 inline-block font-medium text-xs select-none">
              {{ $item->category->name ?? 'Tanpa Kategori' }}
            </span>

            <p class="text-gray-900 text-xs leading-relaxed mt-1">
              {{ Str::limit($item->content ?? 'Tidak ada deskripsi', 150) }}
            </p>
          </div>

          <div class="flex flex-col items-end space-y-2">
            <a href="{{ route('materi.start', $item->id) }}"
              class="bg-[#bbe3c9] text-gray-800 rounded-full py-1.5 px-6 font-light text-sm hover:bg-[#a5d6b0] transition">
              mulai
            </a>
          </div>

        </div>

      </article>
    @empty
      <p class="text-center text-white text-lg font-semibold">Belum ada materi tersedia.</p>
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

  // search
  document.getElementById('search-input').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#materi-list article').forEach(a => {
      a.style.display = a.querySelector('h4').textContent.toLowerCase().includes(q)
        ? ""
        : "none";
    });
  });
</script>

</body>
</html>
