<!DOCTYPE html>
@php
    $u = auth()->user();

    // Pastikan variabel $subscription aman dipakai
    $hasSubscription = isset($subscription);

    // Total dari database (sudah termasuk admin fee 1.000 jika kamu set begitu di controller)
    $totalFromDb = $hasSubscription && !is_null($subscription->total ?? null)
        ? $subscription->total
        : 140000; // fallback default

    // Admin fee (jika mau kamu samakan dengan logika di controller, tinggal sesuaikan)
    $adminFee = 1000;

    // Nomor order aman
    $orderNumber = $hasSubscription && !is_null($subscription->order_number ?? null)
        ? $subscription->order_number
        : '109283123913';
@endphp
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Page</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #82a1bb;
    }
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-thumb {
      background-color: #7db2aa;
      border-radius: 10px;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
    .card-hover {
      transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1),
                  0 0 30px rgba(187, 227, 201, 0.8),
                  0 0 50px rgba(187, 227, 201, 0.4);
      filter: drop-shadow(0 0 10px rgba(187, 227, 201, 0.6));
    }
    .btn-glow {
      transition: box-shadow 0.3s ease, transform 0.3s ease;
    }
    .btn-glow:hover {
      box-shadow: 0 0 15px rgba(187, 227, 201, 0.8),
                  0 0 30px rgba(187, 227, 201, 0.4);
      transform: scale(1.05);
    }
    .overlay-fade { transition: opacity 0.3s ease; }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50%      { transform: translateY(-10px); }
    }
    .logo-float { animation: float 3s ease-in-out infinite; }
  </style>
</head>
<body class="min-h-screen">

  {{-- NAVBAR --}}
  <header class="w-full bg-white flex justify-between items-center px-6 py-4 shadow-md fixed top-0 z-50">
    <button id="menu-btn" class="text-gray-700 flex items-center gap-2">
      <img src="{{ asset('asset/icon/hamburger 1.png') }}" class="w-6">
      <span class="text-lg font-medium">Menu</span>
    </button>

    <div>
      <img src="{{ asset('asset/icon/logo.png') }}" alt="logo" class="h-10" />
    </div>

    <div class="flex items-center space-x-2">
      <span class="text-gray-700">{{ $u->name ?? 'Profile' }}</span>
      <img src="{{ $u?->avatar_url ?? asset('images/default-avatar.png') }}"
           class="w-9 h-9 rounded-full object-cover">
    </div>
  </header>

  {{-- SIDEBAR --}}
  <div id="sidebar"
       class="fixed top-0 left-0 h-full w-[280px] bg-white shadow-xl 
              -translate-x-full transition-all duration-300 z-[9999] sidebar-glow">

    <div class="w-full h-32 bg-[#7EA7C8] flex items-center px-5 gap-4">
      <img src="{{ $u?->avatar_url ?? asset('images/default-avatar.png') }}"
           class="w-14 h-14 rounded-full object-cover">
      <div>
        <h2 class="text-white font-semibold text-lg">{{ $u->name ?? 'User Name' }}</h2>
        <p class="text-white text-sm">{{ $u->email ?? '@username' }}</p>
      </div>
    </div>

    <div class="px-6 py-4 space-y-4">

      <div>
        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/beranda.png') }}" class="w-6">
          Beranda
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <div>
        <a href="{{ route('kategori') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/category.png') }}" class="w-6">
          Kategori 
          <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <div>
        <a href="{{ route('materi') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/book.png') }}" class="w-6">
          Materi 
          <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <div>
        <a href="{{ route('my.purchase') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/wallet.png') }}" class="w-6">
          My purchase
        </a>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/logout.png') }}" class="w-6">
          Log out
        </button>
        <div class="w-full h-px bg-gray-300 mt-3"></div>
      </form>

    </div>

    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-center">
      <img src="{{ asset('asset/icon/logo.png') }}" class="w-24 opacity-80 mx-auto logo-float">
    </div>
  </div>

  {{-- OVERLAY --}}
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9998] overlay-fade"></div>

  <div class="pt-20 p-6">

    {{-- ===================== PAGE 1: FORM PAYMENT ===================== --}}
    <div id="mainContent">

      <div class="w-full h-[calc(100%-80px)] overflow-hidden flex justify-center">

        <div class="w-[95%] max-w-[1100px] bg-white rounded-3xl shadow-xl px-6 py-5 overflow-hidden">

          <h1 class="text-center text-xl font-semibold">Payment</h1>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">

            {{-- Order Name --}}
            <div>
              <p class="text-sm mb-1">order name</p>
              <input type="text" value="Subscription Package"
                     class="w-full border border-black/20 rounded-xl py-2 px-3 shadow-sm" readonly>
            </div>

            {{-- Order Method --}}
            <div class="relative">
              <p class="text-sm mb-1">order method</p>

              <button id="dropdownButton"
                      type="button"
                      class="w-full border border-black/20 rounded-xl py-2 px-3 shadow-sm flex justify-between items-center">
                <span id="selectedMethod">DANA</span>
                <img src="https://cdn-icons-png.flaticon.com/512/545/545682.png"
                     class="w-5 opacity-70 cursor-pointer">
              </button>

              <div id="dropdownList"
                   class="absolute left-0 right-0 bg-white border border-black/20 rounded-xl mt-1 hidden shadow-lg z-30">
                <div class="p-2 hover:bg-gray-100 cursor-pointer method">DANA</div>
                <div class="p-2 hover:bg-gray-100 cursor-pointer method">OVO</div>
                <div class="p-2 hover:bg-gray-100 cursor-pointer method">GOPAY</div>
                <div class="p-2 hover:bg-gray-100 cursor-pointer method">ShopeePay</div>
              </div>
            </div>

            {{-- Order Number --}}
            <div>
              <p class="text-sm mb-1">order number</p>
              <input type="text"
                     value="{{ $orderNumber }}"
                     class="w-full border border-black/20 rounded-xl py-2 px-3 shadow-sm" readonly>
            </div>

          </div>

          {{-- Detail pembayaran --}}
          <div class="mt-5 border border-black/10 rounded-xl p-4 shadow-sm relative">

            <p class="absolute -top-3 left-1/2 -translate-x-1/2 text-[10px] text-gray-400 bg-white px-2">
              your payment information will be safe with us
            </p>

            <div class="flex justify-between text-sm mb-1">
              <span>subscription package</span>
              <span>3 month</span>
            </div>

            <div class="flex justify-between text-sm mb-1">
              <span>subtotal</span>
              <span>
                Rp {{ number_format(max($totalFromDb - $adminFee, 0), 0, ',', '.') }},-
              </span>
            </div>

            <div class="flex justify-between text-sm mb-1">
              <span>admin fee</span>
              <span>Rp {{ number_format($adminFee, 0, ',', '.') }},-</span>
            </div>

            <hr class="my-2">

            <div class="flex justify-between text-base font-semibold">
              <span>grand total</span>
              <span>Rp {{ number_format($totalFromDb, 0, ',', '.') }},-</span>
            </div>

          </div>

          {{-- PAY SECTION --}}
          <div class="flex mt-5 border border-black/10 rounded-xl overflow-hidden">

            <div class="flex-1 text-center py-3 text-lg font-semibold">
              Rp {{ number_format($totalFromDb, 0, ',', '.') }},-
            </div>

            <button id="goPayBtn"
                    class="w-36 bg-[#A8CECA] text-black font-semibold text-lg py-3">
              pay
            </button>

          </div>

        </div>
      </div>
    </div>

    {{-- ===================== PAGE 2: PAYMENT SUCCESS ===================== --}}
    <div id="paymentPage" class="hidden">

      <div class="w-full h-[calc(100%-80px)] overflow-hidden flex justify-center">

        <div class="w-[95%] max-w-[1100px] bg-white rounded-3xl shadow-xl px-6 py-5 overflow-hidden">

          <div class="flex justify-center mb-4 mt-4">
            <img src="https://cdn-icons-png.flaticon.com/512/845/845646.png"
                 class="w-40 md:w-48">
          </div>

          <div class="text-center text-sm md:text-base leading-relaxed mb-6">
            <p>your payment is successful</p>
            <p>with ordered number <span class="font-medium">{{ $orderNumber }}</span></p>
            <p>you will receive the order confirmation email shortly</p>
          </div>

          <p class="text-center text-lg md:text-xl font-medium mb-6">
            Thank you for subscription, enjoy the study!
          </p>

          <div class="flex justify-center">
            <a href="{{ route('my.purchase') }}"
               class="bg-[#A8CECA] text-black font-semibold text-lg md:text-xl py-3 px-10 rounded-xl shadow text-center">
              continue study
            </a>
          </div>

        </div>
      </div>
    </div>

    {{-- ===================== PAGE 3: PAYMENT FAILED ===================== --}}
    <div id="paymentFailed" class="hidden">

      <div class="w-full h-[calc(100%-80px)] overflow-hidden flex justify-center items-start pt-10">

        <div class="w-[95%] max-w-[1100px] h-full bg-white rounded-3xl shadow-xl px-6 py-5 overflow-hidden text-center flex flex-col justify-start">

          <div class="flex justify-center mb-4 mt-4">
            <img src="https://cdn-icons-png.flaticon.com/512/564/564619.png"
                 class="w-40 md:w-48">
          </div>

          <div class="text-center text-sm md:text-base leading-relaxed mb-6">
            <p>network is busy, sorry for the inconvenience</p>
            <p class="font-medium">please continue later..</p>
          </div>

          <div class="flex justify-center mt-auto mb-6">
            <button onclick="goToPayment()"
                    class="bg-[#A8CECA] text-black font-semibold text-lg md:text-xl py-3 px-10 rounded-xl shadow">
              Try Again
            </button>
          </div>

        </div>
      </div>
    </div>

  </div> {{-- end pt-20 --}}

  <script>
    // SIDEBAR TOGGLER
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const menuBtn = document.getElementById("menu-btn");

    menuBtn.addEventListener("click", () => {
      sidebar.classList.remove("-translate-x-full");
      overlay.classList.remove("hidden");
    });

    overlay.addEventListener("click", () => {
      sidebar.classList.add("-translate-x-full");
      overlay.classList.add("hidden");
    });

    // DROPDOWN METODE
    const btn = document.getElementById("dropdownButton");
    const list = document.getElementById("dropdownList");
    const selected = document.getElementById("selectedMethod");
    const methods = document.querySelectorAll(".method");

    btn.addEventListener("click", () => list.classList.toggle("hidden"));

    methods.forEach(m => {
      m.addEventListener("click", () => {
        selected.textContent = m.textContent;
        list.classList.add("hidden");
      });
    });

    document.addEventListener("click", (e) => {
      if (!btn.contains(e.target)) list.classList.add("hidden");
    });

    // SWITCH PAGES (simulasi payment)
    const mainContent  = document.getElementById("mainContent");
    const successPage  = document.getElementById("paymentPage");
    const failedPage   = document.getElementById("paymentFailed");
    const goPayBtn     = document.getElementById("goPayBtn");

    async function checkPayment() {
      failedPage.classList.add("hidden");
      successPage.classList.add("hidden");

      try {
        const controller = new AbortController();
        setTimeout(() => controller.abort(), 2000);

        const res = await fetch("https://jsonplaceholder.typicode.com/todos/1", {
          signal: controller.signal
        });

        if (!res.ok) throw new Error();

        mainContent.classList.add("hidden");
        failedPage.classList.add("hidden");
        successPage.classList.remove("hidden");

      } catch (err) {
        mainContent.classList.add("hidden");
        successPage.classList.add("hidden");
        failedPage.classList.remove("hidden");
      }
    }

    goPayBtn.addEventListener("click", () => {
      checkPayment();
    });

    function goToPayment() {
      document.getElementById("paymentFailed").classList.add("hidden");
      document.getElementById("paymentPage").classList.add("hidden");
      document.getElementById("mainContent").classList.remove("hidden");
    }
  </script>

</body>
</html>
