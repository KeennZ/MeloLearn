<!DOCTYPE html>
<html lang="en" class="scroll-smooth scroll-p-4">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Melo Learn - Materials</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        main::-webkit-scrollbar {
            width: 10px;
        }
        main::-webkit-scrollbar-track { background: transparent; }
        main::-webkit-scrollbar-thumb {
            background-color: #a0aec0;
            border-radius: 10px;
            border: 3px solid transparent;
            background-clip: content-box;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp .6s ease-out forwards; }

        .card-hover {
            transition: .3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,.1),
                        0 0 30px rgba(187,227,201,.8),
                        0 0 50px rgba(187,227,201,.4);
        }
        .btn-glow:hover {
            box-shadow: 0 0 15px rgba(187,227,201,.8);
            transform: scale(1.05);
        }
    </style>
</head>

<body class="bg-white font-sans text-gray-900 min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="flex items-center justify-between px-6 py-4 border-b border-gray-200 shrink-0">

        <div class="flex items-center space-x-2">
            <img src="{{ asset('asset/icon/logo.png') }}" class="h-12 w-12 rounded-xl object-cover" />
            <div class="text-black font-bold text-xl leading-tight">
                <div>melo</div><div>learn</div>
            </div>
        </div>

        <div class="flex-grow max-w-md mx-6">
            <input type="text" placeholder="search"
                class="w-full rounded-xl bg-[#F6F0F0] px-4 py-2 text-gray-600 focus:outline-none focus:ring-2 focus:ring-green-200" />
        </div>

        <div class="flex items-center space-x-6">

            <button class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0h6z" />
                </svg>
            </button>

            <div class="flex items-center gap-5 cursor-pointer">
                <a href="{{ route('admin.profile.edit') }}">
                    <img src="{{ Auth::user()->avatar ? asset('storage/'.Auth::user()->avatar) : asset('asset/icon/default.png') }}"
                         class="w-14 h-14 rounded-full object-cover" />
                </a>
                <div>
                    <p class="text-black font-light text-sm">{{ Auth::user()->name }}</p>
                    <p class="text-xs opacity-90 select-text">@ {{ Auth::user()->username }}</p>
                </div>
            </div>

            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </nav>

    <div class="flex flex-1 min-h-0">

        {{-- SIDEBAR --}}
        <aside class="w-60 bg-[#80A1BA] rounded-tr-[5rem] flex flex-col p-6">

            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center justify-between w-full bg-white rounded-full px-5 py-3 mb-6">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('asset/icon/dashboard.png') }}" class="h-6 w-6" />
                    <span class="text-slate-600 font-semibold text-lg">Dashboard</span>
                </div>
                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>

            <a href="{{ route('admin.materials.index') }}"
                class="flex items-center space-x-3 p-3 rounded-xl bg-[#B7C8DB] text-black">
                <img src="{{ asset('asset/icon/courses.png') }}" class="h-6 w-6" />
                <span>Materials</span>
            </a>

            <a href="{{ route('admin.dataguru.index') }}"
                class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
                <img src="{{ asset('asset/icon/teacher.png') }}" class="h-6 w-6" />
                <span>List of teacher</span>
            </a>

            <a href="{{ route('admin.datauser.index') }}"
                class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
                <img src="{{ asset('asset/icon/lesson.png') }}" class="h-6 w-6" />
                <span>List of student</span>
            </a>

            <a href="{{ route('admin.ekslusif.index') }}"
                class="flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-slate-300">
                <img src="{{ asset('asset/icon/folder.png') }}" class="h-6 w-6" />
                <span>Ekslusif student</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-4"
                onsubmit="return confirm('Yakin mau logout?')">
                @csrf
                <button class="flex items-center space-x-3 p-2 rounded-xl text-white hover:bg-slate-300 w-full">
                    <img src="{{ asset('asset/icon/logout.png') }}" class="h-6 w-6" />
                    <span>Log out</span>
                </button>
            </form>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 p-10 overflow-y-auto max-h-screen bg-white">

            <h1 class="mb-8 text-3xl font-semibold text-black">Materials</h1>

            <div class="max-w-5xl mx-auto space-y-4">

                @forelse($materials as $item)
                <article class="bg-white rounded-xl shadow-md flex items-center overflow-hidden p-3 space-x-4 card-hover fade-in-up">

                    {{-- Guru --}}
                    <div class="bg-[#bbe3c9] rounded-xl p-3 flex flex-col items-center space-y-2 w-[150px]">
                        <img src="{{ $item->guru->avatar ? asset('storage/'.$item->guru->avatar) : asset('asset/icon/default.png') }}"
                             class="w-14 h-14 rounded-full border-4 border-white object-cover" />
                        <div class="text-center text-gray-800">
                            <h3 class="text-sm">{{ $item->guru->name }}</h3>
                            <p class="text-xs opacity-70">@ {{ $item->guru->username }}</p>
                        </div>
                    </div>

                    {{-- Detail --}}
                    <div class="flex flex-grow items-center justify-between">
                        <div class="pr-4 max-w-xl">

                            <h4 class="uppercase text-gray-900 font-semibold text-lg tracking-wide mb-1">
                                {{ $item->title }}
                            </h4>

                            <span class="bg-[#7db2aa] text-white rounded-full px-3 py-0.5 text-xs font-medium">
                                {{ $item->category->name ?? 'Tanpa Kategori' }}
                            </span>

                            <p class="text-gray-900 text-xs leading-relaxed mt-2 max-w-xl">
                                {{ Str::limit($item->description ?? 'Tidak ada deskripsi', 150) }}
                            </p>

                        </div>

                        <div class="flex flex-col gap-3 ml-4">

                            {{-- View --}}
                            <a href="{{ route('admin.materials.show', $item->id) }}" 
                            class="bg-[#bbe3c9] text-gray-800 rounded-full py-1.5 px-6 text-sm hover:bg-[#a5d6b0] transition btn-glow">
                            View </a>


                            {{-- Delete --}}
                            <form action="{{ route('admin.materials.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 text-white rounded-full py-1.5 px-6 text-sm hover:bg-red-700">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </div>

                </article>
                @empty

                <p class="text-center text-gray-500 py-10">Belum ada materi tersedia.</p>

                @endforelse

            </div>
        </main>
    </div>
</body>
</html>
