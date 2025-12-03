<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My courses</title>
</head>
<body>
    <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <style>
   body {
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }
        /* Header tetap di atas */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        /* Sidebar tetap di kiri */
        aside {
            position: fixed;
            left: 0;
            top: 64px; 
            width: 288px;
            height: calc(100vh - 64px);
            overflow: hidden;
            background: #84a1bc;
            border-radius: 0 24px 24px 0; 
        }
        /* Main content bisa scroll */
        main {
            margin-left: 288px; 
            margin-top: 64px; 
            padding: 40px; 
            height: calc(100vh - 64px);
            overflow-y: auto; 
            overflow-x: hidden;
        }
        
        #indicator {
            position: absolute;
            left: 1px; 
            right: 1px; 
            height: 50px; 
            background-color: white;
            border-radius: 40px; 
            transition: transform 0.3s ease;
            z-index: 1;
        }

        nav {
            position: relative;
        }
        nav a {
            position: relative;
            z-index: 2;
            transition: color 0.3s ease;
        }
        nav a.active {
            color: #84a1bc;
        }
        nav a:not(.active) {
            color: white;
        }
    
        .notif-icon {
            width: 20px;
            height: 20px;
            position: absolute;
            right: 20px; 
        }
    </style>
</head>
<body>

<header class="flex justify-between items-center px-8 py-1 bg-white shadow-md">
    <div class="flex items-center gap-1">
      <img src="{{ asset('asset/icon/logo.png') }}" alt="logo melo learn" class="w-20 h-20 object-contain" />
       <img src="{{ asset('asset/icon/logo2.png') }}" alt="logo melo learn" class="w-15 h-15 object-contain" />
    </div>

    <!-- Search Box -->
    <div class="flex items-center w-1/2 px-2 py-2 rounded-xl bg-[#d9d9d9] shadow-lg">
      <img src="{{ asset('asset/icon/search.png') }}" alt="search icon" class="w-4 h-4 mr-3" />
      <input type="text" id="search-input" placeholder="search" class="bg-transparent focus:outline-none text-[#999] w-full" />
    </div>

    <!-- Profile -->
    <div class="flex items-center gap-5 cursor-pointer">
        <img src="{{ Auth::user()->avatar_url ?? asset('default-avatar.png') }}" alt="Profile Picture" class="w-10 h-10 rounded-full" />
        <div>
            <p class="text-black font-light text-sm">{{ Auth::user()->name }}</p>
            <p class="text-[#84a1bc] text-xs">@ {{ Auth::user()->username }}</p>
        </div>
        <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" alt="Right arrow" class="w-3 h-3" />
    </div>
</header>

  <!-- MAIN CONTENT AREA -->
  <div class="flex flex-1">

    <!-- SIDEBAR (dimulai lebih ke bawah) -->
    <aside class="w-72 bg-[#84a1bc] rounded-tr-3xl rounded-br-3xl py-8 px-9 flex flex-col mt-0"> <!-- mt-0 untuk memulai dari bawah header -->

      <!-- Upload Button (KECIL) -->
      <button class="flex items-center gap-2 bg-white px-6 py-2 rounded-full font-light text-[#84a1bc] text-sm mb-6 shadow-md hover:bg-gray-100 transition">
  <img src="{{ asset('asset/icon/plus1.png') }}" alt="plus icon" class="w-6 h-6" />
  <span>Upload New Materi</span>
</button>


      <!-- Navigation -->
      <nav class="flex flex-col gap-5 text-black relative">

        <!-- Indicator (Kotak yang bergerak) -->
        <div id="indicator"></div>

        <a href="{{ route('guru.dashboard')}}" id="dashboard" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light ">
  <img src="{{ asset('asset/icon/courses.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
  <span>My Courses</span> <!-- Menghapus text-white di sini -->
</a>


      <a href="{{ route('guru.materials')}}" id="materials" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light ">
  <img src="{{ asset('asset/icon/book.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
  <span>Materials</span> <!-- Menghapus text-white di sini -->
</a>

        <a href="{{ route('guru.notifications')}}" id="notifications" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light ">
  <img src="{{ asset('asset/icon/bell.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
  <span>Notifications</span> <!-- Menghapus text-white di sini -->
</a>

       <a href="{{ route('guru.starred')}}" id="starred" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light ">
  <img src="{{ asset('asset/icon/star.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
  <span>Starred</span> <!-- Menghapus text-white di sini -->
</a>

        <a href="{{ route('guru.trash.index')}}" id="trash" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light ">
  <img src="{{ asset('asset/icon/bin.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
  <span>Trash</span> <!-- Menghapus text-white di sini -->
</a>

       <form action="{{ route('logout') }}" method="POST" id="logout-form">
    @csrf  <!-- Tambahkan token CSRF untuk proteksi -->
    <button type="submit" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
        <img src="{{ asset('asset/icon/logout.png') }}" alt="logout" class="w-6 h-6 object-contain" />
        <span>Log Out</span>
    </button>
</form>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
   <main class="flex-1 p-10">

  <!-- Title -->
  <h1 class="text-5xl font-semibold text-[#84a1bc] mb-10">
    Starred Materials
  </h1>

  <hr class="border-[#84a1bc] mb-10" />

  <!-- LIST STARRED ITEMS -->
  <!-- LIST STARRED ITEMS -->
<div id="starred-list" class="flex flex-col gap-5">

    @forelse ($starredMaterials as $material)
    <a href="{{ route('guru.materials.show', $material->id) }}"
       class="w-full bg-white rounded-xl shadow-md border border-black/20 p-5 flex items-center justify-between hover:shadow-lg transition cursor-pointer">

        <div class="flex items-center gap-4">
            <div class="relative inline-block">
                <img src="{{ asset('asset/icon/star2.png') }}"
                     class="w-6 h-6 absolute" style="top: -6px; left: 0;" />
                <img src="{{ asset('asset/icon/paper.png') }}"
                     class="w-6 h-6 relative z-10" style="top: 6px;" />
            </div>

            <div>
                <p class="text-[#84a1bc] text-lg font-light">
                    {{ $material->title }}
                </p>

                <p class="text-gray-500 text-sm mt-1">
                    {{ $material->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>

        <img src="{{ asset('asset/icon/search.png') }}" class="w-5 h-5" />

    </a>
    @empty

    <p class="text-gray-500 italic text-center">Belum ada materi yang di-star.</p>

    @endforelse
</div>


  </div>
</main>
    </div>

  <script>
    // JavaScript untuk menggerakkan indikator ketika klik sidebar item atau saat halaman dimuat
    const indicator = document.getElementById('indicator');
    const links = document.querySelectorAll('nav a'); // Ambil semua link (kecuali logout yang adalah form)
    const gap = 20; // gap-5 in Tailwind is 1.25rem = 20px
    const itemHeight = 48; // approx height of each link (py-3 + text + img)

    // Fungsi untuk mengatur indikator berdasarkan index
    function setActiveIndicator(index) {
        // Remove active class from all links
        links.forEach(l => l.classList.remove('active'));

        // Add active class to the link at the given index
        if (links[index]) {
            links[index].classList.add('active');
        }

        // Move indicator to the position of the link
        const translateY = index * (itemHeight + gap);
        indicator.style.transform = `translateY(${translateY}px)`;
    }

    // Fungsi untuk mendeteksi halaman aktif berdasarkan URL
    function detectActivePage() {
        const currentUrl = window.location.href; // Atau gunakan window.location.pathname jika lebih spesifik

        // Mapping URL ke index (sesuaikan dengan route Anda)
        if (currentUrl.includes('dashboard')) {
            return 0; // My Courses
        } else if (currentUrl.includes('materials')) {
            return 1; // Materials
        } else if (currentUrl.includes('notifications')) {
            return 2; // Notifications
        } else if (currentUrl.includes('starred')) {
            return 3; // Starred
        } else if (currentUrl.includes('trash')) {
            return 4; // Trash
        } else {
            return 0; // Default ke My Courses jika tidak ada yang cocok
        }
    }

    // Atur indikator saat halaman dimuat (untuk halaman ini, paksa ke notifications/index 2)
    const activeIndex = 3; // Paksa ke index 2 (Notifications) sesuai permintaan Anda
    setActiveIndicator(activeIndex);

    // Event listener untuk klik manual (hapus preventDefault agar navigasi berfungsi normal)
    links.forEach((link, index) => {
        link.addEventListener('click', () => {
            // Atur indikator ke link yang diklik (navigasi akan terjadi secara otomatis)
            setActiveIndicator(index);
        });
    });

    // Fungsi pencarian untuk starred-list (diubah dari tabel ke list item)
    const searchInput = document.getElementById('search-input');
    const starredList = document.getElementById('starred-list');
    const items = starredList.querySelectorAll('div.w-full'); // Ambil semua item dalam list

    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        items.forEach(item => {
            const itemName = item.querySelector('p.text-lg').textContent.toLowerCase();
            if (itemName.includes(query)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>
