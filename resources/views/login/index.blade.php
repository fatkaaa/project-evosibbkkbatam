<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            /* Warna resmi Kemenkes */
            --green-kemenkes: #00B3A6;
            /* teal */
            --lime-kemenkes: #D1D700;
            /* lime */
            --cyan-kemenkes: #00B9E4;
            /* biru muda */
            --gray-kemenkes: #A6A6A6;
            /* abu netral */
        }

        body {
            background: linear-gradient(135deg, var(--cyan-kemenkes) 0%, var(--green-kemenkes) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .voting-container {
            max-width: 1000px;
            width: 100%;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background-color: var(--green-kemenkes);
            color: white;
            text-align: center;
            padding: 25px;
            border-bottom: 4px solid var(--lime-kemenkes);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            background-color: var(--lime-kemenkes);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 5px 10px rgba(209, 215, 0, 0.3);
        }

        .left-pane {
            background-color: #f8f9fa;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .right-pane {
            padding: 40px;
            background-color: white;
        }

        img.logo {
            width: 280px;
            height: auto;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15));
        }

        .features {
            text-align: center;
        }

        .features h4 {
            color: var(--green-kemenkes);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .features p {
            color: var(--gray-kemenkes);
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            text-align: left;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background-color: rgba(0, 185, 228, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cyan-kemenkes);
            margin-right: 15px;
            font-size: 16px;
        }

        .form-control {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 12px 20px;
            background-color: #f8f9fa;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--cyan-kemenkes);
            box-shadow: 0 0 0 0.2rem rgba(0, 185, 228, 0.25);
        }

        .btn-primary {
            background-color: var(--green-kemenkes);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 4px 6px rgba(0, 179, 166, 0.25);
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--lime-kemenkes);
            color: var(--green-kemenkes);
            transform: translateY(-2px);
        }

        .register-link {
            color: var(--cyan-kemenkes);
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
        }

        .register-link:hover {
            color: var(--lime-kemenkes);
        }

        .alert {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .footer-text {
            color: white;
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <div class="container voting-container">
        <div class="card">
            <div class="card-header">
                <div class="icon-wrapper">
                    <i class="fas fa-vote-yea fa-2x text-white"></i>
                </div>
                <h3 class="mb-0 fw-bold">E-VOSI BBKK BATAM</h3>
            </div>

            <div class="row g-0">
                <!-- Bagian kiri -->
                <div class="col-lg-5 left-pane">
                    <img src="{{ asset('template/img/logokarantinakesehatan.png') }}" alt="Logo Karantina Kesehatan"
                        class="logo">

                    <div class="features">
                        <h4>Pemungutan Suara Digital Aman</h4>
                        <p>Suara Anda berharga. Pastikan dihitung dengan jujur dan transparan.</p>

                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                            <div><strong>Keamanan Data</strong></div>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-user-lock"></i></div>
                            <div><strong>Autentikasi Pemilih</strong></div>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                            <div><strong>Hasil Real-Time</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Bagian kanan -->
                <div class="col-lg-7 right-pane">
                    @include('login.components.alert')
                    @include('login.components.form')
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <p class="footer-text">© 2025 Sistem E-VOSI BBKK BATAM. Dikembangkan oleh Karantina Kesehatan Batam.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
