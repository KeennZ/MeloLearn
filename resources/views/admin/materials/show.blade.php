<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Materi: {{ $materi->title }}</title>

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
    <a href="{{ route('admin.materials.index') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Back" class="w-16 h-16">
    </a>
</div>

{{-- WRAPPER --}}
<div class="w-full flex flex-col items-center mt-10 px-4">

    {{-- PROFIL GURU --}}
    <div class="bg-white w-[360px] rounded-2xl p-4 shadow text-center mb-4">
        <div class="flex items-center mx-auto space-x-3">
            <img src="{{ $materi->guru->profile_picture ?? asset('asset/icon/default.png') }}" 
                 class="w-14 h-14 rounded-full object-cover">
            <div class="text-left">
                <p class="text-lg font-semibold">{{ $materi->guru->name }}</p>
                <p class="text-sm text-gray-500">@ {{ $materi->guru->username }}</p>
            </div>
        </div>
    </div>

    {{-- JUDUL --}}
    <div class="bg-white w-[360px] rounded-2xl p-3 shadow mb-6">
        <p class="text-center text-gray-800 text-lg font-semibold">
            {{ $materi->title }}
        </p>
    </div>

    @php
        $slides = is_array($materi->slides) ? $materi->slides : json_decode($materi->slides, true) ?? [];
        $questions = is_array($materi->questions) ? $materi->questions : json_decode($materi->questions, true) ?? [];
        $totalPages = count($slides) + 1;  // last page = questions
    @endphp

    {{-- PAGE CONTAINER --}}
    <div class="w-full max-w-5xl px-4">
        <div class="bg-white rounded-2xl p-10 shadow ring-4 ring-white/10 min-h-[260px] flex flex-col justify-between">

            <div id="pageContainer" class="flex-grow">

                {{-- SLIDES --}}
                @foreach ($slides as $i => $slide)
                    <div class="page {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800">
                            {{ $slide['title'] ?? 'Slide tanpa judul' }}
                        </h2>

                        <p class="text-gray-700 text-base leading-relaxed whitespace-pre-line">
                            {{ $slide['body'] ?? '' }}
                        </p>
                    </div>
                @endforeach

                {{-- QUESTIONS PAGE --}}
                <div class="page" data-index="questions">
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
const totalPages = {{ $totalPages }};

function showPage(i) {
    pages.forEach(p => p.classList.remove('active'));
    pages[i].classList.add('active');
}

// NEXT
document.getElementById('nextBtn').onclick = () => {
    if (currentPage < totalPages - 1) {
        currentPage++;
        showPage(currentPage);
    }
};

// PREV
document.getElementById('prevBtn').onclick = () => {
    if (currentPage > 0) {
        currentPage--;
        showPage(currentPage);
    }
};

showPage(0);

document.querySelectorAll(".question-box").forEach(box => {

    const correct = parseInt(box.dataset.correct);
    const resultText = box.querySelector(".result-text");

    box.querySelectorAll(".option-item").forEach((opt, i) => {
        opt.addEventListener("click", () => {

            // Hindari memilih lagi
            if (box.classList.contains("answered")) return;

            box.classList.add("answered");

            // Cek jawaban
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

                // Highlight opsi benar
                const correctOpt = box.querySelector(`.option-item[data-index='${correct}']`);
                correctOpt.classList.add("text-green-600", "font-semibold");
            }

            // Disable semua radio
            box.querySelectorAll(".option-radio").forEach(r => r.disabled = true);
        });
    });
});
</script>

</body>
</html>
