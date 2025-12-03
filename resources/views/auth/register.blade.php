<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Melo Learn - Sign Up</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Alatsi -->
  <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Alatsi', sans-serif;
      overflow: hidden;
    }
  </style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center">

  <!-- Wrapper Utama -->
  <div class="relative flex w-full h-screen overflow-hidden">
    
    <!-- Lingkaran kiri -->
    <div class="absolute left-[30px] top-1/2 -translate-y-1/2 w-[450px] h-[440px] bg-[#A7CFC8] rounded-full"></div>

    <!-- Setengah lingkaran kanan -->
    <div class="absolute right-0 top-0 w-[60%] h-full bg-[#7FA1B5] rounded-l-full"></div>

    <!-- Panah & Logo di kiri atas -->
    <div class="absolute top-1 left-4 flex items-center space-x-5 z-20">
      <a href="{{ route('login') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Kembali" class="w-12 h-12 cursor-pointer">
      </a>
      <div class="flex items-center space-x-2">
        <img src="{{ asset('asset/icon/logo.png') }}" alt="Logo" class="w-12 h-12 object-contain">
        <div class="flex items-center space-x-2">
        <img src="{{ asset('asset/icon/logo2.png') }}" alt="Logo" class="w-12 h-12 object-contain">
      </div>
      </div>
    </div>

    <!-- Konten Kiri & Kanan -->
    <div class="relative flex w-full items-center justify-evenly z-10 px-6">

      <!-- Kiri -->
      <div class="flex flex-col items-center justify-center">
        <img 
          src="{{ asset('asset/registerpic.png') }}" 
          alt="Coding" 
          class="relative z-10 w-[400px] lg:w-[500px] transition-all duration-300 left-[-40px] top-[40px]">
      </div>
      <!-- Kanan: FORM REGISTER -->
<div class="flex flex-col justify-center max-w-[320px] w-full px-1 space-y-2">  <!-- Mengurangi max-w dari 380px ke 320px -->

  {{-- Tampilkan error validasi --}}
  @if ($errors->any())
    <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm">
      {{ $errors->first() }}
    </div>
  @endif

  <form class="space-y-3" method="POST" action="{{ route('register.perform') }}">  <!-- Mengurangi space-y dari 5 ke 3 -->
    @csrf

    <input 
      type="text" 
      name="name"
      value="{{ old('name') }}"
      placeholder="Nama" 
      class="w-full bg-[#EDEDED] rounded-full py-2 px-4 outline-none shadow text-gray-700">  <!-- Mengurangi py dari 3 ke 2, px dari 5 ke 4 -->
    <hr class="border-gray-400">

    <input 
      type="text" 
      name="username"
      value="{{ old('username') }}"
      placeholder="Username" 
      class="w-full bg-[#EDEDED] rounded-full py-2 px-4 outline-none shadow text-gray-700">  <!-- Sama seperti di atas -->
    <hr class="border-gray-400">

    <input 
      type="email" 
      name="email"
      value="{{ old('email') }}"
      placeholder="Email" 
      class="w-full bg-[#EDEDED] rounded-full py-2 px-4 outline-none shadow text-gray-700">  <!-- Sama seperti di atas -->
    <hr class="border-gray-400">

    <input 
      type="password" 
      name="password"
      placeholder="Password" 
      class="w-full bg-[#EDEDED] rounded-full py-2 px-4 outline-none shadow text-gray-700">  <!-- Sama seperti di atas -->
    <hr class="border-gray-400">

    <input 
      type="password" 
      name="password_confirmation"
      placeholder="Konfirmasi Password" 
      class="w-full bg-[#EDEDED] rounded-full py-2 px-4 outline-none shadow text-gray-700">  <!-- Sama seperti di atas -->
    <hr class="border-gray-400">

    <input 
      type="text" 
      name="kelas"
      value="{{ old('kelas') }}"
      placeholder="Kelas" 
      class="w-full bg-[#EDEDED] rounded-full py-2 px-4 outline-none shadow text-gray-700">  <!-- Sama seperti di atas -->
    <hr class="border-gray-400">

    <div class="flex items-start space-x-2 text-sm text-gray-700 pt-1">  <!-- Mengurangi pt dari 2 ke 1 -->
      <input type="checkbox" class="w-3 h-3 mt-1 accent-[#B4DEBD]">  <!-- Mengurangi ukuran checkbox dari w-4 h-4 ke w-3 h-3 -->
      <p>Saya setuju untuk mematuhi semua syarat dan ketentuan serta kebijakan privasi.</p>
    </div>

    <div class="pt-2">  <!-- Mengurangi pt dari 4 ke 2 -->
      <button 
        type="submit"
        class="bg-[#B4DEBD] text-white font-bold text-base py-2 px-8   <!-- Mengurangi text dari lg ke base, py dari 3 ke 2, px dari 12 ke 8 -->
               rounded-[15px] shadow-md hover:opacity-90 transition-all w-full">
        Sign Up
      </button>
    </div>

    <p class="text-gray-600 text-center pt-2">  <!-- Mengurangi pt dari 3 ke 2 -->
      Sudah punya akun?
      <a href="{{ route('login') }}" class="text-white font-semibold underline">
        Sign In
      </a>
    </p>
  </form>
</div>

    </div>
  </div>

</body>
</html>
