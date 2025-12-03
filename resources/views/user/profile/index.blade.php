<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profile & History</title>

  <!-- FONT + TAILWIND -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root{
      --blue:#8aa7b9;
      --mint:#c9e7cf;
      --mint-soft:#d8f1de;
      --muted:#c7d7df;
      --bg:#f3f6f8;
    }
    body{
      font-family:'Poppins',sans-serif;
      background:var(--bg);
    }
    .shadow-soft{box-shadow:0 8px 0 rgba(0,0,0,0.08);}
    .shadow-pill{box-shadow:0 5px 0 rgba(0,0,0,0.08);}
    .circle-progress{
      width:230px;
      height:230px;
      border-radius:9999px;
      display:grid;
      place-items:center;
      background:conic-gradient(#6aaeb0 234deg,#7fa0b5 234deg);
    }
    .circle-inner{
      width:182px;
      height:182px;
      border-radius:9999px;
      background:#a3d0cd;
      display:grid;
      place-items:center;
      font-weight:700;
      font-size:40px;
      color:#fff;
    }
    .timeline-bar{
      height:10px;
      background:#dde4ea;
      border-radius:9999px;
      position:relative;
    }
    .timeline-fill{
      position:absolute;
      inset-y:0;
      left:0;
      width:45%;
      background:#9fd9b5;
      border-radius:9999px;
    }
    .timeline-month{
      width:34px;
      height:34px;
      border-radius:9999px;
      background:#dde4ea; 
      border: none; 
      display:grid;
      place-items:center;
      font-size:15px;
      position: absolute; 
      top: 50%;
      transform: translateY(-50%);
    }
    .timeline-container {
      position: relative;
      width: 100%;
    }
    .timeline-bar-container {
      position: relative;
      margin-bottom: 10px;
    }
    .timeline-labels {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      color: #6b7280;
    }
  </style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="relative rounded-b-[28px] pb-6" style="background:var(--blue)">
  <div class="flex items-center justify-between pt-4 px-6">
    <a href="{{ route('user.dashboard') }}">
        <img src="{{ asset('asset/icon/arrowleft.png') }}" alt="Kembali" class="w-12 h-12 cursor-pointer">
    </a>
  </div>

  <!-- PROFILE PHOTO -->
  <div class="mt-4 flex justify-center">
    <div class="flex flex-col items-center relative">
      <div class="w-40 h-40 rounded-full border-[8px] border-white overflow-hidden shadow-xl relative">
        <img
          id="avatarPreview"
          src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://i.ibb.co/qsVV2zP/cat-laptop.png' }}"
          class="w-full h-full object-cover">

        <button type="button"
                id="avatarEditBtn"
                class="absolute bottom-1 right-1 bg-white/90 rounded-full p-2 shadow-soft border border-gray-200">
          <img src="./asset/icon/pencil.png" class="w-4 h-4">
        </button>
      </div>

      <div class="mt-4 inline-block bg-white rounded-2xl px-10 py-2.5 shadow-soft">
        <h1 id="displayName" class="text-[22px] md:text-[26px] font-medium text-gray-800">
          {{ Auth::user()->name }}
        </h1>
      </div>
    </div>
  </div>

  <!-- SAVE BUTTON -->
  <div class="mt-[-1.5rem] flex items-center justify-between px-10">
    <button type="button"
      class="flex items-center gap-2 bg-white text-gray-900 rounded-2xl px-6 py-2.5 shadow-pill text-[15px]">
      
      <span class="font-medium">edit profilemu</span>
    </button>

    <button id="saveBtn"
      type="button"
      class="flex items-center gap-2 bg-gray-300 text-gray-500 px-6 py-3 rounded-2xl shadow-soft text-[15px] cursor-not-allowed">
      <img src="./asset/icon/icondownload.png" class="w-6 h-6 opacity-70">
      <span class="font-semibold">save</span>
    </button>
  </div>
</header>

<!-- ================= FORM ================= -->
<form 
    id="profileForm"
    action="{{ route('profile.update') }}" 
    method="POST" 
    enctype="multipart/form-data"
    class="max-w-6xl mx-auto px-6 py-4"
>
  @csrf
  @method('PUT')

  <!-- Hidden avatar input -->
  <input type="file" id="avatarInput" name="avatar" class="hidden" accept="image/*">

  <section class="grid md:grid-cols-[1.1fr_0.9fr] gap-8">

    <!-- LEFT SIDE -->
    <div class="relative">
      <div class="rounded-[26px] px-6 pt-10 pb-6 mt-6" style="background:var(--mint)">
        <div class="space-y-4">

          <!-- BIO -->
          <div class="bg-white rounded-2xl px-4 py-4 flex items-start justify-between shadow-soft">
            <p id="bioText" 
               class="text-[14px] md:text-[15px] text-gray-700 leading-6">
              {{ Auth::user()->bio ?? 'Bio Anda belum diisi' }}
            </p>
            <button type="button" class="pencilBtn ml-3 text-lg text-gray-500" data-target="bioText">✎</button>
          </div>

          <!-- USERNAME -->
          <div class="bg-white rounded-2xl px-4 py-3 flex items-center justify-between shadow-soft">
            <input id="usernameInput" name="username"
              class="w-full text-center outline-none text-gray-700 text-[15px]"
              value="{{ Auth::user()->username }}" readonly>
            <button type="button" class="pencilBtn ml-3 text-lg text-gray-500" data-target="usernameInput">✎</button>
          </div>

          <!-- EMAIL -->
          <div class="bg-white rounded-2xl px-4 py-3 flex items-center justify-between shadow-soft">
            <input id="emailInput" name="email"
              class="w-full text-center outline-none text-gray-700 text-[15px]"
              value="{{ Auth::user()->email }}" readonly>
            <button type="button" class="pencilBtn ml-3 text-lg text-gray-500" data-target="emailInput">✎</button>
          </div>

          <!-- PASSWORD BARU -->
<div class="bg-white rounded-2xl px-4 py-3 flex items-center justify-between shadow-soft">
  <div class="flex items-center gap-3 w-full justify-center">
    <button type="button" id="togglePasswordBtn" class="p-1">
      <img id="passwordEyeIcon" src="{{ asset('asset/icon/hide.png') }}" class="w-6 h-6">
    </button>

    <input id="passInput" type="password" name="password"
      class="w-full text-center outline-none text-gray-700 text-[15px]"
      placeholder="ganti password disini" readonly>
  </div>

  <button type="button" class="pencilBtn ml-3 text-lg text-gray-500" data-target="passInput">✎</button>
</div>


        </div>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="flex flex-col items-center justify-center">
      <div class="inline-flex items-center justify-center bg-white px-8 py-2 rounded-full shadow-soft border border-[var(--muted)]">
        <span class="text-[17px] font-medium text-gray-800">Kursus Trigonometri Kelas 11</span>
      </div>

      <button class="mt-5 inline-flex items-center justify-center bg-white px-7 py-1 rounded-full shadow-soft border border-[var(--muted)] text-[14px] font-medium text-gray-700">
        Progres Anda
      </button>

      <div class="mt-6 circle-progress">
        <div class="circle-inner">65%</div>
      </div>
    </div>

  </section>

  <!-- HISTORY -->
  <section class="mt-10">
    <div class="flex items-center gap-2 mb-4">
      <img src="./asset/icon/history.png" class="w-6 h-6">
      <h2 class="text-[22px] font-semibold text-gray-800">History</h2>
    </div>

    <!-- ================= FIXED HISTORY BLOCK ================= -->
    <div class="grid md:grid-cols-3 gap-6">
      @forelse ($history as $item)
      <div class="rounded-[26px] p-6 text-white" style="background:var(--blue)">

          <div class="text-[18px] font-medium">
              {{ $item->category->name ?? 'Tidak ada kategori' }}
          </div>

          <div class="flex items-center mt-4">
              <div class="w-14 h-14 rounded-full border-[3px] border-white overflow-hidden">
                  <img src="{{ $item->guru && $item->guru->avatar 
                              ? asset('storage/' . $item->guru->avatar) 
                              : 'https://i.ibb.co/QfNqVQx/profile1.png' }}"
                       class="w-full h-full object-cover">
              </div>
              <div class="ml-3 leading-tight">
                  <div class="font-medium text-[15px]">{{ $item->guru->name ?? 'Guru' }}</div>
                  <div class="text-[11px] opacity-80">@ {{ $item->guru->username ?? 'guru' }}</div>
              </div>
          </div>

          <div class="mt-5 text-[20px] font-semibold">
              {{ $item->title }}
          </div>

          <div class="mt-4 bg-white text-gray-700 rounded-xl px-4 py-3 text-[13px]">
              Anda sudah mulai kursus ini
              <span class="ml-2 text-green-600 text-[18px]">✔</span>
          </div>

          <div class="mt-5 flex items-center justify-between text-[11px]">
              <span>learning progress</span>
              <span>100%</span>
          </div>

          <div class="mt-2 h-[10px] rounded-full bg-[#d5e7db] overflow-hidden">
              <div class="h-full bg-[#9fd9b5]" style="width:100%"></div>
          </div>

          <div class="mt-6 flex gap-3">
              <a href="{{ route('materi.show', $item->id) }}"
                class="flex-1 bg-[var(--mint)] text-gray-800 rounded-xl py-2.5 text-[13px] font-medium shadow-pill">
                check history
              </a>

              <a href="{{ route('user.materi.result', $item->id) }}"
                class="flex-1 bg-[var(--mint)] text-gray-800 rounded-xl py-2.5 text-[13px] font-medium shadow-pill">
                see sertificate
              </a>
          </div>

      </div>
      @empty
      <p class="text-gray-600">Belum ada riwayat pembelajaran.</p>
      @endforelse
    </div>

  </section>
</form>

<!-- TIMELINE -->
<div class="mt-8 rounded-[26px] p-6" style="background:var(--blue)">
  <div class="text-white text-[20px] font-medium mb-4">learning timeline</div>
  <div class="bg-white rounded-2xl px-6 py-5">
    <div class="timeline-container">
      <div class="timeline-bar-container">
        <div class="timeline-bar">
          <div class="timeline-fill"></div>
          <div class="timeline-month" style="left: 0%;"><img src="./asset/icon/check.png" class="w-4 h-4"></div>
          <div class="timeline-month" style="left: 20%;"><img src="./asset/icon/check.png" class="w-4 h-4"></div>
          <div class="timeline-month" style="left: 40%;"><img src="./asset/icon/check.png" class="w-4 h-4"></div>
          <div class="timeline-month" style="left: 60%;"><img src="./asset/icon/check.png" class="w-4 h-4"></div>
          <div class="timeline-month" style="left: 80%;"><img src="./asset/icon/check.png" class="w-4 h-4"></div>
          <div class="timeline-month" style="left: 100%;"><img src="./asset/icon/check.png" class="w-4 h-4"></div>
        </div>
      </div>
      <div class="timeline-labels">
        <span>Jan</span><span>Mar</span><span>May</span><span>Jul</span>
        <span>Sep</span><span>Dec</span>
      </div>
    </div>
  </div>
</div>

<!-- ================= FULL FIXED JAVASCRIPT ================= -->
<script>
let isDirty = false;

const saveBtn = document.getElementById("saveBtn");
const form = document.getElementById("profileForm");

function activateSaveButton() {
    if (!isDirty) {
        isDirty = true;
        saveBtn.classList.remove("bg-gray-300", "text-gray-500", "cursor-not-allowed");
        saveBtn.classList.add("bg-[var(--mint)]", "text-gray-800", "cursor-pointer");
        const img = saveBtn.querySelector("img");
        if (img) img.classList.remove("opacity-70");
    }
}

document.querySelectorAll(".pencilBtn").forEach(btn => {
    btn.addEventListener("click", () => {

        const id = btn.dataset.target;
        const el = document.getElementById(id);

        if (!el) return;

        if (el.tagName === "INPUT") {
            el.removeAttribute("readonly");
            el.focus();
            el.addEventListener("input", activateSaveButton);

        } else if (el.tagName === "P") {
            const textarea = document.createElement("textarea");
            textarea.value = el.textContent;
            textarea.id = id;
            textarea.name = "bio";
            textarea.className = el.className + " w-full outline-none";
            el.replaceWith(textarea);
            textarea.focus();
            textarea.addEventListener("input", activateSaveButton);
        }
    });
});

["usernameInput", "emailInput", "passInput"].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener("input", activateSaveButton);
});

const avatarEditBtn = document.getElementById("avatarEditBtn");
const avatarInput = document.getElementById("avatarInput");
const avatarPreview = document.getElementById("avatarPreview");

avatarEditBtn.addEventListener("click", () => avatarInput.click());

avatarInput.addEventListener("change", e => {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = evt => avatarPreview.src = evt.target.result;
    reader.readAsDataURL(file);

    activateSaveButton();
});

saveBtn.addEventListener("click", () => {
    form.submit();
});

const togglePasswordBtn = document.getElementById("togglePasswordBtn");
const passInput = document.getElementById("passInput");
const passwordEyeIcon = document.getElementById("passwordEyeIcon");

if (togglePasswordBtn && passInput && passwordEyeIcon) {
    togglePasswordBtn.addEventListener("click", () => {
        if (passInput.type === "password") {
            passInput.type = "text";
            passwordEyeIcon.src = "{{ asset('asset/icon/show.png') }}";
        } else {
            passInput.type = "password";
            passwordEyeIcon.src = "{{ asset('asset/icon/hide.png') }}";
        }
    });
}

</script>

</body>
</html>
