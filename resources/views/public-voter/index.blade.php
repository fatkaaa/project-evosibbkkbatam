<!DOCTYPE html>
<html lang="en">
<x-header>{{ $title }}</x-header>
<style>
    .vote-btn {
        display: inline-block;
        width: 100%;
        padding: 12px 16px;
        text-align: center;
        font-weight: 600;
        background-color: #00B3A6;
        /* sama seperti gray-900 */
        color: #fff;
        border-radius: 8px;
        transition: background-color 0.3s ease;
        text-decoration: none;
    }

    .vote-btn:hover {
        background-color: #D1D700;
        /* hover sama seperti gray-800 */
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
                            <a href="{{ route('public-voter.selectCategory') }}"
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
                        <p class="mt-2 text-gray-500">Halo, <strong>{{ $voterName }}</strong></p>
                    </header>

                    {{-- Notifikasi --}}
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-8"
                            role="alert">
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
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-7 gap-1" id="candidateGrid">
                                @foreach ($candidates as $candidate)
                                    <div
                                        class="group bg-white rounded-2xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-2xl hover:-translate-y-2">
                                        {{-- Foto Kandidat --}}
                                        @php
                                            // Tentukan path gambar kandidat
                                            if (Str::startsWith($candidate->picture, 'template/img/')) {
                                                // Jika path sudah lengkap dan berasal dari folder public/template/img/
                                                $imagePath = asset($candidate->picture);
                                            } elseif ($candidate->picture === 'User-Pict-Profil.svg.png') {
                                                // Jika nama file default tanpa folder → ambil dari template/img/
                                                $imagePath = asset('template/img/User-Pict-Profil.svg.png');
                                            } else {
                                                // Selain itu, berarti gambar hasil upload di storage/candidate-pictures/
                                                $imagePath = asset('storage/candidate-pictures/' . $candidate->picture);
                                            }
                                        @endphp

                                       <div class="w-full h-[150px] overflow-hidden">
                                            <img src="{{ $imagePath }}"
                                            alt="Foto {{ $candidate->name }}"
                                            class="w-full h-full object-cover">
                                        </div>

                                        <div class="p-6">
                                            {{-- Nomor Urut & Nama --}}
                                            <div class="text-left">
                                                <h3 class="mt-1 text-xs font-bold text-gray-900 leading-tight candidate-name">
                                                    {{ $candidate->name }}
                                                </h3>
                                            </div>

                                            {{-- Tombol Aksi --}}
                                            <div class="mt-6 text-center">
                                                @if(isset($alreadyVoted) && $alreadyVoted)
                                                    <span class="inline-block w-full px-4 py-3 bg-gray-400 text-white font-semibold rounded-lg text-center cursor-not-allowed">
                                                        Sudah Memilih
                                                    </span>
                                                @else
                                                    <a href="{{ route('public-voter.votePage', [$category->id, $candidate->id]) }}"
                                                        class="vote-btn">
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
    const searchBar = document.getElementById("searchBar");
    const candidates = document.querySelectorAll("#candidateGrid .group");

    searchBar.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();

        candidates.forEach(item => {
            const name = item.querySelector(".candidate-name").textContent.toLowerCase();
            item.style.display = name.includes(keyword) ? "block" : "none";
        });
    });
</script>
</body>

</html>