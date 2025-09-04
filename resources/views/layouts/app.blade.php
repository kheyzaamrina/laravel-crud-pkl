<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan PKL Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f9f6;
        }
        .navbar {
            background: linear-gradient(90deg, #006400, #228B22);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: #fff !important;
        }
        h1, h2 {
            color: #006400;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
            background-color: white;
        }
        .table thead {
            background: #006400;
            color: white;
        }
        .btn-primary {
            background-color: #228B22;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: #006400;
        }
        .btn-warning {
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-danger {
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-info {
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .form-control, .form-select, textarea {
            border-radius: 10px;
            border: 1px solid #ccc;
        }
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('siswas.index') }}">
                📘 Laporan PKL Siswa
            </a>
        </div>
    </nav>

    <div class="container py-4">
        {{-- ALERT SUCCESS / ERROR --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
