{{-- resources/views/admin/dataguru/edit.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Melo Learn - Teacher Update</title>
</head>
<body class="bg-gray-100 font-sans">
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#87A8B9] text-white p-6">
      <div class="text-3xl font-semibold mb-10">
        <div class="flex items-center space-x-2">
          <span class="text-4xl">📚</span>
          <span>melo learn</span>
        </div>
      </div>

      <nav class="space-y-4">
        <a href="{{ route('admin.dashboard') }}" class="block bg-white/40 p-3 rounded-lg text-white">Dashboard</a>
        <a href="#" class="block p-3 rounded-lg hover:bg-white/20">Materials</a>
        <a href="{{ route('admin.dataguru.index') }}" class="block p-3 rounded-lg bg-white/40 text-white">List of teacher</a>
        <a href="#" class="block p-3 rounded-lg hover:bg-white/20">List of student</a>
        <a href="#" class="block p-3 rounded-lg hover:bg-white/20">Ekslusif student</a>
        <form action="{{ route('logout') }}" method="POST">@csrf
          <button class="block w-full text-left p-3 rounded-lg hover:bg-white/20">Log out</button>
        </form>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <div class="flex items-center space-x-3">
          <input type="text" placeholder="search" class="border rounded-full px-4 py-2 w-64" />
        </div>
        <div class="flex items-center space-x-3">
          <span class="font-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
          <img src="{{ auth()->user()->avatar_url ?? 'https://via.placeholder.com/40' }}" class="rounded-full w-10 h-10" />
        </div>
      </div>

      <h1 class="text-3xl font-semibold mb-6">List of teacher <span class="text-lg">> Update</span></h1>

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

      {{-- ================= FORM UPDATE ================ --}}
      <form method="POST" action="{{ route('admin.dataguru.update', $teacher->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Profile + Form -->
        <div class="grid grid-cols-3 gap-6">
          <!-- Profile Card -->
          <div class="col-span-1 bg-white p-6 rounded-xl shadow">
            <div class="flex flex-col items-center">
              {{-- FOTO PROFIL + PREVIEW --}}
              <img 
                id="previewPhoto"
                src="{{ $teacher->avatar_url }}" 
                class="rounded-full w-40 h-40 mb-4 object-cover"
              />

              {{-- BUTTON GANTI FOTO PROFIL --}}
              <label 
                for="photoInput" 
                class="cursor-pointer px-4 py-2 rounded-full bg-blue-500 text-white text-sm hover:bg-blue-600 transition mb-3">
                Ganti Foto Profil
              </label>
              <input 
                type="file" 
                id="photoInput" 
                name="avatar" 
                accept="image/*" 
                class="hidden"
              />

              <p class="font-semibold">{{ '@'.($teacher->username ?? 'username') }}</p>
              <p class="text-xs text-gray-500 mt-2">Upload foto baru di sini.</p>
            </div>
          </div>

          <!-- Form Fields -->
          <div class="col-span-2 bg-white p-6 rounded-xl shadow grid grid-cols-2 gap-4">
            <div>
              <label class="text-sm font-semibold">Name</label>
              <input type="text" name="name" value="{{ old('name',$teacher->name) }}" class="w-full border rounded px-3 py-2" required />
            </div>
            <div>
              <label class="text-sm font-semibold">Username</label>
              <input type="text" name="username" value="{{ old('username',$teacher->username) }}" class="w-full border rounded px-3 py-2" />
            </div>
            <div>
              <label class="text-sm font-semibold">Mobile</label>
              <input type="text" name="phone" value="{{ old('phone',$teacher->phone) }}" class="w-full border rounded px-3 py-2" />
            </div>
            <div>
              <label class="text-sm font-semibold">Email</label>
              <input type="email" name="email" value="{{ old('email',$teacher->email) }}" class="w-full border rounded px-3 py-2" required />
            </div>
            <div class="col-span-2">
              <label class="text-sm font-semibold">Bio (optional)</label>
              <textarea name="bio" class="w-full border rounded px-3 py-2 h-24">{{ old('bio',$teacher->bio) }}</textarea>
            </div>
            <div class="col-span-2">
              <label class="text-sm font-semibold">Expertise (Categories)</label>
              <select name="categories[]" multiple class="w-full border rounded px-3 py-2 h-32">
                @foreach($categories as $id => $name)
                  <option value="{{ $id }}" @selected(collect(old('categories', $teacher->categories->pluck('id')->all()))->contains($id))>
                    {{ $name }}
                  </option>
                @endforeach
              </select>
              <p class="text-xs text-gray-500 mt-1">Tahan Ctrl / ⌘ untuk pilih lebih dari satu.</p>
            </div>
            <div>
              <label class="text-sm font-semibold">New Password</label>
              <input type="password" name="password" class="w-full border rounded px-3 py-2" />
            </div>
            <div>
              <label class="text-sm font-semibold">Confirm Password</label>
              <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" />
            </div>
          </div>
        </div>

        <!-- Rating -->
        <div class="grid grid-cols-3 gap-6 mt-6">
          <!-- Rating Card -->
          <div class="bg-white p-6 rounded-xl shadow col-span-3">
            <h2 class="font-semibold mb-3">Rating from students</h2>
            <p class="text-4xl font-bold">{{ $teacher->rating ?? '4.7' }}</p>
            <p class="text-sm text-gray-500">based on {{ $teacher->rating_count ?? '78' }} ratings</p>

            <div class="mt-4">
              <p>clarity</p>
              <div class="h-2 bg-gray-200 rounded">
                <div class="h-full bg-green-400 w-{{ intval(($teacher->clarity_rating ?? 75) / 100 * 100) }}% rounded"></div>
              </div>

              <p class="mt-3">completeness</p>
              <div class="h-2 bg-gray-200 rounded">
                <div class="h-full bg-blue-400 w-{{ intval(($teacher->completeness_rating ?? 67) / 100 * 100) }}% rounded"></div>
              </div>

              <p class="mt-3">neatness</p>
              <div class="h-2 bg-gray-200 rounded">
                <div class="h-full bg-teal-400 w-{{ intval(($teacher->neatness_rating ?? 80) / 100 * 100) }}% rounded"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Salary -->
        <div class="bg-white p-6 rounded-xl shadow mt-6 w-1/3">
          <h2 class="font-semibold mb-3">Salary last month</h2>
          <p class="text-xl font-bold">{{ $teacher->salary ?? 'Rp. 500.000,-' }}</p>
          <p class="text-sm">{{ $teacher->salary_note ?? 'A.n Karmillah11 • BCA' }}</p>
        </div>

        {{-- ================= BUTTONS ================= --}}
        <div class="mt-6">
          <button type="submit" class="px-6 py-3 rounded bg-[#87A8B9] text-white">Simpan Perubahan</button>
          <a href="{{ route('admin.dataguru.index') }}" class="ml-2 px-6 py-3 rounded border">Kembali</a>
        </div>
      </form>
    </main>
  </div>

  {{-- SCRIPT PREVIEW FOTO --}}
  <script>
    const photoInput = document.getElementById('photoInput');
    const previewPhoto = document.getElementById('previewPhoto');

    photoInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        previewPhoto.src = URL.createObjectURL(file);
      }
    });
  </script>

</body>
</html>