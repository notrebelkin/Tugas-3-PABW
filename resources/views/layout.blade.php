<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* HEADER STYLE */
        .navbar-custom {
            background: linear-gradient(135deg, #007bff, #6610f2);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .navbar-nav .nav-link {
            color: #f1f1f1 !important;
            margin-right: 20px;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #fff !important;
            text-decoration: underline;
        }

        .content-wrapper {
            padding: 30px;
        }

        footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #666;
            background: #fff;
            border-top: 1px solid #eaeaea;
        }
    </style>
</head>

<body>
    <!-- 🔷 HEADER -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('mahasiswa.index') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>Data Mahasiswa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="{{ route('mahasiswa.index') }}" class="nav-link"><i class="bi bi-house-door"></i> Beranda</a></li>
                    <li class="nav-item"><a href="{{ route('mahasiswa.create') }}" class="nav-link"><i class="bi bi-person-plus"></i> Tambah</a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-info-circle"></i> Tentang</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 🧾 CONTENT -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <!-- ⚙️ FOOTER -->
    <footer>
        <small>© {{ date('Y') }} Sistem Data Mahasiswa</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
