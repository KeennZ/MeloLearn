<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Materi: {{ $material->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .slide {
            display: none;
            /* tambahan: agar ada padding agar rapi */
            padding: 1rem;
        }
        .slide.active {
            display: block;
        }
    </style>
</head>
<body class="bg-[#89A9BD] min-h-screen relative">

<!-- Back Arrow -->
<div class="absolute left-6 top-6">
    <a href="{{ route('guru.materials') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Back Arrow" class="w-20 h-20" />
    </a>
</div>

<!-- Main Content -->
<div class="w-full flex flex-col items-center mt-8 px-4">

    <!-- Pembawa Profil Guru -->
    <div class="bg-white w-[360px] rounded-2xl p-4 shadow text-center mb-4">
        <div class="flex items-center mx-auto space-x-3">
            <img src="https://i.pravatar.cc/150?img=3" class="w-14 h-14 rounded-full" alt="avatar" />
            <div class="text-left">
                <p class="text-lg font-semibold">{{ optional($material->guru)->name ?? 'Pengajar' }}</p>
                <p class="text-sm text-gray-500">{{ optional($material->guru)->username ?? 'username' }}</p>
            </div>
        </div>
    </div>

    <!-- Judul Materi -->
    <div class="bg-white w-[360px] rounded-2xl p-3 flex justify-center shadow mb-6">
        <div class="text-gray-800 px-4 py-1 rounded-xl text-lg">
            {{ $material->title }}
        </div>
    </div>

    @php
        $slides = $material->slides ?? [];
        $totalSlides = count($slides);
    @endphp

    <!-- Kontainer Slide -->
    <div class="w-full max-w-5xl px-4">
        <div class="bg-white rounded-2xl p-10 shadow-[0_6px_24px_rgba(0,0,0,0.12)] ring-4 ring-white/10 min-h-[260px] flex flex-col justify-between">
            
            <div id="slideContainer" class="relative flex-grow">
                @if ($totalSlides === 0)
                    <div class="text-center py-20">
                        <h2 class="text-2xl font-bold text-gray-800">Belum ada slide</h2>
                        <p class="text-gray-600 mt-3">Tambahkan slide melalui fitur edit materi.</p>
                    </div>
                @else
                   @foreach ($slides as $index => $slide)
                    <div id="slide-{{ $index + 1 }}" class="slide hidden">
                        <h3 class="text-2xl font-bold mb-4">{{ $slide['title'] ?? '(Tidak ada judul)' }}</h3>
                        <p class="text-gray-700 whitespace-pre-line">{!! $slide['content'] ?? '(Tidak ada isi)' !!}</p>
                    </div>
@endforeach
                @endif
            </div>

            <!-- Navigasi slide -->
            <div class="mt-8 flex items-center justify-between">
                <button id="back-btn"
                    class="bg-[#B7E2D9] text-white font-semibold rounded-full px-6 py-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    @if($totalSlides <= 1) disabled @endif>
                    BACK
                </button>

                <div class="text-sm text-gray-700">
                    Slide <span id="current-counter">{{ $totalSlides > 0 ? 1 : 0 }}</span> / 
                    <span id="total-counter">{{ $totalSlides }}</span>
                </div>

                <button id="next-btn"
                    class="bg-[#B7E2D9] text-white font-semibold rounded-full px-6 py-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    @if($totalSlides <= 1) disabled @endif>
                    NEXT
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const total = {{ $totalSlides }};
    let current = total > 0 ? 1 : 0;

    const backBtn = document.getElementById('back-btn');
    const nextBtn = document.getElementById('next-btn');
    const currentCounter = document.getElementById('current-counter');

    function showSlide(n) {
        if (n < 1 || n > total) return;
        document.querySelectorAll('.slide').forEach(el => {
            el.classList.remove('active');
            el.classList.add('hidden');
        });
        const el = document.getElementById(`slide-${n}`);
        if (el) {
            el.classList.remove('hidden');
            el.classList.add('active');
        }
        current = n;
        if (currentCounter) currentCounter.textContent = current;
        updateButtons();
    }

    function updateButtons() {
        backBtn.disabled = current <= 1;
        nextBtn.disabled = current >= total;
    }

    nextBtn?.addEventListener('click', () => {
        if (current < total) showSlide(current + 1);
    });

    backBtn?.addEventListener('click', () => {
        if (current > 1) showSlide(current - 1);
    });

    updateButtons();
    if (current > 0) showSlide(current);
})();
</script>

</body>
</html>