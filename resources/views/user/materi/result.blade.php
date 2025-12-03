<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Materi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body { 
      font-family: 'Poppins', sans-serif;
     background-image: url('{{ asset("asset/user/sertif.png") }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
  </style>
</head>

<body class="min-h-screen flex flex-col items-center relative overflow-hidden">

  {{-- JUDUL --}}
  <div class="mt-4 w-[80%] md:w-[55%] bg-white rounded-xl shadow-lg text-center py-5 px-4 z-10">
    <h1 class="text-2xl md:text-3xl font-semibold text-gray-800">
      Kursus Selesai!
    </h1>
    <p class="text-sm text-gray-500 mt-1">
      {{ $material->title }}
    </p>
  </div>

  {{-- SUB JUDUL --}}
  <div class="mt-2 w-[80%] md:w-[55%] bg-white rounded-xl shadow-lg text-center py-4 px-4 z-10">
    <p class="text-gray-700">
      Selamat <span class="font-semibold">{{ $user->name }}</span>, <br>
      Anda telah menyelesaikan materi ini.
    </p>

    @if(isset($score))
      <p class="mt-2 text-lg font-semibold text-green-600">
        Nilai Akhir: {{ $score }} / 100
      </p>
    @endif
  </div>

  {{-- SERTIFIKAT --}}
  <div class="mt-3 z-10 flex justify-center">
    <img src="{{ $certificateUrl }}"
     alt="Sertifikat"
     class="mx-auto"
     style="max-width: 600px; width: 80%; height: auto; border-radius: 10px;">
  </div>

  {{-- ICON --}}
  <div class="flex justify-between w-[90%] max-w-[900px] mt-2 z-10">

    {{-- DOWNLOAD --}}
    <a href="{{ $certificateUrl }}" download class="btn btn-success">
    <i class="fa fa-download"></i> Download
</a>

    {{-- SHARE --}}
    <img id="shareIcon"
         src="{{ asset('asset/user/share.png') }}"
         class="w-10 h-10 cursor-pointer"
         alt="Share">
  </div>

  {{-- NEXT BUTTON - balik ke materi list --}}
  <a href="{{ route('user.materi.index') }}"
    class="absolute bottom-6 right-6 bg-[#a4dab0] text-white font-medium text-xl px-8 py-2 rounded-full shadow-md hover:opacity-80 transition">
    next
  </a>

  {{-- SCRIPT --}}
  <script>
    // DOWNLOAD
    document.getElementById('downloadIcon').addEventListener('click', function() {
      const certificateImg = document.getElementById('certificate').src;

      fetch(certificateImg)
        .then(res => res.blob())
        .then(blob => {
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url;
          a.download = 'sertifikat-{{ Str::slug($user->name) }}.jpg';
          a.click();
          URL.revokeObjectURL(url);
        })
        .catch(err => alert('Gagal mengunduh sertifikat!'));
    });

    // SHARE
    document.getElementById('shareIcon').addEventListener('click', function() {
      if (navigator.share) {
        navigator.share({
          title: 'Sertifikat Kursus',
          text: 'Saya telah menyelesaikan kursus "{{ $material->title }}"!',
          url: window.location.href
        }).catch(() => {});
      } else {
        navigator.clipboard.writeText(window.location.href);
        alert('Link disalin ke clipboard!');
      }
    });
  </script>
</body>
</html>
