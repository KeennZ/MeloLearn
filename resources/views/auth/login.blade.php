<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Melo Learn - Log In</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
    }
  </style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center">

  <div class="relative flex items-center justify-center w-full h-screen overflow-hidden">

    <!-- Background Lingkaran -->
    <div class="absolute inset-0 overflow-hidden">
      <!-- Lingkaran kanan atas besar -->
      <div class="absolute -top-40 left-1/2 transform -translate-x-1/2 w-[420px] h-[420px] bg-[#A4CEC0] rounded-full opacity-90"></div>

      <!-- Lingkaran kanan atas kecil -->
      <div class="absolute -top-24 left-1/2 transform -translate-x-1/2 w-[320px] h-[320px] bg-[#7FA6C6] rounded-full opacity-80"></div>

      <!-- Lingkaran kiri bawah besar -->
      <div class="absolute -bottom-60 -left-40 w-[420px] h-[420px] bg-[#A4CEC0] rounded-full opacity-90"></div>

      <!-- Lingkaran kiri bawah kecil -->
      <div class="absolute -bottom-48 -left-20 w-[320px] h-[320px] bg-[#7FA6C6] rounded-full opacity-80"></div>
    </div>

    <!-- Bagian kanan biru -->
    <div class="absolute right-0 top-0 w-[55%] h-full bg-[#7FA1B5] rounded-l-[50px] z-0"></div>

    <!-- Panah dan Logo di kiri atas -->
    <div class="absolute top-2 left-6 flex items-center space-x-4 z-20">
      <a href="{{ route('user.dashboard') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Kembali" class="w-12 h-12 cursor-pointer">
    </a>
      <div class="flex items-center space-x-2">
        <img src="{{ asset('asset/icon/logo.png') }}" alt="Logo" class="w-12 h-12 object-contain">
      </div>
    </div>

    <!-- Konten utama -->
    <div class="relative flex w-[90%] md:w-[85%] lg:w-[80%] h-[80%] items-center justify-between z-10">

      <!-- Gambar kiri -->
      <div class="flex-1 flex items-center justify-center" style="min-width: 60%;">  <!-- Kontainer tetap sama -->
  <img src="{{ asset('asset/loginpic.png') }}" alt="Workspace" class="w-[1010px] md:w-[1100px] lg:w-[1300px] h-auto" style="transform: translateX(-175px); max-width: none;">  <!-- Ubah -100px ke -150px (atau -200px jika ingin lebih jauh) -->
</div>





      <!-- Form kanan -->
      <div class="w-1/2 flex flex-col justify-center px-10 md:px-16 space-y-6">

        {{-- Error login --}}
        @if ($errors->has('login'))
          <div class="bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm mb-2">
            {{ $errors->first('login') }}
          </div>
        @endif

         {{-- Pesan sukses (muncul ketika selesai register) --}}
@if (session('success'))
  <div id="successMessage"
       class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded text-sm shadow">
      {{ session('success') }}
  </div>
@endif

{{-- Pesan error login --}}
@if ($errors->has('login'))
  <div class="mb-4 bg-red-100 text-red-800 px-4 py-2 rounded text-sm shadow">
      {{ $errors->first('login') }}
  </div>
@endif

{{-- Script untuk fade-out otomatis --}}
<script>
    // Popup hilang setelah 3 detik
    setTimeout(() => {
        const alert = document.getElementById('successMessage');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease"; // efek fade-out
            alert.style.opacity = "0";

            // Hapus elemen setelah fade selesai
            setTimeout(() => alert.remove(), 500);
        }
    }, 3000); // waktu tampil: 3 detik
</script>

        <form class="space-y-6 ml-[-10px]" method="POST" action="{{ route('login.perform') }}">
  @csrf

  {{-- Username (opsional, tidak dipakai di proses auth bawaan) --}}
  <input
    type="text"
    name="username"
    placeholder="Username"
    value="{{ old('username') }}"
    class="w-full bg-[#E1E7EB] rounded-full py-3 px-5 text-gray-700 outline-none shadow"
  >
  <hr class="border-gray-400">

  {{-- Email --}}
  <input
    type="email"
    name="email"
    placeholder="Email"
    value="{{ old('email') }}"
    class="w-full bg-[#E1E7EB] rounded-full py-3 px-5 text-gray-700 outline-none shadow"
    required
  >
  <hr class="border-gray-400">

  <input
    type="password"
    name="password"
    placeholder="Password"
    class="w-full bg-[#E1E7EB] rounded-full py-3 px-5 text-gray-700 outline-none shadow"
    required
  >
  <hr class="border-gray-400">

  <!-- Tombol Log In -->
  <button
    type="submit"
    class="w-full bg-[#B4DEBD] text-white font-bold text-lg py-3 rounded-[15px] shadow-md hover:opacity-90 transition-all mt-4 text-center"
  >
    Log In
  </button>
</form>



          <!-- Teks bawah -->
          <p class="text-gray-600 text-center pt-3">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-poppins">
        Sign Up
    </a>
</p>


        </form>
      </div>
    </div>
  </div>

</body>
</html>
