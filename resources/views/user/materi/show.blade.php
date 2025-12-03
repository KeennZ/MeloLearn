<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Materi: {{ $material->title }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .page { display: none; }
        .page.active { display: block; }
    </style>
</head>

<body class="bg-[#89A9BD] min-h-screen relative">

{{-- BACK BUTTON --}}
<div class="absolute left-6 top-6">
    <a href="{{ route('user.materi.index') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Back" class="w-16 h-16">
    </a>
</div>

{{-- WRAPPER --}}
<div class="w-full flex flex-col items-center mt-10 px-4">

    {{-- PROFIL GURU --}}
    <div class="bg-white w-[360px] rounded-2xl p-4 shadow text-center mb-4">
        <div class="flex items-center mx-auto space-x-3">
            @php $guru = $material->guru; @endphp

<img
  src="{{ $guru->avatar_url }}"
  class="w-14 h-14 rounded-full object-cover border-2 border-white shadow"
  alt="Avatar"
/>

            <div class="text-left">
                <p class="text-lg font-semibold">{{ $material->guru->name }}</p>
                <p class="text-sm text-gray-500">@ {{ $material->guru->username }}</p>
            </div>
        </div>
    </div>

    {{-- JUDUL --}}
    <div class="bg-white w-[360px] rounded-2xl p-3 shadow mb-6">
        <p class="text-center text-gray-800 text-lg font-semibold">
            {{ $material->title }}
        </p>
    </div>

    {{-- PHP PROCESS --}}
    @php
        $slides = is_array($material->slides)
            ? $material->slides
            : (json_decode($material->slides, true) ?? []);

        $questions = is_array($material->questions)
            ? $material->questions
            : (json_decode($material->questions, true) ?? []);

        $totalPages = count($slides) + 1;
    @endphp

    {{-- PAGE CONTAINER --}}
    <div class="w-full max-w-5xl px-4">
        <div class="bg-white rounded-2xl p-10 shadow ring-4 ring-white/10 min-h-[260px] flex flex-col justify-between">

            <div id="pageContainer" class="flex-grow">

                {{-- SLIDES --}}
                @foreach ($slides as $i => $slide)
                    <div class="page {{ $i === 0 ? 'active' : '' }}">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            {{ $slide['title'] ?? 'Slide tanpa judul' }}
                        </h2>

                        <p class="text-gray-700 text-base leading-relaxed whitespace-pre-line">
                            {{ $slide['body'] ?? '' }}
                        </p>
                    </div>
                @endforeach

                {{-- QUESTIONS PAGE --}}
                <div class="page">
                    <h2 class="text-xl font-semibold mb-6 text-gray-800">Pertanyaan</h2>

                    @forelse ($questions as $idx => $q)
                        <div class="mb-6 p-4 border rounded-xl bg-gray-50 question-box" data-correct="{{ $q['correct_index'] }}">
                            <p class="font-medium mb-4">{{ $q['text'] }}</p>

                            @foreach ($q['options'] as $i => $opt)
                                <label class="flex items-center mb-2 cursor-pointer option-item" data-index="{{ $i }}">
                                    <input type="radio" 
                                           name="question_{{ $idx }}" 
                                           class="mr-3 h-4 w-4 option-radio" />

                                    <span class="mr-2 font-semibold">({{ chr(65 + $i) }})</span>
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach

                            <p class="mt-3 font-semibold hidden result-text"></p>
                        </div>
                    @empty
                        <p class="text-gray-500">Tidak ada pertanyaan.</p>
                    @endforelse
                </div>

            </div>

            {{-- NAV BUTTONS --}}
            <div class="flex justify-between mt-8">
                <button id="prevBtn" 
                    class="px-8 py-3 bg-[#c4e8d9] text-gray-700 rounded-full font-semibold">
                    BACK
                </button>

                <button id="nextBtn" 
                    class="px-8 py-3 bg-[#7db2aa] text-white rounded-full font-semibold">
                    NEXT
                </button>
            </div>

        </div>
    </div>

</div>

<script>
let currentPage = 0;
const pages = document.querySelectorAll('.page');
const total = {{ $totalPages }};

// tampilkan halaman
function showPage(i) {
    pages.forEach(p => p.classList.remove('active'));
    pages[i].classList.add('active');
}

// tombol NEXT
document.getElementById('nextBtn').onclick = () => {

    // kalau masih di dalam slide/question
    if (currentPage < total - 1) {
        currentPage++;
        showPage(currentPage);
        return;
    }

    // kalau sudah halaman terakhir → pindah ke HALAMAN HASIL
    window.location.href = "{{ route('user.materi.result', $material->id) }}";
};

// tombol BACK
document.getElementById('prevBtn').onclick = () => {
    if (currentPage > 0) {
        currentPage--;
        showPage(currentPage);
    }
};

showPage(0);


// sistem jawab soal --------------------------------------------------------------------

document.querySelectorAll(".question-box").forEach(box => {

    const correct = parseInt(box.dataset.correct);
    const resultText = box.querySelector(".result-text");

    box.querySelectorAll(".option-item").forEach((opt, i) => {
        opt.addEventListener("click", () => {

            if (box.classList.contains("answered")) return;
            box.classList.add("answered");

            if (i === correct) {
                opt.classList.add("text-green-600", "font-semibold");
                resultText.textContent = "Jawaban benar!";
                resultText.classList.remove("hidden");
                resultText.classList.add("text-green-600");
            } else {
                opt.classList.add("text-red-600", "font-semibold");
                resultText.textContent = "Jawaban salah!";
                resultText.classList.remove("hidden");
                resultText.classList.add("text-red-600");

                const correctOpt = box.querySelector(`.option-item[data-index='${correct}']`);
                correctOpt.classList.add("text-green-600", "font-semibold");
            }

            box.querySelectorAll(".option-radio").forEach(r => r.disabled = true);
        });
    });
});
</script>

</body>
</html>
