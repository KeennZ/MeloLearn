<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <title>Melo Learn – Notifications</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        overflow: hidden;
    }

    /* Header */
    header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10;
        background: white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    /* Sidebar */
    aside {
        position: fixed;
        left: 0;
        top: 64px;
        width: 288px;
        height: calc(100vh - 64px);
        overflow: hidden;
        background: #84a1bc;
        border-radius: 0 24px 24px 0;
    }

    /* Main */
    main {
        margin-left: 288px;
        margin-top: 64px;
        padding: 40px;
        height: calc(100vh - 64px);
        overflow-y: auto;
        overflow-x: hidden;
        width: calc(100vw - 288px); /* BIAR FULL */
    }

    /* Sidebar indicator */
    #indicator {
        position: absolute;
        left: 1px;
        right: 1px;
        height: 50px;
        background-color: white;
        border-radius: 40px;
        transition: transform 0.3s ease;
        z-index: 1;
    }

    nav {
        position: relative;
    }
    nav a {
        position: relative;
        z-index: 2;
        transition: color 0.3s ease;
    }
    nav a.active {
        color: #84a1bc;
    }
    nav a:not(.active) {
        color: white;
    }
</style>
</head>

<body>

<!-- HEADER -->
<header class="flex justify-between items-center px-8 py-1 bg-white shadow-md">
    <div class="flex items-center gap-1">
        <img src="{{ asset('asset/icon/logo.png') }}" class="w-20 h-20 object-contain" />
        <img src="{{ asset('asset/icon/logo2.png') }}" class="w-15 h-15 object-contain" />
    </div>

    <!-- Search -->
    <div class="flex items-center w-1/2 px-2 py-2 rounded-xl bg-[#d9d9d9] shadow-lg">
        <img src="{{ asset('asset/icon/search.png') }}" class="w-4 h-4 mr-3" />
        <input type="text" placeholder="search"
               class="bg-transparent focus:outline-none text-[#999] w-full" />
    </div>

    <!-- Profile -->
    <div class="flex items-center gap-5 cursor-pointer">
        <img src="{{ Auth::user()->avatar_url ?? asset('default-avatar.png') }}"
             class="w-10 h-10 rounded-full" />
        <div>
            <p class="text-black font-light text-sm">{{ Auth::user()->name }}</p>
            <p class="text-[#84a1bc] text-xs">@ {{ Auth::user()->username }}</p>
        </div>
        <img src="https://cdn-icons-png.flaticon.com/512/271/271228.png" class="w-3 h-3" />
    </div>
</header>

<!-- SIDEBAR (FIXED) -->
<aside class="w-72 bg-[#84a1bc] rounded-tr-3xl rounded-br-3xl py-8 px-9 flex flex-col">

    <a href="{{ route('guru.create') }}"
       class="flex items-center gap-2 bg-white px-6 py-2 rounded-full font-light text-[#84a1bc] text-sm mb-6 shadow-md hover:bg-gray-100 transition">
       <img src="{{ asset('asset/icon/plus1.png') }}" class="w-6 h-6" />
       <span>Upload New Materi</span>
    </a>

    <nav class="flex flex-col gap-5 text-black relative">

        <div id="indicator"></div>

        <a href="{{ route('guru.dashboard')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
            <img src="{{ asset('asset/icon/courses.png') }}" class="w-6 h-6" />
            <span>My Courses</span>
        </a>

        <a href="{{ route('guru.materials')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
            <img src="{{ asset('asset/icon/book.png') }}" class="w-6 h-6" />
            <span>Materials</span>
        </a>

        <a href="{{ route('guru.notifications')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
            <img src="{{ asset('asset/icon/bell.png') }}" class="w-6 h-6" />
            <span>Notifications</span>
        </a>

        <a href="{{ route('guru.starred')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
            <img src="{{ asset('asset/icon/star.png') }}" class="w-6 h-6" />
            <span>Starred</span>
        </a>

        <a href="{{ route('guru.trash.index')}}" class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
            <img src="{{ asset('asset/icon/bin.png') }}" class="w-6 h-6" />
            <span>Trash</span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex items-center text-sm gap-4 py-3 px-6 text-lg font-light">
                <img src="{{ asset('asset/icon/logout.png') }}" class="w-6 h-6" />
                <span>Log Out</span>
            </button>
        </form>

    </nav>
</aside>

<!-- MAIN CONTENT (FULL + RAPIH) -->
<main>
    <h2 class="text-2xl font-bold mb-4">NOTIFICATIONS</h2>

    <div class="flex flex-col gap-4">
        @foreach($notif as $n)
        <div class="bg-gray-200 px-4 py-3 rounded-xl shadow flex justify-between">
            <div>
                <p class="font-semibold">{{ $n->type ?? 'Notification' }}</p>
                <p class="text-sm text-gray-700">{{ $n->message }}</p>
            </div>
            <p class="text-sm text-gray-500">
                {{ $n->created_at->diffForHumans() }}
            </p>
        </div>
        @endforeach
    </div>
</main>

<script>
    const indicator = document.getElementById('indicator');
    const links = document.querySelectorAll('nav a');
    const gap = 20;
    const itemHeight = 48;

    function detectActivePage() {
        const url = window.location.href;
        if (url.includes("dashboard")) return 0;
        if (url.includes("materials")) return 1;
        if (url.includes("notifications")) return 2;
        if (url.includes("starred")) return 3;
        if (url.includes("trash")) return 4;
        return 0;
    }

    function setActive(index) {
        links.forEach(l => l.classList.remove("active"));
        links[index].classList.add("active");
        indicator.style.transform = `translateY(${index * (itemHeight + gap)}px)`;
    }

    setActive(detectActivePage());
</script>
</body>
</html>
