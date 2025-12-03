<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ekslusif Student - Melo Learn</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white font-poppins">
  <!-- Navbar -->
  <nav class="flex items-center justify-between px-6 py-4 border-b border-gray-200 shrink-0">
    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <img src="{{ asset('asset/icon/logo.png') }}" class="h-12 w-12 rounded-xl object-cover" alt="Melo Learn Logo" />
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
        class="w-full rounded-xl bg-[#F6F0F0] px-4 py-2 text-gray-600 focus:outline-none focus:ring-2 focus:ring-green-200"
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
<div class="flex items-center gap-5 cursor-pointer">
              <a href="{{ route('admin.profile.edit') }}" class="shrink-0">
            <img src="{{ Auth::user()->avatar_url ?? 'default-avatar.png' }}" alt="Profile Picture" class="w-14 h-14 rounded-full" />
            </a>
            <div>
                <p class="text-black font-light text-sm">{{ Auth::user()->name }}</p>
                <p class="text-[#84a1bc] text-xs">@ {{ Auth::user()->username }}</p>
            </div>
        </div>
    {{-- Icon dropdown kecil --}}
    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-4 w-4 text-gray-500" fill="none"
         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M19 9l-7 7-7-7" />
    </svg>
</div>

  </nav>

  <div class="flex flex-1 min-h-0">
    <!-- Sidebar -->
    <aside class="w-60 bg-[#80A1BA] rounded-tr-[5rem] flex flex-col p-6">
      <a
        id="dashboardBtn"
        class="inline-flex items-center justify-between w-full bg-white rounded-full px-5 py-3 mb-6 focus:outline-none"
        href="{{ route('admin.dashboard') }}"
      >
        <div class="flex items-center space-x-3">
          <img src="{{ asset('asset/icon/dashboard.png') }}" class="h-6 w-6 text-slate-400" />
          <span class="text-slate-600 font-semibold text-lg">Dashboard</span>
        </div>
        <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </a>

      <a href="{{ route('admin.materials.index') }}" class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
        <img src="{{ asset('asset/icon/courses.png') }}" class="h-6 w-6 text-slate-600" />
        <span>Materials</span>
      </a>

      <a href="{{ route('admin.dataguru.index') }}" class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
        <img src="{{ asset('asset/icon/teacher.png') }}" class="h-6 w-6" />
        <span>List of teacher</span>
      </a>

      <a href="{{ route('admin.datauser.index') }}" class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
        <img src="{{ asset('asset/icon/lesson.png') }}" class="h-6 w-6 text-slate-600" />
        <span>List of student</span>
      </a>

      <a href="{{ route('admin.ekslusif.index') }}" class="flex items-center space-x-3 p-3 rounded-xl bg-[#B7C8DB] text-black">
        <img src="{{ asset('asset/icon/folder.png') }}" class="h-6 w-6 text-slate-600" />
        <span>Ekslusif student</span>
      </a>

      <!-- Logout -->
      <form
        method="POST"
        action="{{ route('logout') }}"
        class="mt-4"
        onsubmit="return confirm('Yakin mau logout?')"
      >
        @csrf
        <button
          type="submit"
          class="flex items-center space-x-3 rounded-xl p-2 cursor-pointer text-white hover:bg-slate-300 font-semibold w-full"
        >
          <img src="{{ asset('asset/icon/logout.png') }}" class="h-6 w-6" />
          <span>Log out</span>
        </button>
      </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">

      <!-- Title -->
      <h1 class="text-3xl font-normal mb-6">Ekslusif student</h1>

      <!-- Top Spender Section -->
      <div>
        <h2 class="text-xl font-normal mb-4">Top spender</h2>
        <div class="flex space-x-6 overflow-x-auto pb-6">
          <!-- Card 1 -->
          <div class="bg-white border border-cyan-300 rounded-lg p-4 flex justify-between items-center min-w-[280px] shadow-sm">
            <div>
              <p>streak : 9 months</p>
              <p>total spend :</p>
              <p>Rp. 1.050.000,-</p>
            </div>
            <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=80&q=80" alt="user1" class="w-20 h-20 rounded-full object-cover" />
          </div>

          <!-- Card 2 -->
          <div class="bg-white border border-cyan-300 rounded-lg p-4 flex justify-between items-center min-w-[280px] shadow-sm">
            <div>
              <p>streak : 3 months</p>
              <p>total spend :</p>
              <p>Rp. 950.000,-</p>
            </div>
            <img src="https://placekitten.com/80/80" alt="cat" class="w-20 h-20 rounded-full object-cover" />
          </div>

          <!-- Card 3 -->
          <div class="bg-white border border-cyan-300 rounded-lg p-4 flex justify-between items-center min-w-[280px] shadow-sm">
            <div>
              <p>streak : 4 months</p>
              <p>total spend :</p>
              <p>Rp. 890.000,-</p>
            </div>
            <img src="https://placebear.com/80/80" alt="animal" class="w-20 h-20 rounded-full object-cover" />
          </div>
        </div>
      </div>

      <!-- List of Students -->
      <div class="mt-10 space-y-6">
        <!-- Student 1 -->
        <div class="border border-green-300 rounded-lg p-4 flex items-center justify-between space-x-4">
          <div class="flex items-center space-x-4">
            <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=60&q=60" alt="Senandung Kashi" class="w-16 h-16 rounded-full object-cover" />
            <div>
              <p class="font-normal text-lg">Senandung Kashi</p>
              <p class="text-gray-600 text-sm">@akashiiu00</p>
            </div>
          </div>

          <div class="flex items-center space-x-12 text-center text-sm text-gray-800">
            <div class="flex flex-col items-center border-r pr-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              <p>started at</p>
              <p>15.10.2025</p>
            </div>
            <div class="flex flex-col items-center border-r pr-6 pl-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              <p>ended at</p>
              <p>15.11.2025</p>
            </div>
            <div class="flex flex-col space-y-2">
              <button class="bg-green-200 text-green-900 px-4 py-1 rounded text-sm font-medium hover:bg-green-300">see detail</button>
              <button class="bg-cyan-300 text-cyan-900 px-4 py-1 rounded text-sm font-medium hover:bg-cyan-400">separated</button>
            </div>
          </div>
        </div>

        <!-- Student 2 -->
        <div class="border border-green-300 rounded-lg p-4 flex items-center justify-between space-x-4">
          <div class="flex items-center space-x-4">
            <img src="https://placekitten.com/60/60" alt="Niken Putri Maharani" class="w-16 h-16 rounded-full object-cover" />
            <div>
              <p class="font-normal text-lg">Niken Putri Maharani</p>
              <p class="text-gray-600 text-sm">@kendecrushh</p>
            </div>
          </div>

          <div class="flex items-center space-x-12 text-center text-sm text-gray-800">
            <div class="flex flex-col items-center border-r pr-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              <p>started at</p>
              <p>11.06.2025</p>
            </div>
            <div class="flex flex-col items-center border-r pr-6 pl-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              <p>ended at</p>
              <p>11.07.2025</p>
            </div>
            <div class="flex flex-col space-y-2">
              <button class="bg-green-200 text-green-900 px-4 py-1 rounded text-sm font-medium hover:bg-green-300">see detail</button>
              <button class="bg-cyan-300 text-cyan-900 px-4 py-1 rounded text-sm font-medium hover:bg-cyan-400">separated</button>
            </div>
          </div>
        </div>

        <!-- Student 3 -->
        <div class="border border-green-300 rounded-lg p-4 flex items-center justify-between space-x-4">
          <div class="flex items-center space-x-4">
            <img src="https://pbs.twimg.com/media/FSRZw148AAAlu5L?format=jpg&name=small" alt="M Zidane Al Fauzan" class="w-16 h-16 rounded-full object-cover" />
            <div>
              <p class="font-normal text-lg">M Zidane Al Fauzan</p>
              <p class="text-gray-600 text-sm">@jdnnlznn</p>
            </div>
          </div>

          <div class="flex items-center space-x-12 text-center text-sm text-gray-800">
            <div class="flex flex-col items-center border-r pr-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              <p>started at</p>
              <p>10.06.2025</p>
            </div>
            <div class="flex flex-col items-center border-r pr-6 pl-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              <p>ended at</p>
              <p>10.07.2025</p>
            </div>
            <div class="flex flex-col space-y-2">
              <button class="bg-green-200 text-green-900 px-4 py-1 rounded text-sm font-medium hover:bg-green-300">see detail</button>
              <button class="bg-cyan-300 text-cyan-900 px-4 py-1 rounded text-sm font-medium hover:bg-cyan-400">separated</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
