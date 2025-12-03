<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Materials</title>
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
    <main class="flex-1 p-10 ml-72 mt-16">
        <h1 class="text-3xl font-semibold text-[#84a1bc] flex items-center gap-3 mb-8">
            <span>Materials</span>
            <img src="{{ asset('asset/icon/book.png') }}" alt="Book icon" class="w-7 h-7" />
        </h1>

        {{-- Popup Notifikasi Sukses --}}
        @if(session('success'))
          <div 
            id="toastSuccess" 
            class="fixed bottom-6 left-[336px] max-w-[calc(100%-336px-48px)] bg-white text-gray-700 border border-gray-300 rounded-lg shadow-lg px-6 py-3 cursor-pointer select-none transition-opacity duration-500 opacity-100" 
            role="alert"
            onClick="hideToast()"
            style="z-index: 9999;"
          >
            {{ session('success') }}
          </div>

          <script>
            function hideToast() {
              const el = document.getElementById('toastSuccess');
              if(el) {
                el.style.opacity = '0';
                setTimeout(() => { el.style.display = 'none'; }, 500);
              }
            }
            window.onload = () => {
              setTimeout(() => {
                hideToast();
              }, 4000);
            };
          </script>
        @endif

        <table class="w-full text-left border-collapse border-b border-black/30">
    <thead>
        <tr class="border-b border-black/30 text-[#84a1bc] font-light text-sm">
            <th class="pb-3 pl-2">Nama Materi</th>
            <th class="pb-3">Kategori</th>
            <th class="pb-3">Tanggal Diunggah</th>
            <th class="pb-3 text-center">Aksi</th>
            <th class="pb-3 text-center">Hapus</th>
        </tr>
    </thead>

    <tbody class="text-sm font-light text-gray-700">
        @foreach($materials as $material)
            <tr class="border-b border-black/10 hover:bg-gray-50 transition">
                
                <!-- Judul -->
                <td class="py-4 pl-2 flex items-center gap-2">
                    <img src="{{ asset('asset/icon/paper.png') }}" class="w-5 h-5 opacity-70" />
                    <span>{{ $material->title }}</span>
                </td>

                <!-- Kategori -->
                <td>{{ $material->category->name ?? 'Tanpa Kategori' }}</td>

                <!-- Tanggal -->
                <td>{{ $material->created_at->format('M d, Y') }}</td>

                <!-- Aksi (lihat + star) -->
                <td class="text-center">

                    <div class="flex items-center justify-center gap-4">

                        <!-- Tombol Lihat -->
                        <a href="{{ route('guru.materials.show', $material->id) }}"
                            class="px-3 py-1 rounded-full text-white bg-[#84a1bc] hover:bg-[#6e8ca8] transition text-xs">
                            Lihat
                        </a>

                        <!-- Tombol Star -->
                        <form action="{{ route('guru.materials.toggleStar', $material->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="hover:scale-110 transition">
                                @if($material->starred)
                                    <img src="{{ asset('asset/icon/starfill.png') }}" class="w-6 h-6" />
                                @else
                                    <img src="{{ asset('asset/icon/star.png') }}" class="w-6 h-6 opacity-70 hover:opacity-100" />
                                @endif
                            </button>
                        </form>

                    </div>

                </td>

                <!-- Hapus -->
                <td class="text-center">
                    <form action="{{ route('guru.softdelete', $material->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach
    </tbody>
</table>

    </main>
</div>

<script>
  // Sidebar indicator logic (sudah ada di kode Anda tapi saya sertakan)
  const indicator = document.getElementById('indicator');
  const links = document.querySelectorAll('nav a');
  const gap = 20;
  const itemHeight = 48;

  function setActiveIndicator(index) {
      links.forEach(l => l.classList.remove('active'));
      if (links[index]) {
          links[index].classList.add('active');
      }
      const translateY = index * (itemHeight + gap);
      indicator.style.transform = `translateY(${translateY}px)`;
  }

  function detectActivePage() {
      const currentUrl = window.location.href;
      if (currentUrl.includes('dashboard')) return 0;
      if (currentUrl.includes('materials')) return 1;
      if (currentUrl.includes('notifications')) return 2;
      if (currentUrl.includes('starred')) return 3;
      if (currentUrl.includes('trash')) return 4;
      return 0;
  }
  const activeIndex = detectActivePage();
  setActiveIndicator(activeIndex);
</script>

</body>
</html>