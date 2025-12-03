{{-- resources/views/admin/dataguru/create.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Melo Learn - Teacher Add</title>
</head>
<body class="min-h-screen bg-white font-sans flex flex-col">

  <!-- Navbar -->
  <nav class="flex items-center justify-between px-6 py-4 border-b border-gray-200 shrink-0">

    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <img src="{{ asset('public/asset/icon/logo.png') }}" class="h-12 w-12 rounded-xl object-cover" alt="Melo Learn Logo" />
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
      <div class="flex items-center space-x-4 cursor-pointer">
        <img src="{{ asset('asset/pp/admin1.png') }}" alt="Profile Picture" class="w-10 h-10 rounded-full"/>
        <div class="text-right">
          <p class="font-semibold text-gray-900">
            {{ Auth::user()->name ?? 'Admin' }}
          </p>
          <p class="text-sm text-gray-500">
            {{ '@' . (Str::slug(Auth::user()->name ?? 'admin', '_')) }}
          </p>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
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


    <!-- Main Content -->
    <main class="flex-1 p-8">
      <h1 class="text-3xl font-semibold mb-6">Tambah Guru</h1>

      @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
          <strong>Error:</strong>
          <ul class="list-disc pl-5">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      <!-- Form untuk menambah guru -->
      <form method="POST" action="{{ route('admin.dataguru.store') }}" enctype="multipart/form-data">
        @csrf

       <div class="grid grid-cols-3 gap-6">
  <!-- Profile Card -->
  <div class="col-span-1 bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
    <div class="flex flex-col items-center">
      <!-- Avatar Preview -->
      <div class="relative mb-4">
        <img id="avatarPreview" src="https://via.placeholder.com/150" class="rounded-full w-40 h-40 object-cover border-4 border-gray-200 shadow-md" alt="Avatar Preview" />
        <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-20 rounded-full transition-all duration-300 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white opacity-0 hover:opacity-100 transition-opacity duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
        </div>
      </div>
      <p class="text-sm text-gray-600 mb-4">Teacher Photo Profile</p>

      <!-- File Input -->
      <div class="w-full">
        <input type="file" id="avatarInput" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar()" />
        <button type="button" onclick="document.getElementById('avatarInput').click()" class="w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
          Add avatar here
        </button>
        <p class="text-xs text-gray-500 mt-2 text-center">Supported formats: JPG, JPEG, PNG, WebP. Max size: 2 MB</p>
      </div>
    </div>
  </div>

          <!-- Form Fields -->
          <div class="col-span-2 bg-white p-6 rounded-xl shadow grid grid-cols-2 gap-4">
            <div>
              <label class="text-sm font-semibold">Name</label>
              <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required oninput="updateUsername()" />
            </div>
            <div>
              <label class="text-sm font-semibold">Username</label>
              <input type="text" name="username" value="{{ old('username') }}" class="w-full border rounded px-3 py-2" oninput="updateUsername()" />
            </div>
            <div>
              <label class="text-sm font-semibold">Mobile</label>
              <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded px-3 py-2" />
            </div>
            <div>
              <label class="text-sm font-semibold">Email</label>
              <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" required />
            </div>

            <div>
    <label class="text-sm font-semibold">Password</label>
    <input type="password" name="password" class="w-full border rounded px-3 py-2" required />
</div>
<div>
    <label class="text-sm font-semibold">Confirm Password</label>
    <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" required />
</div>

            <div>
    <label class="text-sm font-semibold">Category</label>
    <select name="categories[]" class="w-full border rounded px-3 py-2" required>
    <option value="">Select a category</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">
            {{ $cat->name }}
        </option>
    @endforeach
</select>
</div>



            <div class="col-span-2">
              <label class="text-sm font-semibold">Experience</label>
              <textarea name="experience" class="w-full border rounded px-3 py-2 h-24" placeholder="Teaching experience, projects, certifications...">{{ old('experience') }}</textarea>
            </div>

            <div class="col-span-2">
              <label class="text-sm font-semibold">Bio (optional)</label>
              <textarea name="bio" class="w-full border rounded px-3 py-2 h-24" placeholder="Brief profile, research interests, etc.">{{ old('bio') }}</textarea>
            </div>
          </div>
        </div>

        <div class="mt-6">
          <button type="submit" class="px-6 py-3 rounded bg-[#87A8B9] text-white">Save Teacher</button>
        </div>
      </form>
    </main>
  </div>
</body>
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

    // Avatar preview function
    function previewAvatar() {
      const file = document.getElementById('avatarInput').files[0];
      const preview = document.getElementById('avatarPreview');
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    }

    // Update username display
    function updateUsername() {
      const nameInput = document.querySelector('input[name="name"]');
      const usernameInput = document.querySelector('input[name="username"]');
      const display = document.getElementById('usernameDisplay');
      const name = nameInput.value.trim();
      const username = usernameInput.value.trim();
      display.textContent = username || name || 'Username';
    }
</script>
</html>