<!DOCTYPE html>
@php($u = auth()->user())
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Purchase</title>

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
  </style>
</head>

<body class="min-h-screen">

  {{-- SIDEBAR --}}
  <div id="sidebar"
       class="fixed top-0 left-0 h-full w-[280px] bg-white shadow-xl -translate-x-full transition-all duration-300 z-[9999]">

    <div class="w-full h-32 bg-[#7EA7C8] flex items-center px-5 gap-4">
      <a href="{{ route('profile.index') }}">
        <img src="{{ $u?->avatar_url ?? asset('images/default-avatar.png') }}"
             class="w-14 h-14 rounded-full object-cover border-2 border-white shadow">
      </a>
      <div>
        <h2 class="text-white font-semibold text-lg">{{ $u?->name }}</h2>
        <p class="text-white text-sm">@ {{ $u?->username }}</p>
      </div>
    </div>

    <div class="px-6 py-4 space-y-4">
      <div>
        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/beranda.png') }}" class="w-6"> Beranda
        </a>
        <div class="h-px bg-gray-300 mt-3"></div>
      </div>

      <div>
        <a href="{{ route('kategori') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/category.png') }}" class="w-6"> Kategori
          <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
        </a>
        <div class="h-px bg-gray-300 mt-3"></div>
      </div>

      <div>
        <a href="{{ route('materi') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/book.png') }}" class="w-6"> Materi
          <span class="bg-green-200 text-green-700 text-xs px-2 py-0.5 rounded-full">baru</span>
        </a>
        <div class="h-px bg-gray-300 mt-3"></div>
      </div>

      <div>
        <a href="{{ route('my.purchase') }}" class="flex items-center gap-3 text-gray-700 text-lg">
          <img src="{{ asset('asset/icon/wallet.png') }}" class="w-6"> My purchase
        </a>
        <div class="h-px bg-gray-300 mt-3"></div>
      </div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex items-center gap-3 p-2 w-full font-semibold">
          <img src="{{ asset('asset/icon/logout.png') }}" class="w-6 h-6"> Log out
        </button>
      </form>
    </div>
  </div>

  {{-- OVERLAY --}}
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9998] overlay-fade"></div>

  {{-- NAVBAR --}}
  <header class="w-full bg-white flex justify-between items-center px-6 py-4 shadow-md fixed top-0 z-50">
    <button id="menu-btn" class="text-gray-600 font-semibold flex items-center gap-2">
      <span class="text-2xl">☰</span> Menu
    </button>

    <div class="flex items-center gap-4">
      <img src="{{ asset('asset/icon/logo.png') }}" class="h-10">
      <img src="{{ asset('asset/icon/logo2.png') }}" class="h-10">
    </div>

    <div class="profile flex items-center gap-3">
      <h1 class="hidden sm:block">Have a good study, {{ $u->name }}!</h1>
      <a href="{{ route('profile.index') }}">
        <img src="{{ $u?->avatar_url ?? asset('images/default-avatar.png') }}"
             class="w-9 h-9 rounded-full border object-cover">
      </a>
    </div>
  </header>

  {{-- CONTENT --}}
  <div class="pt-24 p-6">

    @if(session('success'))
      <div id="successToast" class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-[99999]">
        {{ session('success') }}
      </div>

      <script>
        setTimeout(() => {
          document.getElementById('successToast')?.remove();
        }, 3000);
      </script>
    @endif

    <div class="bg-white w-full mt-6 rounded-[22px] shadow-md p-6 card-hover">

      <h1 class="text-[28px] font-semibold mb-5">My purchase</h1>

      @if($purchases->isEmpty())
        <div class="flex flex-col items-center text-center py-10 space-y-4">
          <img src="{{ asset('asset/icon/empty.png') }}" class="w-24">
          <h2 class="text-xl font-semibold">Tidak ada riwayat langganan</h2>
          <p class="text-gray-600 max-w-md">
            Kamu belum pernah berlangganan nih.
          </p>

          {{-- Tombol yang kelihatan di UI, cuma buat buka popup --}}
          <button
            type="button"
            id="openSubscriptionPopup"
            class="mt-4 px-6 py-3 rounded-full bg-[#7EA7C8] text-white font-semibold btn-glow">
            ayo mulai berlangganan
          </button>
        </div>
      @else

        <div class="border border-gray-300 rounded-[20px] p-4 overflow-x-auto">
          <table class="w-full text-left text-[16px]">
            <thead>
              <tr class="border-b border-gray-300">
                <th class="pb-2">Date</th>
                <th class="pb-2">Order number</th>
                <th class="pb-2">Total</th>
                <th class="pb-2">Payment method</th>
                <th class="pb-2">Status</th>
              </tr>
            </thead>

            <tbody class="text-[#333]">
              @foreach ($purchases as $purchase)
                @php($status = $purchase->status)

                <tr class="border-b border-gray-200">
                  <td class="py-4">{{ $purchase->created_at->format('d/m/Y') }}</td>
                  <td>{{ $purchase->order_number }}</td>
                  <td>Rp {{ number_format($purchase->total, 0, ',', '.') }},-</td>
                  <td>{{ strtoupper($purchase->payment_method ?? '-') }}</td>
                  <td>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                      @if($status === 'success') bg-green-100 text-green-700
                      @elseif($status === 'pending') bg-yellow-100 text-yellow-700
                      @elseif($status === 'failed') bg-red-100 text-red-700
                      @else bg-gray-100 text-gray-700 @endif">
                      {{ ucfirst($status) }}
                    </span>
                  </td>
                </tr>

              @endforeach
            </tbody>
          </table>
        </div>

        <div class="mt-6 text-center">
          <button type="button" id="openSubscriptionPopup" class="mt-4 px-6 py-3 rounded-full bg-[#7EA7C8] text-white font-semibold btn-glow">Perpanjang Langganan</button>
        </div>

      @endif

    </div>

  </div>

  {{-- POPUP LANGGANAN --}}
  <div id="subscriptionPopup"
       class="fixed inset-0 bg-black/40 flex items-center justify-center hidden z-[9999] px-5 pt-20">

    <div class="w-[90%] max-w-[820px] bg-white rounded-3xl shadow-2xl overflow-hidden relative">

      {{-- Tombol kembali / close --}}
      <button type="button"
              onclick="closeSubscriptionPopup()"
              class="absolute top-4 left-4">
        <img src="{{ asset('asset/icon/arrowleft.png') }}"
             alt="Back"
             class="w-10 h-10 cursor-pointer">
      </button>

      {{-- TOP ARC --}}
      <div class="w-full h-[170px] bg-[#7DB6B5] rounded-b-[130px] -mt-6"></div>

      <div class="relative -mt-24 pb-8 flex justify-center gap-8 px-4 flex-wrap">

        {{-- CARD: MONTH --}}
        <div class="bg-white rounded-[40px] shadow-md p-6 relative h-[370px] pt-5 w-[290px]">

          <p class="text-[26px] font-semibold text-center leading-tight mb-6">
            subscribe for<br>month
          </p>

          <div class="absolute left-0 right-0 bottom-0 w-full h-[260px]
                      bg-[#7DB6B5] rounded-t-[200px] p-4 pt-20">

            <div class="flex items-center justify-between mb-3">
              <p class="text-black text-[15px]">Rp. 50.000,- / 1 month</p>
              <a href="{{ route('payment.index', ['plan' => '1-month']) }}"
                 class="bg-[#C8E7C8] px-4 py-1 rounded-full text-black text-[13px] font-medium inline-block text-center">
                buy
              </a>
            </div>

            <div class="flex items-center justify-between mb-3">
              <p class="text-black text-[15px]">Rp. 139.000,- / 3 month</p>
              <a href="{{ route('payment.index', ['plan' => '3-month']) }}"
                 class="bg-[#C8E7C8] px-4 py-1 rounded-full text-black text-[13px] font-medium inline-block text-center">
                buy
              </a>
            </div>

            <div class="flex items-center justify-between">
              <p class="text-black text-[15px]">Rp. 247.000,- / 5 month</p>
              <a href="{{ route('payment.index', ['plan' => '5-month']) }}"
                 class="bg-[#C8E7C8] px-4 py-1 rounded-full text-black text-[13px] font-medium inline-block text-center">
                buy
              </a>
            </div>

          </div>
        </div>

        {{-- CARD: YEAR --}}
        <div class="bg-white rounded-[40px] shadow-md p-6 relative h-[370px] pt-5 w-[290px]">

          <p class="text-[26px] font-semibold text-center leading-tight mb-6">
            subscribe for<br>year
          </p>

          <div class="absolute left-0 right-0 bottom-0 w-full h-[260px]
                      bg-[#7DB6B5] rounded-t-[200px] p-4 pt-16 text-center">

            <p class="text-black text-[13px] leading-tight">
              Get bigger discounts with an annual subscription<br>
              Learn more than one category a day<br>
              Access the material at your own pace
            </p>

            <p class="text-[22px] font-semibold mt-3">Rp. 512.000,- / year</p>
            <p class="line-through text-[11px] text-gray-700 -mt-1">Rp. 600.000,- / year</p>

            <a href="{{ route('payment.index', ['plan' => '1-year']) }}"
               class="bg-[#C8E7C8] px-7 py-1 rounded-full text-black font-semibold mt-3 text-[14px] inline-block text-center">
              buy
            </a>

          </div>
        </div>

      </div>
    </div>
  </div>

  <script>
    // SIDEBAR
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

    // POPUP LANGGANAN
    const subscriptionPopup   = document.getElementById('subscriptionPopup');
    const openSubscriptionBtn = document.getElementById('openSubscriptionPopup');

    // buka popup dari tombol "ayo mulai berlangganan"
    openSubscriptionBtn?.addEventListener('click', () => {
      subscriptionPopup.classList.remove('hidden');
    });

    // fungsi untuk menutup popup
    function closeSubscriptionPopup() {
      subscriptionPopup.classList.add('hidden');
    }

    // tutup popup kalau klik area gelap
    subscriptionPopup?.addEventListener('click', (e) => {
      if (e.target === subscriptionPopup) {
        closeSubscriptionPopup();
      }
    });

    // expose ke global supaya bisa dipanggil dari onclick di HTML
    window.closeSubscriptionPopup = closeSubscriptionPopup;
  </script>

</body>
</html> 