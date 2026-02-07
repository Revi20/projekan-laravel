<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        /* Styling untuk Navbar */
        .navbar {
            background-color: #007bff; /* Biru Tua */
            text-align: left;
        }

        .navbar-brand, .nav-link {
            color: #00BFFF !important;
        }

        .nav-link:hover {
            color: white !important; /* Biru Muda */
        }

        /* Styling untuk Tabel */
.table {
    border-color: #87CEEB; /* Biru Awan */
}

.table th, .table td {
    border: 1px solid #87CEEB; /* Biru Awan */
    color: #003366; /* Biru Tua */
}

.table thead {
    background-color: #87CEEB; /* Biru Awan */
    color: white;
}

.table tbody tr:nth-child(odd) {
    background-color: #ffffff; /* Putih */
}

.table tbody tr:nth-child(even) {
    background-color: #f2f2f2; /* Putih Pudar */
}


        /* Styling untuk Footer */
        footer {
            background-color: #00336; /* Biru Tua */
            color: white;
            padding: 10px 0;
        }

        footer p {
            margin: 0;
        }

        /* Styling untuk Header */
        .header {
            background-color: #d0e6ff; /* Biru Awan */
            color: #0056b3;
            padding: 10px 0;
            text-align: left;
            font-size: 24px; /* Ukuran font untuk header */
        }
        
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header text-start">
        WebRevi.Com
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profil') }}">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mahasiswa') }}">Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('prodi') }}">Prodi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- Footer
    <footer class="text-center mt-5">
        <p>&copy; 2024 WebRevi.Com</p>
    </footer> -->
</body>
</html>
