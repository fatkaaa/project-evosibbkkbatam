<!DOCTYPE html>
<html lang="en">
<x-header>{{ $title }}</x-header>

<body class="bg-gray-100 font-sans antialiased overflow-x-hidden">
    {{-- Latar Belakang Animasi --}}
    <div class="fixed top-0 left-0 w-full h-full z-0 pointer-events-none">
        <div
            class="absolute -top-40 -left-40 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
        </div>
        <div
            class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
        </div>
    </div>

    <div id="wrapper" class="relative min-h-screen">
        <div id="content-wrapper" class="flex flex-col min-h-screen">
            <div id="content" class="flex-grow">
                <x-topbar></x-topbar>

                <main class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    {{-- Header --}}
                    <header class="text-center mb-16 animate-fade-in-down">
                        <h1
                            class="text-5xl md:text-7xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-700 py-2">
                            Voting Umum
                        </h1>
                        <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-600">
                            Masukkan nama Anda untuk melanjutkan proses voting.
                        </p>
                    </header>

                    {{-- Form Input Nama --}}
                    <div class="max-w-md mx-auto animate-fade-in-up">
                        <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-200/80 p-8">
                            @if (session('error'))
                                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6"
                                    role="alert">
                                    <p class="font-bold">Error</p>
                                    <p>{{ session('error') }}</p>
                                </div>
                            @endif

                            <form action="{{ route('public-voter.storeName') }}" method="POST" class="space-y-6">
                                @csrf

                                <div>
                                    <label for="voter_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Anda
                                    </label>
                                    <input type="text" id="voter_name" name="voter_name"
                                        value="{{ old('voter_name') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                        placeholder="Masukkan nama Anda" required autofocus>
                                    @error('voter_name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="voter_email" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Email Anda
                                    </label>
                                    <input type="email" id="voter_email" name="voter_email"
                                        value="{{ old('voter_email') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                        placeholder="Masukkan email aktif Anda" required>
                                    @error('voter_email')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <button type="submit"
                                        class="w-full px-6 py-3 bg-gray-900 text-white font-semibold rounded-lg shadow-lg hover:bg-gray-800 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50">
                                        Lanjutkan
                                    </button>
                                </div>
                            </form>

                            <div class="mt-6 text-center">
                                <p class="text-sm text-gray-500">
                                    Sudah punya akun? <a href="{{ route('login') }}"
                                        class="text-blue-600 hover:text-blue-800 font-semibold">Login di sini</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </main>
            </div>

            <footer class="w-full text-center p-4 text-gray-500 text-sm mt-auto">
                E-VOSI BBKK BATAM Portal &copy; {{ date('Y') }}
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
            animation: blob 8s infinite;
        }

        .animation-delay-4000 {
            animation-delay: -4s;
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
            opacity: 0;
            animation: fadeInUp 0.7s ease-out both;
        }
    </style>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>

