<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>List of Student - Melo Learn</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-white font-sans flex flex-col">
    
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

      <a href="{{ route('admin.datauser.index') }}" class="flex items-center space-x-3 p-3 rounded-xl bg-[#B7C8DB] text-black">
        <img src="{{ asset('asset/icon/lesson.png') }}" class="h-6 w-6 text-slate-600" />
        <span>List of student</span>
      </a>

      <a href="{{ route('admin.ekslusif.index') }}"  class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
        <img src="{{ asset('asset/icon/folder.png') }}" class="h-6 w-6 text-slate-600" />
        <span>Ekslusif student</span>
      </a>

      <form method="POST" action="{{ route('logout') }}" class="mt-4"
        onsubmit="return confirm('Yakin mau logout?')">
        @csrf
        <button type="submit"
          class="flex items-center space-x-3 rounded-xl p-2 cursor-pointer text-white hover:bg-slate-300 font-semibold w-full">
          <img src="{{ asset('asset/icon/logout.png') }}" class="h-6 w-6" />
          <span>Log out</span>
        </button>
      </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-auto p-8 min-h-0">
      <h2 class="text-xl font-semibold mb-6 text-black">List of student</h2>

      @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 text-green-800 px-4 py-2">
          {{ session('success') }}
        </div>
      @endif

      @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-2">
          {{ session('error') }}
        </div>
      @endif

      

      <div class="mt-4">
        {{ $students->links() }}
      </div>

      <div class="overflow-x-auto mt-6">
  <table class="w-full table-auto border-collapse border border-gray-300 min-w-[1100px]">
    <thead>
      <tr class="bg-white text-black border-b border-gray-300">
        <th class="py-2 px-4 w-8">No.</th>
        <th class="py-2 px-4 w-64">Name</th>
        <th class="py-2 px-4 w-64">Email</th>
        <th class="py-2 px-4 w-40">Username</th>
        <th class="py-2 px-4 w-32">Total Accessed</th>
        <th class="py-2 px-4 w-80">Last Access</th>
        <th class="py-2 px-4 w-40">Actions</th>
      </tr>
    </thead>

    <tbody>
      @forelse ($students as $student)
        @php
          $lastAccess = $access->firstWhere('user_id', $student->id);
        @endphp

        <tr class="bg-transparent hover:bg-green-50 border-b border-gray-200 text-black">

          <td class="py-2 px-4">
            {{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}.
          </td>

          <td class="py-2 px-4">{{ $student->name }}</td>

          <td class="py-2 px-4">{{ $student->email }}</td>

          <td class="py-2 px-4">{{ $student->username ?? '-' }}</td>

          <td class="py-2 px-4">
            {{ $student->accessed_courses_count ?? 0 }} / 8
          </td>

          <!-- LAST ACCESS -->
          <td class="py-2 px-4">
            @if ($lastAccess)
              <div class="text-sm text-black">
                <p class="font-semibold">{{ $lastAccess->material_title }}</p>
                <p class="text-xs text-gray-600">{{ $lastAccess->created_at }}</p>
              </div>
            @else
              <span class="text-gray-400 text-sm">Belum pernah akses</span>
            @endif
          </td>

          <!-- ACTIONS -->
          <td class="py-2 px-4">
            <form
              action="{{ route('admin.datauser.destroy', $student->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin hapus murid ini?')"
            >
              @csrf
              @method('DELETE')
              <button
                type="submit"
                class="bg-green-200 text-green-700 rounded-full px-4 py-1 text-xs hover:bg-green-300 transition"
              >
                Delete
              </button>
            </form>
          </td>

        </tr>

      @empty
        <tr>
          <td class="py-4 px-4 text-center text-gray-500" colspan="7">
            Belum ada murid terdaftar.
          </td>
        </tr>
      @endforelse
    </tbody>

  </table>
</div>

<div class="mt-4">
  {{ $students->links() }}
</div>

    </main>

  </div>
</body>
</html>
