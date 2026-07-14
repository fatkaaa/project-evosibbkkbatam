<!DOCTYPE html>
<html lang="en">

{{-- Pastikan komponen <x-header> memuat koneksi ke Tailwind CSS --}}
<x-header>{{ $title }}</x-header>

<body class="bg-gray-100 font-sans antialiased overflow-x-hidden">

    {{-- Latar Belakang Animasi Disesuaikan untuk Mode Terang --}}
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

                <main class="container mx-auto px-4 sm:px-6 lg:px-8 pb-16">

                    {{-- Header --}}
                    <header class="text-center mb-16 animate-fade-in-down">
                        <h1
                            class="text-5xl md:text-7xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-700 py-2">
                            Voting Umum Portal
                        </h1>
                        <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-600">
                            Halo, <strong>{{ $voterName }}</strong>! Pilih kategori dan suarakan pilihanmu.
                        </p>
                    </header>

                    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f1f3f9;
            font-family: "Nunito", sans-serif;
        }

        /* ANIMATED BACKGROUND */
        .bg-blob {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .blob {
            position: absolute;
            width: 380px;
            height: 380px;
            background: rgba(78, 115, 223, 0.28);
            filter: blur(95px);
            border-radius: 50%;
            animation: blobMove 8s infinite;
        }

        .blob2 {
            background: rgba(54, 79, 199, 0.25);
            animation-delay: -4s;
            right: -160px;
            bottom: -160px;
        }

        @keyframes blobMove {
            0% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(40px, -60px) scale(1.12);
            }

            66% {
                transform: translate(-30px, 30px) scale(0.92);
            }

            100% {
                transform: translate(0, 0) scale(1);
            }
        }

        /* HEADER */
        header h1 {
            font-weight: 800;
            font-size: 56px;
            background: linear-gradient(to right, #4e73df, #2e59d9);
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 10px;
            animation: fadeDown 0.8s ease-out;
        }

        header p {
            color: #777;
            font-size: 18px;
            max-width: 700px;
            margin: auto;
            animation: fadeDown 1s ease-out;
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* GRID */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 50px;
        }

        /* CARD */
        .card {
            position: relative;
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(200, 200, 200, 0.4);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: 0.35s ease;
            animation: fadeUp 0.7s ease both;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 12px 32px rgba(78, 115, 223, 0.25);
            border-color: rgba(78, 115, 223, 0.6);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card h2 {
            font-size: 22px;
            font-weight: 800;
            color: #222;
            margin: 0 0 10px;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: #eef1ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .candidate-info {
            display: flex;
            align-items: center;
            margin-top: 12px;
            padding-top: 14px;
            border-top: 1px solid #ddd;
            font-size: 14px;
            color: #555;
        }

        /* BUTTON — SB ADMIN 2 STYLE */
        .vote-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 12px;
            margin-top: 25px;
            background: #00B3A6;
            color: white;
            font-weight: 700;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid #00B3A6;
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
            transition: 0.22s ease-in-out;
            font-size: 16px;
        }

        .vote-btn:hover {
            background: #D1D700;
            border-color: #D1D700;
            box-shadow: 0 6px 16px rgba(78, 115, 223, 0.4);
            transform: translateY(-2px);
        }

        .vote-btn:active {
            background: #224abe;
            border-color: #1d3fa2;
            transform: translateY(0);
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            margin-top: 60px;
        }
    </style>
</head>

                    {{-- Konten Utama --}}
                    <div id="main-content">
                        @if ($categories->isEmpty())
                            <div class="text-center py-16 animate-fade-in-up">
                                <div class="mx-auto w-24 h-24 text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-xl font-semibold text-gray-800">Portal Sepi</h3>
                                <p class="mt-2 text-gray-500">Saat ini belum ada pemilihan yang dibuka. Cek kembali
                                    nanti.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                                @foreach ($categories as $category)
                                    <div
                                        class="card group relative rounded-2xl overflow-hidden bg-white/70 backdrop-blur-sm border border-gray-200/80 transition-all duration-500 hover:border-blue-500/80 hover:scale-[1.02] shadow-lg hover:shadow-2xl">

                                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                                            style="background: radial-gradient(400px circle at var(--mouse-x) var(--mouse-y), rgba(96, 165, 250, 0.15), transparent 80%);">
                                        </div>

                                        <div class="p-6 relative z-10 flex flex-col h-full">
                                            <div class="flex-grow">
                                                <div class="flex justify-between items-start">
                                                    <h2 class="text-2xl font-bold text-gray-900 break-words leading-snug pr-4"
                                                        title="{{ $category->name }}">{{ $category->name }}
                                                    </h2>
                                                    
                                                    <div
                                                        class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-6 w-6 text-blue-600" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                    </div>
                                                </div>

                                                <div
                                                    class="flex items-center text-sm text-gray-700 mt-4 border-t border-gray-200/80 pt-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 mr-2 text-blue-600" viewBox="0 0 20 20"
                                                        fill="currentColor">
                                                        <path
                                                            d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0115 15v3h1zM5 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 015 15v3h-1z" />
                                                    </svg>
                                                    <span>{{ count($category->candidates) }} Kandidat</span>
                                                </div>
                                            </div>

                                            {{-- ❗ TOMBOL DIUBAH MENJADI CSS BIASA --}}
                                            <div class="mt-4 text-center">
                                                @if($category->status === 'closed')
                                                    <span class="voting-btn" style="background: #ef4444; border: none; cursor: not-allowed; box-shadow: none;">
                                                        Voting Ditutup
                                                    </span>
                                                @else
                                                    <a href="{{ route('public-voter.index', ['id' => $category->id]) }}"
                                                        class="voting-btn">
                                                        Mulai Memilih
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

            <footer class="w-full text-center p-4 text-gray-500 text-sm mt-auto">
                E-VOSI BBKK BATAM Portal &copy; {{ date('Y') }}
            </footer>
        </div>
    </div>

    {{-- Script Interaksi --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.card').forEach((card, index) => {
                card.style.setProperty('--delay', `${index * 120}ms`);
                card.classList.add('animate-fade-in-up');
            });

            document.querySelectorAll('.group').forEach(card => {
                card.addEventListener('mousemove', e => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                });
            });
        });
    </script>

    {{-- CSS Animasi & TOMBOL --}}
    <style>

        /* ------------------------------------------ */
        /*  Tombol Versi CSS Biasa (mirip halaman login) */
        /* ------------------------------------------ */
        .voting-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 12px 20px;
            background: linear-gradient(135deg, #00B3A6);
            color: white;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
            transition: 0.3s ease-in-out;
            text-decoration: none;
        }

        .voting-btn:hover {
            background: linear-gradient(135deg, #D1D700);
            box-shadow: 0 6px 15px rgba(29, 78, 216, 0.45);
            transform: translateY(-2px);
        }

        .voting-btn:active {
            transform: translateY(0);
            box-shadow: 0 3px 8px rgba(29, 78, 216, 0.35);
        }


        /* Animasi lainnya tetap sama */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }

        .animate-blob { animation: blob 8s infinite; }
        .animation-delay-4000 { animation-delay: -4s; }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down {
            animation: fadeInDown 0.8s ease-out both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.7s ease-out both;
            animation-delay: var(--delay, 0ms);
        }

    </style>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>
