<!DOCTYPE html>
<html lang="en">
<x-header>{{ $title }}</x-header>

<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen flex flex-col">

        {{-- Topbar --}}
        <x-topbar />

        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-12">

            {{-- Tombol Kembali --}}
            <div class="mb-6">
                <a href="{{ route('public-voter.index', $category->id) }}"
                    class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293
                                 3.293a1 1 0 01-1.414 1.414l-4-4a1 1
                                 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Kembali
                </a>
            </div>

            {{-- Kandidat Info --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-10">
                <div class="grid md:grid-cols-2">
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
                    <div class="flex justify-center items-center bg-gray-100 p-6">
                        <img src="{{ $imagePath }}" alt="Foto {{ $candidate->name }}"
                            class="w-72 h-72 object-cover rounded-2xl shadow-md">
                    </div>
                    <div class="p-8 flex flex-col justify-center">
                        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">
                            {{ $candidate->name }}
                        </h1>
                        <p class="text-gray-500 mb-2">Silakan berikan penilaian Anda untuk kandidat ini berdasarkan kriteria
                            yang tersedia.</p>
                        <p class="text-sm text-gray-400">Voter: <strong>{{ $voterName }}</strong></p>
                    </div>
                </div>
            </div>


            {{-- Form Vote --}}
            <form action="{{ route('public-voter.storeVote', [$category->id, $candidate->id]) }}" method="POST"
                class="bg-white rounded-2xl shadow-lg p-8 space-y-8">
                @csrf

                <h2 class="text-2xl font-bold text-gray-800">Poin Penilaian</h2>

                @foreach ($category->criteria as $criterion)
                    <div>
                        <label class="block text-lg font-semibold text-gray-700 mb-4">
                            {{ $criterion->name }}
                        </label>

                        {{-- Skala Penilaian --}}
                        <div class="w-full">
                            {{-- Label atas (Kurang → Sangat Baik) --}}
                            <div
                                class="flex justify-between text-sm md:text-base xl:text-lg  text-black font-bold mb-3">
                                <span>Kurang</span>
                                <span>Sangat Baik</span>
                            </div>

                            {{-- Pilihan angka --}}
                            <div class="grid grid-cols-5 gap-4">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="criteria[{{ $criterion->id }}]"
                                            value="{{ $i }}" class="sr-only peer" required>
                                        <div
                                            class="w-full h-16 flex items-center justify-center rounded-full border border-gray-300
                                            text-white-600 font-semibold text-lg
                                            peer-checked:bg-[#00B3A6] peer-checked:text-white
                                            hover:bg-gray-100 hover:border-[#00B3A6]
                                            peer-checked:hover:bg-[#00B3A6] peer-checked:hover:border-[#00B3A6]
                                            transition duration-200">
                                            {{ $i }}
                                        </div>
                                    </label>
                                @endfor
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Saran dan Masukan --}}
                <div class="mt-8 border-t pt-8">
                    <label for="suggestion" class="block text-lg font-semibold text-gray-700 mb-4">
                        Saran dan Masukan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="suggestion" id="suggestion" rows="4" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#00B3A6] focus:ring focus:ring-[#00B3A6] focus:ring-opacity-50 p-4"
                        placeholder="Tuliskan saran dan masukan Anda untuk kandidat ini..."></textarea>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end pt-6">
                    <button type="submit"
                     style="background:#00B3A6;"
                     class="px-8 py-3 text-white rounded-lg font-semibold hover:bg-[#D1D700] transition">
                     Konfirmasi Pilihan
                    </button>
                </div>
            </form>


        </main>

        <footer class="w-full text-center p-4 text-gray-500 text-sm mt-auto">
            E-VOSI BBKK BATAM Portal &copy; {{ date('Y') }}
        </footer>
    </div>
</body>

</html>

