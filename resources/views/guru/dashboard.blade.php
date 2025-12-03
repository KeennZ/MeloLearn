<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My courses</title>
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

    <!-- SIDEBAR -->
    <aside class="w-72 bg-[#84a1bc] rounded-tr-3xl rounded-br-3xl py-8 px-9 flex flex-col mt-0">
        <a href="{{ route('guru.create') }}" 
           class="flex items-center gap-2 bg-white px-6 py-2 rounded-full font-light text-[#84a1bc] text-sm mb-6 shadow-md hover:bg-gray-100 transition">
            <img src="{{ asset('asset/icon/plus1.png') }}" alt="plus icon" class="w-6 h-6" />
            <span>Upload New Materi</span>
        </a>

        <nav class="flex flex-col gap-5 text-black relative">
            <div id="indicator"></div>

            <a href="{{ route('guru.dashboard')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light active">
              <img src="{{ asset('asset/icon/courses.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
              <span>My Courses</span>
            </a>

            <a href="{{ route('guru.materials')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
              <img src="{{ asset('asset/icon/book.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
              <span>Materials</span>
            </a>

            <a href="{{ route('guru.notifications')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
              <img src="{{ asset('asset/icon/bell.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
              <span>Notifications</span>
            </a>

            <a href="{{ route('guru.starred')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
              <img src="{{ asset('asset/icon/star.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
              <span>Starred</span>
            </a>

            <a href="{{ route('guru.trash.index')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
              <img src="{{ asset('asset/icon/bin.png') }}" alt="Materials" class="w-6 h-6 object-contain" />
              <span>Trash</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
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
        <h1 class="text-3xl font-semibold text-[#84a1bc] flex items-center gap-3 mb-8">
          <span>My Courses</span>
          <img src="{{ asset('asset/icon/app 1.png') }}" alt="Folder icon" class="w-7 h-7" />
        </h1>

        <!-- Folder Cards -->
        <div class="flex gap-16 mb-16">
          <div class="relative w-56 h-40">
            <img src="{{ asset('asset/icon/files.png') }}" alt="Folder Icon" class="w-full h-full object-contain" />
            <div class="absolute bottom-8 left-10 text-white text-6xl font-light drop-shadow-lg">{{ $materiCount }}</div>
            <div class="absolute bottom-10 left-[115px] text-white text-xl font-light drop-shadow-lg">materi</div>
          </div>

          <div class="relative w-56 h-40">
            <img src="{{ asset('asset/icon/files.png') }}" alt="Folder Icon" class="w-full h-full object-contain" />
            <div class="absolute bottom-8 left-12 text-white text-6xl font-light drop-shadow-lg">{{ $studentCount }}</div>
            <div class="absolute bottom-10 left-[115px] text-white text-xl font-light drop-shadow-lg">siswa</div>
          </div>
        </div>

        <!-- Recent Files Title -->
        <h2 class="font-semibold text-black mb-6">RECENT FILES</h2>

        <!-- Table -->
        <table class="w-full text-left border-collapse border-b border-black/50">
            <thead>
            <tr class="border-b border-black/50 text-[#84a1bc] font-light text-sm">
                <th class="pb-3 pl-2">NAME</th>
                <th class="pb-3">LAST MODIFIED</th>
                <th class="pb-3">FILE SIZE</th>
                <th></th>
            </tr>
            </thead>

            <tbody id="file-table-body" class="text-sm font-light text-gray-600">
            @foreach ($recentMaterials as $material)
            <tr class="border-b border-black/10">
                <td class="py-4 flex items-center gap-2 pl-2">
                    <img src="{{ asset('asset/icon/paper.png') }}" alt="file icon" class="w-5 h-5" />
                    <span>{{ $material->title }}</span>
                </td>
                <td>{{ $material->updated_at->format('M d, Y, h:i A') }}</td>
                <td>
                    @php
                        $filesize = 0;
                        if($material->file_path && file_exists(public_path($material->file_path))) {
                            $filesize = round(filesize(public_path($material->file_path)) / (1024 * 1024), 2);
                        }
                    @endphp
                    {{ $filesize }} MB
                </td>
                <td class="pr-2">
                    <img src="{{ asset('asset/icon/share (2).png') }}" alt="share icon" class="w-5 h-5 cursor-pointer" />
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </main>
</div>

<script>
    // JavaScript untuk menggerakkan indikator saat klik sidebar dan deteksi halaman aktif
    const indicator = document.getElementById('indicator');
    const links = document.querySelectorAll('nav a');
    const gap = 20; // gap-5 in Tailwind ~ 20px
    const itemHeight = 48;

    function setActiveIndicator(index) {
        links.forEach(l => l.classList.remove('active'));
        if (links[index]) links[index].classList.add('active');
        const translateY = index * (itemHeight + gap);
        indicator.style.transform = `translateY(${translateY}px)`;
    }

    function detectActivePage() {
        const url = window.location.href;
        if (url.includes('dashboard')) return 0;
        if (url.includes('materials')) return 1;
        if (url.includes('notifications')) return 2;
        if (url.includes('starred')) return 3;
        if (url.includes('trash')) return 4;
        return 0;
    }

    setActiveIndicator(detectActivePage());

    // Search filter Recent Files
    const searchInput = document.getElementById('search-input');
    const tbody = document.getElementById('file-table-body');
    const rows = tbody.querySelectorAll('tr');

    searchInput.addEventListener('input', () => {
        const query = searchInput.value.toLowerCase();
        rows.forEach(row => {
            const fileName = row.querySelector('td span').textContent.toLowerCase();
            row.style.display = fileName.includes(query) ? '' : 'none';
        });
    });
</script>

</body>
</html>