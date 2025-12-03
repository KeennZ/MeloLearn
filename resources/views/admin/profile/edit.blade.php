<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Profile</title>

  <!-- FONT + TAILWIND -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* Same as before */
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
  </style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="relative rounded-b-[28px] pb-6" style="background:var(--blue)">
  <div class="flex items-center justify-between pt-4 px-6">
    <a href="{{ route('admin.dashboard') }}">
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
      <span class="font-medium">Edit Profile</span>
    </button>

    <button id="saveBtn"
      type="button"
      class="flex items-center gap-2 bg-gray-300 text-gray-500 px-6 py-3 rounded-2xl shadow-soft text-[15px] cursor-not-allowed">
      <img src="./asset/icon/icondownload.png" class="w-6 h-6 opacity-70">
      <span class="font-semibold">Save</span>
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

          <!-- PASSWORD (opsional, tidak disimpan kalau kosong) -->
          <div class="bg-white rounded-2xl px-4 py-3 flex items-center justify-between shadow-soft">
            <div class="flex items-center gap-3 w-full justify-center">
              <button type="button" id="togglePasswordBtn" class="p-1">
                <img id="passwordEyeIcon" src="{{ asset('asset/icon/hide.png') }}" class="w-6 h-6">
              </button>
              <input id="passInput" type="password" name="password"
                class="w-full text-center outline-none text-gray-700 text-[15px]"
                placeholder="Ganti password disini" readonly>
            </div>
            <button type="button" class="pencilBtn ml-3 text-lg text-gray-500" data-target="passInput">✎</button>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>

</body>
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

/* ============================================================
   PENCIL BUTTON EDIT HANDLING
============================================================ */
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

/* ============================================================
   INPUT FIELD CHANGE DETECTOR
============================================================ */
["usernameInput", "emailInput", "passInput"].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener("input", activateSaveButton);
});

/* ============================================================
   AVATAR UPLOAD + PREVIEW
============================================================ */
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

/* ============================================================
   SAVE BUTTON SUBMIT FORM
============================================================ */
saveBtn.addEventListener("click", () => {
    form.submit();
});

/* ============================================================
   TOGGLE PASSWORD (MATA)
============================================================ */
const togglePasswordBtn = document.getElementById("togglePasswordBtn");
const passInput = document.getElementById("passInput");
const passwordEyeIcon = document.getElementById("passwordEyeIcon");

if (togglePasswordBtn && passInput && passwordEyeIcon) {
    togglePasswordBtn.addEventListener("click", () => {
        if (passInput.type === "password") {
            passInput.type = "text";
            // ganti icon jadi mata terbuka
            passwordEyeIcon.src = "{{ asset('asset/icon/show.png') }}"; // ganti dengan file kamu
        } else {
            passInput.type = "password";
            // kembali ke icon hide
            passwordEyeIcon.src = "{{ asset('asset/icon/hide.png') }}";
        }
    });
}

</script>
</html>
