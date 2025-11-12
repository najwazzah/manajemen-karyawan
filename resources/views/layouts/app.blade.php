<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Manajemen Karyawan')</title>

    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Custom Pink Style -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #ffc6da;">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="{{ route('employees.index') }}">
                Manajemen Karyawan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('employees.index') }}" class="nav-link text-dark">Karyawan</a></li>
                    <li class="nav-item"><a href="{{ route('departments.index') }}" class="nav-link text-dark">Departemen</a></li>
                    <li class="nav-item"><a href="{{ route('positions.index') }}" class="nav-link text-dark">Jabatan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Konten utama --}}
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
