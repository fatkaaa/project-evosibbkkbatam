<!DOCTYPE html>
<html lang="en">

{{-- Pastikan <x-header> memuat Tailwind CSS --}}
<x-header>{{ $title }}</x-header>

<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 font-sans antialiased">

    {{-- Latar Belakang Animasi --}}
    <div class="fixed top-0 left-0 w-full h-full z-0 pointer-events-none overflow-hidden">
        <div
            class="absolute -top-40 -left-40 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
        </div>
        <div
            class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
        </div>
        <div
            class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-15 animate-blob animation-delay-2000">
        </div>
    </div>

    <div id="wrapper" class="relative min-h-screen">
        <div id="content-wrapper" class="flex flex-col min-h-screen">
            <div id="content" class="flex-grow">
                <x-topbar></x-topbar>

                <main class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="flex items-center justify-center min-h-[70vh]">
                        <div class="w-full max-w-2xl mx-auto">
                            {{-- Card Utama --}}
                            <div
                                class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/50 overflow-hidden animate-fade-in-up">
                                <div class="p-8 md:p-12 text-center">
                                    {{-- Icon Success dengan Animasi --}}
                                    <div class="mb-6 flex justify-center">
                                        <div
                                            class="relative w-24 h-24 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center shadow-lg animate-scale-in">
                                            <svg class="w-12 h-12 text-white animate-checkmark" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            {{-- Ripple Effect --}}
                                            <div
                                                class="absolute inset-0 rounded-full bg-green-400 animate-ping opacity-20">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Judul --}}
                                    <h1
                                        class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 animate-fade-in-down">
                                        Selesai!
                                    </h1>

                                    {{-- Pesan --}}
                                    <p
                                        class="text-lg md:text-xl text-gray-600 mb-2 animate-fade-in-up animation-delay-200">
                                        Suara telah berhasil dicatat
                                    </p>
                                    <p class="text-gray-500 mt-2">
                                        Terimakasih, anda telah memvoting <span class="font-semibold text-blue-600">{{ $candidate->name }}</span>
                                        kategori <span class="font-semibold text-blue-600">{{ $category->name }}</span>.
                                    </p>

                                    {{-- Divider --}}
                                    <div
                                        class="w-24 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 mx-auto rounded-full mb-8">
                                    </div>

                                    {{-- Informasi Tambahan --}}
                                    <div
                                        class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 mb-8 border border-blue-100 animate-fade-in-up animation-delay-600">
                                        <div class="flex items-center justify-center gap-3 text-gray-700">
                                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm md:text-base font-medium">
                                                Voting Anda telah tersimpan dengan aman
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Tombol Kembali --}}
                                    <a href="{{ route('voter.selectCategory') }}"
                                        class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 animate-fade-in-up animation-delay-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Kembali ke Kategori
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>

            <footer class="w-full text-center p-4 text-gray-500 text-sm mt-auto">
                E-VOSI BBKK BATAM &copy; {{ date('Y') }}
            </footer>
        </div>
    </div>

    {{-- CSS Animasi --}}
    <style>
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.8s ease-out both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.7s ease-out both;
        }

        .animation-delay-200 {
            animation-delay: 0.2s;
        }

        .animation-delay-400 {
            animation-delay: 0.4s;
        }

        .animation-delay-600 {
            animation-delay: 0.6s;
        }

        .animation-delay-800 {
            animation-delay: 0.8s;
        }

        .animation-delay-1000 {
            animation-delay: 1s;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-scale-in {
            animation: scaleIn 0.6s ease-out 0.3s both;
        }

        @keyframes checkmark {
            0% {
                stroke-dasharray: 0 50;
                stroke-dashoffset: 0;
            }

            50% {
                stroke-dasharray: 50 0;
                stroke-dashoffset: 0;
            }

            100% {
                stroke-dasharray: 50 0;
                stroke-dashoffset: 0;
            }
        }

        .animate-checkmark {
            animation: checkmark 0.8s ease-out 0.6s both;
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
        }
    </style>

    <!-- Bootstrap core JavaScript-->
    <script src={{ asset('template/vendor/jquery/jquery.min.js') }}></script>
    <script src={{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}></script>

</body>

</html>