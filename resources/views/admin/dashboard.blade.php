<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Melo Learn</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    a {
      pointer-events: auto; /* Pastikan klik dapat terjadi */
    }
  </style>
</head>
<body class="min-h-screen bg-white font-sans flex flex-col">

  <!-- Navbar -->
  <nav class="flex items-center justify-between px-6 py-4 border-b border-gray-200 shrink-0">

    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <img src="{{ asset('../asset/icon/logo.png') }}" class="h-12 w-12 rounded-xl object-cover" alt="Melo Learn Logo" />
      <div class="text-black font-bold text-xl leading-tight">
        <div>melo</div>
        <div>learn</div>
      </div>
    </div>

    <!-- Search -->
    <div class="flex-grow max-w-md mx-6">
      <input
        type="text"
        placeholder="search"
        class="w-full border border-gray-200 rounded-full px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-200"
      />
    </div>

    <!-- Notification + Profile -->
    <div class="flex items-center space-x-6">

      <!-- Notif -->
      <button aria-label="Notifications" class="relative">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0h6z"/>
        </svg>
      </button>

     <!-- Profile -->
<a href="{{ route('admin.profile.edit') }}" class="shrink-0">
    <img
    src="{{ Auth::user()->avatar_url ?? asset('images/default-avatar.png') }}" 
    alt="Avatar"
    class="w-14 h-14 rounded-full object-cover border-2 border-white shadow"
/>

</a>

<div class="text-right">
        {{-- Nama admin yang sedang login --}}
        <p class="font-semibold text-gray-900">
            {{ Auth::user()->name ?? 'Admin' }}
        </p>

        {{-- Handle: prioritas username, fallback ke email --}}
        <p class="text-sm text-gray-500">
            @if (!empty(Auth::user()->username))
                {{ '@' . Auth::user()->username }}
            @else
                {{ Auth::user()->email }}
            @endif
        </p>
    </div>


    </div>

  </nav>

  <div class="flex flex-1 min-h-0">

    <!-- Sidebar -->
    <aside class="w-60 bg-[#80A1BA] rounded-tr-[5rem] flex flex-col p-6">
      <div>
        <!-- Dashboard with toggle dropdown -->
        <button
          id="dashboardBtn"
          class="inline-flex items-center justify-between w-full bg-white rounded-full px-5 py-3 mb-6 focus:outline-none"
          onclick="toggleDropdown()"
        >
          <div class="flex items-center space-x-3">
            <img src="{{ asset('asset/icon/dashboard.png') }}" class="h-6 w-6" />
            <span class="text-slate-600 font-semibold text-lg">Dashboard</span>
          </div>
          <svg id="arrowIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </button>

        <!-- Dropdown menu -->
        <ul id="dropdownMenu" class="space-y-2 hidden">
          <li
            id="materialsItem"
            class="flex items-center space-x-3 rounded-xl p-3 cursor-pointer text-white hover:bg-slate-300"
            onclick="window.location.href='{{ route('admin.materials.index') }}'"
          >
            <img src="{{ asset('asset/icon/courses.png') }}" class="h-6 w-6" />
            <span class="whitespace-nowrap">Materials</span>
          </li>

          <li
            id="teachersItem"
            class="flex items-center space-x-3 rounded-xl p-3 cursor-pointer text-white hover:bg-slate-300"
            onclick="window.location.href='{{ route('admin.dataguru.index') }}'"
          >
            <img src="{{ asset('asset/icon/teacher.png') }}" class="h-6 w-6" />
            <span class="whitespace-nowrap">List of teacher</span>
          </li>

          <li
            id="studentsItem"
            class="flex items-center space-x-3 rounded-xl p-3 cursor-pointer text-white hover:bg-slate-300"
            onclick="window.location.href='{{ route('admin.datauser.index') }}'"
          >
            <img src="{{ asset('asset/icon/lesson.png') }}" class="h-6 w-6" />
            <span class="whitespace-nowrap">List of student</span>
          </li>

          <li
            id="exclusiveItem"
            class="flex items-center space-x-3 rounded-xl p-3 cursor-pointer text-white hover:bg-slate-300"
            onclick="window.location.href='{{ route('admin.ekslusif.index') }}'"
          >
            <img src="{{ asset('asset/icon/folder.png') }}" class="h-6 w-6" />
            <span class="whitespace-nowrap">Ekslusif student</span>
          </li>
        </ul>
      </div>

      <!-- Log out -->
      <ul class="space-y-2 mt-4">
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
              type="submit"
              class="w-full flex items-center space-x-3 rounded-xl p-3 text-left cursor-pointer text-white hover:bg-slate-300 font-semibold"
            >
              <img src="{{ asset('asset/icon/logout.png') }}" class="h-6 w-6" />
              <span>Log out</span>
            </button>
          </form>
        </li>
      </ul>
    </aside>

    <!-- Main content -->
    <main class="flex-1 overflow-auto p-8 min-h-0">

      <h2 class="text-2xl font-bold mb-8 text-gray-800">Data overview</h2>
<!-- === SAYA HANYA MENAMPILKAN BAGIAN YANG DIBENERIN, BUKAN SELURUH FILE === -->

<!-- Cards row -->
<div class="flex space-x-6 mb-12 min-w-max overflow-x-auto">

    <!-- Card: ekslusif student -->
    <div
      class="bg-green-200 rounded-2xl p-6 min-w-[220px] relative flex flex-col justify-between cursor-pointer shrink-0"
      onclick="window.location.href='{{ route('admin.ekslusif.index') }}'"
    >
      <div class="flex items-center mb-4">
        <img src="{{ asset('asset/icon/lesson.png') }}" class="h-10 w-10 text-green-700">
      </div>
      <div>
        <h3 class="text-green-900 font-semibold text-lg lowercase mb-1">student</h3>
        <p class="text-green-700 text-sm">{{ $userCount }} student</p>
      </div>
      <div class="absolute right-4 top-4 flex -space-x-3">
        <img src="https://i.pravatar.cc/32?img=1" class="rounded-full border-2 border-green-200" />
        <img src="https://i.pravatar.cc/32?img=3" class="rounded-full border-2 border-green-200" />
        <div class="rounded-full border-2 border-green-200 bg-green-700 w-8 h-8 flex items-center justify-center text-white font-semibold text-xs">+11</div>
      </div>
    </div>

    <!-- Card: List of teacher -->
    <div
      class="bg-green-200 rounded-2xl p-6 min-w-[220px] relative flex flex-col justify-between cursor-pointer shrink-0"
      onclick="window.location.href='{{ route('admin.dataguru.index') }}'"
    >
      <div class="flex items-center mb-4">
        <img src="{{ asset('asset/icon/teacher.png') }}" class="h-10 w-10 text-green-700">
      </div>
      <div>
        <h3 class="text-green-900 font-semibold text-lg lowercase mb-1">List of teacher</h3>
        <p class="text-green-700 text-sm">{{ $teacherCount }} teacher</p>
      </div>
      <div class="absolute right-4 top-4 flex -space-x-3">
        <img src="https://i.pravatar.cc/32?img=4" class="rounded-full border-2 border-green-200" />
        <img src="https://i.pravatar.cc/32?img=5" class="rounded-full border-2 border-green-200" />
        <div class="rounded-full border-2 border-green-200 bg-green-700 w-8 h-8 flex items-center justify-center text-white font-semibold text-xs">+{{ max($teacherCount - 2, 0) }}</div>
      </div>
    </div>

    <!-- Card: jumlah materi semua guru -->
    <div
      class="bg-green-200 rounded-2xl p-6 min-w-[220px] relative flex flex-col justify-between cursor-pointer shrink-0"
      onclick="window.location.href='{{ route('admin.ekslusif.index') }}'"
    >
      <div class="flex items-center mb-4">
        <img src="{{ asset('asset/icon/book.png') }}" class="h-10 w-10 text-green-700">
      </div>
      <div>
        <h3 class="text-green-900 font-semibold text-lg lowercase mb-1">materi guru</h3>
        <p class="text-green-700 text-sm">{{ $materialCount }} materi</p>
      </div>

      <div class="absolute right-4 top-4 flex -space-x-3">
        <img src="https://i.pravatar.cc/32?img=1" class="rounded-full border-2 border-green-200" />
        <img src="https://i.pravatar.cc/32?img=3" class="rounded-full border-2 border-green-200" />
        <div class="rounded-full border-2 border-green-200 bg-green-700 w-8 h-8 flex items-center justify-center text-white font-semibold text-xs">
            +{{ max($materialCount - 2, 0) }}
        </div>
      </div>
    </div>

</div> <!-- <= DULUNYA DIV INI HILANG & BIKIN KACAU -->




      <!-- Subscription revenue section -->
      <section class="max-w-full max-h-[350px]">
        <h3 class="text-xl font-semibold mb-4 text-gray-900">Subscription revenue</h3>

        <div class="bg-white rounded-lg border border-gray-300 p-6 max-w-full overflow-x-auto shadow-sm">

          <div class="flex items-center space-x-3 mb-4 font-medium text-gray-800">
            <div>Month report</div>
            <button class="bg-green-300 text-green-900 rounded-lg px-3 py-1 text-sm cursor-pointer shadow-inner">12 months</button>
            <button class="bg-green-100 text-green-900 rounded-lg px-3 py-1 text-sm cursor-pointer">8 months</button>
            <button class="bg-green-100 text-green-900 rounded-lg px-3 py-1 text-sm cursor-pointer">6 months</button>
            <button class="bg-green-100 text-green-900 rounded-lg px-3 py-1 text-sm cursor-pointer">4 months</button>
          </div>

          <!-- Chart.js canvas -->
          <canvas id="barChart" class="max-w-full max-h-[250px]"></canvas>
        </div>
      </section>

    </main>

  </div>

  <script>
    // Dropdown toggle:
    const dashboardBtn = document.getElementById('dashboardBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');
    const arrowIcon = document.getElementById('arrowIcon');

    function toggleDropdown() {
      if (dropdownMenu.classList.contains('hidden')) {
        dropdownMenu.classList.remove('hidden');
        arrowIcon.classList.add('rotate-90');
      } else {
        dropdownMenu.classList.add('hidden');
        arrowIcon.classList.remove('rotate-90');
      }
    }

    // Klik luar tutup dropdown
    document.addEventListener('click', (event) => {
      if (!dashboardBtn.contains(event.target) && !dropdownMenu.contains(event.target)) {
        dropdownMenu.classList.add('hidden');
        arrowIcon.classList.remove('rotate-90');
      }
    });

    // Setup Chart.js bar chart (sementara masih dummy, bisa diisi dari PHP nanti)
    const ctx = document.getElementById('barChart').getContext('2d');

    const barChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: Array.from({length: 12}, (_, i) => i + 1),
        datasets: [{
          label: 'Revenue',
          data: [90, 45, 90, 45, 20, 60, 90, 20, 45, 60, 110, 40],
          backgroundColor: '#80A1BA',
          borderRadius: 4,
          borderSkipped: false
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            max: 180,
            ticks: {
              stepSize: 45
            },
            grid: {
              drawBorder: false
            }
          },
          x: {
            grid: {
              display: false
            }
          }
        },
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            enabled: true
          }
        }
      }
    });
  </script>

</body>
</html>
