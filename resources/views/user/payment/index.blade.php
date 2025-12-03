<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #82a1bb;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">

  <div class="bg-white rounded-3xl shadow-2xl max-w-xl w-full p-8">

    <h1 class="text-2xl font-semibold mb-1">Konfirmasi Pembayaran</h1>
    <p class="text-gray-600 text-sm mb-6">
      Pastikan detail paket sudah sesuai sebelum melanjutkan.
    </p>

    {{-- Info user --}}
    <div class="flex items-center gap-4 mb-6">
      <img src="{{ $user?->avatar_url ?? asset('images/default-avatar.png') }}"
           class="w-12 h-12 rounded-full object-cover border">
      <div>
        <p class="font-semibold">{{ $user->name }}</p>
        <p class="text-sm text-gray-500">{{ $user->email }}</p>
      </div>
    </div>

    {{-- Ringkasan paket --}}
    <div class="border border-gray-200 rounded-2xl p-4 mb-4 bg-[#F5FAFF]">
      <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Paket yang dipilih</p>
      <p class="text-lg font-semibold">{{ $selectedPlan['name'] }}</p>
      <p class="text-sm text-gray-600 mb-3">
        {{ $selectedPlan['description'] }}
      </p>

      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-500">Durasi</p>
          <p class="font-medium">{{ $selectedPlan['duration'] }} hari</p>
        </div>
        <div class="text-right">
          <p class="text-xs uppercase tracking-wide text-gray-500">Total</p>
          <p class="text-xl font-semibold">
            Rp {{ number_format($selectedPlan['price'], 0, ',', '.') }},-
          </p>
        </div>
      </div>
    </div>

    {{-- Info metode pembayaran (placeholder) --}}
    <div class="mb-6 text-sm text-gray-600">
      <p class="font-medium mb-1">Metode pembayaran</p>
      <p>
        Di tahap berikutnya, kamu bisa integrasikan halaman ini ke
        payment gateway (Midtrans/Xendit/DANA/GOPAY, dll).
        Saat ini, tombol di bawah akan membuat tagihan di sistem
        dengan status <strong>paid</strong>.
      </p>
    </div>

    {{-- Form: kirim ke PurchaseController@startSubscription --}}
    <form action="{{ route('subscription.start') }}" method="POST" class="space-y-3">
      @csrf
      <input type="hidden" name="plan" value="{{ $planKey }}">

      <button type="submit"
              class="w-full py-3 rounded-full bg-[#7EA7C8] text-white font-semibold hover:opacity-90">
        Konfirmasi & Buat Tagihan
      </button>

      <a href="{{ route('my.purchase') }}"
         class="block w-full text-center py-2 text-sm text-gray-600 hover:underline">
        Batal & kembali ke My Purchase
      </a>
    </form>

  </div>

</body>
</html>
