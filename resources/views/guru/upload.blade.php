{{-- resources/views/guru/upload.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Materi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Poppins', sans-serif; }
    header{position:fixed; top:0; left:0; right:0; z-index:10;}
    aside{position:fixed; top:0; left:0; width:18rem; height:100vh; z-index:5;}
    main{margin-left:18rem; margin-top:80px; height:calc(100vh - 80px); overflow-y:auto;}
    .card { background:#fff; border-radius:1rem; box-shadow:0 2px 10px rgba(0,0,0,.06); padding:1.25rem; }
    .chip { padding:.25rem .6rem; border-radius:999px; font-size:.75rem; background:#f3f4f6; display:inline-block; }
  </style>
</head>
<body class="bg-slate-50">

  {{-- HEADER --}}
  <header class="flex justify-between items-center px-8 py-4 bg-white shadow">
    <div class="flex items-center gap-2">
      <img src="{{ asset('asset/icon/logo.png') }}" class="w-14 h-14 object-contain" alt="logo">
      <div class="text-[#84a1bc] font-semibold">Melo Learn</div>
    </div>
    <div class="flex items-center w-1/2 px-2 py-2 rounded-xl bg-[#d9d9d9]">
      <img src="{{ asset('asset/icon/search.png') }}" class="w-4 h-4 mr-3" alt="search">
      <input type="text" placeholder="search" class="bg-transparent focus:outline-none text-[#666] w-full" />
    </div>
    <div class="flex items-center gap-3">
      <img src="{{ asset('asset/icon/bell 2.png') }}" class="w-6 h-6" alt="notif">
      <img src="{{ asset('avatar.png') }}" class="w-10 h-10 rounded-full" alt="avatar">
      <div>
        <p class="text-sm">{{ auth()->user()->name ?? 'User' }}</p>
        <p class="text-xs text-[#84a1bc]">{{ '@'.\Illuminate\Support\Str::slug(auth()->user()->name ?? 'user','_') }}</p>
      </div>
    </div>
  </header>

  <div class="flex">
    {{-- SIDEBAR --}}
    <aside class="w-72 bg-[#84a1bc] text-white rounded-tr-3xl rounded-br-3xl py-8 px-6">
      <a href="{{ route('guru.create') }}"
         class="flex items-center gap-2 bg-white text-[#84a1bc] px-6 py-2 rounded-full text-sm mb-6 shadow hover:bg-gray-100">
        <img src="{{ asset('asset/icon/plus1.png') }}" class="w-5 h-5" alt="+">
        <span>Buat Materi Baru</span>
      </a>

      <nav class="flex flex-col gap-3">
        <a class="py-2 px-4 rounded-lg bg-white text-[#84a1bc]" href="{{ route('guru.materials') }}">Materials</a>
        <a class="py-2 px-4 rounded-lg hover:bg-white/20" href="{{ route('guru.dashboard') }}">My Courses</a>
        <a class="py-2 px-4 rounded-lg hover:bg-white/20" href="{{ route('guru.starred') }}">Starred</a>
        <a class="py-2 px-4 rounded-lg hover:bg-white/20" href="{{ route('guru.trash.index') }}">Trash</a>
      </nav>
    </aside>

    {{-- MAIN --}}
    <main class="flex-1 p-8">
      {{-- flash & errors --}}
      @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
          <strong>Ada error:</strong>
          <ul class="list-disc pl-5">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

@php
    $catCount = isset($category) ? (is_array($category) ? count($category) : $category->count()) : 0;
    $defaultId = $catCount > 0
        ? (is_array($category) ? array_key_first($category) : $category->keys()->first())
        : null;
    if (old('category_id')) { $defaultId = old('category_id'); }
@endphp

      @if($catCount === 0)
        <div class="mb-6 p-4 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-800">
          Akun guru ini belum memiliki <strong>kategori keahlian</strong>. Hubungi admin untuk menambahkan keahlian terlebih dahulu.
        </div>
      @endif

      {{-- FORM --}}
      <form id="materiForm" class="space-y-6" method="POST" action="{{ route('guru.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Bagian A --}}
        <div class="card">
          <h2 class="text-lg font-semibold text-[#84a1bc] mb-4">Informasi Dasar</h2>
          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <label class="text-sm text-slate-600">Judul Materi</label>
              <input name="title" value="{{ old('title') }}" required
                     class="w-full border rounded-xl px-3 py-2" placeholder="mis. Limit & Turunan Dasar" />
            </div>

            {{-- KATEGORI --}}
            <div>
              <label class="text-sm text-slate-600">Kategori (Keahlian)</label>
              @if($catCount === 0)
                <select class="w-full border rounded-xl px-3 py-2 bg-gray-100" disabled>
                  <option>(Belum ada keahlian)</option>
                </select>
              @endif

              @if($catCount === 1)
                @php
                  $onlyId = is_array($category) ? array_key_first($category) : $category->keys()->first();
                  $onlyName = is_array($category) ? $category[$onlyId] : $category->get($onlyId);
                @endphp
                <div class="w-full border rounded-xl px-3 py-2 bg-gray-50 flex items-center justify-between">
                  <span>{{ $onlyName }}</span>
                  <span class="chip text-[#84a1bc] bg-[#e9f1f7]">Terkunci</span>
                </div>
                <input type="hidden" name="category_id" value="{{ $onlyId }}">
              @endif

              @if($catCount > 1)
                <select
                  name="category_id"
                  id="category_id"
                  class="w-full border rounded-xl px-3 py-2 bg-white"
                  required>
                  @foreach($category as $id => $name)
                    <option value="{{ $id }}" {{ (string)$defaultId===(string)$id?'selected':'' }}>{{ $name }}</option>
                  @endforeach
                </select>
                <div class="flex items-center gap-2 flex-wrap mt-3" id="chipContainer">
                  @foreach($category as $id => $name)
                    <button type="button"
                            data-id="{{ $id }}"
                            class="chipBtn px-3 py-1 rounded-full text-xs border
                                   {{ (string)$defaultId===(string)$id ? 'bg-[#84a1bc] text-white border-[#84a1bc]' : 'bg-gray-100 text-slate-600 border-gray-200' }}">
                      {{ $name }}
                    </button>
                  @endforeach
                </div>
              @endif
            </div>

            {{-- STATUS (FIXED) --}}
            <div>
              <label class="text-sm text-slate-600">Status</label>
              <select name="status" class="w-full border rounded-xl px-3 py-2 bg-white">
                <option value="published" @selected(old('status')==='published')>Publish</option>
                <option value="draft" @selected(old('status')==='draft')>Draft</option>
              </select>
            </div>
          </div>
        </div>

        {{-- Bagian B: Slides --}}
        <div class="card">
          <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold text-[#84a1bc]">Slide Materi</h2>
            <button type="button" id="addSlideBtn" class="px-3 py-2 rounded-lg bg-[#84a1bc] text-white text-sm">+ Tambah Slide</button>
          </div>

          <p class="text-xs text-slate-500 mb-4">Susun materi per slide.</p>

          <div id="slidesWrapper" class="space-y-4">
            <div class="slide card border border-slate-200">
              <div class="flex items-center justify-between">
                <div class="chip">Slide #1</div>
                <button type="button" class="removeSlide text-red-500 text-sm">Hapus</button>
              </div>
              <div class="mt-3 space-y-3">
                <input class="slide-title w-full border rounded-xl px-3 py-2" placeholder="Judul slide (opsional)">
                <textarea class="slide-body w-full border rounded-xl px-3 py-2 h-28" placeholder="Isi materi…"></textarea>
              </div>
            </div>
          </div>
        </div>

        {{-- Bagian C: Soal --}}
        <div class="card">
          <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold text-[#84a1bc]">Latihan Soal</h2>
            <button type="button" id="addQuestionBtn" class="px-3 py-2 rounded-lg bg-[#84a1bc] text-white text-sm">+ Tambah Soal</button>
          </div>

          <p class="text-xs text-slate-500 mb-4">Buat soal pilihan ganda.</p>

          <div id="questionsWrapper" class="space-y-4">
            <div class="question card border border-slate-200">
              <div class="flex items-center justify-between">
                <div class="chip">Soal #1</div>
                <button type="button" class="removeQuestion text-red-500 text-sm">Hapus</button>
              </div>

              <div class="mt-3 space-y-3">
                <textarea class="q-text w-full border rounded-xl px-3 py-2 h-20" placeholder="Tulis pertanyaan…"></textarea>
                <div class="opts space-y-2">
                  <div class="flex items-center gap-2">
                    <input type="radio" name="q0_correct" class="q-correct" value="0">
                    <input class="q-opt w-full border rounded-xl px-3 py-2" placeholder="Opsi A">
                  </div>
                  <div class="flex items-center gap-2">
                    <input type="radio" name="q0_correct" class="q-correct" value="1">
                    <input class="q-opt w-full border rounded-xl px-3 py-2" placeholder="Opsi B">
                  </div>
                </div>
                <button type="button" class="addOption px-3 py-1 rounded-lg bg-slate-100 text-sm">+ Tambah Opsi</button>
              </div>
            </div>
          </div>
        </div>

        <textarea name="content" id="contentJson" class="hidden">{{ old('content') }}</textarea>

        <div class="flex items-center justify-end gap-3">
          <a href="{{ route('guru.materials') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-slate-700">Batal</a>
          <button id="submitBtn" type="submit" class="px-5 py-2 rounded-lg bg-[#84a1bc] text-white">Simpan Materi</button>
        </div>
      </form>
    </main>
  </div>

  <script>
    const catCount = {{ (int) $catCount }};
    const submitBtn = document.getElementById('submitBtn');
    if (catCount === 0) {
      submitBtn.disabled = true;
      submitBtn.classList.add('opacity-60','cursor-not-allowed');
    }

    const selectCat = document.getElementById('category_id');
    const chips = document.querySelectorAll('.chipBtn');
    function activateChip(id){
      chips.forEach(btn=>{
        const isActive = btn.getAttribute('data-id') == id;
        btn.classList.toggle('bg-[#84a1bc]', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('border-[#84a1bc]', isActive);
        btn.classList.toggle('bg-gray-100', !isActive);
        btn.classList.toggle('text-slate-600', !isActive);
        btn.classList.toggle('border-gray-200', !isActive);
      });
    }
    if (selectCat) {
      activateChip(selectCat.value);
      selectCat.addEventListener('change', e => activateChip(e.target.value));
      chips.forEach(btn=>{
        btn.addEventListener('click', ()=>{
          const id = btn.getAttribute('data-id');
          selectCat.value = id;
          activateChip(id);
        });
      });
    }

    const slidesWrapper = document.getElementById('slidesWrapper');
    const addSlideBtn = document.getElementById('addSlideBtn');
    function renumberSlides() {
      slidesWrapper.querySelectorAll('.slide').forEach((s,i)=>{
        s.querySelector('.chip').textContent = `Slide #${i+1}`;
      });
    }
    addSlideBtn.addEventListener('click', () => {
      const node = document.createElement('div');
      node.className = 'slide card border border-slate-200';
      node.innerHTML = `
        <div class="flex items-center justify-between">
          <div class="chip">Slide</div>
          <button type="button" class="removeSlide text-red-500 text-sm">Hapus</button>
        </div>
        <div class="mt-3 space-y-3">
          <input class="slide-title w-full border rounded-xl px-3 py-2" placeholder="Judul slide (opsional)">
          <textarea class="slide-body w-full border rounded-xl px-3 py-2 h-28" placeholder="Isi materi…"></textarea>
        </div>`;
      slidesWrapper.appendChild(node);
      renumberSlides();
    });
    slidesWrapper.addEventListener('click', (e)=>{
      if (e.target.classList.contains('removeSlide')) {
        e.target.closest('.slide').remove();
        renumberSlides();
      }
    });

    const questionsWrapper = document.getElementById('questionsWrapper');
    const addQuestionBtn = document.getElementById('addQuestionBtn');
    function renumberQuestions() {
      questionsWrapper.querySelectorAll('.question').forEach((q,i)=>{
        q.querySelector('.chip').textContent = `Soal #${i+1}`;
        q.querySelectorAll('.q-correct').forEach(r => r.name = `q${i}_correct`);
      });
    }
    addQuestionBtn.addEventListener('click', ()=>{
      const idx = questionsWrapper.querySelectorAll('.question').length;
      const node = document.createElement('div');
      node.className = 'question card border border-slate-200';
      node.innerHTML = `
        <div class="flex items-center justify-between">
          <div class="chip">Soal</div>
          <button type="button" class="removeQuestion text-red-500 text-sm">Hapus</button>
        </div>
        <div class="mt-3 space-y-3">
          <textarea class="q-text w-full border rounded-xl px-3 py-2 h-20" placeholder="Tulis pertanyaan…"></textarea>
          <div class="opts space-y-2">
            <div class="flex items-center gap-2">
              <input type="radio" name="q${idx}_correct" class="q-correct" value="0">
              <input class="q-opt w-full border rounded-xl px-3 py-2" placeholder="Opsi A">
            </div>
            <div class="flex items-center gap-2">
              <input type="radio" name="q${idx}_correct" class="q-correct" value="1">
              <input class="q-opt w-full border rounded-xl px-3 py-2" placeholder="Opsi B">
            </div>
          </div>
          <button type="button" class="addOption px-3 py-1 rounded-lg bg-slate-100 text-sm">+ Tambah Opsi</button>
        </div>`;
      questionsWrapper.appendChild(node);
      renumberQuestions();
    });
    questionsWrapper.addEventListener('click',(e)=>{
      if (e.target.classList.contains('removeQuestion')) {
        e.target.closest('.question').remove();
        renumberQuestions();
      }
      if (e.target.classList.contains('addOption')) {
        const qEl = e.target.closest('.question');
        const group = qEl.querySelector('.q-correct').name;
        const optsEl = qEl.querySelector('.opts');
        const next = optsEl.querySelectorAll('.q-opt').length;
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2 mt-1';
        row.innerHTML = `
          <input type="radio" name="${group}" class="q-correct" value="${next}">
          <input class="q-opt w-full border rounded-xl px-3 py-2" placeholder="Opsi ${String.fromCharCode(65+next)}">`;
        optsEl.appendChild(row);
      }
    });

    const form = document.getElementById('materiForm');
    const contentJson = document.getElementById('contentJson');
    form.addEventListener('submit', ()=>{
      const slides = [...document.querySelectorAll('.slide')].map(s=>({
        title: s.querySelector('.slide-title')?.value?.trim() || null,
        body:  s.querySelector('.slide-body')?.value?.trim()  || ''
      })).filter(s => s.title || s.body);

      const questions = [...document.querySelectorAll('.question')].map((q)=>{
        const text = q.querySelector('.q-text')?.value?.trim() || '';
        const opts = [...q.querySelectorAll('.q-opt')].map(o => (o.value||'').trim()).filter(v=>v!=='');
        const checked = q.querySelector('.q-correct:checked');
        const correct_index = checked ? parseInt(checked.value,10) : null;
        return { text, options: opts, correct_index };
      }).filter(q => q.text && q.options.length >= 2 && q.correct_index !== null);

      const payload = { type:'rich_material_v1', slides, quiz:{ questions } };
      contentJson.value = JSON.stringify(payload);
    });
  </script>
</body>
</html>
