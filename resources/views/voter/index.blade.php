<!DOCTYPE html>
<html lang="en">
<x-header>{{ $title }}</x-header>

<head>
    <style>
        /* Warna tombol sama seperti halaman login EVOSI BBKK */
        .btn-kemenkes {
            background-color: #00B3A6; /* green kemenkes */
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            display: inline-block;
            width: 100%;
            text-align: center;
            transition: 0.3s;
        }

        .btn-kemenkes:hover {
            background-color: #D1D700; /* lime kemenkes */
            color: #00B3A6;
        }

        .candidate-name {
            font-size: 15px;
            line-height: 1.2;
            min-height: 72px;          /* area nama seragam */
            max-height: 72px;          /* cegah terlalu tinggi */
            overflow: hidden;          /* potong jika terlalu panjang */
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 4px;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div id="wrapper" class="relative min-h-screen">
        <div id="content-wrapper" class="flex flex-col min-h-screen">
            <div id="content" class="flex-grow">
                {{-- Topbar --}}
                <x-topbar></x-topbar>

                <main class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">

                    {{-- Header & Tombol Kembali --}}
                    <header class="relative text-center mb-12">
                        <div class="absolute top-0 left-0">
                            <a href="{{ route('voter.selectCategory') }}"
                                class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                Kembali
                            </a>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                            {{ $category->name }}
                        </h1>
                    </header>

                    {{-- Notifikasi --}}
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-8" role="alert">
                            <p class="font-bold">Error</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-8"
                            role="alert">
                            <p class="font-bold">Sukses</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    {{-- Search Bar --}}
                    <div class="mb-6">
                        <input 
                        type="text" 
                        id="searchBar"
                        placeholder="Cari nama kandidat..." 
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring focus:ring-blue-300 focus:outline-none"
                        >
                    </div>

                    {{-- Konten Utama --}}
                    <div id="main-content">
                        @if ($candidates->isEmpty())
                            <div class="text-center py-16">
                                <h3 class="text-xl font-semibold text-gray-800">Belum Ada Kandidat</h3>
                                <p class="mt-2 text-gray-500">Saat ini belum ada kandidat yang terdaftar untuk kategori
                                    ini.</p>
                            </div>
                        @else
                           <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-1">
                                @foreach ($candidates as $candidate)
                                    <div class="group bg-white rounded-2xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-2xl hover:-translate-y-2 flex flex-col">

                                        {{-- Foto Kandidat --}}
                                        @php
                                            if (Str::startsWith($candidate->picture, 'template/img/')) {
                                                $imagePath = asset($candidate->picture);
                                            } elseif ($candidate->picture === 'User-Pict-Profil.svg.png') {
                                                $imagePath = asset('template/img/User-Pict-Profil.svg.png');
                                            } else {
                                                $imagePath = asset('storage/candidate-pictures/' . $candidate->picture);
                                            }
                                        @endphp

                                        <div class="w-full h-[150px] overflow-hidden">
                                            <img src="{{ $imagePath }}"
                                            alt="Foto {{ $candidate->name }}"
                                            class="w-full h-full object-cover">
                                        </div>

                                        <div class="p-6 flex flex-col flex-grow">

                                            <div class="text-center">
                                                <h3 class="mt-1 text-xs font-bold text-gray-900 leading-tight candidate-name">
                                                    {{ $candidate->name }}
                                                </h3>
                                            </div>

                                            {{-- Tombol Aksi --}}
                                            <div class="mt-auto pt-4 text-center">
                                                @if ($userVote)
                                                    <button
                                                        class="w-full px-4 py-3 bg-gray-400 text-white font-semibold rounded-lg cursor-not-allowed"
                                                        disabled>
                                                        Telah Memilih
                                                    </button>
                                                @elseif($category->status === 'closed')
                                                    <span class="inline-block w-full px-4 py-3 bg-red-500 text-white font-semibold rounded-lg text-center cursor-not-allowed">
                                                        Voting Ditutup
                                                    </span>
                                                @else
                                                    <a href="{{ route('voter.votePage', [$category->id, $candidate->id]) }}"
                                                       class="btn-kemenkes">
                                                        Vote Kandidat
                                                    </a>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </main>
            </div>

            {{-- Footer --}}
            <footer class="w-full text-center p-4 text-gray-500 text-sm mt-auto">
                E-VOSI BBKK BATAM Portal &copy; {{ date('Y') }}
            </footer>

        </div>
</div>
<script>
  (function(){
    // Cari container grid kandidat di dalam main-content
    const grid = document.querySelector('#main-content .grid');
    if (!grid) return; // kalau gak ketemu, hentikan

    // Ambil semua kartu kandidat di dalam grid
    const candidateCards = Array.from(grid.querySelectorAll('.group'));

    // Ambil input search
    const searchBar = document.getElementById('searchBar');
    if (!searchBar) return;

    // Fungsi pencarian
    function filterCandidates() {
      const q = searchBar.value.trim().toLowerCase();

      // jika query kosong, tampilkan semua
      if (!q) {
        candidateCards.forEach(card => card.style.display = '');
        return;
      }

      candidateCards.forEach(card => {
        // ambil teks nama dari h3 pertama di dalam card (fall back aman)
        const nameEl = card.querySelector('h3');
        const name = nameEl ? nameEl.textContent.trim().toLowerCase() : '';

        // tampilkan kalau cocok
        card.style.display = name.includes(q) ? '' : 'none';
      });
    }

    // Pakai event 'input' supaya responsif (copy-paste & mobile friendly)
    searchBar.addEventListener('input', filterCandidates);

    // Opsional: Enter tidak submit form (jika ada form) — mencegah reload
    searchBar.addEventListener('keydown', function(e){
      if (e.key === 'Enter') e.preventDefault();
    });
  })();
</script>
</body>

</html>
