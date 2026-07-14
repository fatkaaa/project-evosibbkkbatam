<!DOCTYPE html>
<html lang="id">

<x-header>{{ $title }}</x-header>

<head>
    <meta charset="UTF-8">
    <title>E-VOSI BBKK BATAM Portal</title>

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

<body>

    <div class="bg-blob">
        <div class="blob"></div>
        <div class="blob blob2"></div>
    </div>

    <x-topbar></x-topbar>

    <main style="position: relative; z-index: 5; padding: 40px 20px; max-width: 1100px; margin: auto;">

        <header style="text-align: center; margin-bottom: 60px;">
            <h1>E-VOSI BBKK BATAM Portal</h1>
            <p>Masa depan demokrasi ada di tangan Anda. Pilih kategori dan suarakan pilihanmu.</p>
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

        @if ($categories->isEmpty())
            <div style="text-align:center; padding:100px 0; color:#777; animation: fadeUp 0.7s ease;">
                <h3 style="font-size:24px; font-weight:700; color:#444;">Portal Sepi</h3>
                <p>Saat ini belum ada pemilihan yang dibuka. Cek kembali nanti.</p>
            </div>
        @else
            <div class="card-grid">
                @foreach ($categories as $category)
                    <div class="card">
                        <h2 title="{{ $category->name }}">{{ $category->name }}</h2>

                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" stroke="#4e73df"
                                fill="none" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>

                        <div class="candidate-info">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#4e73df"
                                viewBox="0 0 20 20">
                                <path
                                    d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0115 15v3h1zM5 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 015 15v3h-1z" />
                            </svg>
                            <span style="margin-left:8px;">{{ count($category->candidates) }} Kandidat</span>
                        </div>

                        @if($category->status === 'closed')
                            <span class="vote-btn" style="background: #e74a3b; border-color: #e74a3b; cursor: not-allowed; box-shadow: none;">
                                Voting Ditutup
                            </span>
                        @else
                            <a href="{{ route('voter.index', ['id' => $category->id]) }}" class="vote-btn">
                                Mulai Memilih
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer>
        E-VOSI BBKK BATAM Portal © {{ date('Y') }}
    </footer>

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

    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>
