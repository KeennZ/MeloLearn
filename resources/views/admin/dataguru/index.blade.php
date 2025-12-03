<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>List of Teacher - Melo Learn</title>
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
          <svg xmlns="http://www.w3.org/2000/svg"
              class="h-4 w-4 text-gray-500" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19 9l-7 7-7-7" />
          </svg>
      </div>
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

      <a href="{{ route('admin.dataguru.index') }}" class="flex items-center space-x-3 p-3 rounded-xl bg-[#B7C8DB] text-black">
        <img src="{{ asset('asset/icon/teacher.png') }}" class="h-6 w-6" />
        <span>List of teacher</span>
      </a>

      <a href="{{ route('admin.datauser.index') }}" class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
        <img src="{{ asset('asset/icon/lesson.png') }}" class="h-6 w-6 text-slate-600" />
        <span>List of student</span>
      </a>

      <a href="{{ route('admin.ekslusif.index') }}"  class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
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
    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-black">List of teacher</h2>
        <a href="{{ route('admin.dataguru.create') }}" class="px-4 py-2 rounded-full bg-green-500 text-white text-sm font-medium hover:bg-green-600">
          + Tambah Guru
        </a>
      </div>

      <!-- Session Messages -->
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

      <!-- Table -->
      <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full table-auto border-collapse min-w-[900px]">
          <thead>
            <tr class="bg-gray-100 text-black border-b border-gray-300">
              <th class="py-3 px-4 text-left">No.</th>
              <th class="py-3 px-4 text-left">Name</th>
              <th class="py-3 px-4 text-left">Mobile</th>
              <th class="py-3 px-4 text-left">Email</th>
              <th class="py-3 px-4 text-left">Username</th>
              <th class="py-3 px-4 text-left">Course</th>
              <th class="py-3 px-4 text-left">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($teachers as $index => $teacher)
              <tr class="hover:bg-green-50 border-b border-gray-200 text-black">
                <td class="py-3 px-4">
                  {{ ($teachers->currentPage() - 1) * $teachers->perPage() + $loop->iteration }}.
                </td>
                <td class="py-3 px-4">
                  {{ $teacher->name }}
                </td>
                <td class="py-3 px-4">
                  {{ $teacher->phone ?? '-' }}
                </td>
                <td class="py-3 px-4">
                  {{ $teacher->email }}
                </td>
                <td class="py-3 px-4">
                  {{ $teacher->username ?? '-' }}
                </td>

                <!-- FIXED COURSE COLUMN -->
                <td class="py-3 px-4">
                    @if ($teacher->categories->isNotEmpty())
                        {{ $teacher->categories->pluck('name')->join(', ') }}
                    @else
                        -
                    @endif
                </td>
                <!-- END FIX -->

                <td class="py-3 px-4">
                  <div class="flex space-x-3">
                    <a
                      href="{{ route('admin.dataguru.edit', $teacher->id) }}"
                      class="bg-green-200 text-green-700 rounded-full px-4 py-1 text-xs hover:bg-green-300 transition inline-flex items-center justify-center"
                    >
                      Update
                    </a>

                    <form
                      action="{{ route('admin.dataguru.destroy', $teacher->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin hapus guru ini?')"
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
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td class="py-4 px-4 text-center text-gray-500" colspan="7">
                  Belum ada guru terdaftar.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $teachers->links() }}
      </div>
    </main>
  </div>

</body>
</html>
